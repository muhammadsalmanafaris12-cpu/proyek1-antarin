<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Show the landing page or redirect an authenticated user.
     */
    public function index()
    {
        if (Auth::check()) {
            $user = Auth::user();
            return redirect()->route($user->dashboardRoute());
        }
        return view('landing');
    }

    /**
     * Show a simple role‑selection page for registration.
     * The driver registration form is already implemented; for the other roles we can
     * later add dedicated forms. For now the buttons just point to the driver form
     * with a query parameter indicating the intended role.
     */
    public function showRegisterSelect()
    {
        return view('auth.register-select');
    }
}
