<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $base = Transaksi::where('id_anggota_fk', $user->id);

        return view('siswa.dashboard', [
            'sedangDipinjam'    => (clone $base)->where('status', 'dipinjam')->count(),
            'sudahDikembalikan' => (clone $base)->where('status', 'dikembalikan')->count(),
            'totalPeminjaman'   => (clone $base)->count(),
            'pinjamanAktif'     => (clone $base)->where('status', 'dipinjam')->with('buku')->get(),
        ]);
    }
}