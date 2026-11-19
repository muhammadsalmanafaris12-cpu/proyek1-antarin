@extends('layouts.app')
@section('title', 'Daftar Driver')

@section('content')
<div style="min-height:100vh;padding:0;background:linear-gradient(160deg,#fff7ed 0%,#ffffff 60%);">

    {{-- Top Header --}}
    <div style="background:linear-gradient(135deg,#f97316,#ea580c);padding:28px 24px 40px;position:relative;overflow:hidden;">
        <div style="position:absolute;top:-30px;right:-30px;width:120px;height:120px;background:rgba(255,255,255,0.1);border-radius:50%;"></div>
        <div style="position:absolute;bottom:-40px;left:50%;width:160px;height:160px;background:rgba(255,255,255,0.06);border-radius:50%;"></div>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;position:relative;">
            <a href="{{ route('login') }}" style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;color:#fff;text-decoration:none;backdrop-filter:blur(4px);">
                <i class="fas fa-arrow-left"></i>
            </a>
            @include('partials.logo', ['size' => 36, 'id_suffix' => 'reg'])
            <div>
                <h1 style="font-size:20px;font-weight:800;color:#fff;">Daftar Jadi Driver</h1>
                <p style="font-size:12px;color:rgba(255,255,255,0.8);margin-top:1px;">Bergabung & mulai kirim pesanan</p>
            </div>
        </div>

        {{-- Steps indicator --}}
        <div style="display:flex;align-items:center;gap:0;position:relative;">
            <div style="display:flex;align-items:center;gap:6px;">
                <div style="width:24px;height:24px;border-radius:50%;background:#fff;color:#f97316;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;">1</div>
                <span style="font-size:11px;color:rgba(255,255,255,0.9);font-weight:600;">Data Diri</span>
            </div>
            <div style="flex:1;height:1px;background:rgba(255,255,255,0.3);margin:0 8px;"></div>
            <div style="display:flex;align-items:center;gap:6px;">
                <div style="width:24px;height:24px;border-radius:50%;background:rgba(255,255,255,0.3);color:#fff;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;">2</div>
                <span style="font-size:11px;color:rgba(255,255,255,0.7);font-weight:600;">Kendaraan</span>
            </div>
            <div style="flex:1;height:1px;background:rgba(255,255,255,0.3);margin:0 8px;"></div>
            <div style="display:flex;align-items:center;gap:6px;">
                <div style="width:24px;height:24px;border-radius:50%;background:rgba(255,255,255,0.3);color:#fff;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;">3</div>
                <span style="font-size:11px;color:rgba(255,255,255,0.7);font-weight:600;">Verifikasi</span>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div style="padding:0 20px 32px;margin-top:-16px;">

        @if($errors->any())
        <div class="alert alert-error fade-in" style="margin-bottom:16px;">
            <i class="fas fa-circle-exclamation"></i>
            <div>{{ $errors->first() }}</div>
        </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:0;" id="register-form">
            @csrf

            {{-- Section 1: Data Diri --}}
            <div class="card" style="padding:20px;margin-bottom:14px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #f3f4f6;">
                    <div style="width:30px;height:30px;border-radius:8px;background:#fff7ed;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-user" style="color:#f97316;font-size:13px;"></i>
                    </div>
                    <p style="font-size:14px;font-weight:700;color:#111827;">Data Diri</p>
                </div>

                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-user icon"></i>
                            <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" placeholder="Nama sesuai KTP" value="{{ old('name') }}" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Email</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-envelope icon"></i>
                            <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="email@contoh.com" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Nomor HP (WhatsApp)</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-phone icon"></i>
                            <input type="text" name="phone" class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Alamat Lengkap</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-map-marker-alt icon" style="top:18px;"></i>
                            <textarea name="address" class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}" placeholder="Alamat lengkap sesuai KTP" style="padding-left:40px;min-height:72px;resize:none;" required>{{ old('address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section 2: Kendaraan --}}
            <div class="card" style="padding:20px;margin-bottom:14px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #f3f4f6;">
                    <div style="width:30px;height:30px;border-radius:8px;background:#fff7ed;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-motorcycle" style="color:#f97316;font-size:13px;"></i>
                    </div>
                    <p style="font-size:14px;font-weight:700;color:#111827;">Data Kendaraan</p>
                </div>

                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Jenis Kendaraan</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-motorcycle icon"></i>
                            <input type="text" class="form-control" style="padding-left:40px;background:#f9fafb;color:#6b7280;cursor:not-allowed;font-weight:700;" value="Motor" readonly>
                            <input type="hidden" name="vehicle_type" value="Motor">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Plat Nomor Kendaraan</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-id-card-clip icon"></i>
                            <input type="text" name="vehicle_plate" class="form-control {{ $errors->has('vehicle_plate') ? 'is-invalid' : '' }}" placeholder="Contoh: D 1234 ABC" value="{{ old('vehicle_plate') }}" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Wilayah Operasional</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-map-location-dot icon"></i>
                            <select name="operational_area" class="form-control {{ $errors->has('operational_area') ? 'is-invalid' : '' }}" style="padding-left:40px;height:48px;" required>
                                <option value="" disabled selected>-- Pilih Kecamatan --</option>
                                <option value="Sukasari" {{ old('operational_area')==='Sukasari' ? 'selected' : '' }}>Sukasari</option>
                                <option value="Sukajadi" {{ old('operational_area')==='Sukajadi' ? 'selected' : '' }}>Sukajadi</option>
                                <option value="Cidadap"  {{ old('operational_area')==='Cidadap'  ? 'selected' : '' }}>Cidadap</option>
                                <option value="Coblong"  {{ old('operational_area')==='Coblong'  ? 'selected' : '' }}>Coblong</option>
                            </select>
                        </div>
                        <p style="font-size:11px;color:#6b7280;margin-top:5px;padding-left:4px;">
                            <i class="fas fa-circle-info" style="color:#f97316;"></i>
                            Tersedia di area <strong>Kota Bandung</strong> sekitar kampus ULBI.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Section 3: Verifikasi --}}
            <div class="card" style="padding:20px;margin-bottom:14px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #f3f4f6;">
                    <div style="width:30px;height:30px;border-radius:8px;background:#fff7ed;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-shield-halved" style="color:#f97316;font-size:13px;"></i>
                    </div>
                    <p style="font-size:14px;font-weight:700;color:#111827;">Verifikasi Identitas</p>
                </div>

                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">
                            <i class="fas fa-id-card" style="color:#f97316;margin-right:4px;"></i>
                            Foto KTP
                        </label>
                        <input type="file" name="ktp_image" class="form-control {{ $errors->has('ktp_image') ? 'is-invalid' : '' }}" style="padding-top:10px;" accept="image/*" required>
                        <p style="font-size:11px;color:#9ca3af;margin-top:4px;">Format: JPG, PNG. Maks 2MB.</p>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">
                            <i class="fas fa-camera" style="color:#f97316;margin-right:4px;"></i>
                            Foto Selfie dengan KTP
                        </label>
                        <input type="file" name="selfie_image" class="form-control {{ $errors->has('selfie_image') ? 'is-invalid' : '' }}" style="padding-top:10px;" accept="image/*" required>
                        <p style="font-size:11px;color:#9ca3af;margin-top:4px;">Pastikan wajah & KTP terlihat jelas.</p>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Password</label>
                        <div class="input-icon-wrap" style="position:relative;">
                            <i class="fas fa-lock icon"></i>
                            <input type="password" name="password" id="reg-password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" placeholder="Minimal 6 karakter" style="padding-right:44px;" required>
                            <button type="button" id="toggle-reg-password"
                                onclick="togglePassword('reg-password','toggle-reg-password')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9ca3af;padding:4px;display:flex;align-items:center;justify-content:center;transition:color .2s;">
                                <i class="fas fa-eye" style="font-size:15px;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="input-icon-wrap" style="position:relative;">
                            <i class="fas fa-lock icon"></i>
                            <input type="password" name="password_confirmation" id="reg-password-confirm" class="form-control" placeholder="Ulangi password" style="padding-right:44px;" required>
                            <button type="button" id="toggle-reg-password-confirm"
                                onclick="togglePassword('reg-password-confirm','toggle-reg-password-confirm')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9ca3af;padding:4px;display:flex;align-items:center;justify-content:center;transition:color .2s;">
                                <i class="fas fa-eye" style="font-size:15px;"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Agreement --}}
            <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:12px;padding:12px;margin-bottom:16px;">
                <p style="font-size:12px;color:#9a3412;">
                    <i class="fas fa-info-circle" style="margin-right:4px;"></i>
                    Dengan mendaftar, Anda setuju dengan <strong>syarat & ketentuan</strong> AntarIn.
                    Modal awal Rp 0 — lakukan top up setelah akun disetujui admin.
                </p>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn btn-primary btn-full" id="btn-register" style="padding:15px;font-size:15px;border-radius:14px;">
                <span id="btn-register-text"><i class="fas fa-user-plus"></i> Buat Akun Driver</span>
            </button>
        </form>

        <p style="text-align:center;font-size:13px;color:#6b7280;margin-top:20px;">
            Sudah punya akun? <a href="{{ route('login') }}" style="color:#f97316;font-weight:700;text-decoration:none;">Masuk →</a>
        </p>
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

document.getElementById('register-form').addEventListener('submit', function() {
    const btn  = document.getElementById('btn-register');
    const text = document.getElementById('btn-register-text');
    text.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mendaftarkan...';
    btn.disabled   = true;
    btn.style.opacity = '0.8';
});
</script>
@endsection
