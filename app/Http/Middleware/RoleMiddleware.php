<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Role mismatch
        if ($user->role !== $role) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
        }

        // ── Driver-specific status check ──────────────────
        if ($role === 'driver' && !$user->isApproved()) {
            $driver      = $user->driver;
            $isSuspended = $driver && !is_null($driver->suspend_reason);

            if (!$isSuspended) {
                // Pending atau rejected tanpa suspend → paksa logout
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akses ditolak. Akun Anda belum disetujui atau tidak aktif.']);
            }
            // Driver tersuspend: boleh akses (dashboard menampilkan banner suspend)
        }

        // ── Customer & Restaurant: harus approved ─────────
        if (in_array($role, ['customer', 'restaurant']) && !$user->isApproved()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda belum disetujui. Silakan hubungi admin.']);
        }

        return $next($request);
    }
}
