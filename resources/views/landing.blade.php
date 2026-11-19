<?php
/**
 * Landing page view for AntarIn application.
 *
 * Features:
 * - Vibrant gradient background with subtle floating blobs.
 * - Hero section with large, modern typography (Google Font: Inter).
 * - Fade‑in micro‑animations for headline, description, and buttons.
 * - Call‑to‑action buttons for Login and Register (role‑selection).
 * - Responsive layout that looks great on mobile and desktop.
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AntarIn – Pengantaran Cepat & Aman</title>
    <meta name="description" content="Platform pengantaran multi‑role: driver, customer, restoran, admin. Masuk dengan satu formulir, pilih peran, dan nikmati layanan cepat & aman.">
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #f97316;   /* orange */
            --secondary: #15803d; /* green */
            --accent: #2563eb;    /* blue */
            --bg-light: #fff7ed;
            --bg-dark: #1f2937;
        }
        * { box-sizing: border-box; margin:0; padding:0; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(150deg, var(--bg-light) 0%, #ffffff 55%, #f0fdf4 100%);
            overflow-x: hidden;
            position: relative;
        }
        /* Decorative glowing blobs */
        .blob {
            position: absolute; border-radius: 50%; filter: blur(80px); opacity:0.45; pointer-events:none;
        }
        .blob-1 { width:220px; height:220px; background: radial-gradient(circle, rgba(249,115,22,0.15), transparent 70%); top:-80px; right:-80px; }
        .blob-2 { width:180px; height:180px; background: radial-gradient(circle, rgba(34,197,94,0.12), transparent 70%); bottom:-60px; left:-60px; }
        .blob-3 { width:140px; height:140px; background: radial-gradient(circle, rgba(59,130,246,0.1), transparent 70%); top:40%; left:-30px; }
        .container {
            text-align: center;
            max-width: 460px;
            padding: 2rem;
            background: rgba(255,255,255,0.85);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
            backdrop-filter: blur(6px);
            animation: fadeIn 0.8s ease-out forwards;
        }
        h1 {
            font-size: 2.8rem;
            font-weight: 800;
            color: #111827;
            margin-bottom: 0.6rem;
            animation: fadeInUp 0.6s .2s ease both;
            opacity:0;
        }
        p.tagline {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 1.6rem;
            animation: fadeInUp 0.6s .35s ease both; opacity:0;
        }
        .btn {
            display: inline-block;
            padding: 0.9rem 1.8rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 12px;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
            min-width: 140px;
        }
        .btn-primary { background: var(--primary); color:#fff; }
        .btn-secondary { background: var(--secondary); color:#fff; }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        .button-group { display:flex; gap:1rem; justify-content:center; animation: fadeInUp 0.6s .5s ease both; opacity:0; }
        @keyframes fadeIn {
            from { opacity:0; transform:scale(0.96); }
            to { opacity:1; transform:scale(1); }
        }
        @keyframes fadeInUp {
            from { opacity:0; transform:translateY(20px); }
            to { opacity:1; transform:translateY(0); }
        }
        @media (max-width: 480px) {
            h1 { font-size:2.2rem; }
            .container { padding:1.5rem; }
        }
    </style>
</head>
<body>
    <!-- Decorative blobs -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="container">
        <h1>Selamat Datang di <span style="color:var(--primary);">AntarIn</span></h1>
        <p class="tagline">🚀 Cepat · 🔒 Aman · ⭐ Terpercaya – Solusi pengantaran untuk driver, pelanggan, dan restoran.</p>
        <div class="button-group">
            <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
            <a href="{{ route('register.select') }}" class="btn btn-secondary">Daftar Sekarang</a>
        </div>
    </div>
</body>
</html>
