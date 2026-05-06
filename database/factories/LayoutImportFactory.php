<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\LayoutImport;
use App\Models\LayoutMapping;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LayoutImport>
 */
class LayoutImportFactory extends Factory
{
    protected $model = LayoutImport::class;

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
            'layout_mapping_id' => LayoutMapping::factory(),
            'file_path' => 'imports/' . $this->faker->uuid() . '.txt',
            'original_filename' => 'remessa_' . $this->faker->date('Ymd') . '.txt',
            'status' => LayoutImport::STATUS_PENDING,
            'total_rows' => 0,
            'imported_rows' => 0,
            'error_rows' => 0,
            'duplicate_rows' => 0,
            'error_log' => null,
            'started_at' => null,
            'completed_at' => null,
        ];
    }

    /**
     * Set import as completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LayoutImport::STATUS_COMPLETED,
            'total_rows' => $total = $this->faker->numberBetween(50, 500),
            'imported_rows' => (int) ($total * 0.9),
            'error_rows' => (int) ($total * 0.05),
            'duplicate_rows' => (int) ($total * 0.05),
            'started_at' => now()->subMinutes(5),
            'completed_at' => now(),
        ]);
    }

    /**
     * Set import as processing.
     */
    public function processing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LayoutImport::STATUS_PROCESSING,
            'started_at' => now()->subMinutes(2),
        ]);
    }

    /**
     * Set import as failed.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LayoutImport::STATUS_FAILED,
            'error_log' => 'Parse error on line 15: Invalid CPF format',
            'started_at' => now()->subMinutes(3),
            'completed_at' => now(),
        ]);
    }
}
