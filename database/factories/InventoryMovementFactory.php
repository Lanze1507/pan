<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InventoryMovement>
 */
class InventoryMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $stockBefore = fake()->numberBetween(10, 100);
        $quantity = fake()->numberBetween(1, 20);
        $type = fake()->randomElement(['entrada', 'salida', 'ajuste']);

        return [
            'product_id' => Product::factory(),
            'type' => $type,
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $type === 'salida' ? max(0, $stockBefore - $quantity) : $stockBefore + $quantity,
            'reason' => fake()->randomElement(['Produccion diaria', 'Venta mostrador', 'Ajuste de inventario', 'Merma']),
            'reference' => fake()->optional()->bothify('REF-####'),
            'moved_at' => fake()->dateTimeBetween('-30 days'),
        ];
    }
}
