<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class PengembalianController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $pinjamanAktif = Transaksi::where(function($q) use ($user) {
                $q->where('id_anggota_fk', $user->id)
                  ->orWhere('nis', $user->nis);
            })
            ->where('status', 'dipinjam')
            ->with('buku')
            ->get();

        return view('siswa.pengembalian.index', compact('pinjamanAktif'));
    }

    public function store($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $user      = Auth::user();

        if ($transaksi->id_anggota_fk !== $user->id && $transaksi->nis !== $user->nis) {
            abort(403);
        }

        if ($transaksi->status !== 'dipinjam') {
            return redirect()->route('siswa.pengembalian.index')
                ->with('error', 'Buku ini sudah dikembalikan.');
        }

        $status = now()->gt($transaksi->tanggal_kembali) ? 'terlambat' : 'dikembalikan';
        $transaksi->update(['status' => $status]);

        $msg = $status === 'terlambat'
             ? 'Buku dikembalikan, tapi terlambat!'
             : 'Buku berhasil dikembalikan!';

        return redirect()->route('siswa.pengembalian.index')->with('success', $msg);
    }
}