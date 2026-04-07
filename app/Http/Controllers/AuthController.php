<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses login admin dan siswa.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // Login sebagai admin
        if (Auth::guard('admin')->attempt([
            'email' => $credentials['identifier'],
            'password' => $credentials['password']
        ])) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        // Login sebagai siswa
        if (Auth::attempt([
            'email' => $credentials['identifier'],
            'password' => $credentials['password']
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['identifier' => 'Email atau password salah.'])
            ->onlyInput('identifier');
    }

    /**
     * Menampilkan form registrasi.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi siswa.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'integer', 'unique:siswa,nis'],
            'kelas' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:siswa,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Siswa::create([
            'name' => $validated['name'],
            'nis' => $validated['nis'],
            'kelas' => $validated['kelas'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        return redirect()->route('login')->with('status', 'Registrasi berhasil! Silakan login terlebih dahulu.');
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}