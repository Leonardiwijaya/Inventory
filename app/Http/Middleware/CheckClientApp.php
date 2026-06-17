<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckClientApp
{
    public function handle(Request $request, Closure $next): Response
    {
        $client = $request->header('X-CLIENT');

        if ($client !== 'mobile-app') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid client',
            ], 403);
        }

        return $next($request);
    }
}
