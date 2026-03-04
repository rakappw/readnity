@extends('layouts.app')
@section('title', 'Data Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="page-title mb-0">
        <i class="fas fa-book" style="color:#1a56db"></i> Data Buku
    </div>
    <a href="{{ route('admin.buku.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Buku
    </a>
</div>

<div class="card mb-3">
    <div style="padding:12px 16px">
        <form method="GET" class="d-flex gap-2">
            <input type="text" class="form-control" name="search"
                value="{{ request('search') }}" placeholder="🔍 Cari judul, pengarang, kode...">
            <button class="btn btn-primary" type="submit">Cari</button>
            @if(request('search'))
            <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukus as $i => $b)
                <tr>
                    <td style="color:#94a3b8">{{ $bukus->firstItem() + $i }}</td>
                    <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:4px;font-size:0.78rem">{{ $b->kode_buku }}</code></td>
                    <td style="font-weight:500">{{ $b->judul_buku }}</td>
                    <td style="color:#64748b">{{ $b->pengarang }}</td>
                    <td style="color:#64748b">{{ $b->penerbit }}</td>
                    <td>{{ $b->tahun }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.buku.edit', $b->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.buku.destroy', $b->id) }}" method="POST"
                                onsubmit="return confirm('Hapus buku ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7">
                    <div class="empty-box">
                        <i class="fas fa-book"></i>
                        <p>Belum ada buku. <a href="{{ route('admin.buku.create') }}">Tambah sekarang</a></p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bukus->hasPages())
    <div style="padding:12px 16px;border-top:1px solid #f1f5f9">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">{{ $bukus->firstItem() }}-{{ $bukus->lastItem() }} dari {{ $bukus->total() }} buku</small>
            {{ $bukus->withQueryString()->links() }}
        </div>
    </div>
    @endif
</div>
@endsection