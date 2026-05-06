<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\Contract;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    protected $model = Contact::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['phone', 'email', 'whatsapp']);

        return [
            'tenant_id' => Tenant::factory(),
            'contract_id' => Contract::factory(),
            'type' => $type,
            'value' => match ($type) {
                'phone', 'whatsapp' => fake()->numerify('(##) #####-####'),
                'email' => fake()->safeEmail(),
            },
            'preferred_time' => fake()->optional(0.3)->randomElement(['manhã', 'tarde', 'noite']),
            'is_valid' => true,
        ];
    }

    /**
     * Phone contact.
     */
    public function phone(): static
    {
        return $this->state(fn () => [
            'type' => 'phone',
            'value' => fake()->numerify('(##) #####-####'),
        ]);
    }

    /**
     * Email contact.
     */
    public function email(): static
    {
        return $this->state(fn () => [
            'type' => 'email',
            'value' => fake()->safeEmail(),
        ]);
    }
}
