<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * Controller untuk management user (ADMIN)
 */
class UserController extends Controller
{
    /**
     * Tampilkan daftar user
     */
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Tambah user baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'roles'    => 'required|in:ADMIN,USER',
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password), // SAMA DENGAN REGISTER
                'roles'    => strtoupper($request->roles),
            ]);

            DB::commit();

            Log::info('[ADMIN] Tambah user', [
                'user_id'  => $user->id,
                'roles'    => $user->roles,
                'admin_id' => auth()->id(),
            ]);

            return back()->with('success', 'User berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('[ADMIN] Gagal tambah user', [
                'error'    => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return back()->with('error', 'Gagal menambahkan user.');
        }
    }

    /**
     * Update user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required|string|unique:users,username,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'roles' => 'required|string'
        ]);

        $user->username = $request->username;
        $user->roles = $request->roles;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        Log::info('[ADMIN] Update user', ['user_id' => $user->id, 'admin_id' => auth()->id()]);

        return back()->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Hapus user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        Log::warning('[ADMIN] Hapus user', ['user_id' => $id, 'admin_id' => auth()->id()]);

        return back()->with('success', 'User berhasil dihapus.');
    }
}
