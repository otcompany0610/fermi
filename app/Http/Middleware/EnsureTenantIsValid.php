<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $request->route('tenant');

        if (! $tenant || ! Company::where('id', $tenant)->exists()) {
            throw new NotFoundException(__('Not Found.'));
        }

        $request->merge(['company_id' => $tenant]);

        return $next($request);
    }
}
