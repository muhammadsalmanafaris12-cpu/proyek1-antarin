@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div style="min-height:100vh;display:flex;flex-direction:column;justify-content:center;padding:28px 24px;position:relative;overflow:hidden;background:linear-gradient(160deg,#fff7ed 0%,#ffffff 50%,#f0fdf4 100%);">

    {{-- Decorative blobs --}}
    <div style="position:absolute;top:-60px;right:-60px;width:180px;height:180px;background:radial-gradient(circle,rgba(249,115,22,0.15),transparent 70%);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;bottom:-40px;left:-40px;width:140px;height:140px;background:radial-gradient(circle,rgba(34,197,94,0.12),transparent 70%);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;top:40%;left:-30px;width:80px;height:80px;background:radial-gradient(circle,rgba(59,130,246,0.1),transparent 70%);border-radius:50%;pointer-events:none;"></div>

    {{-- Logo + Tagline --}}
    <div style="text-align:center;margin-bottom:32px;position:relative;">
        <div style="display:inline-block;margin-bottom:14px;animation:fadeInUp .5s ease both;">
            @include('partials.logo', ['size' => 72, 'id_suffix' => 'login'])
        </div>
        <h1 style="font-size:30px;font-weight:900;color:#111827;letter-spacing:-0.5px;animation:fadeInUp .5s .1s ease both;opacity:0;animation-fill-mode:forwards;">AntarIn</h1>
        <p style="color:#6b7280;font-size:13px;margin-top:5px;font-weight:500;animation:fadeInUp .5s .2s ease both;opacity:0;animation-fill-mode:forwards;">
            🚀 Cepat &nbsp;·&nbsp; 🔒 Aman &nbsp;·&nbsp; ⭐ Terpercaya
        </p>

        {{-- Role Badges --}}
        <div style="display:flex;justify-content:center;gap:6px;margin-top:12px;flex-wrap:wrap;animation:fadeInUp .5s .3s ease both;opacity:0;animation-fill-mode:forwards;">
            <span style="background:#fff7ed;color:#ea580c;border:1px solid #fed7aa;font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;">🏍️ Driver</span>
            <span style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;">🛍️ Customer</span>
            <span style="background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;">🏪 Restoran</span>
            <span style="background:#faf5ff;color:#7c3aed;border:1px solid #ddd6fe;font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;">⚙️ Admin</span>
        </div>
    </div>

    {{-- Success Alert --}}
    @if(session('success'))
    <div class="alert alert-success fade-in" style="margin-bottom:20px;">
        <i class="fas fa-check-circle"></i>
        <div>{{ session('success') }}</div>
    </div>
    @endif

    {{-- Error Alert --}}
    @if($errors->any())
    <div class="alert alert-error fade-in" style="margin-bottom:20px;">
        <i class="fas fa-circle-exclamation"></i>
        <div>{{ $errors->first() }}</div>
    </div>
    @endif

    {{-- Login Card --}}
    <div class="card" style="padding:24px;animation:fadeInUp .5s .35s ease both;opacity:0;animation-fill-mode:forwards;">
        <p style="font-size:16px;font-weight:800;color:#111827;margin-bottom:20px;">Masuk ke Akun Anda</p>

        <form method="POST" action="{{ route('login.post') }}" style="display:flex;flex-direction:column;gap:14px;">
            @csrf

            {{-- Email --}}
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Email</label>
                <div class="input-icon-wrap">
                    <i class="fas fa-envelope icon"></i>
                    <input type="email" name="email" id="email"
                        class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}"
                        required autofocus>
                </div>
            </div>

            {{-- Password --}}
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Password</label>
                <div class="input-icon-wrap" style="position:relative;">
                    <i class="fas fa-lock icon"></i>
                    <input type="password" name="password" id="login-password"
                        class="form-control"
                        placeholder="Masukkan password Anda"
                        style="padding-right:44px;"
                        required>
                    <button type="button" id="toggle-login-password"
                        onclick="togglePassword('login-password','toggle-login-password')"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9ca3af;padding:4px;display:flex;align-items:center;justify-content:center;transition:color .2s;">
                        <i class="fas fa-eye" style="font-size:15px;"></i>
                    </button>
                </div>
            </div>

            {{-- Remember + Forgot --}}
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#374151;cursor:pointer;">
                    <input type="checkbox" name="remember" style="accent-color:#f97316;width:15px;height:15px;">
                    Ingat saya
                </label>
                <a href="{{ route('password.request') }}" style="font-size:13px;color:#f97316;font-weight:600;text-decoration:none;">Lupa password?</a>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn btn-primary btn-full" id="btn-login" style="padding:14px;font-size:15px;border-radius:14px;margin-top:4px;position:relative;overflow:hidden;">
                <span id="btn-login-text"><i class="fas fa-arrow-right-to-bracket"></i> Masuk</span>
            </button>
        </form>
    </div>

    {{-- Register Link --}}
    <p style="text-align:center;font-size:13px;color:#6b7280;margin-top:20px;animation:fadeInUp .5s .5s ease both;opacity:0;animation-fill-mode:forwards;">
        Mau bergabung sebagai driver?
        <a href="{{ route('register.select') }}" style="color:#f97316;font-weight:700;text-decoration:none;">Daftar di sini →</a>
    </p>

    {{-- Divider info --}}
    <div style="margin-top:16px;text-align:center;animation:fadeInUp .5s .55s ease both;opacity:0;animation-fill-mode:forwards;">
        <p style="font-size:11px;color:#9ca3af;">Login satu form untuk semua peran &mdash; sistem otomatis mengarahkan Anda</p>
    </div>
</div>

<script>
function togglePassword(inputId, btnId) {
    const input = document.getElementById(inputId);
    const btn   = document.getElementById(btnId);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
        btn.style.color = '#f97316';
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
        btn.style.color = '#9ca3af';
    }
}

// Loading state on submit
document.querySelector('form').addEventListener('submit', function() {
    const btn  = document.getElementById('btn-login');
    const text = document.getElementById('btn-login-text');
    text.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    btn.disabled   = true;
    btn.style.opacity = '0.8';
});
</script>
@endsection
