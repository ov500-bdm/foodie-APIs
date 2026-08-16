<?php

namespace Database\Seeders;

use App\Models\NotificationPreference;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole   = Role::where('slug', 'super-admin')->first();
        $adminRole        = Role::where('slug', 'admin')->first();
        $storeManagerRole = Role::where('slug', 'store-manager')->first();
        $dispatcherRole   = Role::where('slug', 'order-dispatcher')->first();
        $customerRole     = Role::where('slug', 'customer')->first();

        // 1. Single Immutable Super Admin (Seeder-Only)
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@foodie.com'],
            [
                'name'              => 'Super Admin',
                'password'          => Hash::make('password'),
                'phone'             => '9999999999',
                'country_code'      => '+91',
                'is_super_admin'    => true,
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
        if ($superAdminRole) {
            $superAdmin->roles()->sync([$superAdminRole->id]);
        }
        NotificationPreference::firstOrCreate(['user_id' => $superAdmin->id]);

        // 2. Standard Admin Account (Has users.manage and admin privileges, is_super_admin = false)
        $adminUser = User::updateOrCreate(
            ['email' => 'administrator@foodie.com'],
            [
                'name'              => 'System Admin',
                'password'          => Hash::make('password'),
                'phone'             => '9800000000',
                'country_code'      => '+91',
                'is_super_admin'    => false,
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
        if ($adminRole) {
            $adminUser->roles()->sync([$adminRole->id]);
        }
        NotificationPreference::firstOrCreate(['user_id' => $adminUser->id]);

        // 3. Store Manager
        $storeManager = User::updateOrCreate(
            ['email' => 'manager@foodie.com'],
            [
                'name'              => 'Store Manager',
                'password'          => Hash::make('password'),
                'phone'             => '9888888888',
                'country_code'      => '+91',
                'is_super_admin'    => false,
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
        if ($storeManagerRole) {
            $storeManager->roles()->sync([$storeManagerRole->id]);
        }
        NotificationPreference::firstOrCreate(['user_id' => $storeManager->id]);

        // 4. Order Dispatcher
        $dispatcher = User::updateOrCreate(
            ['email' => 'dispatcher@foodie.com'],
            [
                'name'              => 'Order Dispatcher',
                'password'          => Hash::make('password'),
                'phone'             => '9777777777',
                'country_code'      => '+91',
                'is_super_admin'    => false,
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
        if ($dispatcherRole) {
            $dispatcher->roles()->sync([$dispatcherRole->id]);
        }
        NotificationPreference::firstOrCreate(['user_id' => $dispatcher->id]);

        // 5. Default Test Customer
        $customer = User::updateOrCreate(
            ['phone' => '9876543210', 'country_code' => '+91'],
            [
                'name'              => 'Sanjay Customer',
                'email'             => 'test@example.com',
                'password'          => Hash::make('password'),
                'is_super_admin'    => false,
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
        if ($customerRole) {
            $customer->roles()->sync([$customerRole->id]);
        }
        NotificationPreference::firstOrCreate(['user_id' => $customer->id]);
    }
}
