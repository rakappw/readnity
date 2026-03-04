@extends('layouts.app')
@section('title', 'Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="page-title mb-0">
        <i class="fas fa-list" style="color:#1a56db"></i> Data Transaksi
    </div>
    <a href="{{ route('admin.transaksi.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Transaksi
    </a>
</div>

<div class="card mb-3">
    <div style="padding:12px 16px">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" class="form-control" name="search" style="max-width:220px"
                value="{{ request('search') }}" placeholder="🔍 Cari nama, NIS...">
            <select name="status" class="form-select" style="max-width:150px">
                <option value="">Semua Status</option>
                <option value="dipinjam"     {{ request('status')=='dipinjam'     ? 'selected':'' }}>Dipinjam</option>
                <option value="dikembalikan" {{ request('status')=='dikembalikan' ? 'selected':'' }}>Dikembalikan</option>
                <option value="terlambat"    {{ request('status')=='terlambat'    ? 'selected':'' }}>Terlambat</option>
            </select>
            <button class="btn btn-primary" type="submit">Filter</button>
            @if(request('search') || request('status'))
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>NIS</th>
                    <th>Nama Anggota</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                <tr>
                    <td><code style="font-size:0.78rem">#{{ $t->id_transaksi }}</code></td>
                    <td style="color:#64748b">{{ $t->nis }}</td>
                    <td style="font-weight:500">{{ $t->anggota->nama_anggota ?? '-' }}</td>
                    <td>{{ $t->anggota->kelas ?? '-' }}</td>
                    <td>{{ $t->anggota->jurusan ?? '-' }}</td>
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
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.transaksi.edit', $t->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.transaksi.destroy', $t->id) }}" method="POST"
                                onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9">
                    <div class="empty-box">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada transaksi</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transaksis->hasPages())
    <div style="padding:12px 16px;border-top:1px solid #f1f5f9">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">{{ $transaksis->firstItem() }}-{{ $transaksis->lastItem() }} dari {{ $transaksis->total() }}</small>
            {{ $transaksis->withQueryString()->links() }}
        </div>
    </div>
    @endif
</div>
@endsection