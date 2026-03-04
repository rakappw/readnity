@extends('layouts.app')
@section('title', isset($transaksi) ? 'Edit Transaksi' : 'Tambah Transaksi')

@section('content')
<div class="page-title">
    <i class="fas fa-exchange-alt" style="color:#1a56db"></i>
    {{ isset($transaksi) ? 'Edit Transaksi' : 'Tambah Transaksi Baru' }}
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                Form {{ isset($transaksi) ? 'Edit' : 'Tambah' }} Transaksi
            </div>
            <div style="padding:20px">
                <form method="POST" action="{{ isset($transaksi) ? route('admin.transaksi.update', $transaksi->id) : route('admin.transaksi.store') }}">
                    @csrf
                    @if(isset($transaksi)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Anggota / Siswa *</label>
                            <select class="form-select @error('id_anggota_fk') is-invalid @enderror"
                                name="id_anggota_fk" required>
                                <option value="">-- Pilih Anggota --</option>
                                @foreach($anggotas as $a)
                                <option value="{{ $a->id }}"
                                    {{ old('id_anggota_fk', $transaksi->id_anggota_fk ?? '') == $a->id ? 'selected' : '' }}>
                                    [{{ $a->nis }}] {{ $a->nama_anggota }} - {{ $a->kelas }} {{ $a->jurusan }}
                                </option>
                                @endforeach
                            </select>
                            @error('id_anggota_fk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Buku *</label>
                            <select class="form-select @error('id_buku') is-invalid @enderror"
                                name="id_buku" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach($bukus as $b)
                                <option value="{{ $b->id }}"
                                    {{ old('id_buku', $transaksi->id_buku ?? '') == $b->id ? 'selected' : '' }}>
                                    [{{ $b->kode_buku }}] {{ $b->judul_buku }}
                                </option>
                                @endforeach
                            </select>
                            @error('id_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Pinjam *</label>
                            <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                name="tanggal_pinjam"
                                value="{{ old('tanggal_pinjam', isset($transaksi) ? $transaksi->tanggal_pinjam->format('Y-m-d') : date('Y-m-d')) }}"
                                required>
                            @error('tanggal_pinjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Kembali *</label>
                            <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                name="tanggal_kembali"
                                value="{{ old('tanggal_kembali', isset($transaksi) ? $transaksi->tanggal_kembali->format('Y-m-d') : date('Y-m-d', strtotime('+7 days'))) }}"
                                required>
                            @error('tanggal_kembali')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Status *</label>
                            <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                <option value="dipinjam"     {{ old('status', $transaksi->status ?? 'dipinjam') == 'dipinjam'     ? 'selected' : '' }}>Dipinjam</option>
                                <option value="dikembalikan" {{ old('status', $transaksi->status ?? '') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                <option value="terlambat"    {{ old('status', $transaksi->status ?? '') == 'terlambat'    ? 'selected' : '' }}>Terlambat</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection