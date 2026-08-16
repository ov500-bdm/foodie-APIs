<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiSmsService implements SmsServiceInterface
{
    /**
     * Send OTP via the configured SMS API.
     */
    public function sendOtp(string $phone, string $countryCode, string $otp): bool
    {
        $url      = config('foodie.sms.api_url');
        $apiKey   = config('foodie.sms.api_key');
        $senderId = config('foodie.sms.sender_id');

        if (! $url || ! $apiKey) {
            Log::error('[SMS API] Missing SMS_API_URL or SMS_API_KEY in .env');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type'  => 'application/json',
            ])->post($url, [
                'phone'     => $countryCode . $phone,
                'message'   => "Your FoodieGo verification code is: {$otp}. Valid for " . config('foodie.otp.expiry_seconds') . " seconds.",
                'sender_id' => $senderId,
            ]);

            if ($response->successful()) {
                Log::info("[SMS API] OTP sent to {$countryCode}{$phone}");
                return true;
            }

            Log::error("[SMS API] Failed to send OTP: " . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error("[SMS API] Exception: " . $e->getMessage());
            return false;
        }
    }
}
