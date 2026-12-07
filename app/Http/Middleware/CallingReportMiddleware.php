<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CallingReportMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->canViewCallingReport()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Access Denied: You do not have permission to view the Staff Calling Report.');
        }

        return $next($request);
    }
}
