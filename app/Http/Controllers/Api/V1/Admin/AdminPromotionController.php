<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Models\Banner;
use App\Models\Coupon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use App\Http\Requests\Admin\StoreAdminBannerRequest;
use App\Http\Requests\Admin\StoreAdminCouponRequest;

class AdminPromotionController extends Controller
{
    // ─── Coupons ─────────────────────────────────────────────────────

    public function coupons(): JsonResponse
    {
        $coupons = Coupon::orderBy('id', 'desc')->get();
        return ApiResponse::success($coupons, 'Coupons list retrieved.');
    }

    public function storeCoupon(StoreAdminCouponRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $discountAmount = $validated['discount_amount'] ?? $validated['discount_value'] ?? 0;
        $minOrder = $validated['min_order'] ?? $validated['min_order_value'] ?? 0;

        $coupon = Coupon::create([
            'code'            => strtoupper($validated['code']),
            'discount_amount' => $discountAmount,
            'min_order'       => $minOrder,
            'max_discount'    => $validated['max_discount'] ?? null,
            'expires_at'      => $validated['expires_at'] ?? now()->addDays(30),
            'is_active'       => $validated['is_active'] ?? true,
        ]);

        return ApiResponse::success($coupon, 'Coupon created successfully.', 201);
    }

    public function destroyCoupon(Coupon $coupon): JsonResponse
    {
        $coupon->delete();
        return ApiResponse::success(null, 'Coupon deleted successfully.');
    }

    // ─── Banners ─────────────────────────────────────────────────────

    public function banners(): JsonResponse
    {
        $banners = Banner::orderBy('sort_order', 'asc')->get();
        return ApiResponse::success($banners, 'Banners list retrieved.');
    }

    public function storeBanner(StoreAdminBannerRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $banner = Banner::create([
            'title'        => $validated['title'],
            'subtitle'     => $validated['subtitle'] ?? null,
            'gradient'     => $validated['gradient'] ?? ['#FF5A3C', '#FF8A65'],
            'action_type'  => $validated['action_type'] ?? 'coupon',
            'action_value' => $validated['action_value'] ?? ($validated['image'] ?? $validated['image_url'] ?? null),
            'sort_order'   => $validated['sort_order'] ?? 1,
            'is_active'    => $validated['is_active'] ?? true,
        ]);

        return ApiResponse::success($banner, 'Banner created successfully.', 201);
    }

    public function destroyBanner(Banner $banner): JsonResponse
    {
        $banner->delete();
        return ApiResponse::success(null, 'Banner deleted successfully.');
    }
}
