<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect([
            ['name' => 'Panes dulces', 'description' => 'Conchas, cachitos, cubiletes y piezas para refaccion.'],
            ['name' => 'Panes salados', 'description' => 'Pan frances, baguettes, bollos y panes de mesa.'],
            ['name' => 'Pasteles', 'description' => 'Pasteles enteros y porciones para celebraciones.'],
            ['name' => 'Galletas', 'description' => 'Galletas artesanales, champurradas y hojaldras.'],
            ['name' => 'Bebidas', 'description' => 'Cafe, chocolate y bebidas frias.'],
        ])->each(fn (array $category) => Category::updateOrCreate(
            ['name' => $category['name']],
            $category + ['is_active' => true],
        ));
    }
}
