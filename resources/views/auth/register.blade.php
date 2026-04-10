<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan Digital</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px; }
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
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; }
        input, select {
            width: 100%; padding: 9px 12px; border: 1px solid #d1d5db;
            border-radius: 6px; font-size: 14px; color: #1e293b; outline: none;
            transition: border-color 0.15s; background: #fff;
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
        .error-msg { color: #dc2626; font-size: 12px; margin-top: 4px; }
        .siswa-fields { display: none; }
        .siswa-fields.show { display: block; }
    </style>
</head>
<body>
    <div class="logo-wrap">
        <div class="logo-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <div class="logo-title">Daftar Akun</div>
        <div class="logo-sub">Buat akun baru untuk mengakses perpustakaan</div>
    </div>

    <div class="card">
        <div class="card-title">Registrasi</div>
        <div class="card-sub">Isi data diri Anda</div>

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                @error('nama') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="Pilih username" required>
                @error('username') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Buat password" required>
                @error('password') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Daftar Sebagai</label>
                <select name="role" id="roleSelect" required>
                    <option value="siswa" {{ old('role','siswa') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            <div class="siswa-fields {{ old('role','siswa') === 'siswa' ? 'show' : '' }}" id="siswaFields">
                <div class="form-group">
                    <label>NIS</label>
                    <input type="text" name="nis" value="{{ old('nis') }}" placeholder="Nomor Induk Siswa">
                    @error('nis') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" placeholder="Contoh: 12 RPL 1">
                    @error('kelas') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
            </div>
            <button type="submit" class="btn-primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Daftar
            </button>
        </form>

        <div class="link-row">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </div>

    <script>
        document.getElementById('roleSelect').addEventListener('change', function() {
            const fields = document.getElementById('siswaFields');
            fields.classList.toggle('show', this.value === 'siswa');
        });
    </script>
</body>
</html>
