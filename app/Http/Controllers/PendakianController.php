<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\PendaftaranPendakian;
use App\Models\PendakianAnggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class PendakianController
 *
 * Handle pendaftaran pendakian oleh user
 */
class PendakianController extends Controller
{
    public function index()
    {
        return view('pendakian.create');
    }

    /**
     * Simpan pendaftaran pendakian
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaLengkap' => 'required|string',
            'umur' => 'required|integer|min:17',
            'kontak' => 'required',
            'kontakDarurat' => 'required',
            'jenisIdentitas' => 'required',
            'tanggalPendakianMulai' => 'required|date',
            'tanggalPendakianSelesai' => 'required|date|after_or_equal:tanggalPendakianMulai',
            'fotoKtp' => 'required|file|max:10240',
            'suratSehat' => 'required|file|max:10240',
        ]);

        DB::beginTransaction();

        try {
            Log::info('Pendaftaran pendakian dimulai', [
                'user_id' => Auth::id()
            ]);

            // Upload file
            $ktpPath = $request->file('fotoKtp')->store('pendakian/ktp');
            $suratPath = $request->file('suratSehat')->store('pendakian/surat');

            // Simpan pendaftaran
            $pendaftaran = PendaftaranPendakian::create([
                'user_id' => Auth::id(),
                'nama_ketua' => $request->namaLengkap,
                'umur_ketua' => $request->umur,
                'jenis_kelamin' => $request->jenisKelamin,
                'kontak' => $request->kontak,
                'kontak_darurat' => $request->kontakDarurat,
                'jenis_identitas' => $request->jenisIdentitas,
                'tanggal_mulai' => $request->tanggalPendakianMulai,
                'tanggal_selesai' => $request->tanggalPendakianSelesai,
                'file_identitas' => $ktpPath,
                'surat_sehat' => $suratPath,
            ]);

            // Anggota
            for ($i = 1; $i <= $request->memberCount; $i++) {
                PendakianAnggota::create([
                    'pendaftaran_pendakian_id' => $pendaftaran->id,
                    'nama' => $request->input("member_name_$i"),
                    'umur' => $request->input("member_age_$i"),
                    'jenis_kelamin' => $request->input("member_gender_$i"),
                ]);
            }

            DB::commit();

            Log::info('Pendaftaran pendakian berhasil', [
                'pendaftaran_id' => $pendaftaran->id
            ]);

            return redirect()->back()->with('success', 'Pendaftaran berhasil dikirim');

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Pendaftaran pendakian gagal', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan, silakan coba lagi');
        }
    }
}
