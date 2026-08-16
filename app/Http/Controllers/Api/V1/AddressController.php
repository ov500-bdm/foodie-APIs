<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\StoreAddressRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Http\Resources\AddressResource;
use App\Models\Address;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

class AddressController extends Controller
{
    #[OA\Get(
        path: '/user/addresses',
        summary: 'Get user addresses',
        security: [['sanctum' => []]],
        tags: ['Addresses'],
        responses: [new OA\Response(response: 200, description: 'List of addresses')],
    )]
    public function index(Request $request): JsonResponse
    {
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->get();

        return ApiResponse::success(
            data: AddressResource::collection($addresses),
        );
    }

    #[OA\Post(
        path: '/user/addresses',
        summary: 'Add a new address',
        security: [['sanctum' => []]],
        tags: ['Addresses'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['type', 'address', 'city', 'pincode'],
                properties: [
                    new OA\Property(property: 'type', type: 'string', example: 'Home'),
                    new OA\Property(property: 'address', type: 'string', example: '42, Maple Street, Koramangala'),
                    new OA\Property(property: 'city', type: 'string', example: 'Bangalore'),
                    new OA\Property(property: 'pincode', type: 'string', example: '560034'),
                    new OA\Property(property: 'landmark', type: 'string', example: 'Near Metro Station'),
                    new OA\Property(property: 'isDefault', type: 'boolean', example: true),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Address added'),
        ],
    )]
    public function store(StoreAddressRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user      = $request->user();

        $address = DB::transaction(function () use ($user, $validated) {
            if (! empty($validated['isDefault'])) {
                $user->addresses()->update(['is_default' => false]);
            }

            return $user->addresses()->create([
                'type'       => $validated['type'],
                'address'    => $validated['address'],
                'city'       => $validated['city'],
                'pincode'    => $validated['pincode'],
                'landmark'   => $validated['landmark'] ?? null,
                'is_default' => $validated['isDefault'] ?? false,
            ]);
        });

        return ApiResponse::success(
            data: new AddressResource($address),
            message: 'Address added',
            status: 201,
        );
    }

    #[OA\Patch(
        path: '/user/addresses/{addressId}',
        summary: 'Update an address',
        security: [['sanctum' => []]],
        tags: ['Addresses'],
        parameters: [new OA\Parameter(name: 'addressId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'type', type: 'string'),
                new OA\Property(property: 'address', type: 'string'),
                new OA\Property(property: 'city', type: 'string'),
                new OA\Property(property: 'pincode', type: 'string'),
                new OA\Property(property: 'landmark', type: 'string'),
                new OA\Property(property: 'isDefault', type: 'boolean'),
            ],
        )),
        responses: [new OA\Response(response: 200, description: 'Address updated')],
    )]
    public function update(UpdateAddressRequest $request, Address $address): JsonResponse
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $address);

        $validated = $request->validated();

        DB::transaction(function () use ($request, $address, $validated) {
            if (! empty($validated['isDefault'])) {
                $request->user()->addresses()
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }

            $address->update([
                'type'       => $validated['type'] ?? $address->type,
                'address'    => $validated['address'] ?? $address->address,
                'city'       => $validated['city'] ?? $address->city,
                'pincode'    => $validated['pincode'] ?? $address->pincode,
                'landmark'   => array_key_exists('landmark', $validated) ? $validated['landmark'] : $address->landmark,
                'is_default' => $validated['isDefault'] ?? $address->is_default,
            ]);
        });

        return ApiResponse::success(
            data: new AddressResource($address->fresh()),
            message: 'Address updated',
        );
    }

    #[OA\Delete(
        path: '/user/addresses/{addressId}',
        summary: 'Delete an address',
        security: [['sanctum' => []]],
        tags: ['Addresses'],
        parameters: [new OA\Parameter(name: 'addressId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Address deleted')],
    )]
    public function destroy(Request $request, Address $address): JsonResponse
    {
        \Illuminate\Support\Facades\Gate::authorize('delete', $address);

        $address->delete();

        return ApiResponse::success(data: null, message: 'Address deleted');
    }
}
