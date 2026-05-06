<?php

namespace App\Http\Controllers;

use App\Http\Requests\TenantRequest;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class TenantController extends Controller
{
    /**
     * Display a listing of tenants.
     */
    public function index(): Response
    {
        $tenants = Tenant::query()
            ->withCount('users')
            ->latest()
            ->paginate(15);

        return Inertia::render('Admin/Tenants/Index', [
            'tenants' => $tenants,
        ]);
    }

    /**
     * Show the form for creating a new tenant.
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Tenants/Create', [
            'plans' => Tenant::PLANS,
        ]);
    }

    /**
     * Store a newly created tenant.
     */
    public function store(TenantRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->mergeFeatureModules($data);

        // Set default modules based on plan (only plan-level limits)
        if (empty($data['modules'])) {
            $data['modules'] = Tenant::DEFAULT_MODULES[$data['plan']] ?? [];
        }

        Tenant::create($data);

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Tenant created successfully.');
    }

    /**
     * Show the form for editing the specified tenant.
     */
    public function edit(Tenant $tenant): Response
    {
        $tenant->loadCount('users');

        return Inertia::render('Admin/Tenants/Edit', [
            'tenant' => $tenant,
            'plans' => Tenant::PLANS,
        ]);
    }

    /**
     * Update the specified tenant.
     */
    public function update(TenantRequest $request, Tenant $tenant): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->mergeFeatureModules($data, $tenant->modules ?? []);

        $tenant->update($data);

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Tenant updated successfully.');
    }

    /**
     * Merge feature module toggles (modules_financeiro, etc.) into the modules JSON.
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $existingModules
     * @return array<string, mixed>
     */
    private function mergeFeatureModules(array $data, array $existingModules = []): array
    {
        $modules = $data['modules'] ?? $existingModules;

        foreach (Tenant::FEATURE_MODULES as $key => $label) {
            $fieldName = 'modules_' . $key;
            $modules[$key] = (bool) ($data[$fieldName] ?? false);
            unset($data[$fieldName]);
        }

        $data['modules'] = $modules;

        return $data;
    }

    /**
     * Remove the specified tenant.
     */
    public function destroy(Tenant $tenant): RedirectResponse
    {
        // Prevent deleting tenant with users (bypass TenantScope)
        if ($tenant->users()->withoutGlobalScopes()->where('tenant_id', $tenant->id)->count() > 0) {
            return redirect()
                ->route('admin.tenants.index')
                ->with('error', 'Cannot delete a tenant that has users.');
        }

        $tenant->delete();

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Tenant deleted successfully.');
    }
}
