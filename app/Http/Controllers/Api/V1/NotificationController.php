<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Resources\NotificationResource;
use App\Models\AppNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class NotificationController extends Controller
{
    #[OA\Get(
        path: '/notifications',
        summary: 'Get notifications',
        security: [['sanctum' => []]],
        tags: ['Notifications'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'limit', in: 'query', schema: new OA\Schema(type: 'integer', default: 30)),
        ],
        responses: [new OA\Response(response: 200, description: 'Paginated notification list')],
    )]
    public function index(Request $request): JsonResponse
    {
        $user  = $request->user();
        $page  = max(1, (int) $request->input('page', 1));
        $limit = min(50, max(1, (int) $request->input('limit', 30)));

        $query = $user->appNotifications()->latest();
        $total = $query->count();

        $notifications = $query->skip(($page - 1) * $limit)->take($limit)->get();

        return ApiResponse::paginated(
            data: NotificationResource::collection($notifications),
            page: $page,
            limit: $limit,
            total: $total,
        );
    }

    #[OA\Patch(
        path: '/notifications/{notificationId}/read',
        summary: 'Mark a notification as read',
        security: [['sanctum' => []]],
        tags: ['Notifications'],
        parameters: [new OA\Parameter(name: 'notificationId', in: 'path', required: true, schema: new OA\Schema(type: 'string'))],
        responses: [new OA\Response(response: 200, description: 'Marked as read')],
    )]
    public function markAsRead(Request $request, AppNotification $notification): JsonResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            return ApiResponse::error('Notification not found', 404, 'NOT_FOUND');
        }

        $notification->update(['is_read' => true]);

        return ApiResponse::success(data: null, message: 'Marked as read');
    }

    #[OA\Patch(
        path: '/notifications/read-all',
        summary: 'Mark all notifications as read',
        security: [['sanctum' => []]],
        tags: ['Notifications'],
        responses: [new OA\Response(response: 200, description: 'All notifications marked as read')],
    )]
    public function markAllAsRead(Request $request): JsonResponse
    {
        $request->user()->appNotifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return ApiResponse::success(data: null, message: 'All notifications marked as read');
    }
}
