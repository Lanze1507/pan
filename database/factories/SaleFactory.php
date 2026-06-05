<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sale>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 15, 450);
        $tax = round($subtotal * 0.12, 2);
        $discount = fake()->randomFloat(2, 0, 25);

        return [
            'customer_id' => Customer::factory(),
            'invoice_number' => strtoupper(fake()->unique()->bothify('FAC-######')),
            'sold_at' => fake()->dateTimeBetween('-30 days'),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => max(0, $subtotal + $tax - $discount),
            'payment_method' => fake()->randomElement(['efectivo', 'tarjeta', 'transferencia']),
            'notes' => fake()->optional()->sentence(6),
        ];
    }
}
