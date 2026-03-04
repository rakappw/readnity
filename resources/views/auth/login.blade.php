<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f4ff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-box {
            background: white;
            border-radius: 14px;
            border: 1px solid #dde3f0;
            box-shadow: 0 4px 20px rgba(26,86,219,0.08);
            padding: 36px 32px;
            width: 100%;
            max-width: 380px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .login-header h4 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .login-header p {
            font-size: 0.83rem;
            color: #64748b;
            margin: 0;
        }

        .role-tabs {
            display: flex;
            background: #f0f4ff;
            border-radius: 8px;
            padding: 3px;
            margin-bottom: 22px;
        }

        .role-tab {
            flex: 1;
            padding: 8px;
            border: none;
            background: transparent;
            border-radius: 6px;
            font-size: 0.84rem;
            font-weight: 500;
            cursor: pointer;
            color: #64748b;
            transition: all 0.15s;
            font-family: 'Segoe UI', sans-serif;
        }

        .role-tab.active {
            background: white;
            color: #1a56db;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
            font-weight: 600;
        }

        .form-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
        }

        .form-control {
            border-radius: 8px;
            border: 1.5px solid #dde3f0;
            font-size: 0.875rem;
            padding: 9px 12px;
            font-family: 'Segoe UI', sans-serif;
            width: 100%;
        }

        .form-control:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26,86,219,0.1);
            outline: none;
        }

        .btn-masuk {
            width: 100%;
            background: #1a56db;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 11px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
            font-family: 'Segoe UI', sans-serif;
        }

        .btn-masuk:hover {
            background: #1e429f;
        }

        .divider {
            text-align: center;
            color: #94a3b8;
            font-size: 0.8rem;
            margin: 16px 0;
            position: relative;
        }

        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: #e2e8f0;
        }

        .divider::before { left: 0; }
        .divider::after  { right: 0; }

        .btn-daftar {
            width: 100%;
            background: transparent;
            color: #1a56db;
            border: 1.5px solid #1a56db;
            border-radius: 8px;
            padding: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: block;
            font-family: 'Segoe UI', sans-serif;
        }

        .btn-daftar:hover {
            background: #f0f4ff;
            color: #1a56db;
        }

        .alert {
            border-radius: 8px;
            border: none;
            font-size: 0.84rem;
            padding: 10px 13px;
            margin-bottom: 16px;
        }

        .mb-3 { margin-bottom: 14px !important; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="login-header">
        <div class="login-icon">📚</div>
        <h4>Perpustakaan Digital</h4>
        <p>Masuk untuk melanjutkan</p>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username"
                value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password"
                placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn-masuk">
            Masuk &rarr;
        </button>
    </form>

    <div class="divider">atau</div>

    <a href="{{ route('register') }}" class="btn-daftar">
        Daftar jika belum punya akun
    </a>

    <p style="text-align:center;font-size:0.75rem;color:#94a3b8;margin-top:20px;margin-bottom:0">
        &copy; {{ date('Y') }} Perpustakaan Sekolah
    </p>
</div>

<script>
function setRole(role) {
    document.getElementById('roleInput').value = role;
    document.getElementById('tabAdmin').classList.toggle('active', role === 'admin');
    document.getElementById('tabSiswa').classList.toggle('active', role === 'siswa');
}
</script>
</body>
</html>