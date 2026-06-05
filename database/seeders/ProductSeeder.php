<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['Panes salados', 'Pan frances', 'PAN-FRA-001', 0.75, 0.38, 240, 60, 'unidad'],
            ['Panes salados', 'Baguette artesanal', 'PAN-BAG-002', 12.00, 6.25, 24, 8, 'unidad'],
            ['Panes dulces', 'Concha vainilla', 'PAN-CON-003', 3.50, 1.55, 80, 20, 'unidad'],
            ['Panes dulces', 'Cubilete de queso', 'PAN-CUB-004', 5.00, 2.20, 65, 15, 'unidad'],
            ['Galletas', 'Champurrada grande', 'GAL-CHA-005', 2.00, 0.90, 150, 35, 'unidad'],
            ['Galletas', 'Galleta de avena', 'GAL-AVE-006', 4.00, 1.65, 90, 25, 'unidad'],
            ['Pasteles', 'Pastel tres leches mediano', 'PAS-3LE-007', 145.00, 72.00, 8, 3, 'unidad'],
            ['Pasteles', 'Pie de manzana', 'PAS-PIE-008', 95.00, 46.00, 10, 3, 'unidad'],
            ['Bebidas', 'Cafe americano', 'BEB-CAF-009', 10.00, 3.50, 40, 10, 'unidad'],
            ['Bebidas', 'Chocolate caliente', 'BEB-CHO-010', 12.00, 4.25, 35, 10, 'unidad'],
        ];

        foreach ($products as [$categoryName, $name, $sku, $price, $cost, $stock, $minimumStock, $unit]) {
            $category = Category::where('name', $categoryName)->firstOrFail();
            $product = Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'description' => "Producto de panaderia: {$name}.",
                    'price' => $price,
                    'cost' => $cost,
                    'stock' => $stock,
                    'minimum_stock' => $minimumStock,
                    'unit' => $unit,
                    'is_active' => true,
                ],
            );

            InventoryMovement::updateOrCreate(
                ['product_id' => $product->id, 'reason' => 'Inventario inicial'],
                [
                    'type' => 'entrada',
                    'quantity' => $stock,
                    'stock_before' => 0,
                    'stock_after' => $stock,
                    'reference' => 'INI-2026',
                    'moved_at' => now(),
                ],
            );
        }

        Product::factory(8)->create()->each(function (Product $product): void {
            InventoryMovement::create([
                'product_id' => $product->id,
                'type' => 'entrada',
                'quantity' => $product->stock,
                'stock_before' => 0,
                'stock_after' => $product->stock,
                'reason' => 'Inventario inicial',
                'reference' => 'FAKER',
                'moved_at' => now(),
            ]);
        });
    }
}
