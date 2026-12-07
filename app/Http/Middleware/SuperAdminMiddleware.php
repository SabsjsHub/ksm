<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->isSuperAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Access Denied: Super Admin privileges required.'], 403);
            }

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Access Denied: Only Super Admin can perform edits or manage user accounts.');
        }

        return $next($request);
    }
}
