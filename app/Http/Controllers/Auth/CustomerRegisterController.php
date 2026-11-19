<?php
/**
 * Customer registration controller.
 */
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CustomerRegisterController extends Controller
{
    /**
     * Show the registration form for customers.
     */
    public function showRegister()
    {
        return view('auth.register-customer');
    }

    /**
     * Handle customer registration.
     * Creates a user with role 'customer' and a matching customer record
     * inside a DB transaction. The account is set to approved (active) and
     * the user is logged in immediately.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|unique:users,email',
            'phone'   => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'password'=> 'required|min:6|confirmed',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'address'  => $request->address,
                'password' => Hash::make($request->password),
                'role'     => 'customer',
                'status'   => 'approved',
            ]);

            Customer::create([
                'user_id' => $user->id,
                'name'    => $request->name,
                'email'   => $request->email,
                'phone'   => $request->phone,
                'address' => $request->address,
                // latitude / longitude can be null for now
            ]);

            Auth::login($user);
        });

        return redirect()->route('customer.home');
    }
}
