<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the restaurant's menu items.
     */
    public function index()
    {
        $user = Auth::user();
        $restaurant = Restaurant::where('name', 'like', "%{$user->name}%")->first();
        $menus = $restaurant ? $restaurant->menus()->orderBy('created_at', 'desc')->paginate(10) : [];
        return view('restaurant.menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new menu item.
     */
    public function create()
    {
        return view('restaurant.menu.create');
    }

    /**
     * Store a newly created menu item.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'photo' => 'nullable|image|max:2048',
            'status' => 'required|in:available,out_of_stock',
        ]);

        $user = Auth::user();
        $restaurant = Restaurant::where('name', 'like', "%{$user->name}%")->firstOrFail();

        $data = $request->only(['name', 'description', 'price', 'status']);
        $data['restaurant_id'] = $restaurant->id;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('menu', 'public');
            $data['photo_path'] = $path;
        }

        Menu::create($data);
        return redirect()->route('restaurant.menu.index')->with('status', 'Menu item created.');
    }

    /**
     * Show the form for editing the specified menu item.
     */
    public function edit(Menu $menu)
    {
        return view('restaurant.menu.edit', compact('menu'));
    }

    /**
     * Update the specified menu item.
     */
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'photo' => 'nullable|image|max:2048',
            'status' => 'required|in:available,out_of_stock',
        ]);

        $data = $request->only(['name', 'description', 'price', 'status']);
        if ($request->hasFile('photo')) {
            // delete old photo if exists
            if ($menu->photo_path && Storage::disk('public')->exists($menu->photo_path)) {
                Storage::disk('public')->delete($menu->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('menu', 'public');
        }
        $menu->update($data);
        return redirect()->route('restaurant.menu.index')->with('status', 'Menu item updated.');
    }

    /**
     * Remove the specified menu item.
     */
    public function destroy(Menu $menu)
    {
        if ($menu->photo_path && Storage::disk('public')->exists($menu->photo_path)) {
            Storage::disk('public')->delete($menu->photo_path);
        }
        $menu->delete();
        return redirect()->route('restaurant.menu.index')->with('status', 'Menu item deleted.');
    }

    /**
     * Toggle the availability status of a menu item.
     */
    public function toggleStatus(Menu $menu)
    {
        $menu->status = $menu->status === 'available' ? 'out_of_stock' : 'available';
        $menu->save();
        return redirect()->back()->with('status', 'Menu status toggled.');
    }
}
