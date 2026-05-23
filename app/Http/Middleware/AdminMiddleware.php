<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!session()->has('admin_id') || !session()->has('admin_email')) {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Please login first');
        }

        return $next($request);
    }
}