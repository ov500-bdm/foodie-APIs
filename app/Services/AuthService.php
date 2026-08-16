<?php

namespace App\Services;

use App\Models\NotificationPreference;
use App\Models\Otp;
use App\Models\User;
use App\Services\Sms\SmsServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    public function __construct(
        private readonly SmsServiceInterface $smsService,
    ) {}

    /**
     * Authenticate via Email & Password.
     *
     * @throws \Exception
     */
    public function loginWithPassword(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw new \Exception('Invalid email or password', 401);
        }

        if (! $user->is_active) {
            throw new \Exception('Your account is deactivated', 403);
        }

        $token        = $user->createToken('auth-token');
        $refreshToken = $user->createToken('refresh-token', ['refresh']);

        return [$user, $token->plainTextToken, $refreshToken->plainTextToken];
    }

    /**
     * Generate & send OTP to phone number.
     */
    public function sendOtp(string $phone, string $countryCode): Otp
    {
        $otpCode = config('foodie.sms.provider') === 'dev'
            ? config('foodie.otp.dev_otp')
            : str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        $otp = Otp::create([
            'otp_id'       => 'otp_' . Str::random(12),
            'phone'        => $phone,
            'country_code' => $countryCode,
            'otp_code'     => $otpCode,
            'expires_at'   => now()->addSeconds(config('foodie.otp.expiry_seconds')),
        ]);

        $this->smsService->sendOtp($phone, $countryCode, $otpCode);

        return $otp;
    }

    /**
     * Verify OTP and return user with tokens.
     *
     * @throws \Exception
     */
    public function verifyOtp(array $validated): array
    {
        $otp = Otp::where('otp_id', $validated['otpId'])
            ->where('phone', $validated['phone'])
            ->where('country_code', $validated['countryCode'])
            ->first();

        if (! $otp) {
            throw new \Exception('Invalid OTP request', 400);
        }

        if ($otp->isVerified()) {
            throw new \Exception('OTP already used', 400);
        }

        if ($otp->isExpired()) {
            throw new \Exception('OTP has expired', 400);
        }

        if ($otp->attempts >= 5) {
            throw new \Exception('Maximum OTP attempts exceeded. Please request a new OTP.', 400);
        }

        if ($otp->otp_code !== $validated['otp']) {
            $otp->increment('attempts');
            throw new \Exception('Invalid OTP', 400);
        }

        return DB::transaction(function () use ($otp, $validated) {
            $otp->update(['verified_at' => now()]);

            $user = User::firstOrCreate(
                ['phone' => $validated['phone'], 'country_code' => $validated['countryCode']],
                ['name' => 'User'],
            );

            $isNewUser = $user->wasRecentlyCreated;

            if ($isNewUser) {
                NotificationPreference::create(['user_id' => $user->id]);
            }

            $token        = $user->createToken('auth-token');
            $refreshToken = $user->createToken('refresh-token', ['refresh']);

            return [$isNewUser, $user, $token->plainTextToken, $refreshToken->plainTextToken];
        });
    }

    /**
     * Resend OTP.
     *
     * @throws \Exception
     */
    public function resendOtp(array $validated): Otp
    {
        $previousOtp = Otp::where('otp_id', $validated['otpId'])->first();

        if (! $previousOtp) {
            throw new \Exception('Invalid OTP request', 400);
        }

        $secondsSinceLastOtp = now()->diffInSeconds($previousOtp->created_at);
        $retryCooldown       = config('foodie.otp.retry_seconds');

        if ($secondsSinceLastOtp < $retryCooldown) {
            $waitSeconds = $retryCooldown - $secondsSinceLastOtp;
            throw new \Exception("Please wait {$waitSeconds} seconds before requesting a new OTP", 429);
        }

        return $this->sendOtp($validated['phone'], $validated['countryCode']);
    }

    /**
     * Sign in via Google ID Token.
     *
     * @throws \Exception
     */
    public function googleSignIn(string $idToken): array
    {
        if (config('foodie.google.mock')) {
            $googleUser = [
                'sub'   => 'google_mock_' . Str::random(8),
                'name'  => 'Mock Google User',
                'email' => 'mock@google.com',
            ];
        } else {
            try {
                $response = Http::get('https://oauth2.googleapis.com/tokeninfo', [
                    'id_token' => $idToken,
                ]);

                if (! $response->successful()) {
                    throw new \Exception('Invalid Google token', 401);
                }

                $googleUser = $response->json();

                if (($googleUser['aud'] ?? '') !== config('foodie.google.client_id')) {
                    throw new \Exception('Invalid Google token audience', 401);
                }
            } catch (\Exception $e) {
                Log::error('[Google Auth] ' . $e->getMessage());
                throw new \Exception($e->getMessage() ?: 'Google authentication failed', $e->getCode() ?: 500);
            }
        }

        return DB::transaction(function () use ($googleUser) {
            $user = null;
            if (! empty($googleUser['email'])) {
                $user = User::where('email', $googleUser['email'])->first();
            }

            if (! $user) {
                $user = User::where('google_id', $googleUser['sub'])->first();
            }

            if (! $user) {
                $user = User::create([
                    'google_id' => $googleUser['sub'],
                    'name'      => $googleUser['name'] ?? 'Google User',
                    'email'     => $googleUser['email'] ?? null,
                ]);
            } else {
                if (empty($user->google_id)) {
                    $user->update(['google_id' => $googleUser['sub']]);
                }
            }

            $isNewUser = $user->wasRecentlyCreated;

            if ($isNewUser) {
                NotificationPreference::create(['user_id' => $user->id]);
            }

            $token        = $user->createToken('auth-token');
            $refreshToken = $user->createToken('refresh-token', ['refresh']);

            return [$isNewUser, $user, $token->plainTextToken, $refreshToken->plainTextToken];
        });
    }

    /**
     * Refresh access token using refresh token string.
     *
     * @throws \Exception
     */
    public function refreshToken(string $refreshTokenStr): array
    {
        if (! $refreshTokenStr) {
            throw new \Exception('Refresh token is required', 400);
        }

        $parts = explode('|', $refreshTokenStr, 2);
        if (count($parts) !== 2) {
            throw new \Exception('Invalid refresh token format', 401);
        }

        $tokenId = $parts[0];
        $token   = PersonalAccessToken::find($tokenId);

        if (! $token || ! hash_equals($token->token, hash('sha256', $parts[1]))) {
            throw new \Exception('Invalid refresh token', 401);
        }

        if (! in_array('refresh', $token->abilities ?? [])) {
            throw new \Exception('Invalid refresh token', 401);
        }

        return DB::transaction(function () use ($token) {
            $user = $token->tokenable;
            $token->delete();

            $newToken        = $user->createToken('auth-token');
            $newRefreshToken = $user->createToken('refresh-token', ['refresh']);

            return [$newToken->plainTextToken, $newRefreshToken->plainTextToken];
        });
    }
}
