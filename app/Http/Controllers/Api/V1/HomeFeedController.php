<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Resources\BannerResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\DishResource;
use App\Http\Resources\RestaurantResource;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Dish;
use App\Models\Restaurant;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class HomeFeedController extends Controller
{
    #[OA\Get(
        path: '/home/feed',
        summary: 'Get home feed (banners, categories, popular restaurants, recommended dishes, top rated)',
        tags: ['Home'],
        responses: [new OA\Response(response: 200, description: 'Home feed data')],
    )]
    public function index(): JsonResponse
    {
        $banners    = Banner::where('is_active', true)->orderBy('sort_order')->get();
        $categories = Category::all();

        $popularRestaurants = Restaurant::where('is_open', true)
            ->orderByDesc('rating_count')
            ->limit(10)
            ->get();

        $recommendedDishes = Dish::where('is_available', true)
            ->with('restaurant')
            ->orderByDesc('rating')
            ->limit(10)
            ->get();

        $topRated = Restaurant::where('rating', '>=', 4.0)
            ->orderByDesc('rating')
            ->limit(10)
            ->get();

        return ApiResponse::success(
            data: [
                'banners'              => BannerResource::collection($banners),
                'categories'           => CategoryResource::collection($categories),
                'popularRestaurants'   => RestaurantResource::collection($popularRestaurants),
                'recommendedDishes'    => DishResource::collection($recommendedDishes),
                'topRated'             => RestaurantResource::collection($topRated),
            ],
        );
    }
}
