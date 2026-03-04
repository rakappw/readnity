<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil semua buku beserta info apakah sedang dipinjam
        $bukus = Buku::with(['transaksis' => function($q) {
                $q->where('status', 'dipinjam')->select('id', 'id_buku', 'tanggal_kembali');
            }])
            ->orderBy('judul_buku')
            ->get()
            ->map(function($buku) {
                $transaksiAktif      = $buku->transaksis->first();
                $buku->tersedia      = is_null($transaksiAktif);
                $buku->tersedia_pada = $transaksiAktif?->tanggal_kembali;
                return $buku;
            });

        $peminjamans = Transaksi::where(function($q) use ($user) {
                $q->where('id_anggota_fk', $user->id)
                  ->orWhere('nis', $user->nis);
            })
            ->with('buku')
            ->latest()
            ->paginate(10);

        return view('siswa.peminjaman.index', compact('bukus', 'peminjamans'));
    }

    public function create()
    {
        return redirect()->route('siswa.peminjaman.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku'         => 'required|exists:bukus,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        $user = Auth::user();

        // Cek apakah user sudah meminjam buku ini
        $sudahPinjam = Transaksi::where(function($q) use ($user) {
                $q->where('id_anggota_fk', $user->id)
                  ->orWhere('nis', $user->nis);
            })
            ->where('id_buku', $request->id_buku)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Kamu sudah meminjam buku ini.');
        }

        // Cek apakah buku sedang dipinjam orang lain
        $sedangDipinjam = Transaksi::where('id_buku', $request->id_buku)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sedangDipinjam) {
            return back()->with('error', 'Buku ini sedang dipinjam orang lain, coba lagi nanti.');
        }

        $count       = Transaksi::count() + 1;
        $idTransaksi = 'TRX' . str_pad($count, 5, '0', STR_PAD_LEFT);

        Transaksi::create([
            'id_transaksi'    => $idTransaksi,
            'nis'             => $user->nis,
            'id_buku'         => $request->id_buku,
            'id_anggota_fk'   => $user->id,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'dipinjam',
        ]);

        return redirect()->route('siswa.peminjaman.index')
                         ->with('success', 'Peminjaman berhasil dicatat!');
    }
}