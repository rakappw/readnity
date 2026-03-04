<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBuku'        => Buku::count(),
            'totalAnggota'     => User::where('role', 'siswa')->count(),
            'bukuDipinjam'     => Transaksi::where('status', 'dipinjam')->count(),
            'totalTransaksi'   => Transaksi::count(),
            'transaksiTerbaru' => Transaksi::with(['anggota', 'buku'])->latest()->limit(8)->get(),
            'bukuPopuler'      => Buku::withCount('transaksis')->orderByDesc('transaksis_count')->limit(5)->get(),
        ]);
    }
}