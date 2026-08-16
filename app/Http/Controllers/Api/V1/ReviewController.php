<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Restaurant;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class ReviewController extends Controller
{
    #[OA\Get(
        path: '/restaurants/{restaurantId}/reviews',
        summary: 'Get restaurant reviews',
        tags: ['Reviews'],
        parameters: [
            new OA\Parameter(name: 'restaurantId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'limit', in: 'query', schema: new OA\Schema(type: 'integer', default: 10)),
        ],
        responses: [new OA\Response(response: 200, description: 'Paginated reviews')],
    )]
    public function index(Request $request, Restaurant $restaurant): JsonResponse
    {
        $page  = max(1, (int) $request->input('page', 1));
        $limit = min(50, max(1, (int) $request->input('limit', 10)));

        $reviews = $restaurant->reviews()->with('user')->latest()->paginate($limit, ['*'], 'page', $page);

        return ApiResponse::paginated(
            data: ReviewResource::collection($reviews->items()),
            page: $reviews->currentPage(),
            limit: $reviews->perPage(),
            total: $reviews->total(),
        );
    }

    #[OA\Post(
        path: '/restaurants/{restaurantId}/reviews',
        summary: 'Submit a review (with optional photo uploads)',
        security: [['sanctum' => []]],
        tags: ['Reviews'],
        parameters: [new OA\Parameter(name: 'restaurantId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['rating'],
                    properties: [
                        new OA\Property(property: 'orderId', type: 'string'),
                        new OA\Property(property: 'rating', type: 'integer', minimum: 1, maximum: 5),
                        new OA\Property(property: 'text', type: 'string'),
                        new OA\Property(property: 'photos[]', type: 'array', items: new OA\Items(type: 'string', format: 'binary')),
                    ],
                ),
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Review submitted'),
        ],
    )]
    public function store(StoreReviewRequest $request, Restaurant $restaurant): JsonResponse
    {
        $validated = $request->validated();
        $user      = $request->user();

        $hasDeliveredOrder = $user->orders()
            ->where('restaurant_id', $restaurant->id)
            ->where('status', 'delivered')
            ->exists();

        if (! $hasDeliveredOrder) {
            return ApiResponse::error(
                'You can only review restaurants where you have a completed order.',
                403,
                'ORDER_REQUIRED'
            );
        }

        $photoUrls = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('reviews', 'public');
                $photoUrls[] = Storage::disk('public')->url($path);
            }
        }

        $review = DB::transaction(function () use ($user, $restaurant, $validated, $photoUrls) {
            $review = Review::create([
                'user_id'       => $user->id,
                'restaurant_id' => $restaurant->id,
                'order_id'      => $validated['orderId'] ?? null,
                'rating'        => $validated['rating'],
                'text'          => $validated['text'] ?? null,
                'photos'        => ! empty($photoUrls) ? $photoUrls : null,
            ]);

            $avgRating   = $restaurant->reviews()->avg('rating');
            $ratingCount = $restaurant->reviews()->count();
            $restaurant->update([
                'rating'       => round($avgRating, 1),
                'rating_count' => $ratingCount,
            ]);

            return $review;
        });

        return ApiResponse::success(
            data: [
                'id'     => $review->id,
                'rating' => $review->rating,
                'text'   => $review->text,
                'photos' => $review->photos ?? [],
                'date'   => 'Just now',
            ],
            message: 'Thanks for your review! 🎉',
            status: 201,
        );
    }
}
