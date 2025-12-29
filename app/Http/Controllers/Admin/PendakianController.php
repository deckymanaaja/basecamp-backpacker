<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranPendakian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Controller verifikasi pendakian (ADMIN)
 */
class PendakianController extends Controller
{
    /**
     * Daftar semua pendaftaran
     */
    public function index()
    {
        $data = PendaftaranPendakian::with('user')
            ->latest()
            ->get();

        return view('admin.pendakian.index', compact('data'));
    }

    /**
     * Detail pendaftaran
     */
    public function show($id)
    {
        $pendakian = PendaftaranPendakian::with('anggota', 'user')->findOrFail($id);

        return view('admin.pendakian.show', compact('pendakian'));
    }

    /**
     * Approve pendakian
     */
    public function approve($id)
    {
        $pendakian = PendaftaranPendakian::findOrFail($id);

        $pendakian->update(['status' => 'approved']);

        Log::info('[ADMIN] Pendakian disetujui', [
            'pendaftaran_id' => $id,
            'admin_id' => auth()->id()
        ]);

        return back()->with('success', 'Pendakian disetujui.');
    }

    /**
     * Reject pendakian
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan' => 'required|string'
        ]);

        $pendakian = PendaftaranPendakian::findOrFail($id);

        $pendakian->update([
            'status' => 'rejected'
        ]);

        Log::warning('[ADMIN] Pendakian ditolak', [
            'pendaftaran_id' => $id,
            'admin_id' => auth()->id(),
            'alasan' => $request->alasan
        ]);

        return back()->with('success', 'Pendakian ditolak.');
    }
}
