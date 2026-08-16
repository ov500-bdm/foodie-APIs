<?php

namespace App\Providers;

use App\Services\Sms\ApiSmsService;
use App\Services\Sms\DevSmsService;
use App\Services\Sms\SmsServiceInterface;
use Illuminate\Support\ServiceProvider;

class SmsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SmsServiceInterface::class, function () {
            return match (config('foodie.sms.provider')) {
                'api'   => new ApiSmsService(),
                default => new DevSmsService(),
            };
        });
    }
}
