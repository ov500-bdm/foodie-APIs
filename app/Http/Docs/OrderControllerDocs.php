<?php

namespace App\Http\Docs;

use OpenApi\Attributes as OA;

class OrderControllerDocs
{
    #[OA\Post(
        path: '/orders',
        summary: 'Place a new order from cart',
        security: [['sanctum' => []]],
        tags: ['Orders'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['addressId', 'contactNumber', 'paymentMethod'],
                properties: [
                    new OA\Property(property: 'addressId', type: 'integer', example: 1),
                    new OA\Property(property: 'contactNumber', type: 'string', example: '9876543210'),
                    new OA\Property(property: 'deliveryInstructions', type: 'string', example: 'Leave at the door'),
                    new OA\Property(property: 'paymentMethod', type: 'string', enum: ['cod', 'upi', 'card']),
                    new OA\Property(property: 'couponCode', type: 'string', example: 'WELCOME50'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Order placed successfully'),
            new OA\Response(response: 400, description: 'Cart is empty'),
        ],
    )]
    public function store() {}

    #[OA\Get(
        path: '/orders',
        summary: 'Get order history',
        security: [['sanctum' => []]],
        tags: ['Orders'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', schema: new OA\Schema(type: 'string', enum: ['ongoing', 'past', 'all'], default: 'all')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'limit', in: 'query', schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [new OA\Response(response: 200, description: 'Paginated order list')],
    )]
    public function index() {}

    #[OA\Get(
        path: '/orders/{orderId}',
        summary: 'Get order details',
        security: [['sanctum' => []]],
        tags: ['Orders'],
        parameters: [new OA\Parameter(name: 'orderId', in: 'path', required: true, description: 'Order ID (e.g. FG-28471)', schema: new OA\Schema(type: 'string'))],
        responses: [
            new OA\Response(response: 200, description: 'Order details with bill'),
            new OA\Response(response: 404, description: 'Order not found'),
        ],
    )]
    public function show() {}

    #[OA\Post(
        path: '/orders/{orderId}/reorder',
        summary: 'Reorder a past order (adds items to cart)',
        security: [['sanctum' => []]],
        tags: ['Orders'],
        parameters: [new OA\Parameter(name: 'orderId', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        responses: [new OA\Response(response: 200, description: 'Cart populated with reorder items')],
    )]
    public function reorder() {}
}
