@extends('layouts.app')
@section('title', isset($anggota) ? 'Edit Anggota' : 'Tambah Anggota')

@section('content')
<div class="page-title">
    <i class="fas fa-user" style="color:#1a56db"></i>
    {{ isset($anggota) ? 'Edit Anggota' : 'Tambah Anggota Baru' }}
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                Form {{ isset($anggota) ? 'Edit' : 'Tambah' }} Anggota
            </div>
            <div style="padding:20px">
                <form method="POST" action="{{ isset($anggota) ? route('admin.anggota.update', $anggota->id) : route('admin.anggota.store') }}">
                    @csrf
                    @if(isset($anggota)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NIS *</label>
                            <input type="text" class="form-control @error('nis') is-invalid @enderror"
                                name="nis" value="{{ old('nis', $anggota->nis ?? '') }}" required>
                            @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Anggota *</label>
                            <input type="text" class="form-control @error('nama_anggota') is-invalid @enderror"
                                name="nama_anggota" value="{{ old('nama_anggota', $anggota->nama_anggota ?? '') }}" required>
                            @error('nama_anggota')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kelas *</label>
                            <input type="text" class="form-control @error('kelas') is-invalid @enderror"
                                name="kelas" value="{{ old('kelas', $anggota->kelas ?? '') }}" required>
                            @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jurusan *</label>
                            <input type="text" class="form-control @error('jurusan') is-invalid @enderror"
                                name="jurusan" value="{{ old('jurusan', $anggota->jurusan ?? '') }}" required>
                            @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Username *</label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror"
                                name="username" value="{{ old('username', $anggota->username ?? '') }}" required>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password {{ isset($anggota) ? '(kosongkan jika tidak diubah)' : '*' }}</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                name="password" {{ isset($anggota) ? '' : 'required' }}>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" name="password_confirmation">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection