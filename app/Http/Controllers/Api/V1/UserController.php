<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\UpdateNotificationPrefsRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\NotificationPreference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

class UserController extends Controller
{
    #[OA\Get(
        path: '/user/profile',
        summary: 'Get user profile',
        security: [['sanctum' => []]],
        tags: ['User'],
        responses: [new OA\Response(response: 200, description: 'User profile with notification prefs')],
    )]
    public function getProfile(Request $request): JsonResponse
    {
        $user  = $request->user();
        $prefs = $user->notificationPreference ?? NotificationPreference::create(['user_id' => $user->id]);

        return ApiResponse::success(
            data: [
                ...(new UserResource($user))->resolve(),
                'notificationPrefs' => [
                    'orderUpdates' => $prefs->order_updates,
                    'promotions'   => $prefs->promotions,
                    'offers'       => $prefs->offers,
                ],
            ],
        );
    }

    #[OA\Patch(
        path: '/user/profile',
        summary: 'Update user profile',
        security: [['sanctum' => []]],
        tags: ['User'],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Sanjay Kumar'),
                    new OA\Property(property: 'email', type: 'string', example: 'sanjay@email.com'),
                ],
            ),
        ),
        responses: [new OA\Response(response: 200, description: 'Profile updated')],
    )]
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update($request->validated());

        return ApiResponse::success(
            data: new UserResource($user->fresh()),
            message: 'Profile updated',
        );
    }

    #[OA\Patch(
        path: '/user/notification-prefs',
        summary: 'Update notification preferences',
        security: [['sanctum' => []]],
        tags: ['User'],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'orderUpdates', type: 'boolean'),
                    new OA\Property(property: 'promotions', type: 'boolean'),
                    new OA\Property(property: 'offers', type: 'boolean'),
                ],
            ),
        ),
        responses: [new OA\Response(response: 200, description: 'Preferences updated')],
    )]
    public function updateNotificationPrefs(UpdateNotificationPrefsRequest $request): JsonResponse
    {
        $user      = $request->user();
        $validated = $request->validated();

        $prefs = DB::transaction(function () use ($user, $validated) {
            $prefs = $user->notificationPreference ?? NotificationPreference::create(['user_id' => $user->id]);

            $prefs->update([
                'order_updates' => $validated['orderUpdates'] ?? $prefs->order_updates,
                'promotions'    => $validated['promotions'] ?? $prefs->promotions,
                'offers'        => $validated['offers'] ?? $prefs->offers,
            ]);

            return $prefs;
        });

        return ApiResponse::success(
            data: [
                'orderUpdates' => $prefs->order_updates,
                'promotions'   => $prefs->promotions,
                'offers'       => $prefs->offers,
            ],
            message: 'Preferences updated',
        );
    }
}
