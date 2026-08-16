<?php

namespace App\Services\Sms;

interface SmsServiceInterface
{
    /**
     * Send an OTP to the given phone number.
     *
     * @return bool Whether the OTP was sent successfully.
     */
    public function sendOtp(string $phone, string $countryCode, string $otp): bool;
}
