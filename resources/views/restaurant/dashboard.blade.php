@extends('layouts.app')
@section('title', 'Panel Restoran')

@section('content')
{{-- Header --}}
<header class="sticky-header" style="padding:16px;">
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <div style="display:flex;align-items:center;gap:10px;">
            @include('partials.logo', ['size' => 34, 'id_suffix' => 'resto-dash'])
            <div>
                <p style="font-size:11px;color:#6b7280;font-weight:500;">Panel Restoran</p>
                <h1 style="font-size:16px;font-weight:800;color:#111827;">{{ $restaurant->name ?? $user->name }}</h1>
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
    <div style="background:linear-gradient(135deg,#059669 0%,#047857 100%);border-radius:20px;padding:20px;margin-bottom:20px;color:#fff;position:relative;overflow:hidden;">
        <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;background:rgba(255,255,255,0.1);border-radius:50%;"></div>
        <p style="font-size:12px;font-weight:600;opacity:0.85;margin-bottom:4px;">🏪 AntarIn Restaurant</p>
        <h2 style="font-size:20px;font-weight:900;line-height:1.3;margin-bottom:4px;">{{ $restaurant->name ?? $user->name }}</h2>
        <p style="font-size:12px;opacity:0.8;">{{ $restaurant->category ?? 'Restoran' }} · {{ $restaurant->address ?? 'Area ULBI' }}</p>
        <div style="display:inline-block;margin-top:10px;background:rgba(255,255,255,0.2);border-radius:20px;padding:4px 12px;font-size:11px;font-weight:700;">
        <div style="display:inline-block;margin-top:10px;background:rgba(255,255,255,0.2);border-radius:20px;padding:4px 12px;font-size:11px;font-weight:700;">
            @if($restaurant && $restaurant->is_open)
                ✅ Buka
            @else
                🔴 Tutup
            @endif
        </div>
        <form method="POST" action="{{ route('restaurant.toggleOpen') }}" style="display:inline; margin-left:10px;">
            @csrf
            @method('PATCH')
            <button type="submit" style="padding:4px 8px;font-size:11px;background:#059669;color:#fff;border:none;border-radius:6px;cursor:pointer;">Toggle</button>
        </form>
        <a href="{{ route('restaurant.menu.index') }}" style="margin-left:10px;padding:4px 8px;font-size:11px;background:#059669;color:#fff;border-radius:6px;">Kelola Menu</a>
        </div>
    </div>

    {{-- Stats Grid --}}
    <p class="section-label" style="margin-bottom:12px;">Ringkasan Hari Ini</p>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:20px;">
        <div class="card" style="padding:14px;text-align:center;">
            <div style="width:32px;height:32px;background:#fff7ed;border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;">
                <i class="fas fa-receipt" style="color:#f97316;font-size:14px;"></i>
            </div>
            <p style="font-size:22px;font-weight:800;color:#f97316;">{{ $stats['total_orders'] }}</p>
            <p style="font-size:10px;color:#6b7280;font-weight:600;">Total Order</p>
        </div>
        <div class="card" style="padding:14px;text-align:center;">
            <div style="width:32px;height:32px;background:#fef9c3;border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;">
                <i class="fas fa-clock" style="color:#eab308;font-size:14px;"></i>
            </div>
            <p style="font-size:22px;font-weight:800;color:#eab308;">{{ $stats['active_orders'] }}</p>
            <p style="font-size:10px;color:#6b7280;font-weight:600;">Aktif</p>
        </div>
        <div class="card" style="padding:14px;text-align:center;">
            <div style="width:32px;height:32px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;">
                <i class="fas fa-check-circle" style="color:#22c55e;font-size:14px;"></i>
            </div>
            <p style="font-size:22px;font-weight:800;color:#22c55e;">{{ $stats['delivered_orders'] }}</p>
            <p style="font-size:10px;color:#6b7280;font-weight:600;">Selesai</p>
        </div>
    </div>

    {{-- Recent Orders --}}
    <p class="section-label" style="margin-bottom:12px;">📋 Order Terbaru</p>
    <div style="display:flex;flex-direction:column;gap:8px;">
        @forelse($recentOrders as $order)
        <div class="card" style="padding:12px;display:flex;align-items:center;justify-content:space-between;gap:10px;">
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:6px;margin-bottom:3px;">
                    <p style="font-size:12px;font-weight:700;color:#111827;">#{{ $order->order_code }}</p>
                    @if($order->is_suspicious)
                    <span style="width:6px;height:6px;border-radius:50%;background:#ef4444;flex-shrink:0;"></span>
                    @endif
                </div>
                <p style="font-size:11px;color:#6b7280;">
                    Customer: {{ $order->customer->name ?? '-' }}
                    @if($order->driver)
                        · Driver: {{ $order->driver->user->name ?? '-' }}
                    @endif
                </p>
            </div>
            <div style="text-align:right;flex-shrink:0;">
                <span class="badge @switch($order->status)
                    @case('available') badge-blue @break
                    @case('taken') badge-orange @break
                    @case('processing') badge-yellow @break
                    @case('delivered') badge-green @break
                    @case('cancelled') badge-red @break
                    @default badge-gray
                @endswitch" style="font-size:10px;">{{ ucfirst($order->status) }}</span>
                <p style="font-size:11px;font-weight:700;color:#111827;margin-top:3px;">Rp {{ number_format($order->total_amount,0,',','.') }}</p>
            </div>
        </div>
        @empty
        <div class="card" style="padding:24px;text-align:center;">
            <i class="fas fa-box-open" style="font-size:28px;color:#d1d5db;margin-bottom:8px;display:block;"></i>
            <p style="font-size:14px;color:#6b7280;font-weight:500;">Belum ada order masuk.</p>
        </div>
        @endforelse
    </div>

    {{-- Info Box --}}
    <div style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1px solid #bbf7d0;border-radius:16px;padding:16px;margin-top:20px;text-align:center;">
        <p style="font-size:13px;color:#15803d;font-weight:700;margin-bottom:4px;">🏪 Manajemen Menu Segera Hadir!</p>
        <p style="font-size:12px;color:#22c55e;">Fitur kelola menu & notifikasi order real-time sedang dikembangkan.</p>
    </div>
</div>
@endsection
