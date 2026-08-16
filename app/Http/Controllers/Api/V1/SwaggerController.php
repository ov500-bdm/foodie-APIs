<?php

namespace App\Http\Controllers\Api\V1;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'FoodieGo API',
    description: 'REST API for the FoodieGo food delivery application. All endpoints are prefixed with `/api/v1`.',
    contact: new OA\Contact(name: 'FoodieGo Team', email: 'api@foodiego.com'),
)]
#[OA\Server(url: 'http://localhost:8000/api/v1', description: 'Local Development')]
#[OA\Server(url: 'https://staging-api.foodiego.com/api/v1', description: 'Staging')]
#[OA\Server(url: 'https://api.foodiego.com/api/v1', description: 'Production')]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum Token',
    description: 'Enter your Sanctum Bearer token',
)]
#[OA\Tag(name: 'Auth', description: 'Authentication endpoints')]
#[OA\Tag(name: 'User', description: 'User profile management')]
#[OA\Tag(name: 'Addresses', description: 'User address management')]
#[OA\Tag(name: 'Home', description: 'Home feed')]
#[OA\Tag(name: 'Restaurants', description: 'Restaurant listing and details')]
#[OA\Tag(name: 'Dishes', description: 'Dish/food details')]
#[OA\Tag(name: 'Search', description: 'Search dishes and restaurants')]
#[OA\Tag(name: 'Cart', description: 'Shopping cart management')]
#[OA\Tag(name: 'Orders', description: 'Order placement and history')]
#[OA\Tag(name: 'Wishlist', description: 'Favorites management')]
#[OA\Tag(name: 'Notifications', description: 'In-app notifications')]
#[OA\Tag(name: 'Reviews', description: 'Restaurant reviews')]
#[OA\Schema(
    schema: 'ApiResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'success', type: 'boolean'),
        new OA\Property(property: 'data', type: 'object', nullable: true),
        new OA\Property(property: 'message', type: 'string', nullable: true),
        new OA\Property(
            property: 'pagination',
            type: 'object',
            nullable: true,
            properties: [
                new OA\Property(property: 'page', type: 'integer'),
                new OA\Property(property: 'limit', type: 'integer'),
                new OA\Property(property: 'total', type: 'integer'),
                new OA\Property(property: 'hasMore', type: 'boolean'),
            ],
        ),
    ],
)]
#[OA\Schema(
    schema: 'ErrorResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'data', type: 'object', nullable: true, example: null),
        new OA\Property(property: 'message', type: 'string'),
        new OA\Property(property: 'errorCode', type: 'string', nullable: true),
        new OA\Property(
            property: 'errors',
            type: 'array',
            nullable: true,
            items: new OA\Items(
                properties: [
                    new OA\Property(property: 'field', type: 'string'),
                    new OA\Property(property: 'message', type: 'string'),
                ],
                type: 'object',
            ),
        ),
    ],
)]
class SwaggerController
{
    // This controller only holds Swagger/OpenAPI annotations.
    // No actual routes point here.
}
