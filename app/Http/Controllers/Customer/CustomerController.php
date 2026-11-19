<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Beranda customer — tampilkan restoran aktif & riwayat order.
     */
    public function home()
    {
        $user = Auth::user();

        // Ambil data customer berdasarkan email (tabel customers terpisah dari users)
        $customer   = \App\Models\Customer::where('email', $user->email)->first();
        $restaurants = Restaurant::where('is_active', true)->get();

        // Riwayat order customer (jika ada relasi)
        $recentOrders = $customer
            ? Order::with(['restaurant', 'driver.user'])
                ->where('customer_id', $customer->id)
                ->orderByDesc('created_at')
                ->take(10)
                ->get()
            : collect();

        return view('customer.home', compact('user', 'customer', 'restaurants', 'recentOrders'));
    }
}
