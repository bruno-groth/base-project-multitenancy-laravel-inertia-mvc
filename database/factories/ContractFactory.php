<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contract>
 */
class ContractFactory extends Factory
{
    protected $model = Contract::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $valuePrincipal = fake()->randomFloat(2, 500, 50000);

        return [
            'tenant_id' => Tenant::factory(),
            'wallet_id' => null,
            'client_contract_code' => fake()->unique()->numerify('CC-######'),
            'external_id' => fake()->optional(0.5)->uuid(),
            'reference' => fake()->numerify('20250103####'),
            'cpf_cnpj' => fake()->numerify('###.###.###-##'),
            'debtor_name' => fake()->name(),
            'value_principal' => $valuePrincipal,
            'value_total' => $valuePrincipal * fake()->randomFloat(2, 1.0, 1.5),
            'due_date' => fake()->dateTimeBetween('-2 years', '+6 months'),
            'status' => fake()->randomElement(array_keys(Contract::STATUSES)),
            'assigned_user_id' => null,
            'last_contact_at' => fake()->optional(0.3)->dateTimeBetween('-6 months', 'now'),
            'priority' => fake()->randomElement([0, 0, 0, 1, 2]),
            'metadata' => null,
        ];
    }

    /**
     * Set a specific wallet.
     */
    public function forWallet(Wallet $wallet): static
    {
        return $this->state(fn () => [
            'wallet_id' => $wallet->id,
            'tenant_id' => $wallet->tenant_id,
        ]);
    }

    /**
     * Set an assigned user.
     */
    public function assignedTo(User $user): static
    {
        return $this->state(fn () => [
            'assigned_user_id' => $user->id,
        ]);
    }

    /**
     * Mark as pending.
     */
    public function pending(): static
    {
        return $this->state(fn () => ['status' => Contract::STATUS_PENDING]);
    }

    /**
     * Mark as in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn () => ['status' => Contract::STATUS_IN_PROGRESS]);
    }

    /**
     * High priority.
     */
    public function highPriority(): static
    {
        return $this->state(fn () => ['priority' => 1]);
    }

    /**
     * Urgent priority.
     */
    public function urgent(): static
    {
        return $this->state(fn () => ['priority' => 2]);
    }
}
