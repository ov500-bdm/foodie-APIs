<?php

use App\Http\Controllers\Api\V1\AddressController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\DishController;
use App\Http\Controllers\Api\V1\HomeFeedController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\RestaurantController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — /api/v1
|--------------------------------------------------------------------------
*/

// ─── 1. Auth (Public) ────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/login',      [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/send-otp',   [AuthController::class, 'sendOtp'])->middleware('throttle:6,1');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:6,1');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->middleware('throttle:6,1');
    Route::post('/google',     [AuthController::class, 'googleSignIn']);
    Route::post('/refresh',    [AuthController::class, 'refreshToken']);

    Route::middleware(['auth:sanctum', 'active'])->group(function () {
        Route::get('/me',          [AuthController::class, 'me']);
        Route::post('/logout',     [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    });
});

// ─── 4. Home Feed (Public / Optional Auth) ───────────────────────────
Route::get('/home/feed', [HomeFeedController::class, 'index']);

// ─── 5. Restaurants (Public / Optional Auth) ─────────────────────────
Route::get('/restaurants',                      [RestaurantController::class, 'index']);
Route::get('/restaurants/{restaurant}',         [RestaurantController::class, 'show']);
Route::get('/restaurants/{restaurant}/menu',    [RestaurantController::class, 'menu']);

// ─── 6. Dishes (Public / Optional Auth) ──────────────────────────────
Route::get('/dishes/{dish}', [DishController::class, 'show']);

// ─── 7. Search (Public / Optional Auth) ──────────────────────────────
Route::get('/search',          [SearchController::class, 'search']);
Route::get('/search/trending', [SearchController::class, 'trending']);

