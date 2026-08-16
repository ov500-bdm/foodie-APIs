<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Models\Order;
use App\Models\OrderBill;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        $totalOrders     = Order::count();
        $totalRevenue    = (float) OrderBill::join('orders', 'order_bills.order_id', '=', 'orders.id')
            ->where('orders.status', 'delivered')
            ->sum('order_bills.grand_total');
        $activeUsers     = User::where('is_active', true)->count();
        $openRestaurants = Restaurant::where('is_open', true)->count();

        $recentOrders = Order::with('user', 'restaurant', 'bill')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($order) {
                return [
                    'id'          => $order->id,
                    'orderNumber' => $order->order_id ?? (string) $order->id,
                    'user'        => $order->user ? ['name' => $order->user->name] : null,
                    'restaurant'  => $order->restaurant ? ['name' => $order->restaurant->name] : null,
                    'totalAmount' => (float) ($order->bill?->grand_total ?? 0),
                    'status'      => $order->status,
                    'createdAt'   => $order->created_at ? $order->created_at->diffForHumans() : null,
                ];
            });

        // DB-agnostic Carbon collection grouping for monthly sales
        $deliveredBills = OrderBill::join('orders', 'order_bills.order_id', '=', 'orders.id')
            ->where('orders.status', 'delivered')
            ->select('orders.created_at', 'order_bills.grand_total')
            ->get();

        $monthlySales = $deliveredBills
            ->groupBy(fn ($bill) => $bill->created_at ? $bill->created_at->format('Y-m') : 'Unknown')
            ->sortKeys()
            ->map(function ($group, $yearMonth) {
                $first = $group->first();
                $monthName = $first && $first->created_at ? $first->created_at->format('F') : $yearMonth;
                return [
                    'month'   => $monthName,
                    'revenue' => (float) $group->sum('grand_total'),
                    'orders'  => $group->count(),
                ];
            })
            ->values();

        return ApiResponse::success([
            'metrics' => [
                'totalRevenue'      => $totalRevenue,
                'totalOrders'       => $totalOrders,
                'activeRestaurants' => $openRestaurants,
                'totalUsers'        => $activeUsers,
            ],
            'recentOrders' => $recentOrders,
            'monthlySales' => $monthlySales,
        ], 'Dashboard statistics retrieved');
    }
}
