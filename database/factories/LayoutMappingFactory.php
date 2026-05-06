<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\LayoutMapping;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LayoutMapping>
 */
class LayoutMappingFactory extends Factory
{
    protected $model = LayoutMapping::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'client_id' => Client::factory(),
            'name' => $this->faker->words(3, true) . ' Layout',
            'config' => [
                'type' => 'positional',
                'delimiter' => null,
                'skip_header_lines' => 1,
                'skip_footer_lines' => 1,
                'fields' => [
                    'client_contract_code' => ['start' => 0, 'length' => 20],
                    'cpf_cnpj' => ['start' => 20, 'length' => 14],
                    'debtor_name' => ['start' => 34, 'length' => 40],
                    'value_principal' => ['start' => 74, 'length' => 15, 'decimals' => 2],
                    'value_total' => ['start' => 89, 'length' => 15, 'decimals' => 2],
                    'due_date' => ['start' => 104, 'length' => 8, 'format' => 'dmY'],
                ],
            ],
            'sample' => str_pad('CONT001', 20) . str_pad('12345678901', 14) . str_pad('JOAO DA SILVA', 40) . str_pad('000000000150000', 15) . str_pad('000000000175000', 15) . '15012026',
            'active' => true,
        ];
    }

    /**
     * Indicate that the mapping is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
        ]);
    }

    /**
     * Create a delimited layout mapping (CSV-style).
     */
    public function delimited(): static
    {
        return $this->state(fn (array $attributes) => [
            'config' => [
                'type' => 'delimited',
                'delimiter' => ';',
                'skip_header_lines' => 1,
                'skip_footer_lines' => 0,
                'fields' => [
                    'client_contract_code' => ['column' => 0],
                    'cpf_cnpj' => ['column' => 1],
                    'debtor_name' => ['column' => 2],
                    'value_principal' => ['column' => 3, 'decimals' => 2],
                    'value_total' => ['column' => 4, 'decimals' => 2],
                    'due_date' => ['column' => 5, 'format' => 'dmY'],
                ],
            ],
            'sample' => 'CONT001;12345678901;JOAO DA SILVA;150000;175000;15012026',
        ]);
    }
}
