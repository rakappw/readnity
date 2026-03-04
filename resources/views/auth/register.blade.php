<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f4ff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .register-box {
            background: white;
            border-radius: 14px;
            border: 1px solid #dde3f0;
            box-shadow: 0 4px 20px rgba(26,86,219,0.08);
            padding: 32px;
            width: 100%;
            max-width: 480px;
        }

        .reg-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .reg-header h4 {
            font-size: 1.15rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .reg-header p {
            font-size: 0.83rem;
            color: #64748b;
            margin: 0;
        }

        .form-label {
            font-size: 0.83rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 4px;
        }

        .form-control {
            border-radius: 7px;
            border: 1.5px solid #dde3f0;
            font-size: 0.875rem;
            padding: 8px 11px;
        }

        .form-control:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26,86,219,0.1);
        }

        .btn-daftar {
            width: 100%;
            background: #1a56db;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 11px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 4px;
        }

        .btn-daftar:hover { background: #1e429f; }

        .back-link {
            text-align: center;
            margin-top: 14px;
            font-size: 0.83rem;
            color: #64748b;
        }

        .back-link a { color: #1a56db; font-weight: 600; text-decoration: none; }

        .alert {
            border-radius: 8px;
            border: none;
            font-size: 0.84rem;
            padding: 10px 13px;
        }
    </style>
</head>
<body>
<div class="register-box">
    <div class="reg-header">
        <div style="font-size:2rem;margin-bottom:8px">🎓</div>
        <h4>Daftar Anggota Baru</h4>
        <p>Isi data diri kamu di bawah ini</p>
    </div>

    @if($errors->any())
    <div class="alert alert-danger mb-3">
        <ul class="mb-0 ps-3" style="font-size:0.83rem">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="row g-2 mb-2">
            <div class="col-6">
                <label class="form-label">NIS *</label>
                <input type="text" class="form-control" name="nis" value="{{ old('nis') }}" placeholder="Nomor Induk" required>
            </div>
            <div class="col-6">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" class="form-control" name="nama_anggota" value="{{ old('nama_anggota') }}" placeholder="Nama kamu" required>
            </div>
            <div class="col-6">
                <label class="form-label">Kelas *</label>
                <input type="text" class="form-control" name="kelas" value="{{ old('kelas') }}" placeholder="Contoh: XI" required>
            </div>
            <div class="col-6">
                <label class="form-label">Jurusan *</label>
                <input type="text" class="form-control" name="jurusan" value="{{ old('jurusan') }}" placeholder="Contoh: RPL" required>
            </div>
            <div class="col-12">
                <label class="form-label">Username *</label>
                <input type="text" class="form-control" name="username" value="{{ old('username') }}" placeholder="Buat username" required>
            </div>
            <div class="col-6">
                <label class="form-label">Password *</label>
                <input type="password" class="form-control" name="password" placeholder="Min. 6 karakter" required>
            </div>
            <div class="col-6">
                <label class="form-label">Ulangi Password *</label>
                <input type="password" class="form-control" name="password_confirmation" placeholder="Ulangi password kamu" required>
            </div>
        </div>

        <button type="submit" class="btn-daftar">Daftar Sekarang</button>
    </form>

    <div class="back-link">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
</div>
</body>
</html>