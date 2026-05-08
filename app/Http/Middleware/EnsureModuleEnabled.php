<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleEnabled
{
    /**
     * Handle an incoming request.
     *
     * Checks if the current tenant has the specified module enabled.
     * If not, redirects to the CTA (upgrade/contact) page.
     *
     * Usage in routes: ->middleware('module:analytics')
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $module  The module key to check (e.g. 'analytics', 'advanced_features')
     */
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $tenant = app('currentTenant');

        if (! $tenant || ! $tenant->hasModule($module)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'This module is not enabled on your plan.',
                    'module' => $module,
                ], 403);
            }

            return redirect()->route('modules.cta', ['module' => $module]);
        }

        return $next($request);
    }
}
