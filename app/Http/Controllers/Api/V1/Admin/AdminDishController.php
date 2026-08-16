<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Models\Dish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use App\Http\Requests\Admin\StoreAdminDishRequest;
use App\Http\Requests\Admin\UpdateAdminDishRequest;

class AdminDishController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Dish::with('restaurant', 'menuCategory', 'customizationGroups.options');

        if ($request->filled('restaurant_id')) {
            $query->where('restaurant_id', $request->query('restaurant_id'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where('name', 'like', "%{$search}%");
        }

        $page    = max(1, (int) $request->query('page', 1));
        $perPage = min(100, max(1, (int) $request->query('per_page', 10)));
        $dishes  = $query->latest()->paginate($perPage, ['*'], 'page', $page);

        return ApiResponse::paginated(
            data: $dishes->items(),
            page: $dishes->currentPage(),
            limit: $dishes->perPage(),
            total: $dishes->total(),
            message: 'Dishes list retrieved successfully',
        );
    }

    public function store(StoreAdminDishRequest $request): JsonResponse
    {
        $dish = Dish::create($request->validated());
        return ApiResponse::success($dish->load('restaurant'), 'Dish created successfully', 201);
    }

    public function update(UpdateAdminDishRequest $request, Dish $dish): JsonResponse
    {
        $dish->update($request->validated());
        return ApiResponse::success($dish, 'Dish updated successfully');
    }

    public function destroy(Dish $dish): JsonResponse
    {
        $dish->delete();
        return ApiResponse::success(null, 'Dish deleted successfully');
    }
}
