<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureEmailIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()->email_verified) {
            return response()->json([
                'message' => 'Email not verified'
            ], 403);
        }

        return $next($request);
    }
}
