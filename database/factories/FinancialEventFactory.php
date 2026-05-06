<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\FinancialEvent;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FinancialEvent>
 */
class FinancialEventFactory extends Factory
{
    protected $model = FinancialEvent::class;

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
            'type' => FinancialEvent::TYPE_AGREEMENT,
            'amount' => $this->faker->randomFloat(2, 500, 50000),
            'date' => $this->faker->date(),
            'status' => FinancialEvent::STATUS_ACTIVE,
            'metadata' => null,
            'description' => $this->faker->sentence(),
        ];
    }

    /**
     * State: boleto type.
     */
    public function boleto(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => FinancialEvent::TYPE_BOLETO,
            'metadata' => [
                'boleto_number' => $this->faker->numerify('####.####.####.####.####.######'),
                'boleto_url' => 'https://boleto.example.com/' . $this->faker->uuid(),
                'due_date' => now()->addDays(5)->format('Y-m-d'),
                'barcode' => $this->faker->numerify(str_repeat('#', 47)),
            ],
            'description' => 'Boleto gerado para acordo',
        ]);
    }

    /**
     * State: payment type.
     */
    public function payment(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => FinancialEvent::TYPE_PAYMENT,
            'status' => FinancialEvent::STATUS_PAID,
            'description' => 'Pagamento recebido',
        ]);
    }

    /**
     * State: adjustment type.
     */
    public function adjustment(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => FinancialEvent::TYPE_ADJUSTMENT,
            'description' => 'Ajuste manual de valor',
        ]);
    }

    /**
     * State: cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => FinancialEvent::STATUS_CANCELLED,
        ]);
    }
}
