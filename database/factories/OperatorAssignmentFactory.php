<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\OperatorAssignment;
use App\Models\Queue;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OperatorAssignment>
 */
class OperatorAssignmentFactory extends Factory
{
    protected $model = OperatorAssignment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'contract_id' => Contract::factory(),
            'queue_id' => Queue::factory(),
            'assigned_to' => User::factory(),
            'status' => OperatorAssignment::STATUS_ASSIGNED,
            'assigned_at' => now(),
            'released_at' => null,
        ];
    }

    /**
     * Mark as completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OperatorAssignment::STATUS_COMPLETED,
            'released_at' => now(),
        ]);
    }

    /**
     * Mark as released.
     */
    public function released(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OperatorAssignment::STATUS_RELEASED,
            'released_at' => now(),
        ]);
    }
}
