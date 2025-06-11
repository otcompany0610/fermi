<?php

namespace App\Http\Middleware;

use App\Models\Whitelist;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWhitelist
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $request->route('tenant');

        $ip = $request->ip();

        if (!Whitelist::where('ip_address', $ip)->where('company_id', $tenant)->exists()) {
            throw new AuthorizationException(__('IP') . ' ' . $ip . ' ' . __('Unauthorized'));
        }

        return $next($request);
    }
}
