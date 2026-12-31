<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsDeveloperMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.loginView')->with('error', 'Please login first.');
        }

        if ($request->user()->hasRole('developer')) {
            return $next($request);
        }

        abort(403, 'Access restricted to developers.');
    }
}
