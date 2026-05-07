<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Visitor;

class LogVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        Visitor::create([
            'ip'         => $request->ip(),
            'browser'    => $request->userAgent(),
            'method'     => $request->method(),
            'url'        => $request->fullUrl(),
            'visit_time' => now(),
        ]);

        return $next($request);
    }
}
