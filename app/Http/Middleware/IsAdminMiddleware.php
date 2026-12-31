<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class IsAdminMiddleware
{
    






    public function handle(Request $request, Closure $next)
    {
          if (!Auth::check()) {
            return redirect()->route('admin.loginView')
                ->with('error', 'Please login first.');
        }

        
        if ($request->user()->hasAnyRole(['admin', 'developer', 'vendor'])) {
            return $next($request);
        }

        return redirect()->route('admin.loginView')
            ->with('error', 'Access denied.');
    }
    
}