// ─── 12. Reviews — Public Read ───────────────────────────────────────
Route::get('/restaurants/{restaurant}/reviews', [ReviewController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Protected Routes (auth:sanctum, active)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'active'])->group(function () {

    // ─── 2. User Profile ─────────────────────────────────────────────
    Route::get('/user/profile',               [UserController::class, 'getProfile']);
    Route::patch('/user/profile',             [UserController::class, 'updateProfile']);
    Route::patch('/user/notification-prefs',  [UserController::class, 'updateNotificationPrefs']);

    // ─── 3. Addresses ────────────────────────────────────────────────
    Route::apiResource('user/addresses', AddressController::class)
        ->parameters(['addresses' => 'address']);

    // ─── 8. Cart ─────────────────────────────────────────────────────
    Route::get('/cart',                          [CartController::class, 'show']);
    Route::post('/cart/items',                   [CartController::class, 'addItem']);
    Route::patch('/cart/items/{cartItem}',        [CartController::class, 'updateItem']);
    Route::delete('/cart/items/{cartItem}',       [CartController::class, 'removeItem']);
    Route::post('/cart/apply-coupon',             [CartController::class, 'applyCoupon']);
    Route::delete('/cart/coupon',                 [CartController::class, 'removeCoupon']);

    // ─── 9. Orders ───────────────────────────────────────────────────
    Route::get('/orders',                        [OrderController::class, 'index']);
    Route::post('/orders',                       [OrderController::class, 'store']);
    Route::get('/orders/{order}',                [OrderController::class, 'show']);
    Route::post('/orders/{order}/reorder',       [OrderController::class, 'reorder']);

    // ─── 10. Wishlist ────────────────────────────────────────────────
    Route::get('/wishlist',                      [WishlistController::class, 'index']);
    Route::post('/wishlist',                     [WishlistController::class, 'store']);
    Route::delete('/wishlist/{itemType}/{itemId}', [WishlistController::class, 'destroy']);

    // ─── 11. Notifications ───────────────────────────────────────────
    Route::get('/notifications',                          [NotificationController::class, 'index']);
    Route::patch('/notifications/{notification}/read',    [NotificationController::class, 'markAsRead']);
    Route::patch('/notifications/read-all',               [NotificationController::class, 'markAllAsRead']);

    // ─── 12. Reviews — Write ─────────────────────────────────────────
    Route::post('/restaurants/{restaurant}/reviews', [ReviewController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| Admin Portal Routes — /api/v1/admin
| Protected by auth:sanctum, active, rate limiting, and dynamic permissions middleware
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'active', 'throttle:60,1'])->prefix('admin')->group(function () {

    // Dashboard Statistics (requires 'dashboard.view')
    Route::get('/stats', [\App\Http\Controllers\Api\V1\Admin\AdminDashboardController::class, 'stats'])
        ->middleware('permission:dashboard.view');

    // Dynamic Roles & Permissions Management (requires 'roles.manage')
    Route::get('/permissions', [\App\Http\Controllers\Api\V1\Admin\AdminRoleController::class, 'permissions'])
        ->middleware('permission:roles.manage');
    Route::get('/roles', [\App\Http\Controllers\Api\V1\Admin\AdminRoleController::class, 'index'])
        ->middleware('permission:roles.manage');
    Route::post('/roles', [\App\Http\Controllers\Api\V1\Admin\AdminRoleController::class, 'store'])
        ->middleware('permission:roles.manage');
    Route::put('/roles/{role}', [\App\Http\Controllers\Api\V1\Admin\AdminRoleController::class, 'update'])
        ->middleware('permission:roles.manage');
    Route::delete('/roles/{role}', [\App\Http\Controllers\Api\V1\Admin\AdminRoleController::class, 'destroy'])
        ->middleware('permission:roles.manage');

    // Restaurants Management (requires 'restaurants.view' / 'restaurants.manage')
    Route::get('/restaurants', [\App\Http\Controllers\Api\V1\Admin\AdminRestaurantController::class, 'index'])
        ->middleware('permission:restaurants.view,restaurants.manage');
    Route::post('/restaurants', [\App\Http\Controllers\Api\V1\Admin\AdminRestaurantController::class, 'store'])
        ->middleware('permission:restaurants.manage');
    Route::put('/restaurants/{restaurant}', [\App\Http\Controllers\Api\V1\Admin\AdminRestaurantController::class, 'update'])
        ->middleware('permission:restaurants.manage');
    Route::delete('/restaurants/{restaurant}', [\App\Http\Controllers\Api\V1\Admin\AdminRestaurantController::class, 'destroy'])
        ->middleware('permission:restaurants.manage');

    // Dishes / Menu Management (requires 'dishes.view' / 'dishes.manage')
    Route::get('/dishes', [\App\Http\Controllers\Api\V1\Admin\AdminDishController::class, 'index'])
        ->middleware('permission:dishes.view,dishes.manage');
    Route::post('/dishes', [\App\Http\Controllers\Api\V1\Admin\AdminDishController::class, 'store'])
        ->middleware('permission:dishes.manage');
    Route::put('/dishes/{dish}', [\App\Http\Controllers\Api\V1\Admin\AdminDishController::class, 'update'])
        ->middleware('permission:dishes.manage');
    Route::delete('/dishes/{dish}', [\App\Http\Controllers\Api\V1\Admin\AdminDishController::class, 'destroy'])
        ->middleware('permission:dishes.manage');

    // Live Orders Command Center (requires 'orders.view' / 'orders.update_status')
    Route::get('/orders', [\App\Http\Controllers\Api\V1\Admin\AdminOrderController::class, 'index'])
        ->middleware('permission:orders.view,orders.update_status');
    Route::get('/orders/export', [\App\Http\Controllers\Api\V1\Admin\AdminOrderController::class, 'export'])
        ->middleware('permission:orders.view');
    Route::patch('/orders/{order}/status', [\App\Http\Controllers\Api\V1\Admin\AdminOrderController::class, 'updateStatus'])
        ->middleware('permission:orders.update_status');

    // Users Directory & Role Assignment (requires 'users.view' / 'users.manage')
    Route::get('/users', [\App\Http\Controllers\Api\V1\Admin\AdminUserController::class, 'index'])
        ->middleware('permission:users.view,users.manage');
    Route::post('/users', [\App\Http\Controllers\Api\V1\Admin\AdminUserController::class, 'store'])
        ->middleware('permission:users.manage');
    Route::patch('/users/{user}/roles', [\App\Http\Controllers\Api\V1\Admin\AdminUserController::class, 'updateRoles'])
        ->middleware('permission:users.manage');
    Route::delete('/users/{user}', [\App\Http\Controllers\Api\V1\Admin\AdminUserController::class, 'destroy'])
        ->middleware('permission:users.manage');

    // Promotions: Coupons & Banners (requires 'promotions.manage')
    Route::get('/coupons', [\App\Http\Controllers\Api\V1\Admin\AdminPromotionController::class, 'coupons'])
        ->middleware('permission:promotions.manage');
    Route::post('/coupons', [\App\Http\Controllers\Api\V1\Admin\AdminPromotionController::class, 'storeCoupon'])
        ->middleware('permission:promotions.manage');
    Route::delete('/coupons/{coupon}', [\App\Http\Controllers\Api\V1\Admin\AdminPromotionController::class, 'destroyCoupon'])
        ->middleware('permission:promotions.manage');

    Route::get('/banners', [\App\Http\Controllers\Api\V1\Admin\AdminPromotionController::class, 'banners'])
        ->middleware('permission:promotions.manage');
    Route::post('/banners', [\App\Http\Controllers\Api\V1\Admin\AdminPromotionController::class, 'storeBanner'])
        ->middleware('permission:promotions.manage');
    Route::delete('/banners/{banner}', [\App\Http\Controllers\Api\V1\Admin\AdminPromotionController::class, 'destroyBanner'])
        ->middleware('permission:promotions.manage');
});

