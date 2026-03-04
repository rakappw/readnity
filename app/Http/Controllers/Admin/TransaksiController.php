<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Buku;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $transaksis = Transaksi::with(['anggota', 'buku'])
            ->when($request->search, fn($q) =>
                $q->where('nis', 'like', "%{$request->search}%")
                  ->orWhereHas('anggota', fn($aq) =>
                      $aq->where('nama_anggota', 'like', "%{$request->search}%")
                  )
            )
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $anggotas = User::where('role', 'siswa')->orderBy('nama_anggota')->get();
        $bukus    = Buku::orderBy('judul_buku')->get();
        return view('admin.transaksi.form', compact('anggotas', 'bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_anggota_fk'   => 'required|exists:users,id',
            'id_buku'         => 'required|exists:bukus,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'status'          => 'required|in:dipinjam,dikembalikan,terlambat',
        ]);

        $anggota = User::find($request->id_anggota_fk);
        $count   = Transaksi::count() + 1;

        Transaksi::create([
            'id_transaksi'    => 'TRX' . str_pad($count, 5, '0', STR_PAD_LEFT),
            'nis'             => $anggota->nis,
            'id_buku'         => $request->id_buku,
            'id_anggota_fk'   => $request->id_anggota_fk,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => $request->status,
        ]);

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Transaksi $transaksi)
    {
        $anggotas = User::where('role', 'siswa')->orderBy('nama_anggota')->get();
        $bukus    = Buku::orderBy('judul_buku')->get();
        return view('admin.transaksi.form', compact('transaksi', 'anggotas', 'bukus'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'id_anggota_fk'   => 'required|exists:users,id',
            'id_buku'         => 'required|exists:bukus,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'status'          => 'required|in:dipinjam,dikembalikan,terlambat',
        ]);

        $anggota = User::find($request->id_anggota_fk);

        $transaksi->update([
            'nis'             => $anggota->nis,
            'id_buku'         => $request->id_buku,
            'id_anggota_fk'   => $request->id_anggota_fk,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => $request->status,
        ]);

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}