<?php

namespace App\Http\Docs;

use OpenApi\Attributes as OA;

class CartControllerDocs
{
    #[OA\Get(
        path: '/cart',
        summary: 'Get current cart',
        security: [['sanctum' => []]],
        tags: ['Cart'],
        responses: [new OA\Response(response: 200, description: 'Cart with items and bill')],
    )]
    public function show() {}

    #[OA\Post(
        path: '/cart/items',
        summary: 'Add item to cart',
        security: [['sanctum' => []]],
        tags: ['Cart'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['dishId'],
                properties: [
                    new OA\Property(property: 'dishId', type: 'integer', example: 1),
                    new OA\Property(property: 'quantity', type: 'integer', example: 1),
                    new OA\Property(property: 'customizations', type: 'array', items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'groupId', type: 'string'),
                            new OA\Property(property: 'optionId', type: 'integer'),
                        ],
                        type: 'object',
                    )),
                ],
            ),
        ),
        responses: [new OA\Response(response: 200, description: 'Updated cart')],
    )]
    public function addItem() {}

    #[OA\Patch(
        path: '/cart/items/{cartItemId}',
        summary: 'Update cart item quantity',
        security: [['sanctum' => []]],
        tags: ['Cart'],
        parameters: [new OA\Parameter(name: 'cartItemId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['quantity'],
                properties: [new OA\Property(property: 'quantity', type: 'integer', example: 2)],
            ),
        ),
        responses: [new OA\Response(response: 200, description: 'Updated cart')],
    )]
    public function updateItem() {}

    #[OA\Delete(
        path: '/cart/items/{cartItemId}',
        summary: 'Remove item from cart',
        security: [['sanctum' => []]],
        tags: ['Cart'],
        parameters: [new OA\Parameter(name: 'cartItemId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Updated cart')],
    )]
    public function removeItem() {}

    #[OA\Post(
        path: '/cart/apply-coupon',
        summary: 'Apply coupon code to cart',
        security: [['sanctum' => []]],
        tags: ['Cart'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['couponCode'],
                properties: [new OA\Property(property: 'couponCode', type: 'string', example: 'WELCOME50')],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Coupon applied'),
            new OA\Response(response: 400, description: 'Invalid coupon'),
        ],
    )]
    public function applyCoupon() {}

    #[OA\Delete(
        path: '/cart/coupon',
        summary: 'Remove coupon from cart',
        security: [['sanctum' => []]],
        tags: ['Cart'],
        responses: [new OA\Response(response: 200, description: 'Coupon removed, updated cart returned')],
    )]
    public function removeCoupon() {}
}
