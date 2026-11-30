<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RestaurantController extends Controller
{
    /**
     * Panel dashboard restoran — tampilkan info & order masuk.
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Cari restoran berdasarkan nama/email user (konvensi: nama user = nama restoran)
        $restaurant = Restaurant::where('name', 'like', '%' . $user->name . '%')->first()
            ?? Restaurant::first(); // fallback untuk demo

        $stats = [
            'total_orders'    => $restaurant ? Order::where('restaurant_id', $restaurant->id)->count() : 0,
            'active_orders'   => $restaurant ? Order::where('restaurant_id', $restaurant->id)
                                                ->whereIn('status', ['taken', 'processing'])->count() : 0,
            'delivered_orders'=> $restaurant ? Order::where('restaurant_id', $restaurant->id)
                                                ->where('status', 'delivered')->count() : 0,
        ];

        $recentOrders = $restaurant
            ? Order::with(['customer', 'driver.user'])
                ->where('restaurant_id', $restaurant->id)
                ->orderByDesc('created_at')
                ->take(10)
                ->get()
            : collect();

        return view('restaurant.dashboard', compact('user', 'restaurant', 'stats', 'recentOrders'));
    }
    /**
     * Toggle the restaurant's open/close status.
     */
    public function toggleOpenClose(Request $request)
    {
        $user = Auth::user();
        $restaurant = Restaurant::where('name', 'like', '%' . $user->name . '%')
            ->first();
        if ($restaurant) {
            $restaurant->is_open = ! $restaurant->is_open;
            $restaurant->save();
            return redirect()->back()->with('status', 'Restaurant status updated.');
        }
        return redirect()->back()->with('error', 'Restaurant not found.');
    }
}

