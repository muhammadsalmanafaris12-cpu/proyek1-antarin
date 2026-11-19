<?php
/**
 * Role selection view for registration.
 *
 * This page is displayed at route('register.select').
 * It presents three role options: Driver, Customer, Restaurant.
 * The Driver option links to the existing driver registration form
 * (resources/views/auth/register.blade.php). The other roles are placeholders
 * for future implementation.
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Peran – AntarIn</title>
    <meta name="description" content="Pilih peran Anda untuk mendaftar di AntarIn: Driver, Customer, atau Restaurant.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#f97316; --secondary:#15803d; --accent:#2563eb; --bg-light:#fff7ed; }
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(150deg,var(--bg-light) 0%,#ffffff 55%,#f0fdf4 100%);position:relative;overflow:hidden;}
        .blob{position:absolute;border-radius:50%;filter:blur(80px);opacity:0.45;pointer-events:none;}
        .blob-1{width:200px;height:200px;background:radial-gradient(circle,rgba(249,115,22,0.15),transparent 70%);top:-70px;right:-70px;}
        .blob-2{width:160px;height:160px;background:radial-gradient(circle,rgba(34,197,94,0.12),transparent 70%);bottom:-50px;left:-50px;}
        .container{max-width:540px;width:100%;padding:2rem;background:rgba(255,255,255,0.88);border-radius:20px;box-shadow:0 12px 30px rgba(0,0,0,0.1);backdrop-filter:blur(6px);text-align:center;animation:fadeIn 0.7s ease-out forwards;}
        h2{font-size:2.2rem;font-weight:800;color:#111827;margin-bottom:0.8rem;animation:fadeInUp 0.5s .2s both;opacity:0;}
        p{color:#6b7280;margin-bottom:1.6rem;animation:fadeInUp 0.5s .35s both;opacity:0;}
        .roles{display:flex;flex-direction:column;gap:1rem;animation:fadeInUp 0.5s .5s both;opacity:0;}
        .role-card{display:flex;align-items:center;justify-content:space-between;padding:1rem 1.5rem;background:#fff;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.07);text-decoration:none;color:#111827;transition:transform .2s,box-shadow .2s;}
        .role-card:hover{transform:translateY(-3px);box-shadow:0 8px 20px rgba(0,0,0,0.12);}
        .role-card span{font-weight:600;font-size:1.1rem;}
        .role-card .icon{font-size:1.4rem;}
        .driver{border-left:4px solid var(--primary);}
        .customer{border-left:4px solid var(--secondary);}
        .restaurant{border-left:4px solid var(--accent);}
        @keyframes fadeIn{from{opacity:0;transform:scale(0.96);}to{opacity:1;transform:scale(1);}}
        @keyframes fadeInUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
        @media(max-width:480px){h2{font-size:1.9rem;}}
    </style>
</head>
<body>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="container">
        <h2>Pilih Peran Anda</h2>
        <p>Daftar sebagai Driver, Customer, atau Restoran untuk memulai.</p>
        <div class="roles">
            <a href="{{ route('register.driver') }}" class="role-card driver">
                <span>🚚 Driver</span>
                <span class="icon">▶︎</span>
            </a>
            <a href="{{ route('register.customer') }}" class="role-card customer">
                <span>🛍️ Customer</span>
                <span class="icon">▶︎</span>
            </a>
            <a href="#" class="role-card restaurant" onclick="alert('Fitur pendaftaran Restoran belum tersedia'); return false;">
                <span>🏪 Restoran</span>
                <span class="icon">▶︎</span>
            </a>
        </div>
    </div>
</body>
</html>
