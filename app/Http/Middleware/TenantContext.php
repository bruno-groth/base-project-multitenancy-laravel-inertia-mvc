<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $this->resolveTenant($request);
        
        if ($tenant) {
            $tenant->makeCurrent();
        }

        return $next($request);
    }

    /**
     * Resolve tenant from the request.
     */
    protected function resolveTenant(Request $request): ?Tenant
    {
        // Try to get tenant from subdomain
        $host = $request->getHost();
        if ($tenant = $this->getTenantFromDomain($host)) {
            return $tenant;
        }

        // Try to get tenant from route parameter
        if ($request->route() && $request->route()->parameter('tenant')) {
            return Tenant::where('slug', $request->route()->parameter('tenant'))->first();
        }

        // Try to get tenant from header (useful for API)
        if ($tenantId = $request->header('X-Tenant-ID')) {
            return Tenant::find($tenantId);
        }

        // Try to get tenant from session (useful for web interface)
        if ($tenantId = $request->session()->get('tenant_id')) {
            return Tenant::find($tenantId);
        }

        return null;
    }

    /**
     * Get tenant from domain/subdomain.
     */
    protected function getTenantFromDomain(string $domain): ?Tenant
    {
        return Tenant::where('domain', $domain)->first();
    }
}
