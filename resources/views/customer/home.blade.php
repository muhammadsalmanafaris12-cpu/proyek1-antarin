@extends('layouts.app')
@section('title', 'Beranda Customer')

@section('content')
{{-- Header --}}
<header class="sticky-header" style="padding:16px;">
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <div style="display:flex;align-items:center;gap:10px;">
            @include('partials.logo', ['size' => 34, 'id_suffix' => 'cust-home'])
            <div>
                <p style="font-size:11px;color:#6b7280;font-weight:500;">Selamat datang,</p>
                <h1 style="font-size:16px;font-weight:800;color:#111827;">{{ $user->name }}</h1>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" style="background:#fee2e2;color:#b91c1c;border:none;border-radius:10px;padding:8px 12px;font-size:12px;font-weight:700;cursor:pointer;">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>
</header>

<div class="page-content fade-in" style="padding-bottom:32px;">

    {{-- Hero Banner --}}
    <div style="background:linear-gradient(135deg,#f97316 0%,#ea580c 100%);border-radius:20px;padding:20px;margin-bottom:20px;color:#fff;position:relative;overflow:hidden;">
        <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;background:rgba(255,255,255,0.1);border-radius:50%;"></div>
        <div style="position:absolute;bottom:-30px;right:30px;width:60px;height:60px;background:rgba(255,255,255,0.08);border-radius:50%;"></div>
        <p style="font-size:12px;font-weight:600;opacity:0.85;margin-bottom:4px;">🚀 AntarIn Customer</p>
        <h2 style="font-size:20px;font-weight:900;line-height:1.3;margin-bottom:8px;">Pesan Makanan,<br>Kami Antarkan!</h2>
        <p style="font-size:12px;opacity:0.8;">Cepat · Aman · Terpercaya di area kampus ULBI</p>
    </div>

    {{-- Alert Info --}}
    @if(session('success'))
    <div class="alert alert-success fade-in" style="margin-bottom:16px;">
        <i class="fas fa-check-circle"></i>
        <div>{{ session('success') }}</div>
    </div>
    @endif

    {{-- Stats Bar --}}
    @if($customer)
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:20px;">
        <div class="card" style="padding:12px;text-align:center;">
            <p style="font-size:20px;font-weight:800;color:#f97316;">{{ $recentOrders->count() }}</p>
            <p style="font-size:10px;color:#6b7280;font-weight:600;">Order Saya</p>
        </div>
        <div class="card" style="padding:12px;text-align:center;">
            <p style="font-size:20px;font-weight:800;color:#22c55e;">{{ $recentOrders->where('status','delivered')->count() }}</p>
            <p style="font-size:10px;color:#6b7280;font-weight:600;">Selesai</p>
        </div>
        <div class="card" style="padding:12px;text-align:center;">
            <p style="font-size:20px;font-weight:800;color:#3b82f6;">{{ $customer->cancel_count ?? 0 }}</p>
            <p style="font-size:10px;color:#6b7280;font-weight:600;">Dibatalkan</p>
        </div>
    </div>
    @endif

    {{-- Restaurants --}}
    <p class="section-label" style="margin-bottom:12px;">🍽️ Restoran Tersedia</p>
    <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
        @forelse($restaurants as $resto)
        <div class="card" style="padding:14px;display:flex;align-items:center;gap:14px;">
            <div style="width:50px;height:50px;border-radius:14px;background:linear-gradient(135deg,#fff7ed,#fed7aa);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:22px;">
                @switch($resto->category)
                    @case('Ayam') 🍗 @break
                    @case('Burger') 🍔 @break
                    @case('Sate') 🍢 @break
                    @case('Nasi') 🍚 @break
                    @case('Minuman') ☕ @break
                    @case('Mie') 🍜 @break
                    @default 🍽️
                @endswitch
            </div>
            <div style="flex:1;min-width:0;">
                <p style="font-size:14px;font-weight:700;color:#111827;margin-bottom:2px;">{{ $resto->name }}</p>
                <p style="font-size:11px;color:#6b7280;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $resto->address }}</p>
                <span style="display:inline-block;margin-top:4px;background:#f0fdf4;color:#15803d;font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;border:1px solid #bbf7d0;">
                    <i class="fas fa-circle" style="font-size:7px;"></i> Buka
                </span>
            </div>
            <span style="font-size:10px;font-weight:700;color:#f97316;background:#fff7ed;padding:4px 8px;border-radius:8px;flex-shrink:0;">{{ $resto->category }}</span>
        </div>
        @empty
        <div class="card" style="padding:24px;text-align:center;">
            <p style="font-size:14px;color:#6b7280;">Belum ada restoran tersedia.</p>
        </div>
        @endforelse
    </div>

    {{-- Recent Orders --}}
    @if($recentOrders->isNotEmpty())
    <p class="section-label" style="margin-bottom:12px;">📋 Riwayat Pesanan</p>
    <div style="display:flex;flex-direction:column;gap:8px;">
        @foreach($recentOrders as $order)
        <div class="card" style="padding:12px;display:flex;align-items:center;justify-content:space-between;gap:8px;">
            <div style="flex:1;min-width:0;">
                <p style="font-size:12px;font-weight:700;color:#111827;">#{{ $order->order_code }}</p>
                <p style="font-size:11px;color:#6b7280;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $order->restaurant->name ?? '-' }}</p>
            </div>
            <div style="text-align:right;flex-shrink:0;">
                <span class="badge @switch($order->status)
                    @case('available') badge-blue @break
                    @case('taken') badge-orange @break
                    @case('processing') badge-yellow @break
                    @case('delivered') badge-green @break
                    @default badge-gray
                @endswitch" style="font-size:10px;">
                    {{ ucfirst($order->status) }}
                </span>
                <p style="font-size:11px;font-weight:700;color:#111827;margin-top:3px;">Rp {{ number_format($order->total_amount,0,',','.') }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Info Box --}}
    <div style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border:1px solid #bfdbfe;border-radius:16px;padding:16px;margin-top:20px;text-align:center;">
        <p style="font-size:13px;color:#1e40af;font-weight:700;margin-bottom:4px;">👋 Selamat Datang di AntarIn!</p>
        <p style="font-size:12px;color:#3b82f6;">Fitur pemesanan langsung sedang dalam pengembangan. Stay tuned!</p>
    </div>
</div>
@endsection
