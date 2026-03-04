<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['username' => 'Username atau password salah.'])->withInput();
        }

        Auth::login($user, $request->boolean('remember'));
        return $this->redirectByRole();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nis'           => 'required|string|unique:users,nis',
            'nama_anggota'  => 'required|string|max:255',
            'kelas'         => 'required|string|max:50',
            'jurusan'       => 'required|string|max:100',
            'username'      => 'required|string|min:4|unique:users,username',
            'password'      => 'required|string|min:6|confirmed',
        ], [
            'nis.unique'         => 'NIS sudah terdaftar.',
            'username.unique'    => 'Username sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 6 karakter.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $count     = User::where('role', 'siswa')->count() + 1;
        $idAnggota = 'AG' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $user = User::create([
            'id_anggota'   => $idAnggota,
            'nis'          => $request->nis,
            'nama_anggota' => $request->nama_anggota,
            'kelas'        => $request->kelas,
            'jurusan'      => $request->jurusan,
            'username'     => $request->username,
            'password'     => Hash::make($request->password),
            'role'         => 'siswa',
        ]);

        Auth::login($user);
        return redirect()->route('siswa.dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->nama_anggota);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function redirectByRole()
    {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'siswa' => redirect()->route('siswa.dashboard'),
            default => redirect()->route('login'),
        };
    }
}