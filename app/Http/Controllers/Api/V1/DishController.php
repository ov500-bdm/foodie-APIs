<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Resources\DishDetailResource;
use App\Models\Dish;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class DishController extends Controller
{
    #[OA\Get(
        path: '/dishes/{dishId}',
        summary: 'Get dish details with customizations',
        tags: ['Dishes'],
        parameters: [new OA\Parameter(name: 'dishId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Dish details'),
            new OA\Response(response: 404, description: 'Dish not found'),
        ],
    )]
    public function show(Dish $dish): JsonResponse
    {
        $dish->load(['restaurant', 'customizationGroups.options']);

        return ApiResponse::success(
            data: new DishDetailResource($dish),
        );
    }
}
