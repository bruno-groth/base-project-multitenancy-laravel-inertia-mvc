<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;
use Spatie\Multitenancy\Models\Tenant;

class TenantScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $currentTenant = app('currentTenant');
        
        if ($currentTenant) {
            $builder->where($model->getTable() . '.tenant_id', $currentTenant->id);
        }
    }

    /**
     * Extend the query builder with the needed functions.
     */
    public function extend(Builder $builder): void
    {
        foreach ($this->getExtensions() as $extension) {
            $this->{"add{$extension}"}($builder);
        }
    }

    /**
     * Get the extensions that should be added to the builder.
     */
    protected function getExtensions(): array
    {
        return ['WithoutTenant', 'WithTenant', 'OnlyTenant'];
    }

    /**
     * Add the without-tenant extension to the builder.
     */
    protected function addWithoutTenant(Builder $builder): void
    {
        $builder->macro('withoutTenant', function (Builder $builder) {
            return $builder->withoutGlobalScope($this);
        });
    }

    /**
     * Add the with-tenant extension to the builder.
     */
    protected function addWithTenant(Builder $builder): void
    {
        $builder->macro('withTenant', function (Builder $builder, $tenantId = null) {
            $tenantId = $tenantId ?: app('currentTenant')?->id;
            
            return $builder->withoutGlobalScope($this)->where('tenant_id', $tenantId);
        });
    }

    /**
     * Add the only-tenant extension to the builder.
     */
    protected function addOnlyTenant(Builder $builder): void
    {
        $builder->macro('onlyTenant', function (Builder $builder, $tenantId) {
            return $builder->withoutGlobalScope($this)->where('tenant_id', $tenantId);
        });
    }
}