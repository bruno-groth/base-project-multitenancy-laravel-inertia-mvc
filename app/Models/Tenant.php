<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Multitenancy\Models\Tenant as BaseTenant;

class Tenant extends BaseTenant
{
    use HasFactory;

    protected $fillable = [
        'name',
        'domain',
        'subdomain',
        'slug',
        'plan',
        'modules',
        'metadata',
        'is_active',
        'plan_expires_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'modules' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean',
        'plan_expires_at' => 'datetime',
    ];

    /**
     * Available feature modules that can be toggled per tenant.
     * Customize these to match your application's feature set.
     */
    public const FEATURE_MODULES = [
        'analytics'        => 'Analytics & Reports',
        'api_access'       => 'API Access',
        'advanced_features'=> 'Advanced Features',
    ];

    /**
     * Available subscription plans.
     */
    public const PLANS = [
        'basic'        => 'Basic Plan',
        'professional' => 'Professional Plan',
        'enterprise'   => 'Enterprise Plan',
    ];

    /**
     * Default modules for each plan.
     * Customize these limits and feature flags per plan.
     */
    public const DEFAULT_MODULES = [
        'basic' => [
            'max_users'         => 5,
            'support'           => 'email',
            'custom_branding'   => false,
            'api_access'        => false,
            'analytics'         => false,
            'advanced_features' => false,
        ],
        'professional' => [
            'max_users'         => 25,
            'support'           => 'priority',
            'custom_branding'   => true,
            'api_access'        => true,
            'analytics'         => true,
            'advanced_features' => false,
        ],
        'enterprise' => [
            'max_users'         => -1, // unlimited
            'support'           => 'dedicated',
            'custom_branding'   => true,
            'api_access'        => true,
            'analytics'         => true,
            'advanced_features' => true,
        ],
    ];

    /**
     * Get the database name for this tenant.
     * Since we're using single-database mode, return null.
     */
    public function getDatabaseName(): string
    {
        return config('database.default');
    }

    /**
     * Make this tenant the current tenant.
     */
    public function makeCurrent(): static
    {
        app()->forgetInstance('currentTenant');
        app()->instance('currentTenant', $this);
        
        return $this;
    }

    /**
     * Check if this tenant is the current tenant.
     */
    public function isCurrent(): bool
    {
        return optional(app('currentTenant'))->id === $this->id;
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Check if tenant has a specific module.
     */
    public function hasModule(string $module): bool
    {
        return isset($this->modules[$module]) && $this->modules[$module];
    }

    /**
     * Get module value or default.
     */
    public function getModule(string $module, $default = null)
    {
        return $this->modules[$module] ?? $default;
    }

    /**
     * Check if plan has expired.
     */
    public function isPlanExpired(): bool
    {
        return $this->plan_expires_at && $this->plan_expires_at->isPast();
    }

    /**
     * Check if tenant is active and plan hasn't expired.
     */
    public function isOperational(): bool
    {
        return $this->is_active && !$this->isPlanExpired();
    }

    /**
     * Get plan display name.
     */
    public function getPlanDisplayName(): string
    {
        return self::PLANS[$this->plan] ?? ucfirst($this->plan);
    }

    /**
     * Relationship: Users belonging to this tenant.
     */
    public function users()
    {
        return $this->hasMany(\App\Models\User::class);
    }

    /**
     * Boot method to set default modules when creating tenant.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tenant) {
            // Set default modules if not provided
            if (empty($tenant->modules) && isset(self::DEFAULT_MODULES[$tenant->plan])) {
                $tenant->modules = self::DEFAULT_MODULES[$tenant->plan];
            }

            // Set default metadata if not provided
            if (empty($tenant->metadata)) {
                $tenant->metadata = [
                    'created_by' => auth()->id() ?? null,
                    'timezone' => config('app.timezone'),
                    'locale' => config('app.locale'),
                ];
            }
        });
    }
}
