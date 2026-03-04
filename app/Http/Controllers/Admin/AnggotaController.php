<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $anggotas = User::where('role', 'siswa')
            ->when($request->search, fn($q) =>
                $q->where('nama_anggota', 'like', "%{$request->search}%")
                  ->orWhere('nis',      'like', "%{$request->search}%")
                  ->orWhere('username', 'like', "%{$request->search}%")
            )
            ->latest()->paginate(15);

        return view('admin.anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('admin.anggota.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis'          => 'required|unique:users,nis',
            'nama_anggota' => 'required|string|max:255',
            'kelas'        => 'required|string',
            'jurusan'      => 'required|string',
            'username'     => 'required|unique:users,username',
            'password'     => 'required|min:6|confirmed',
        ]);

        $count     = User::where('role', 'siswa')->count() + 1;
        $idAnggota = 'AG' . str_pad($count, 4, '0', STR_PAD_LEFT);

        User::create([
            'id_anggota'   => $idAnggota,
            'nis'          => $request->nis,
            'nama_anggota' => $request->nama_anggota,
            'kelas'        => $request->kelas,
            'jurusan'      => $request->jurusan,
            'username'     => $request->username,
            'password'     => Hash::make($request->password),
            'role'         => 'siswa',
        ]);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(User $anggota)
    {
        return view('admin.anggota.form', compact('anggota'));
    }

    public function update(Request $request, User $anggota)
    {
        $request->validate([
            'nis'          => 'required|unique:users,nis,'      . $anggota->id,
            'nama_anggota' => 'required|string|max:255',
            'kelas'        => 'required|string',
            'jurusan'      => 'required|string',
            'username'     => 'required|unique:users,username,' . $anggota->id,
            'password'     => 'nullable|min:6|confirmed',
        ]);

        $data = $request->only(['nis', 'nama_anggota', 'kelas', 'jurusan', 'username']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $anggota->update($data);
        return redirect()->route('admin.anggota.index')->with('success', 'Data anggota diperbarui.');
    }

    public function destroy(User $anggota)
    {
        $anggota->delete();
        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }
}