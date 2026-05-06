<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    /**
     * Display the SaaS admin (landlord) dashboard.
     *
     * Shows cross-tenant stats for the SaaS owner.
     */
    public function __invoke(Request $request): Response
    {
        $tenants = Tenant::query()
            ->withCount('users')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get()
            ->map(fn (Tenant $tenant) => [
                'id'            => $tenant->id,
                'name'          => $tenant->name,
                'slug'          => $tenant->slug,
                'domain'        => $tenant->domain,
                'plan'          => $tenant->plan,
                'plan_display'  => $tenant->getPlanDisplayName(),
                'is_active'     => $tenant->is_active,
                'users_count'   => $tenant->users_count,
                'created_at'    => $tenant->created_at?->toDateString(),
            ]);

        $stats = [
            'total_tenants'  => Tenant::count(),
            'active_tenants' => Tenant::where('is_active', true)->count(),
            'total_users'    => User::withoutGlobalScopes()->count(),
        ];

        return Inertia::render('Admin/Dashboard', [
            'tenants' => $tenants,
            'stats'   => $stats,
        ]);
    }
}
