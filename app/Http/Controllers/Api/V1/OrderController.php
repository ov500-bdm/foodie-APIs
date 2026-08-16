<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\PlaceOrderRequest;
use App\Http\Resources\CartResource;
use App\Http\Resources\OrderDetailResource;
use App\Http\Resources\OrderResource;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\CustomizationOption;
use App\Models\Order;
use App\Models\OrderBill;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
    ) {}

    public function store(PlaceOrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orderService->placeOrder($request->user(), $request->validated());

            return ApiResponse::success(
                data: new OrderResource($order),
                message: 'Order placed successfully',
                status: 201,
            );
        } catch (\App\Exceptions\EmptyCartException $e) {
            return ApiResponse::error($e->getMessage(), 400, 'EMPTY_CART');
        } catch (\App\Exceptions\AddressNotFoundException $e) {
            return ApiResponse::error($e->getMessage(), 404, 'ADDRESS_NOT_FOUND');
        } catch (\Exception $e) {
            if ($e->getMessage() === 'This restaurant is currently closed and not accepting orders.') {
                return ApiResponse::error($e->getMessage(), 400, 'RESTAURANT_CLOSED');
            }
            throw $e;
        }
    }

    public function index(Request $request): JsonResponse
    {
        $user   = $request->user();
        $status = $request->input('status', 'all');
        $limit  = min(50, max(1, (int) $request->input('limit', 20)));

        $query = $user->orders();

        if ($status === 'ongoing') {
            $query->whereIn('status', ['placed', 'confirmed', 'accepted', 'preparing', 'out_for_delivery', 'on_the_way']);
        } elseif ($status === 'past') {
            $query->whereIn('status', ['delivered', 'cancelled']);
        }

        $paginator = $query->with(['restaurant', 'items', 'bill'])->latest()->paginate($limit);

        return ApiResponse::paginated(
            data: OrderResource::collection($paginator->items()),
            page: $paginator->currentPage(),
            limit: $paginator->perPage(),
            total: $paginator->total(),
        );
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $order);

        $order->load(['restaurant', 'items', 'bill']);

        return ApiResponse::success(data: new OrderDetailResource($order));
    }

    public function reorder(Request $request, Order $order): JsonResponse
    {
        \Illuminate\Support\Facades\Gate::authorize('reorder', $order);

        try {
            [$cart, $skippedItems] = $this->orderService->reorder($request->user(), $order);

            $message = $skippedItems > 0 
                ? "Reordered successfully, but $skippedItems items were skipped because they are no longer available." 
                : null;

            return ApiResponse::success(data: new CartResource($cart), message: $message);
        } catch (\Exception $e) {
            if ($e->getMessage() === 'ALL_ITEMS_UNAVAILABLE') {
                return ApiResponse::error('Cannot reorder because all items are no longer available.', 400, 'UNAVAILABLE');
            }
            throw $e;
        }
    }
}
