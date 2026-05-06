<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Interaction;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Interaction>
 */
class InteractionFactory extends Factory
{
    protected $model = Interaction::class;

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
            'user_id' => User::factory(),
            'channel' => fake()->randomElement(array_keys(Interaction::CHANNELS)),
            'outcome' => fake()->randomElement(array_keys(Interaction::OUTCOMES)),
            'notes' => fake()->optional(0.7)->sentence(),
            'call_duration_seconds' => fake()->optional(0.5)->numberBetween(10, 600),
            'recorded_file_path' => null,
        ];
    }
}
