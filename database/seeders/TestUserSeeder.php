<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Driver;
use App\Models\Customer;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    public function run()
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@antarin.id'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'status'   => 'approved',
            ]
        );

        // Driver user (already exists via registration, but ensure approved)
        $driverUser = User::updateOrCreate(
            ['email' => 'budi@driver.com'],
            [
                'name'     => 'Budi Driver',
                'password' => Hash::make('password'),
                'role'     => 'driver',
                'status'   => 'approved',
            ]
        );
        // Driver profile (if not exists)
        if (!$driverUser->driver) {
            Driver::create([
                'user_id'          => $driverUser->id,
                'phone'            => '08123456789',
                'vehicle_type'     => 'Motor',
                'vehicle_plate'    => 'D 1234 XYZ',
                'operational_area' => 'Sukasari',
                'photo'            => null,
                'modal_saldo'      => 0,
                'is_online'        => false,
                'is_verified'      => true,
                'latitude'         => 0,
                'longitude'        => 0,
                'last_reset_date'  => now()->toDateString(),
            ]);
        }

        // Customer user
        $customerUser = User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name'     => 'Cathy Customer',
                'password' => Hash::make('password'),
                'role'     => 'customer',
                'status'   => 'approved',
            ]
        );
        // Customer profile
        Customer::updateOrCreate(
            ['email' => $customerUser->email],
            [
                'name'          => $customerUser->name,
                'phone'         => '0811223344',
                'address'       => 'Jl. Sukajadi No. 10',
                'latitude'      => -6.891,
                'longitude'     => 107.610,
                'cancel_count'  => 0,
                'order_count'   => 0,
                'is_flagged'    => false,
            ]
        );

        // Restaurant user
        $restUser = User::updateOrCreate(
            ['email' => 'resto@example.com'],
            [
                'name'     => 'Resto Owner',
                'password' => Hash::make('password'),
                'role'     => 'restaurant',
                'status'   => 'approved',
            ]
        );
        // Restaurant profile (simple)
        Restaurant::updateOrCreate(
            ['name' => 'Warung Makan Sehat'],
            [
                'address'   => 'Jl. Cidadap No.5',
                'phone'     => '0812334455',
                'latitude'  => -6.892,
                'longitude' => 107.605,
                'category'  => 'Makanan',
                'image'     => null,
                'is_active' => true,
            ]
        );
    }
}
