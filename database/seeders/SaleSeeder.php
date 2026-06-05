<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 5)->get();

        for ($i = 1; $i <= 10; $i++) {
            $items = $products->random(rand(2, 4))->map(function (Product $product): array {
                $quantity = rand(1, min(8, max(1, $product->stock - 1)));

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'total' => $quantity * (float) $product->price,
                ];
            });

            $subtotal = $items->sum('total');
            $tax = round($subtotal * 0.12, 2);
            $discount = $i % 4 === 0 ? 5 : 0;
            $methods = ['efectivo', 'tarjeta', 'transferencia'];

            $sale = Sale::create([
                'customer_id' => $customers->random()->id,
                'invoice_number' => sprintf('FAC-%06d', $i),
                'sold_at' => now()->subDays(rand(0, 15))->toDateString(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $subtotal + $tax - $discount,
                'payment_method' => $methods[array_rand($methods)],
                'notes' => null,
            ]);

            foreach ($items as $item) {
                $product = $item['product'];
                $stockBefore = $product->stock;
                $stockAfter = max(0, $stockBefore - $item['quantity']);

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['total'],
                ]);

                $product->update(['stock' => $stockAfter]);
                InventoryMovement::create([
                    'product_id' => $product->id,
                    'type' => 'salida',
                    'quantity' => $item['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reason' => 'Venta',
                    'reference' => $sale->invoice_number,
                    'moved_at' => $sale->sold_at,
                ]);
            }
        }
    }
}
