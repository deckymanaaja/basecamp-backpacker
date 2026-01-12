<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

// use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     *
     * @return \Illuminate\View\View
     */
    public function viewLogin()
    {
        Log::info('Akses halaman login');

        return view('auth.login');
    }

    /**
     * Proses login user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        Log::info('Proses login dimulai', [
            'username' => $request->username
        ]);

        // Validasi input
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            Log::warning('Validasi login gagal', $validator->errors()->toArray());

            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Cari user berdasarkan username
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            Log::error('Login gagal: username tidak ditemukan', [
                'username' => $request->username
            ]);

            return back()->with('error', 'Username tidak ditemukan');
        }

        // Verifikasi password
        if (!$this->verifyPassword($user, $request->password)) {
            Log::error('Login gagal: password salah', [
                'username' => $request->username
            ]);

            return back()->with('error', 'Password salah');
        }

        // Login manual (tanpa guard bawaan)
        Auth::login($user);

        Log::info('Login berhasil', [
            'user_id' => $user->id,
            'role' => $user->roles
        ]);

        Log::debug('DEBUG PASSWORD LOGIN', [
            'input_raw'   => $request->password,
            'input_md5'   => md5($request->password),
            'db_password' => $user->password,
            'length_db'   => strlen($user->password),
        ]);

        // Redirect berdasarkan role
        if (strtoupper($user->roles) === 'ADMIN') {
            Log::info('Redirect ke dashboard admin');

            return redirect('/admin/dashboard')
                ->with('success', 'Selamat datang Admin');
        }

        Log::info('Redirect ke dashboard user');

        return redirect('/dashboard')
            ->with('success', 'Login berhasil');
    }

    /**
     * Menampilkan halaman register.
     *
     * @return \Illuminate\View\View
     */
    public function viewRegister()
    {
        Log::info('Akses halaman register');

        return view('auth.register');
    }

    /**
     * Proses registrasi user baru.
     * Default role adalah "user".
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        Log::info('Proses registrasi dimulai', [
            'username' => $request->username
        ]);

        $validator = Validator::make($request->all(), [
            'username' => 'required|string|unique:users,username',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            Log::warning('Validasi register gagal', $validator->errors()->toArray());

            return back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password), // konsisten dengan login
                'roles'    => 'USER', // DEFAULT ROLE
            ]);

            DB::commit();

            Log::info('Registrasi berhasil', [
                'user_id' => $user->id,
                'roles'   => 'USER'
            ]);

            return redirect()->route('login')
                ->with('success', 'Registrasi berhasil, silakan login');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::critical('Registrasi gagal', [
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Terjadi kesalahan sistem');
        }
    }

    /**
     * Logout user dari sistem.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        Log::info('User logout', [
            'user_id' => Auth::id()
        ]);

        Auth::logout();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout');
    }

    private function verifyPassword(User $user, string $plainPassword): bool
    {
        $hashedPassword = $user->password;

        // 1️⃣ Jika bcrypt / argon
        if (Hash::needsRehash($hashedPassword) === false) {
            if (Hash::check($plainPassword, $hashedPassword)) {
                return true;
            }
        }

        // 2️⃣ Legacy MD5
        if ($hashedPassword === md5($plainPassword)) {

            // auto upgrade ke bcrypt
            $user->password = Hash::make($plainPassword);
            $user->save();

            Log::info('Password MD5 di-upgrade ke bcrypt', [
                'user_id' => $user->id
            ]);

            return true;
        }

        return false;
    }
}
