<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 50, 800);
        $deposit = fake()->randomFloat(2, 0, $subtotal / 2);

        return [
            'customer_id' => Customer::factory(),
            'order_number' => strtoupper(fake()->unique()->bothify('PED-######')),
            'ordered_at' => fake()->dateTimeBetween('-20 days', 'now'),
            'delivery_date' => fake()->dateTimeBetween('now', '+20 days'),
            'status' => fake()->randomElement(['pendiente', 'en_produccion', 'listo', 'entregado']),
            'subtotal' => $subtotal,
            'deposit' => $deposit,
            'total' => $subtotal,
            'notes' => fake()->optional()->sentence(8),
        ];
    }
}
