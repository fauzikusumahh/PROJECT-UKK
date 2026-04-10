<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Perpustakaan Digital</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .logo-wrap { text-align: center; margin-bottom: 20px; }
        .logo-icon {
            width: 52px; height: 52px; background: #2563eb; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;
        }
        .logo-icon svg { width: 28px; height: 28px; color: #fff; }
        .logo-title { font-size: 20px; font-weight: 700; color: #1e293b; }
        .logo-sub { font-size: 13px; color: #64748b; margin-top: 4px; }
        .card {
            background: #fff; border-radius: 10px; padding: 28px 32px;
            width: 100%; max-width: 400px; box-shadow: 0 1px 8px rgba(0,0,0,0.08);
        }
        .card-title { font-size: 17px; font-weight: 600; color: #1e293b; text-align: center; }
        .card-sub { font-size: 13px; color: #64748b; text-align: center; margin-bottom: 22px; margin-top: 4px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; }
        input, select {
            width: 100%; padding: 9px 12px; border: 1px solid #d1d5db;
            border-radius: 6px; font-size: 14px; color: #1e293b; outline: none;
            transition: border-color 0.15s;
        }
        input:focus, select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .btn-primary {
            width: 100%; padding: 10px; background: #2563eb; color: #fff;
            border: none; border-radius: 6px; font-size: 14px; font-weight: 600;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 4px; transition: background 0.15s;
        }
        .btn-primary:hover { background: #1d4ed8; }
        .link-row { text-align: center; font-size: 13px; color: #64748b; margin-top: 14px; }
        .link-row a { color: #2563eb; text-decoration: none; font-weight: 500; }
        .link-row a:hover { text-decoration: underline; }
        .demo-box {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;
            padding: 10px 14px; margin-top: 16px; font-size: 12px; color: #64748b; line-height: 1.7;
        }
        .error-msg { color: #dc2626; font-size: 12px; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="logo-wrap">
        <div class="logo-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <div class="logo-title">Perpustakaan Digital</div>
        <div class="logo-sub">Sistem Peminjaman Buku Sekolah</div>
    </div>

    <div class="card">
        <div class="card-title">Masuk</div>
        <div class="card-sub">Masukkan akun Anda untuk melanjutkan</div>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required>
                @error('username') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
                @error('password') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn-primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                Masuk
            </button>
        </form>

        <div class="link-row">
            Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>

        <div class="demo-box">
            Demo Login:<br>
            Admin: admin / admin123<br>
            Siswa: siswa1 / siswa123
        </div>
    </div>
</body>
</html>
