<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\StoreWishlistRequest;
use App\Models\Dish;
use App\Models\Restaurant;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class WishlistController extends Controller
{
    #[OA\Get(
        path: '/wishlist',
        summary: 'Get wishlist (restaurants and/or dishes)',
        security: [['sanctum' => []]],
        tags: ['Wishlist'],
        parameters: [new OA\Parameter(name: 'type', in: 'query', schema: new OA\Schema(type: 'string', enum: ['restaurants', 'dishes'], default: 'restaurants'))],
        responses: [new OA\Response(response: 200, description: 'Wishlist items')],
    )]
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $type = $request->input('type', 'restaurants');

        $restaurants = [];
        if ($type === 'restaurants' || $type === 'all') {
            $restaurantIds = $user->wishlists()->where('item_type', 'restaurant')->pluck('item_id');
            $restaurants   = Restaurant::whereIn('id', $restaurantIds)->get()->map(fn ($r) => [
                'id'           => $r->id,
                'name'         => $r->name,
                'rating'       => (float) $r->rating,
                'deliveryTime' => $r->delivery_time,
                'imageUrl'     => $r->image_url,
            ]);
        }

        $dishes = [];
        if ($type === 'dishes' || $type === 'all') {
            $dishIds = $user->wishlists()->where('item_type', 'dish')->pluck('item_id');
            $dishes  = Dish::whereIn('id', $dishIds)->with('restaurant')->get()->map(fn ($d) => [
                'id'             => $d->id,
                'name'           => $d->name,
                'restaurantName' => $d->restaurant?->name ?? '',
                'price'          => $d->price,
                'imageUrl'       => $d->image_url,
                'isVeg'          => $d->is_veg,
            ]);
        }

        return ApiResponse::success(data: ['restaurants' => $restaurants, 'dishes' => $dishes]);
    }

    #[OA\Post(
        path: '/wishlist',
        summary: 'Add item to wishlist',
        security: [['sanctum' => []]],
        tags: ['Wishlist'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['itemId', 'itemType'],
                properties: [
                    new OA\Property(property: 'itemId', type: 'integer', example: 2),
                    new OA\Property(property: 'itemType', type: 'string', enum: ['restaurant', 'dish']),
                ],
            ),
        ),
        responses: [new OA\Response(response: 201, description: 'Added to wishlist')],
    )]
    public function store(StoreWishlistRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user      = $request->user();

        $exists = match ($validated['itemType']) {
            'restaurant' => Restaurant::where('id', $validated['itemId'])->exists(),
            'dish'       => Dish::where('id', $validated['itemId'])->exists(),
            default      => false,
        };

        if (! $exists) {
            return ApiResponse::error('Item not found', 404, 'NOT_FOUND');
        }

        $wishlist = Wishlist::firstOrCreate([
            'user_id'   => $user->id,
            'item_id'   => $validated['itemId'],
            'item_type' => $validated['itemType'],
        ]);

        return ApiResponse::success(
            data: ['id' => $wishlist->item_id, 'itemType' => $wishlist->item_type],
            message: 'Added to wishlist',
            status: 201,
        );
    }

    #[OA\Delete(
        path: '/wishlist/{itemType}/{itemId}',
        summary: 'Remove item from wishlist',
        security: [['sanctum' => []]],
        tags: ['Wishlist'],
        parameters: [
            new OA\Parameter(name: 'itemType', in: 'path', required: true, schema: new OA\Schema(type: 'string', enum: ['restaurant', 'dish'])),
            new OA\Parameter(name: 'itemId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [new OA\Response(response: 200, description: 'Removed from wishlist')],
    )]
    public function destroy(Request $request, string $itemType, int $itemId): JsonResponse
    {
        $deleted = $request->user()->wishlists()
            ->where('item_type', $itemType)
            ->where('item_id', $itemId)
            ->delete();

        if (! $deleted) {
            return ApiResponse::error('Item not found in wishlist', 404, 'NOT_FOUND');
        }

        return ApiResponse::success(data: null, message: 'Removed from wishlist');
    }
}
