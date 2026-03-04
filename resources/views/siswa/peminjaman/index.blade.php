@extends('layouts.app')
@section('title', 'Pinjam Buku')

@section('content')
<div class="page-title">
    <i class="fas fa-book-reader" style="color:#1a56db"></i> Pinjam Buku
</div>


<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-book me-2 text-primary"></i>Katalog Buku</span>
        <span style="font-size:0.78rem;color:#64748b">
            <span class="badge bg-success me-1">Tersedia</span>
            <span class="badge bg-danger">Dipinjam</span>
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Status</th>
                    <th>Tersedia Kembali</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bukus as $b)
                <tr>
                    <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:4px;font-size:0.78rem">{{ $b->kode_buku }}</code></td>
                    <td style="font-weight:500;font-size:0.875rem">{{ $b->judul_buku }}</td>
                    <td style="font-size:0.83rem;color:#64748b">{{ $b->pengarang }}</td>
                    <td style="font-size:0.83rem;color:#64748b">{{ $b->penerbit }}</td>
                    <td style="font-size:0.83rem">{{ $b->tahun }}</td>
                    <td>
                        @if($b->tersedia)
                            <span class="badge bg-success">✅ Tersedia</span>
                        @else
                            <span class="badge bg-danger">❌ Dipinjam</span>
                        @endif
                    </td>
                    <td style="font-size:0.83rem">
                        @if($b->tersedia)
                            <span style="color:#94a3b8">—</span>
                        @else
                            @php
                                $tgl      = \Carbon\Carbon::parse($b->tersedia_pada);
                                $terlambat = $tgl->isPast();
                            @endphp
                            <span class="{{ $terlambat ? 'text-danger' : 'text-warning' }}" style="font-weight:500">
                                {{ $tgl->format('d/m/Y') }}
                            </span>
                            @if($terlambat)
                                <br><small class="text-danger" style="font-size:0.72rem">
                                    (terlambat {{ abs($tgl->diffInDays(now())) }} hari)
                                </small>
                            @else
                                <br><small class="text-muted" style="font-size:0.72rem">
                                    ({{ $tgl->diffInDays(now()) }} hari lagi)
                                </small>
                            @endif
                        @endif
                    </td>
                    <td>
                        @if($b->tersedia)
                            <button class="btn btn-sm btn-primary"
                                onclick="pilihBuku({{ $b->id }}, '{{ addslashes($b->judul_buku) }}')">
                                <i class="fas fa-plus me-1"></i>Pinjam
                            </button>
                        @else
                            <button class="btn btn-sm btn-secondary" disabled>
                                Tidak Tersedia
                            </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="row g-4">
    
    <div class="col-lg-5">
        <div class="card" id="formPinjam">
            <div class="card-header">
                <i class="fas fa-plus-circle me-2 text-primary"></i>Form Peminjaman
            </div>
            <div style="padding:18px">

                
                <div id="infoBukuDipilih" style="display:none;background:#f0f4ff;border:1px solid #c7d7f9;border-radius:8px;padding:10px 14px;margin-bottom:14px;font-size:0.85rem">
                    <div style="color:#64748b;font-size:0.75rem">Buku dipilih:</div>
                    <div id="namaBukuDipilih" style="font-weight:600;color:#1a56db"></div>
                </div>

                <form method="POST" action="{{ route('siswa.peminjaman.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Buku *</label>
                        <select class="form-select @error('id_buku') is-invalid @enderror"
                            name="id_buku" id="selectBuku" required>
                            <option value="">-- Pilih buku --</option>
                            @foreach($bukus as $b)
                                @if($b->tersedia)
                                <option value="{{ $b->id }}" {{ old('id_buku') == $b->id ? 'selected' : '' }}>
                                    [{{ $b->kode_buku }}] {{ $b->judul_buku }}
                                </option>
                                @endif
                            @endforeach
                        </select>
                        @error('id_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam *</label>
                        <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                            name="tanggal_pinjam"
                            value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                        @error('tanggal_pinjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Tanggal Kembali *</label>
                        <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                            name="tanggal_kembali"
                            value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) }}" required>
                        @error('tanggal_kembali')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-book me-1"></i> Pinjam Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-history me-2 text-primary"></i>Riwayat Peminjaman Saya
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $p)
                        <tr>
                            <td>
                                <div style="font-weight:500;font-size:0.85rem">{{ $p->buku->judul_buku ?? '-' }}</div>
                                <div style="font-size:0.73rem;color:#94a3b8">{{ $p->buku->pengarang ?? '' }}</div>
                            </td>
                            <td style="font-size:0.83rem">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td style="font-size:0.83rem">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</td>
                            <td>
                                @if($p->status == 'dipinjam')
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @elseif($p->status == 'dikembalikan')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @else
                                    <span class="badge bg-danger">Terlambat</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4">
                            <div class="empty-box">
                                <i class="fas fa-book-open"></i>
                                <p>Belum pernah meminjam buku</p>
                            </div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($peminjamans->hasPages())
            <div style="padding:12px 16px;border-top:1px solid #f1f5f9">
                {{ $peminjamans->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function pilihBuku(id, nama) {
    document.getElementById('selectBuku').value = id;
    document.getElementById('namaBukuDipilih').textContent = nama;
    document.getElementById('infoBukuDipilih').style.display = 'block';

    document.getElementById('formPinjam').scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>
@endpush

@endsection