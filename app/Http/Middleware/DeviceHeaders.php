<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DeviceHeaders
{
    /**
     * Parse and attach device headers to the request attributes.
     * Non-blocking — missing headers won't reject the request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('device_id', $request->header('X-Device-Id'));
        $request->attributes->set('app_version', $request->header('X-App-Version'));
        $request->attributes->set('platform', $request->header('X-Platform'));

        return $next($request);
    }
}
