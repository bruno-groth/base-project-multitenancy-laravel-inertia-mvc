<?php

namespace Database\Factories;

use App\Models\Queue;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Queue>
 */
class QueueFactory extends Factory
{
    protected $model = Queue::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'name' => $this->faker->unique()->words(2, true),
            'rules' => [
                'strategy' => Queue::STRATEGY_ROUND_ROBIN,
                'status_filter' => ['pending'],
            ],
            'max_per_operator' => 10,
            'priority' => 0,
            'is_active' => true,
        ];
    }

    /**
     * Inactive queue.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * High priority queue.
     */
    public function highPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => 2,
            'rules' => [
                'strategy' => Queue::STRATEGY_PRIORITY_VALUE,
                'status_filter' => ['pending', 'in_progress'],
            ],
        ]);
    }
}
