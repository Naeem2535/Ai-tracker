<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Str;

class VisitorTracker
{
    public function handle($request, Closure $next)
    {
        if (!session()->has('visitor_uuid')) {
            session(['visitor_uuid' => Str::uuid()->toString()]);
        }

        return $next($request);
    }
}
