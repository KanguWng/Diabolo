<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireTestApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = env('TEST_API_KEY');

        // If no key is configured, keep the endpoints locked down by default.
        if (empty($expected)) {
            return response()->json([
                'ok' => false,
                'error' => 'TEST_API_KEY is not configured on the server.',
            ], 503);
        }

        $provided = $request->header('X-Test-Api-Key')
            ?? $request->query('test_api_key');

        if (!is_string($provided) || !hash_equals($expected, $provided)) {
            return response()->json([
                'ok' => false,
                'error' => 'Unauthorized.',
            ], 401);
        }

        return $next($request);
    }
}
