<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\GoogleSignInRequest;
use App\Http\Requests\ResendOtpRequest;
use App\Http\Requests\SendOtpRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    /**
     * Email & Password Login
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        try {
            [$user, $token, $refreshToken] = $this->authService->loginWithPassword(
                $request->input('email'),
                $request->input('password')
            );

            $response = ApiResponse::success(
                data: [
                    'token'        => $token,
                    'refreshToken' => $refreshToken,
                    'expiresIn'    => 86400,
                    'user'         => new UserResource($user),
                ],
                message: 'Login successful',
            );

            return $response->withCookie(
                cookie(name: 'auth_token', value: $token, minutes: 60 * 24 * 7, path: '/', httpOnly: true, sameSite: 'Lax')
            );
        } catch (\Exception $e) {
            return ApiResponse::error(
                $e->getMessage(),
                $e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 401,
                'INVALID_CREDENTIALS'
            );
        }
    }

    /**
     * 1.1 Send OTP
     */
    #[OA\Post(
        path: '/auth/send-otp',
        summary: 'Send OTP to phone number',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['phone', 'countryCode'],
                properties: [
                    new OA\Property(property: 'phone', type: 'string', example: '9876543210'),
                    new OA\Property(property: 'countryCode', type: 'string', example: '+91'),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'OTP sent successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'otpId', type: 'string', example: 'otp_abc123'),
                                new OA\Property(property: 'expiresInSeconds', type: 'integer', example: 120),
                                new OA\Property(property: 'retryAfterSeconds', type: 'integer', example: 30),
                            ],
                        ),
                        new OA\Property(property: 'message', type: 'string', example: 'OTP sent successfully'),
                    ],
                ),
            ),
        ],
    )]
    public function sendOtp(SendOtpRequest $request): JsonResponse
    {
        $phone       = $request->validated('phone');
        $countryCode = $request->validated('countryCode');

        $otp = $this->authService->sendOtp($phone, $countryCode);

        return ApiResponse::success(
            data: [
                'otpId'              => $otp->otp_id,
                'expiresInSeconds'   => config('foodie.otp.expiry_seconds'),
                'retryAfterSeconds'  => config('foodie.otp.retry_seconds'),
            ],
            message: 'OTP sent successfully',
        );
    }

    /**
     * 1.2 Verify OTP
     */
    #[OA\Post(
        path: '/auth/verify-otp',
        summary: 'Verify OTP and login',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['otpId', 'phone', 'countryCode', 'otp'],
                properties: [
                    new OA\Property(property: 'otpId', type: 'string', example: 'otp_abc123'),
                    new OA\Property(property: 'phone', type: 'string', example: '9876543210'),
                    new OA\Property(property: 'countryCode', type: 'string', example: '+91'),
                    new OA\Property(property: 'otp', type: 'string', example: '1234'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Login successful'),
            new OA\Response(response: 400, description: 'Invalid/expired OTP'),
        ],
    )]
    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        try {
            [$isNewUser, $user, $token, $refreshToken] = $this->authService->verifyOtp($request->validated());

            $response = ApiResponse::success(
                data: [
                    'token'        => $token,
                    'refreshToken' => $refreshToken,
                    'expiresIn'    => 86400,
                    'isNewUser'    => $isNewUser,
                    'user'         => new UserResource($user),
                ],
                message: 'Login successful',
            );

            return $response->withCookie(
                cookie(name: 'auth_token', value: $token, minutes: 60 * 24 * 7, path: '/', httpOnly: true, sameSite: 'Lax')
            );
        } catch (\Exception $e) {
            return ApiResponse::error(
                $e->getMessage(),
                $e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 400,
                'INVALID_OTP'
            );
        }
    }

    /**
     * 1.3 Resend OTP
     */
    #[OA\Post(
        path: '/auth/resend-otp',
        summary: 'Resend OTP',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['otpId', 'phone', 'countryCode'],
                properties: [
                    new OA\Property(property: 'otpId', type: 'string'),
                    new OA\Property(property: 'phone', type: 'string'),
                    new OA\Property(property: 'countryCode', type: 'string'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'OTP resent successfully'),
            new OA\Response(response: 429, description: 'Cooldown period active'),
        ],
    )]
    public function resendOtp(ResendOtpRequest $request): JsonResponse
    {
        try {
            $otp = $this->authService->resendOtp($request->validated());

            return ApiResponse::success(
                data: [
                    'otpId'              => $otp->otp_id,
                    'expiresInSeconds'   => config('foodie.otp.expiry_seconds'),
                    'retryAfterSeconds'  => config('foodie.otp.retry_seconds'),
                ],
                message: 'OTP resent successfully',
            );
        } catch (\Exception $e) {
            return ApiResponse::error(
                $e->getMessage(),
                $e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 400,
                'OTP_COOLDOWN'
            );
        }
    }

    /**
     * 1.4 Google Sign-In
     */
    #[OA\Post(
        path: '/auth/google',
        summary: 'Sign in with Google',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['idToken'],
                properties: [
                    new OA\Property(property: 'idToken', type: 'string', description: 'Google ID token'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Login successful'),
            new OA\Response(response: 401, description: 'Invalid Google token'),
        ],
    )]
    public function googleSignIn(GoogleSignInRequest $request): JsonResponse
    {
        try {
            [$isNewUser, $user, $token, $refreshToken] = $this->authService->googleSignIn($request->validated('idToken'));

            $response = ApiResponse::success(
                data: [
                    'token'        => $token,
                    'refreshToken' => $refreshToken,
                    'expiresIn'    => 86400,
                    'isNewUser'    => $isNewUser,
                    'user'         => new UserResource($user),
                ],
                message: 'Login successful',
            );

            return $response->withCookie(
                cookie(name: 'auth_token', value: $token, minutes: 60 * 24 * 7, path: '/', httpOnly: true, sameSite: 'Lax')
            );
        } catch (\Exception $e) {
            return ApiResponse::error(
                $e->getMessage(),
                $e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 401,
                'GOOGLE_AUTH_ERROR'
            );
        }
    }

    /**
     * 1.5 Refresh Token
     */
    #[OA\Post(
        path: '/auth/refresh',
        summary: 'Refresh auth token',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['refreshToken'],
                properties: [
                    new OA\Property(property: 'refreshToken', type: 'string'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Token refreshed'),
            new OA\Response(response: 401, description: 'Invalid refresh token'),
        ],
    )]
    public function refreshToken(Request $request): JsonResponse
    {
        try {
            [$newToken, $newRefreshToken] = $this->authService->refreshToken($request->input('refreshToken', ''));

            $response = ApiResponse::success(
                data: [
                    'token'        => $newToken,
                    'refreshToken' => $newRefreshToken,
                    'expiresIn'    => 86400,
                ],
            );

            return $response->withCookie(
                cookie(name: 'auth_token', value: $newToken, minutes: 60 * 24 * 7, path: '/', httpOnly: true, sameSite: 'Lax')
            );
        } catch (\Exception $e) {
            return ApiResponse::error(
                $e->getMessage(),
                $e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 401,
                'INVALID_REFRESH_TOKEN'
            );
        }
    }

    /**
     * 1.6 Logout
     */
    #[OA\Post(
        path: '/auth/logout',
        summary: 'Logout and revoke tokens',
        security: [['sanctum' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(response: 200, description: 'Logged out successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ],
    )]
    public function logout(Request $request): JsonResponse
    {
        DB::transaction(function () use ($request) {
            $request->user()->currentAccessToken()?->delete();
        });

        $response = ApiResponse::success(
            data: null,
            message: 'Logged out successfully',
        );

        return $response->withCookie(cookie()->forget('auth_token'));
    }

    /**
     * 1.7 Logout All Devices
     */
    #[OA\Post(
        path: '/auth/logout-all',
        summary: 'Logout from all devices and revoke all tokens',
        security: [['sanctum' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(response: 200, description: 'Logged out from all devices successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ],
    )]
    public function logoutAll(Request $request): JsonResponse
    {
        DB::transaction(function () use ($request) {
            $request->user()->tokens()->delete();
        });

        $response = ApiResponse::success(
            data: null,
            message: 'Logged out from all devices successfully',
        );

        return $response->withCookie(cookie()->forget('auth_token'));
    }

    /**
     * Get Current Authenticated User Profile (/auth/me)
     */
    #[OA\Get(
        path: '/auth/me',
        summary: 'Get current authenticated user profile',
        security: [['sanctum' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(response: 200, description: 'User profile fetched successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ],
    )]
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return ApiResponse::success(
            data: new UserResource($user),
            message: 'User profile fetched successfully',
        );
    }
}
