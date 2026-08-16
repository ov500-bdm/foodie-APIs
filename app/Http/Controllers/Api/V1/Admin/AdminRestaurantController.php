<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Models\Restaurant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use App\Http\Requests\Admin\StoreAdminRestaurantRequest;
use App\Http\Requests\Admin\UpdateAdminRestaurantRequest;

class AdminRestaurantController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Restaurant::with('categories')->withCount('dishes');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('cuisine', 'like', "%{$search}%");
            });
        }

        $page        = max(1, (int) $request->query('page', 1));
        $perPage     = min(100, max(1, (int) $request->query('per_page', 10)));
        $restaurants = $query->latest()->paginate($perPage, ['*'], 'page', $page);

        return ApiResponse::paginated(
            data: $restaurants->items(),
            page: $restaurants->currentPage(),
            limit: $restaurants->perPage(),
            total: $restaurants->total(),
            message: 'Restaurants retrieved successfully',
        );
    }

    public function store(StoreAdminRestaurantRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $restaurant = Restaurant::create($validated);

        if (! empty($validated['categories'])) {
            $restaurant->categories()->sync($validated['categories']);
        }

        return ApiResponse::success($restaurant->load('categories'), 'Restaurant created successfully', 201);
    }

    public function update(UpdateAdminRestaurantRequest $request, Restaurant $restaurant): JsonResponse
    {
        $validated = $request->validated();
        $restaurant->update($validated);

        if (isset($validated['categories'])) {
            $restaurant->categories()->sync($validated['categories']);
        }

        return ApiResponse::success($restaurant->load('categories'), 'Restaurant updated successfully');
    }

    public function destroy(Restaurant $restaurant): JsonResponse
    {
        if ($restaurant->orders()->exists()) {
            return ApiResponse::error(
                "Cannot delete '{$restaurant->name}' because it has historical or active customer orders attached. Please mark the restaurant status as Closed instead.",
                422,
                'HAS_ACTIVE_ORDERS'
            );
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($restaurant) {
            $restaurant->dishes()->delete();
            $restaurant->categories()->detach();
            $restaurant->delete();
        });

        return ApiResponse::success(null, 'Restaurant deleted successfully');
    }
}
