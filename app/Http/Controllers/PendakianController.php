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
        Log::info('[PENDAKIAN] Submit registrasi', [
            'user_id' => auth()->id(),
            'ip' => $request->ip(),
        ]);

        $request->validate([
            // Ketua
            'namaLengkap' => 'required|string',
            'umur' => 'required|integer|min:17',
            'jenisKelamin' => 'required|in:Laki-laki,Perempuan',
            'kontak' => 'required|string',
            'kontakDarurat' => 'required|string',
            'jenisIdentitas' => 'required|string',

            // Jadwal
            'tanggalPendakianMulai' => 'required|date',
            'tanggalPendakianSelesai' => 'required|date|after_or_equal:tanggalPendakianMulai',

            // File
            'fotoKtp' => [
                'required',
                'file',
                'max:5120',
                'mimetypes:application/zip,application/x-rar-compressed,application/octet-stream'
            ],

            'suratSehat' => [
                'required',
                'file',
                'max:2048',
                'mimes:jpg,jpeg,png,pdf'
            ],

            // Anggota
            'memberCount' => 'required|integer|min:2|max:14',
        ]);


        Log::info('FILE DEBUG', [
            'ktp_valid' => $request->file('fotoKtp')->isValid(),
            'ktp_mime' => $request->file('fotoKtp')->getMimeType(),
            'ktp_ext' => $request->file('fotoKtp')->getClientOriginalExtension(),
            'surat_valid' => $request->file('suratSehat')->isValid(),
            'surat_mime' => $request->file('suratSehat')->getMimeType(),
        ]);

        DB::beginTransaction();

        try {

            $ktp = $request->file('fotoKtp');
            $surat = $request->file('suratSehat');

            if (!$ktp->isValid() || !$surat->isValid()) {
                throw new \Exception('File upload tidak valid');
            }

            $fileIdentitas = $ktp->storeAs(
                'pendakian/ktp',
                $ktp->hashName(),
                'public'
            );

            $suratSehat = $surat->storeAs(
                'pendakian/surat_sehat',
                $surat->hashName(),
                'public'
            );

            if (!$fileIdentitas || !$suratSehat) {
                throw new \Exception('Gagal menyimpan file (path kosong)');
            }

            $pendaftaran = PendaftaranPendakian::create([
                'user_id' => auth()->id(),
                'nama_ketua' => $request->namaLengkap,
                'umur_ketua' => $request->umur,
                'jenis_kelamin' => $request->jenisKelamin,
                'kontak' => $request->kontak,
                'kontak_darurat' => $request->kontakDarurat,
                'jenis_identitas' => $request->jenisIdentitas,
                'tanggal_mulai' => $request->tanggalPendakianMulai,
                'tanggal_selesai' => $request->tanggalPendakianSelesai,
                'file_identitas' => $fileIdentitas,
                'surat_sehat' => $suratSehat,
                'status' => 'pending',
            ]);

            DB::commit();

            return back()->with('success', 'Pendaftaran pendakian berhasil dikirim.');

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('[PENDAKIAN] Gagal submit', [
                'error' => $e->getMessage(),
                'file_identitas' => $fileIdentitas ?? null,
                'surat_sehat' => $suratSehat ?? null,
            ]);

            return back()->withErrors('Terjadi kesalahan saat menyimpan data.');
        }
    }
}
