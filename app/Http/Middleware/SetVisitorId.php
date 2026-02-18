<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class SetVisitorId
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('visitor_uuid')) {
            session(['visitor_uuid' => Str::uuid()->toString()]);
        }
        return $next($request);
    }
}
