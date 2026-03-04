@extends('layouts.app')
@section('title', 'Dashboard Siswa')

@section('content')
{{-- SAPAAN --}}
<div style="background:white;border:1px solid #dde3f0;border-radius:10px;padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
    <div>
        <div style="font-size:0.8rem;color:#64748b">Halo,</div>
        <div style="font-size:1.1rem;font-weight:700;color:#1e293b">{{ auth()->user()->nama_anggota }} 👋</div>
        <div style="font-size:0.8rem;color:#94a3b8">NIS: {{ auth()->user()->nis }} &middot; {{ auth()->user()->kelas }} {{ auth()->user()->jurusan }}</div>
    </div>
    <div style="font-size:2rem">🎓</div>
</div>

{{-- STAT --}}
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="stat-box">
            <div class="stat-icon orange"><i class="fas fa-book-reader"></i></div>
            <div>
                <div class="stat-num">{{ $sedangDipinjam }}</div>
                <div class="stat-label">Dipinjam</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-box">
            <div class="stat-icon green"><i class="fas fa-check"></i></div>
            <div>
                <div class="stat-num">{{ $sudahDikembalikan }}</div>
                <div class="stat-label">Dikembalikan</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-box">
            <div class="stat-icon blue"><i class="fas fa-history"></i></div>
            <div>
                <div class="stat-num">{{ $totalPeminjaman }}</div>
                <div class="stat-label">Total</div>
            </div>
        </div>
    </div>
</div>

{{-- MENU CEPAT --}}
<div class="row g-3 mb-4">
    <div class="col-6">
        <a href="{{ route('siswa.peminjaman.index') }}" style="display:block;background:white;border:1px solid #dde3f0;border-radius:10px;padding:16px;text-decoration:none;text-align:center;transition:all 0.15s" onmouseover="this.style.borderColor='#1a56db';this.style.background='#f0f4ff'" onmouseout="this.style.borderColor='#dde3f0';this.style.background='white'">
            <div style="font-size:1.8rem;margin-bottom:6px">📖</div>
            <div style="font-size:0.875rem;font-weight:600;color:#1e293b">Pinjam Buku</div>
            <div style="font-size:0.75rem;color:#94a3b8;margin-top:2px">Cari & pinjam buku</div>
        </a>
    </div>
    <div class="col-6">
        <a href="{{ route('siswa.pengembalian.index') }}" style="display:block;background:white;border:1px solid #dde3f0;border-radius:10px;padding:16px;text-decoration:none;text-align:center;transition:all 0.15s" onmouseover="this.style.borderColor='#0e9f6e';this.style.background='#f0fdf9'" onmouseout="this.style.borderColor='#dde3f0';this.style.background='white'">
            <div style="font-size:1.8rem;margin-bottom:6px">🔄</div>
            <div style="font-size:0.875rem;font-weight:600;color:#1e293b">Kembalikan</div>
            <div style="font-size:0.75rem;color:#94a3b8;margin-top:2px">Buku yang dipinjam</div>
        </a>
    </div>
</div>

{{-- PINJAMAN AKTIF --}}
<div class="card">
    <div class="card-header">
        <i class="fas fa-book-open me-2 text-primary"></i>Buku Sedang Dipinjam
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pinjamanAktif as $p)
                @php
                    $tgl = \Carbon\Carbon::parse($p->tanggal_kembali);
                    $late = $tgl->isPast();
                    $days = abs($tgl->diffInDays(now()));
                @endphp
                <tr>
                    <td>
                        <div style="font-weight:500">{{ $p->buku->judul_buku ?? '-' }}</div>
                        <div style="font-size:0.75rem;color:#94a3b8">{{ $p->buku->pengarang ?? '' }}</div>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td class="{{ $late ? 'text-danger fw-bold' : '' }}">
                        {{ $tgl->format('d/m/Y') }}
                    </td>
                    <td>
                        @if($late)
                            <span class="badge bg-danger">Terlambat {{ $days }} hari</span>
                        @else
                            <span class="badge bg-info text-white">{{ $days }} hari lagi</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4">
                    <div class="empty-box">
                        <i class="fas fa-check-circle" style="color:#0e9f6e"></i>
                        <p>Tidak ada buku yang sedang dipinjam</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection