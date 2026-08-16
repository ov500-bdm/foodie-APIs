<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Resources\RestaurantDetailResource;
use App\Http\Resources\RestaurantResource;
use App\Models\Restaurant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class RestaurantController extends Controller
{
    #[OA\Get(
        path: '/restaurants',
        summary: 'List restaurants with filtering and sorting',
        tags: ['Restaurants'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'limit', in: 'query', schema: new OA\Schema(type: 'integer', default: 20)),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string', enum: ['popular', 'rating', 'deliveryTime', 'name'])),
            new OA\Parameter(name: 'rating', in: 'query', schema: new OA\Schema(type: 'number', example: 4.0)),
            new OA\Parameter(name: 'vegOnly', in: 'query', schema: new OA\Schema(type: 'boolean')),
            new OA\Parameter(name: 'hasOffer', in: 'query', schema: new OA\Schema(type: 'boolean')),
            new OA\Parameter(name: 'category', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [new OA\Response(response: 200, description: 'Paginated restaurant list')],
    )]
    public function index(Request $request): JsonResponse
    {
        $query = Restaurant::query();

        if ($request->filled('rating')) {
            $query->where('rating', '>=', (float) $request->input('rating'));
        }

        if ($request->boolean('vegOnly')) {
            $query->whereHas('dishes', fn ($q) => $q->where('is_veg', true));
        }

        if ($request->boolean('hasOffer')) {
            $query->whereNotNull('offer');
        }

        if ($request->filled('category')) {
            $slug = $request->input('category');
            $query->whereHas('categories', fn ($q) => $q->where('slug', $slug));
        }

        $sort = $request->input('sort', 'popular');
        $query = match ($sort) {
            'rating'       => $query->orderByDesc('rating'),
            'deliveryTime' => $query->orderBy('delivery_time'),
            'name'         => $query->orderBy('name'),
            default        => $query->orderByDesc('rating_count'),
        };

        $limit = min(50, max(1, (int) $request->input('limit', 20)));
        
        $paginator = $query->paginate($limit);

        return ApiResponse::paginated(
            data: RestaurantResource::collection($paginator->items()),
            page: $paginator->currentPage(),
            limit: $paginator->perPage(),
            total: $paginator->total(),
        );
    }

    #[OA\Get(
        path: '/restaurants/{restaurantId}',
        summary: 'Get restaurant details',
        tags: ['Restaurants'],
        parameters: [new OA\Parameter(name: 'restaurantId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Restaurant details'),
            new OA\Response(response: 404, description: 'Restaurant not found'),
        ],
    )]
    public function show(Restaurant $restaurant): JsonResponse
    {
        $restaurant->load(['menuCategories']);

        return ApiResponse::success(
            data: new RestaurantDetailResource($restaurant),
        );
    }

    public function menu(Restaurant $restaurant): JsonResponse
    {
        $restaurant->load(['dishes.menuCategory', 'dishes.customizationGroups.options']);
        
        $dishes = $restaurant->dishes->map(fn ($dish) => [
            'id'            => $dish->id ?? 0,
            'name'          => $dish->name ?? '',
            'description'   => $dish->description ?? '',
            'price'         => $dish->price ?? 0,
            'originalPrice' => $dish->original_price ?? 0,
            'isVeg'         => (bool) $dish->is_veg,
            'rating'        => (float) ($dish->rating ?? 0),
            'ratingCount'   => $dish->rating_count ?? 0,
            'imageUrl'      => $dish->image_url ?? '',
            'category'      => $dish->menuCategory?->name ?? 'Popular',
            'isAvailable'   => (bool) $dish->is_available,
        ]);

        $groupedMenu = $dishes->groupBy('category')->map(function ($items, $category) {
            return [
                'category' => $category,
                'dishes'   => $items->values(),
            ];
        })->values();

        return ApiResponse::success(data: $groupedMenu);
    }

    public function reviews(Restaurant $restaurant): JsonResponse
    {
        $reviews = $restaurant->reviews()->with('user')->latest()->paginate(10);
        
        $formattedReviews = $reviews->map(fn ($review) => [
            'id'         => $review->id ?? 0,
            'userName'   => $review->user?->name ?? '',
            'rating'     => $review->rating ?? 0,
            'text'       => $review->text ?? '',
            'date'       => $review->created_at ? $review->created_at->diffForHumans() : '',
        ]);

        return ApiResponse::paginated(
            data: $formattedReviews,
            page: $reviews->currentPage(),
            limit: $reviews->perPage(),
            total: $reviews->total(),
        );
    }
}
