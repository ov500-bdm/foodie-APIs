<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Models\Dish;
use App\Models\Restaurant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SearchController extends Controller
{
    #[OA\Get(
        path: '/search',
        summary: 'Search dishes and restaurants',
        tags: ['Search'],
        parameters: [
            new OA\Parameter(name: 'q', in: 'query', required: true, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'limit', in: 'query', schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [new OA\Response(response: 200, description: 'Search results with dishes and restaurants')],
    )]
    public function search(Request $request): JsonResponse
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return ApiResponse::success(data: ['dishes' => [], 'restaurants' => []]);
        }

        $page  = max(1, (int) $request->input('page', 1));
        $limit = min(50, max(1, (int) $request->input('limit', 20)));

        $dishes = Dish::where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            })
            ->where('is_available', true)
            ->with('restaurant')
            ->limit($limit)
            ->get()
            ->map(fn ($dish) => [
                'id'             => $dish->id,
                'name'           => $dish->name,
                'restaurantName' => $dish->restaurant->name,
                'restaurantId'   => $dish->restaurant_id,
                'price'          => $dish->price,
                'isVeg'          => $dish->is_veg,
                'imageUrl'       => $dish->image_url,
            ]);

        $restaurants = Restaurant::where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('cuisine', 'LIKE', "%{$query}%");
            })
            ->where('is_open', true)
            ->limit($limit)
            ->get()
            ->map(fn ($restaurant) => [
                'id'           => $restaurant->id,
                'name'         => $restaurant->name,
                'cuisine'      => $restaurant->cuisine,
                'rating'       => $restaurant->rating,
                'deliveryTime' => $restaurant->delivery_time,
                'imageUrl'     => $restaurant->image_url,
            ]);

        return ApiResponse::success(
            data: ['dishes' => $dishes, 'restaurants' => $restaurants],
        );
    }

    #[OA\Get(
        path: '/search/trending',
        summary: 'Get trending search terms',
        tags: ['Search'],
        responses: [new OA\Response(response: 200, description: 'List of trending search terms')],
    )]
    public function trending(): JsonResponse
    {
        $trending = [
            'Chicken Biryani', 'Margherita Pizza', 'Masala Dosa',
            'Pasta', 'Momos', 'Burger', 'Rolls', 'Fries',
        ];

        return ApiResponse::success(data: $trending);
    }
}
