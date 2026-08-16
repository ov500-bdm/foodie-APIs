<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::with('user', 'restaurant', 'items.dish', 'bill');

        if ($request->filled('status') && $request->query('status') !== 'all') {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"));
            });
        }

        $page    = max(1, (int) $request->query('page', 1));
        $perPage = min(100, max(1, (int) $request->query('per_page', 10)));
        $orders  = $query->orderByDesc('created_at')->paginate($perPage, ['*'], 'page', $page);

        return ApiResponse::paginated(
            data: $orders->items(),
            page: $orders->currentPage(),
            limit: $orders->perPage(),
            total: $orders->total(),
            message: 'Live orders retrieved successfully',
        );
    }

    public function updateStatus(Request $request, string $orderKey): JsonResponse
    {
        $order = Order::where(function ($q) use ($orderKey) {
            if (is_numeric($orderKey)) {
                $q->where('id', (int) $orderKey);
            }
            $q->orWhere('order_id', $orderKey);
        })->firstOrFail();

        $validated = $request->validate([
            'status' => 'required|in:placed,confirmed,accepted,preparing,out_for_delivery,on_the_way,delivered,cancelled',
        ]);

        $currentStatus = strtolower($order->status);
        $newStatus     = strtolower($validated['status']);

        if ($currentStatus === $newStatus) {
            return ApiResponse::success($order->fresh(['user', 'restaurant', 'bill']), 'Order status is already ' . $newStatus);
        }

        // Terminal state checks
        if (in_array($currentStatus, ['delivered', 'cancelled'])) {
            return ApiResponse::error(
                "Cannot change status of an order that is already '{$currentStatus}'.",
                422,
                'TERMINAL_ORDER_STATE'
            );
        }

        // State Machine transition rules
        if (! $order->isValidStatusTransition($newStatus)) {
            return ApiResponse::error(
                "Invalid status transition from '{$currentStatus}' to '{$newStatus}'.",
                422,
                'INVALID_STATUS_TRANSITION'
            );
        }

        $order->update(['status' => $newStatus]);

        return ApiResponse::success($order->fresh(['user', 'restaurant', 'bill']), 'Order status updated successfully');
    }

    public function export(Request $request): JsonResponse
    {
        $query = Order::with('user', 'restaurant', 'bill');

        if ($request->filled('status') && $request->query('status') !== 'all') {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"));
            });
        }

        $orders = collect($query->orderByDesc('created_at')->cursor());

        return ApiResponse::success($orders, 'Orders exported successfully');
    }
}
