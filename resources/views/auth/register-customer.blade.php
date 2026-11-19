<?php
/**
 * Customer registration Blade view.
 * Designed with the same vibrant aesthetic as the driver registration.
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Customer – AntarIn</title>
    <meta name="description" content="Buat akun Customer AntarIn dengan cepat dan aman.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#f97316; --bg-light:#fff7ed; }
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:'Inter',sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; background:linear-gradient(150deg,var(--bg-light) 0%,#ffffff 55%,#f0fdf4 100%); }
        .card { background:#fff; border-radius:20px; padding:24px; box-shadow:0 12px 30px rgba(0,0,0,0.08); max-width:420px; width:100%; animation:fadeIn .6s ease-out forwards; opacity:0; }
        @keyframes fadeIn { to { opacity:1; transform:translateY(0); } }
        .card { transform:translateY(20px); }
        h2 { font-size:1.9rem; font-weight:800; color:#111827; margin-bottom:0.8rem; text-align:center; animation:fadeIn .6s .2s both; }
        .form-group { margin-bottom:1rem; }
        label { display:block; font-size:0.9rem; color:#374151; margin-bottom:4px; }
        input { width:100%; padding:0.8rem 1rem; border:1px solid #d1d5db; border-radius:8px; font-size:0.95rem; }
        .btn { display:block; width:100%; padding:0.9rem; background:var(--primary); color:#fff; border:none; border-radius:12px; font-size:1rem; font-weight:600; cursor:pointer; transition:transform .2s,box-shadow .2s; }
        .btn:hover { transform:translateY(-2px); box-shadow:0 6px 12px rgba(0,0,0,0.1); }
        .alert { padding:0.75rem 1rem; margin-bottom:1rem; border-radius:8px; font-size:0.9rem; }
        .alert-error { background:#fee2e2; color:#991b1b; }
        .alert-success { background:#dcfce7; color:#166534; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Daftar Customer</h2>
        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="margin-left:1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('register.customer.post') }}">
            @csrf
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="phone">Nomor HP (WhatsApp)</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required>
            </div>
            <div class="form-group">
                <label for="address">Alamat Utama</label>
                <textarea name="address" id="address" rows="3" required>{{ old('address') }}</textarea>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required>
            </div>
            <button type="submit" class="btn">Buat Akun</button>
        </form>
        <p style="text-align:center;margin-top:1rem;font-size:0.9rem;">
            Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--primary);font-weight:600;">Masuk →</a>
        </p>
    </div>
</body>
</html>
