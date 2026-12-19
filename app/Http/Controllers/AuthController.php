<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // 1. Cek apakah email sudah terdaftar di database
    $user = \App\Models\User::where('email', $request->email)->first();

    if (!$user) {
        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Akun tidak ditemukan atau belum terdaftar. Silakan daftar terlebih dahulu.');
    }

    // 2. Cek kecocokan email & password
    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();

        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    }

    // 3. Jika email ada tapi password salah
    return back()
        ->withInput($request->only('email'))
        ->with('error', 'Password yang Anda masukkan salah.');
}

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'nama_belakang' => 'nullable|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'no_telepon' => 'nullable|string|max:20',
            'provinsi' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'nama_belakang' => $data['nama_belakang'] ?? '',
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'pelanggan',
            'no_telepon' => $data['no_telepon'] ?? '',
            'provinsi' => $data['provinsi'] ?? 'Jawa Barat',
            'alamat' => $data['alamat'] ?? '',
        ]);

        Auth::login($user);
        return redirect()->route('home')->with('success', 'Registrasi berhasil! Selamat berbelanja.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}