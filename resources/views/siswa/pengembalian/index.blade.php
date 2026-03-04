@extends('layouts.app')
@section('title', 'Kembalikan Buku')

@section('content')
<div class="page-title">
    <i class="fas fa-undo" style="color:#1a56db"></i> Pengembalian Buku
</div>

{{-- DEBUG: hapus setelah beres --}}
{{-- <pre>{{ $pinjamanAktif }}</pre> --}}

<div class="card">
    <div class="card-header">
        <i class="fas fa-list me-2 text-primary"></i>
        Buku yang Perlu Dikembalikan
        <span class="badge bg-primary ms-2">{{ $pinjamanAktif->count() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Sisa / Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if($pinjamanAktif->count() > 0)
                    @foreach($pinjamanAktif as $p)
                    @php
                        $tgl  = \Carbon\Carbon::parse($p->tanggal_kembali);
                        $late = $tgl->isPast();
                        $days = abs($tgl->diffInDays(now()));
                    @endphp
                    <tr>
                        <td style="font-weight:500">{{ $p->buku->judul_buku ?? '(buku tidak ditemukan)' }}</td>
                        <td style="color:#64748b;font-size:0.875rem">{{ $p->buku->pengarang ?? '-' }}</td>
                        <td style="font-size:0.83rem">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                        <td style="font-size:0.83rem" class="{{ $late ? 'text-danger fw-bold' : '' }}">
                            {{ $tgl->format('d/m/Y') }}
                        </td>
                        <td>
                            @if($late)
                                <span class="badge bg-danger">Telat {{ $days }} hari</span>
                            @else
                                <span class="badge bg-success">{{ $days }} hari lagi</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('siswa.pengembalian.store', $p->id) }}" method="POST"
                                onsubmit="return confirm('Kembalikan buku ini?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i>Kembalikan
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                @else
                <tr>
                    <td colspan="6">
                        <div class="empty-box">
                            <i class="fas fa-check-circle" style="color:#0e9f6e"></i>
                            <p>Tidak ada buku yang perlu dikembalikan 🎉</p>
                        </div>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection