<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::all();
        $products = Product::where('is_active', true)->get();

        for ($i = 1; $i <= 8; $i++) {
            $items = $products->random(rand(1, 3))->map(function (Product $product): array {
                $quantity = rand(1, 6);

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'total' => $quantity * (float) $product->price,
                ];
            });

            $subtotal = $items->sum('total');
            $statuses = ['pendiente', 'en_produccion', 'listo'];

            $order = Order::create([
                'customer_id' => $customers->random()->id,
                'order_number' => sprintf('PED-%06d', $i),
                'ordered_at' => now()->subDays(rand(0, 8))->toDateString(),
                'delivery_date' => now()->addDays(rand(1, 12))->toDateString(),
                'status' => $statuses[array_rand($statuses)],
                'subtotal' => $subtotal,
                'deposit' => round($subtotal * 0.35, 2),
                'total' => $subtotal,
                'notes' => $i % 2 === 0 ? 'Pedido especial para evento.' : null,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['total'],
                ]);
            }
        }
    }
}
