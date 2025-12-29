<?php

namespace App\Http\Controllers;

use App\Models\PendaftaranPendakian;
use App\Models\PendakianAnggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Controller registrasi pendakian
 */
class PendakianController extends Controller
{
    /**
     * Form pendaftaran pendakian
     */
    public function create()
    {
        return view('pendakian.create');
    }

    /**
     * Simpan pendaftaran pendakian
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaLengkap' => 'required|string|max:255',
            'umur' => 'required|integer|min:17',
            'jenisKelamin' => 'required',
            'kontak' => 'required',
            'kontakDarurat' => 'required',
            'jenisIdentitas' => 'required',
            'tanggalPendakianMulai' => 'required|date',
            'tanggalPendakianSelesai' => 'required|date|after_or_equal:tanggalPendakianMulai',
            'fotoKtp' => 'required|file',
            'suratSehat' => 'required|file',
            'memberCount' => 'required|integer|min:2'
        ]);

        Log::info('[PENDAKIAN] Submit registrasi', [
            'user_id' => Auth::id(),
            'ip' => $request->ip()
        ]);

        DB::beginTransaction();

        try {
            // Upload dokumen
            $ktpPath = $request->file('fotoKtp')->store('pendakian/ktp', 'public');
            $sehatPath = $request->file('suratSehat')->store('pendakian/surat_sehat', 'public');

            // Simpan ketua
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
                'surat_sehat' => $sehatPath,
                'status' => 'pending'
            ]);

            // Simpan anggota
            for ($i = 1; $i <= $request->memberCount; $i++) {
                PendakianAnggota::create([
                    'pendaftaran_pendakian_id' => $pendaftaran->id,
                    'nama' => $request->input("member_name_$i"),
                    'umur' => $request->input("member_age_$i"),
                    'jenis_kelamin' => $request->input("member_gender_$i"),
                ]);
            }

            DB::commit();

            Log::info('[PENDAKIAN] Registrasi berhasil', [
                'pendaftaran_id' => $pendaftaran->id,
                'user_id' => Auth::id()
            ]);

            return redirect()->back()->with('success', 'Pendaftaran berhasil, menunggu verifikasi admin.');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('[PENDAKIAN] Gagal registrasi', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return back()->withErrors('Terjadi kesalahan sistem.');
        }
    }
}
