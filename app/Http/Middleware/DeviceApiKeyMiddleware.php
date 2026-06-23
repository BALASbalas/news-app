<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class DeviceApiKeyMiddleware
{
    /**
     * The expected API key stored in .env: DEVICE_API_KEY
     *
     * ESP8266 should send the key as:
     *   - Header: X-API-Key
     *   - Or form-data/JSON field: api_key
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = env('DEVICE_API_KEY');

        // If no key is configured, skip middleware (security opt-in)
        if (empty($expectedKey)) {
            Log::warning('DEVICE_API_KEY not set in .env — device API key check is disabled.');
            return $next($request);
        }

        // Check header first, then fallback to request input
        $providedKey = $request->header('X-API-Key', $request->input('api_key'));

        if (! hash_equals($expectedKey, (string) $providedKey)) {
            Log::warning('Unauthorized device API access attempt.', [
                'ip' => $request->ip(),
                'provided_key' => substr((string) $providedKey, 0, 8),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthorized. Invalid or missing API key.',
            ], 401);
        }

        return $next($request);
    }
}