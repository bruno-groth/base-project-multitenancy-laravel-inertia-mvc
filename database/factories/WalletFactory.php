<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wallet>
 */
class WalletFactory extends Factory
{
    protected $model = Wallet::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'name' => fake()->words(2, true) . ' Portfolio',
            'code' => fake()->unique()->regexify('[A-Z]{2}[0-9]{4}'),
        ];
    }
}
