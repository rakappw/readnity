<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f4ff;
            margin: 0;
        }

        /* NAVBAR ATAS */
        .topnav {
            background: #1a56db;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .topnav-brand {
            color: white;
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .topnav-brand span {
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .topnav-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topnav-user {
            color: rgba(255,255,255,0.9);
            font-size: 0.82rem;
            background: rgba(255,255,255,0.15);
            padding: 5px 12px;
            border-radius: 20px;
        }

        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 8px;
            padding: 5px 12px;
            font-size: 0.82rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }

        /* MENU BAWAH NAVBAR */
        .sidemenu {
            background: white;
            border-bottom: 2px solid #e2e8f0;
            padding: 0 16px;
            display: flex;
            gap: 4px;
            overflow-x: auto;
        }

        .sidemenu a {
            color: #64748b;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 12px 14px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 7px;
            border-bottom: 3px solid transparent;
            white-space: nowrap;
            transition: all 0.15s;
        }

        .sidemenu a:hover {
            color: #1a56db;
            background: #f0f4ff;
        }

        .sidemenu a.active {
            color: #1a56db;
            border-bottom-color: #1a56db;
            font-weight: 600;
        }

        /* KONTEN */
        .page-wrap {
            padding: 20px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .page-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* CARD */
        .card {
            border: 1px solid #dde3f0;
            border-radius: 10px;
            background: white;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #e8edf5;
            padding: 14px 16px;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
            font-size: 0.9rem;
            color: #1e293b;
        }

        /* STAT BOX */
        .stat-box {
            background: white;
            border: 1px solid #dde3f0;
            border-radius: 10px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .stat-icon.blue   { background: #dbeafe; color: #1a56db; }
        .stat-icon.green  { background: #d1fae5; color: #0e9f6e; }
        .stat-icon.purple { background: #ede9fe; color: #6366f1; }
        .stat-icon.orange { background: #fef3c7; color: #d97706; }

        .stat-num {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.78rem;
            color: #64748b;
            margin-top: 2px;
        }

        /* TABLE */
        .table {
            font-size: 0.875rem;
            margin: 0;
        }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 2px solid #e8edf5;
            padding: 10px 14px;
        }

        .table tbody td {
            padding: 10px 14px;
            border-color: #f1f5f9;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #fafbff;
        }

        /* BADGE */
        .badge {
            font-size: 0.72rem;
            padding: 4px 9px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* BUTTON */
        .btn {
            font-size: 0.84rem;
            font-weight: 500;
            border-radius: 7px;
            padding: 7px 14px;
        }

        .btn-sm {
            font-size: 0.78rem;
            padding: 4px 9px;
            border-radius: 6px;
        }

        .btn-primary {
            background: #1a56db;
            border-color: #1a56db;
        }

        .btn-primary:hover {
            background: #1e429f;
            border-color: #1e429f;
        }

        /* FORM */
        .form-control, .form-select {
            border-radius: 7px;
            border: 1.5px solid #dde3f0;
            font-size: 0.875rem;
            padding: 8px 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26,86,219,0.1);
        }

        .form-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
        }

        /* ALERT */
        .alert {
            border-radius: 8px;
            border: none;
            font-size: 0.875rem;
            padding: 11px 14px;
        }

        /* EMPTY STATE */
        .empty-box {
            text-align: center;
            padding: 40px 20px;
            color: #94a3b8;
        }

        .empty-box i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            display: block;
        }

        .empty-box p {
            font-size: 0.875rem;
            margin: 0;
        }

        @media (max-width: 576px) {
            .page-wrap { padding: 14px; }
            .topnav-user { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- NAVBAR ATAS --}}
<nav class="topnav">
    <a class="topnav-brand" href="/">
        <span>📚</span>
        Perpustakaan Digital
    </a>
    <div class="topnav-right">
        @auth
        <span class="topnav-user">
            <i class="fas fa-user me-1"></i>
            {{ auth()->user()->nama_anggota }}
        </span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline" id="logoutForm">
            @csrf
        </form>
        <a href="#" class="btn-logout" onclick="document.getElementById('logoutForm').submit()">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
        @endauth
    </div>
</nav>

{{-- MENU NAVIGASI --}}
<div class="sidemenu">
    @if(auth()->check() && auth()->user()->role == 'admin')
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Beranda
        </a>
        <a href="{{ route('admin.buku.index') }}" class="{{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
            <i class="fas fa-book"></i> Data Buku
        </a>
        <a href="{{ route('admin.transaksi.index') }}" class="{{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
            <i class="fas fa-list"></i> Transaksi
        </a>
        <a href="{{ route('admin.anggota.index') }}" class="{{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Anggota
        </a>
    @elseif(auth()->check() && auth()->user()->role == 'siswa')
        <a href="{{ route('siswa.dashboard') }}" class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Beranda
        </a>
        <a href="{{ route('siswa.peminjaman.index') }}" class="{{ request()->routeIs('siswa.peminjaman.*') ? 'active' : '' }}">
            <i class="fas fa-book-reader"></i> Pinjam Buku
        </a>
        <a href="{{ route('siswa.pengembalian.index') }}" class="{{ request()->routeIs('siswa.pengembalian.*') ? 'active' : '' }}">
            <i class="fas fa-undo"></i> Kembalikan
        </a>
    @endif
</div>

{{-- KONTEN --}}
<div class="page-wrap">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-3">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>