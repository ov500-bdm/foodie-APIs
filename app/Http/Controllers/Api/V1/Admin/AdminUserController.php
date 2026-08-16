<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Models\NotificationPreference;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Http\Requests\Admin\StoreAdminUserRequest;
use App\Http\Requests\Admin\UpdateAdminUserRolesRequest;

class AdminUserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::with('roles.permissions')->withCount('orders');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $page    = max(1, (int) $request->query('page', 1));
        $perPage = min(100, max(1, (int) $request->query('per_page', 10)));
        $users   = $query->latest()->paginate($perPage, ['*'], 'page', $page);

        return ApiResponse::paginated(
            data: $users->items(),
            page: $users->currentPage(),
            limit: $users->perPage(),
            total: $users->total(),
            message: 'Users directory retrieved successfully',
        );
    }

    public function store(StoreAdminUserRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if (!empty($validated['is_super_admin'])) {
            return ApiResponse::error(
                'Super Admin status cannot be created via API. It is defined strictly via database seeders.',
                403,
                'FORBIDDEN'
            );
        }

        $superAdminRole = Role::where('slug', 'super-admin')->first();
        $roleIds = $validated['role_ids'] ?? [];

        if ($superAdminRole && in_array($superAdminRole->id, $roleIds)) {
            return ApiResponse::error(
                'Super Admin role cannot be assigned via API.',
                403,
                'FORBIDDEN'
            );
        }

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'] ?? null,
            'country_code'      => $validated['country_code'] ?? '+91',
            'password'          => Hash::make($validated['password']),
            'is_super_admin'    => false,
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        if (!empty($roleIds)) {
            $user->roles()->sync($roleIds);
        }

        NotificationPreference::firstOrCreate(['user_id' => $user->id]);

        return ApiResponse::success($user->load('roles'), 'User created successfully', 201);
    }

    public function updateRoles(UpdateAdminUserRolesRequest $request, User $user): JsonResponse
    {
        if ($user->isSuperAdmin()) {
            return ApiResponse::error(
                'Super Admin user account is immutable and cannot be modified via API.',
                403,
                'SUPER_ADMIN_IMMUTABLE'
            );
        }

        $validated = $request->validated();

        if (isset($validated['is_super_admin'])) {
            return ApiResponse::error(
                'Super Admin status cannot be set via API. It is defined strictly via database seeders.',
                403,
                'FORBIDDEN'
            );
        }

        $roleIds = $validated['roles'] ?? $validated['role_ids'] ?? null;
        if ($roleIds !== null) {
            $superAdminRole = Role::where('slug', 'super-admin')->first();
            if ($superAdminRole && in_array($superAdminRole->id, $roleIds)) {
                return ApiResponse::error(
                    'Super Admin role cannot be assigned via API.',
                    403,
                    'FORBIDDEN'
                );
            }
        }

        if (isset($validated['is_active'])) {
            $user->is_active = $validated['is_active'];
        }

        $user->save();

        if ($roleIds !== null) {
            $user->roles()->sync($roleIds);
        }

        return ApiResponse::success($user->load('roles'), 'User updated successfully');
    }

    public function destroy(User $user): JsonResponse
    {
        if ($user->isSuperAdmin()) {
            return ApiResponse::error(
                'Super Admin account cannot be deleted.',
                403,
                'SUPER_ADMIN_IMMUTABLE'
            );
        }

        $user->delete();
        return ApiResponse::success(null, 'User deleted successfully');
    }
}
