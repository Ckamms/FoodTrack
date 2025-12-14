<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to continue.');
        }

        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            // Log the unauthorized access attempt
            Log::warning('Unauthorized access attempt', [
                'user_id' => auth()->id(),
                'user_email' => auth()->user()->email,
                'user_role' => auth()->user()->role,
                'attempted_url' => $request->fullUrl(),
                'ip_address' => $request->ip(),
            ]);

            // Return 403 Forbidden response
            abort(403, 'Access Denied. Administrator privileges required.');
        }

        return $next($request);
    }
}