<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tenant>
 */
class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $companyName = fake()->company();
        $slug = Str::slug($companyName);
        $plans = array_keys(Tenant::PLANS);
        $plan = fake()->randomElement($plans);

        return [
            'name' => $companyName,
            'domain' => fake()->domainName(),
            'subdomain' => $slug,
            'slug' => $slug,
            'plan' => $plan,
            'modules' => Tenant::DEFAULT_MODULES[$plan] ?? [],
            'metadata' => [
                'industry' => fake()->randomElement([
                    'Technology', 'Healthcare', 'Finance', 'Education', 
                    'Retail', 'Manufacturing', 'Real Estate', 'Consulting'
                ]),
                'company_size' => fake()->randomElement(['1-10', '11-50', '51-200', '201-500', '500+']),
                'timezone' => fake()->timezone(),
                'locale' => fake()->randomElement(['en', 'pt_BR', 'es', 'fr']),
                'phone' => fake()->phoneNumber(),
                'address' => [
                    'street' => fake()->streetAddress(),
                    'city' => fake()->city(),
                    'state' => fake()->state(),
                    'postal_code' => fake()->postcode(),
                    'country' => fake()->country(),
                ],
            ],
            'is_active' => fake()->boolean(90), // 90% chance of being active
            'plan_expires_at' => fake()->optional(0.7)->dateTimeBetween('now', '+1 year'),
        ];
    }

    /**
     * Indicate that the tenant is on basic plan.
     */
    public function basic(): static
    {
        return $this->state(fn (array $attributes) => [
            'plan' => 'basic',
            'modules' => Tenant::DEFAULT_MODULES['basic'],
        ]);
    }

    /**
     * Indicate that the tenant is on professional plan.
     */
    public function professional(): static
    {
        return $this->state(fn (array $attributes) => [
            'plan' => 'professional',
            'modules' => Tenant::DEFAULT_MODULES['professional'],
        ]);
    }

    /**
     * Indicate that the tenant is on enterprise plan.
     */
    public function enterprise(): static
    {
        return $this->state(fn (array $attributes) => [
            'plan' => 'enterprise',
            'modules' => Tenant::DEFAULT_MODULES['enterprise'],
        ]);
    }

    /**
     * Indicate that the tenant is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the tenant's plan has expired.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'plan_expires_at' => fake()->dateTimeBetween('-1 year', '-1 day'),
        ]);
    }

    /**
     * Indicate that the tenant has a custom domain.
     */
    public function withCustomDomain(): static
    {
        return $this->state(fn (array $attributes) => [
            'domain' => fake()->domainName(),
            'subdomain' => null,
        ]);
    }
}
