@extends('layouts.app')
@section('title', isset($buku) ? 'Edit Buku' : 'Tambah Buku')

@section('content')
<div class="page-title">
    <i class="fas fa-book" style="color:#1a56db"></i>
    {{ isset($buku) ? 'Edit Buku' : 'Tambah Buku Baru' }}
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                Form {{ isset($buku) ? 'Edit' : 'Tambah' }} Buku
            </div>
            <div style="padding:20px">
                <form method="POST" action="{{ isset($buku) ? route('admin.buku.update', $buku->id) : route('admin.buku.store') }}">
                    @csrf
                    @if(isset($buku)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Buku *</label>
                            <input type="text" class="form-control @error('kode_buku') is-invalid @enderror"
                                name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku ?? '') }}"
                                placeholder="Contoh: BK-001" required>
                            @error('kode_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tahun Terbit *</label>
                            <input type="number" class="form-control @error('tahun') is-invalid @enderror"
                                name="tahun" value="{{ old('tahun', $buku->tahun ?? date('Y')) }}"
                                min="1900" max="{{ date('Y') }}" required>
                            @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Judul Buku *</label>
                            <input type="text" class="form-control @error('judul_buku') is-invalid @enderror"
                                name="judul_buku" value="{{ old('judul_buku', $buku->judul_buku ?? '') }}"
                                placeholder="Judul lengkap buku" required>
                            @error('judul_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pengarang *</label>
                            <input type="text" class="form-control @error('pengarang') is-invalid @enderror"
                                name="pengarang" value="{{ old('pengarang', $buku->pengarang ?? '') }}"
                                placeholder="Nama pengarang" required>
                            @error('pengarang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penerbit *</label>
                            <input type="text" class="form-control @error('penerbit') is-invalid @enderror"
                                name="penerbit" value="{{ old('penerbit', $buku->penerbit ?? '') }}"
                                placeholder="Nama penerbit" required>
                            @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection