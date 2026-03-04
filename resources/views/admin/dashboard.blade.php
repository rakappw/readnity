@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="page-title">
    <i class="fas fa-home" style="color:#1a56db"></i> Dashboard Admin
</div>

{{-- STAT --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-box">
            <div class="stat-icon blue"><i class="fas fa-book"></i></div>
            <div>
                <div class="stat-num">{{ $totalBuku }}</div>
                <div class="stat-label">Total Buku</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-box">
            <div class="stat-icon green"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-num">{{ $totalAnggota }}</div>
                <div class="stat-label">Total Anggota</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-box">
            <div class="stat-icon orange"><i class="fas fa-book-reader"></i></div>
            <div>
                <div class="stat-num">{{ $bukuDipinjam }}</div>
                <div class="stat-label">Dipinjam</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-box">
            <div class="stat-icon purple"><i class="fas fa-exchange-alt"></i></div>
            <div>
                <div class="stat-num">{{ $totalTransaksi }}</div>
                <div class="stat-label">Transaksi</div>
            </div>
        </div>
    </div>
</div>

{{-- TRANSAKSI TERBARU --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-clock me-2 text-primary"></i>Transaksi Terbaru</span>
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $t)
                <tr>
                    <td><code style="font-size:0.78rem">#{{ $t->id_transaksi }}</code></td>
                    <td style="font-weight:500">{{ $t->anggota->nama_anggota ?? '-' }}</td>
                    <td style="color:#64748b">{{ $t->nis }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tanggal_kembali)->format('d/m/Y') }}</td>
                    <td>
                        @if($t->status == 'dipinjam')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        @elseif($t->status == 'dikembalikan')
                            <span class="badge bg-success">Dikembalikan</span>
                        @else
                            <span class="badge bg-danger">Terlambat</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6">
                    <div class="empty-box">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada transaksi</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection