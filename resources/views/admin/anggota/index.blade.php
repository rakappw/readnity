@extends('layouts.app')
@section('title', 'Data Anggota')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="page-title mb-0">
        <i class="fas fa-users" style="color:#1a56db"></i> Data Anggota
    </div>
    <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Anggota
    </a>
</div>

<div class="card mb-3">
    <div style="padding:12px 16px">
        <form method="GET" class="d-flex gap-2">
            <input type="text" class="form-control" name="search"
                value="{{ request('search') }}" placeholder="🔍 Cari nama, NIS, username...">
            <button class="btn btn-primary" type="submit">Cari</button>
            @if(request('search'))
            <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIS</th>
                    <th>Nama Anggota</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Username</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggotas as $a)
                <tr>
                    <td style="color:#94a3b8">{{ $a->id_anggota }}</td>
                    <td style="color:#64748b">{{ $a->nis }}</td>
                    <td style="font-weight:500">{{ $a->nama_anggota }}</td>
                    <td>{{ $a->kelas }}</td>
                    <td>{{ $a->jurusan }}</td>
                    <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:4px;font-size:0.78rem">{{ $a->username }}</code></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.anggota.edit', $a->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.anggota.destroy', $a->id) }}" method="POST"
                                onsubmit="return confirm('Hapus anggota ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7">
                    <div class="empty-box">
                        <i class="fas fa-users"></i>
                        <p>Belum ada anggota terdaftar</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($anggotas->hasPages())
    <div style="padding:12px 16px;border-top:1px solid #f1f5f9">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">{{ $anggotas->firstItem() }}-{{ $anggotas->lastItem() }} dari {{ $anggotas->total() }}</small>
            {{ $anggotas->withQueryString()->links() }}
        </div>
    </div>
    @endif
</div>
@endsection