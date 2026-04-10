<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ================= REGISTER =================
    public function register()
    {
        return view('auth.register');
    }

    public function registerPost(Request $request)
    {
        // VALIDASI + PESAN ERROR
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:5'
        ], [
            'name.required'     => 'Nama wajib diisi',
            'email.required'    => 'Email wajib diisi',
            'email.email'       => 'Format email tidak valid',
            'email.unique'      => 'Email sudah digunakan',
            'password.required' => 'Password wajib diisi',
            'password.min'      => 'Password minimal 5 karakter'
        ]);

        // SIMPAN DATA
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'siswa'
        ]);

        return redirect('/login')
            ->with('success', 'Register berhasil, silakan login.');
    }

    // ================= LOGIN =================
    public function login()
    {
        return view('auth.login');
    }

    public function loginPost(Request $request)
    {
        // VALIDASI
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ], [
            'email.required'    => 'Email wajib diisi',
            'email.email'       => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi'
        ]);

        // CEK USER
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->with('error', 'Email tidak terdaftar')
                ->withInput();
        }

        // CEK PASSWORD
        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->with('error', 'Password salah')
                ->withInput();
        }

        // SIMPAN SESSION
        session()->regenerate();
        session([
            'login'     => true,
            'user_id'   => $user->id,
            'user_name' => $user->name,
            'role'      => $user->role
        ]);

        // REDIRECT SESUAI ROLE
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang Admin');
        }

        return redirect()->route('siswa.pengaduan.index')
            ->with('success', 'Selamat datang Siswa');
    }

    // ================= LOGOUT =================
    public function logout()
    {
        session()->flush();
        session()->invalidate();

        return redirect('/login')
            ->with('success', 'Logout berhasil');
    }
}