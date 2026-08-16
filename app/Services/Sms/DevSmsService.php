<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;

class DevSmsService implements SmsServiceInterface
{
    /**
     * In dev mode, just log the OTP — never actually send an SMS.
     */
    public function sendOtp(string $phone, string $countryCode, string $otp): bool
    {
        Log::info("📱 [DEV SMS] OTP for {$countryCode}{$phone}: {$otp}");

        return true;
    }
}
