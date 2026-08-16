<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'View Dashboard',            'slug' => 'dashboard.view',        'module' => 'dashboard'],
            ['name' => 'View Restaurants',          'slug' => 'restaurants.view',      'module' => 'restaurants'],
            ['name' => 'Manage Restaurants',        'slug' => 'restaurants.manage',    'module' => 'restaurants'],
            ['name' => 'View Dishes',               'slug' => 'dishes.view',           'module' => 'dishes'],
            ['name' => 'Manage Dishes',             'slug' => 'dishes.manage',         'module' => 'dishes'],
            ['name' => 'View Orders',               'slug' => 'orders.view',           'module' => 'orders'],
            ['name' => 'Update Order Status',       'slug' => 'orders.update_status',  'module' => 'orders'],
            ['name' => 'View Users',                'slug' => 'users.view',            'module' => 'users'],
            ['name' => 'Manage Users & Roles',      'slug' => 'users.manage',          'module' => 'users'],
            ['name' => 'Manage Roles & Permissions','slug' => 'roles.manage',          'module' => 'roles'],
            ['name' => 'Manage Promotions',         'slug' => 'promotions.manage',     'module' => 'promotions'],
        ];

        $permissionModels = [];
        foreach ($permissions as $perm) {
            $permissionModels[$perm['slug']] = Permission::updateOrCreate(
                ['slug' => $perm['slug']],
                $perm
            );
        }

        $roles = [
            [
                'name' => 'Super Administrator',
                'slug' => 'super-admin',
                'description' => 'Full unrestricted control across system settings, roles, analytics, and content.',
                'permissions' => array_keys($permissionModels),
            ],
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Admin account with user management, system operations, and store privileges.',
                'permissions' => array_keys($permissionModels),
            ],
            [
                'name' => 'Store Manager',
                'slug' => 'store-manager',
                'description' => 'Manages restaurant listings, menu dishes, prices, and daily operations.',
                'permissions' => [
                    'dashboard.view', 'restaurants.view', 'restaurants.manage',
                    'dishes.view', 'dishes.manage', 'orders.view', 'orders.update_status'
                ],
            ],
            [
                'name' => 'Order Dispatcher',
                'slug' => 'order-dispatcher',
                'description' => 'Monitors active orders, kitchen status, and dispatches delivery drivers.',
                'permissions' => ['dashboard.view', 'orders.view', 'orders.update_status'],
            ],
            [
                'name' => 'Customer',
                'slug' => 'customer',
                'description' => 'Standard user account for placing orders and writing reviews.',
                'permissions' => [],
            ],
        ];

        foreach ($roles as $roleData) {
            $rolePerms = $roleData['permissions'];
            unset($roleData['permissions']);

            $role = Role::updateOrCreate(['slug' => $roleData['slug']], $roleData);

            $permIds = array_map(fn ($slug) => $permissionModels[$slug]->id, $rolePerms);
            $role->permissions()->sync($permIds);
        }
    }
}
