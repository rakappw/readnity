<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $bukus = Buku::when($request->search, fn($q) =>
            $q->where('judul_buku', 'like', "%{$request->search}%")
              ->orWhere('pengarang',  'like', "%{$request->search}%")
              ->orWhere('kode_buku',  'like', "%{$request->search}%")
        )->latest()->paginate(15);

        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('admin.buku.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_buku'  => 'required|unique:bukus,kode_buku',
            'judul_buku' => 'required|string|max:255',
            'pengarang'  => 'required|string|max:255',
            'penerbit'   => 'required|string|max:255',
            'tahun'      => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        Buku::create($request->all());
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('admin.buku.form', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'kode_buku'  => 'required|unique:bukus,kode_buku,' . $buku->id,
            'judul_buku' => 'required|string|max:255',
            'pengarang'  => 'required|string|max:255',
            'penerbit'   => 'required|string|max:255',
            'tahun'      => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        $buku->update($request->all());
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}