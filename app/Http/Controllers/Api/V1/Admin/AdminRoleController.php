<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Http\Requests\Admin\StoreAdminRoleRequest;
use App\Http\Requests\Admin\UpdateAdminRoleRequest;

class AdminRoleController extends Controller
{
    public function permissions(): JsonResponse
    {
        $permissions = Permission::all()->groupBy('module');
        return ApiResponse::success($permissions, 'Permissions list retrieved');
    }

    public function index(): JsonResponse
    {
        $roles = Role::with('permissions')->withCount('users')->get();
        return ApiResponse::success($roles, 'Roles list retrieved');
    }

    public function store(StoreAdminRoleRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $role = Role::create([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        $permIds = $validated['permissions'] ?? $validated['permission_ids'] ?? [];
        if (! empty($permIds)) {
            $role->permissions()->sync($permIds);
        }

        return ApiResponse::success($role->load('permissions'), 'Role created successfully', 201);
    }

    public function update(UpdateAdminRoleRequest $request, Role $role): JsonResponse
    {
        if ($role->slug === 'super-admin') {
            return ApiResponse::error('Super Admin role is system defined and cannot be modified.', 403, 'SUPER_ADMIN_IMMUTABLE');
        }

        $validated = $request->validated();

        if (isset($validated['name'])) {
            $role->name = $validated['name'];
            $role->slug = Str::slug($validated['name']);
        }
        if (array_key_exists('description', $validated)) {
            $role->description = $validated['description'];
        }
        $role->save();

        $permIds = $validated['permissions'] ?? $validated['permission_ids'] ?? null;
        if ($permIds !== null) {
            $role->permissions()->sync($permIds);
        }

        return ApiResponse::success($role->load('permissions'), 'Role updated successfully');
    }

    public function destroy(Role $role): JsonResponse
    {
        if ($role->slug === 'super-admin') {
            return ApiResponse::error('Super Admin role cannot be deleted.', 403, 'SUPER_ADMIN_IMMUTABLE');
        }

        $role->delete();
        return ApiResponse::success(null, 'Role deleted successfully');
    }
}
