<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumiere - Login</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { background-color: var(--primary); display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .login-card { background: white; padding: 3.5rem 2.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); width: 100%; max-width: 420px; text-align: center; }
        .login-card h1 { font-size: 1.8rem; margin-bottom: 2rem; color: var(--text-main); }
        .form-group { text-align: left; margin-bottom: 1.5rem; }
        .btn-block { width: 100%; padding: 14px; font-size: 1.1rem; justify-content: center; }
        .error-msg { background: #fee2e2; color: #ef4444; padding: 12px; border-radius: 10px; margin-bottom: 20px; font-size: 0.95rem; display:flex; align-items:center; gap:8px; font-weight: 500;}
        .role-hint { background: #f3f4f6; border-radius: 10px; padding: 15px; margin-top: 2rem; text-align: left; font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; }
    </style>
</head>
<body>
    <div class="login-card">
        <div style="font-size: 3.5rem; color: var(--primary); margin-bottom: 10px;"><i class='bx bx-book-bookmark'></i></div>
        <h1>Akses Lumiere</h1>

        @if($errors->any())
            <div class="error-msg">
                <i class='bx bx-error-circle'></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email Pengguna</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="Contoh: admin@gmail.com">
            </div>
            
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password Anda...">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Masuk Sekarang</button>
        </form>

        <div class="role-hint">
            <strong>Akun Simulasi:</strong><br>
            • Admin: <code>admin@gmail.com</code> (Sandi: <code>admin123</code>)<br>
            • Siswa: <code>siswa@gmail.com</code> (Sandi: <code>siswa123</code>)<br>
            <hr style="border:0; border-top:1px solid #e5e7eb; margin:10px 0;">
            <em style="color:#ef4444;">Penting: Konfigurasi Database terlebih dahulu! Klik <a href="/setup-users" target="_blank" style="color:var(--primary)">Aktivasi Akun</a> jika belum pernah dilakukan.</em>
        </div>
    </div>
</body>
</html>
