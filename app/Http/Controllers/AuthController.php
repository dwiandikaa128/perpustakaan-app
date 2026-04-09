<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect('/admin/dashboard')
                : redirect('/siswa/dashboard');
        }
        return view('auth.login');
    }

    public function loginAdmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'role' => 'admin'], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard')->with('success', 'Login berhasil! Selamat datang, Admin.');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function loginSiswa(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required',
            'nisn' => 'required',
        ]);

        $siswa = Siswa::where('nama', $request->nama)
            ->where('nis', $request->nis)
            ->first();

        if (!$siswa) {
            return back()->with('error', 'Data siswa tidak ditemukan.');
        }

        $user = $siswa->user;

        if (!$user || !Hash::check($request->nisn, $user->password)) {
            return back()->with('error', 'NISN tidak sesuai.');
        }

        $remember = $request->has('remember');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended('/siswa/dashboard')->with('success', 'Login berhasil! Selamat datang, ' . $siswa->nama . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Berhasil logout.');
    }
}
