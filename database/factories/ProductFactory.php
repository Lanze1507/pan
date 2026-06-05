<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cost = fake()->randomFloat(2, 1.50, 85);
        $price = $cost * fake()->randomFloat(2, 1.45, 2.20);

        return [
            'category_id' => Category::query()->inRandomOrder()->value('id') ?? Category::factory(),
            'name' => fake()->randomElement(['Pan frances', 'Champurrada', 'Concha', 'Cubilete', 'Pastel de tres leches', 'Pan de banano']),
            'sku' => strtoupper(fake()->unique()->bothify('PAN-####')),
            'description' => fake()->sentence(10),
            'price' => round($price, 2),
            'cost' => round($cost, 2),
            'stock' => fake()->numberBetween(8, 120),
            'minimum_stock' => fake()->numberBetween(5, 20),
            'unit' => fake()->randomElement(['unidad', 'docena', 'por libra']),
            'is_active' => true,
        ];
    }
}
