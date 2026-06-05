<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect([
            ['name' => 'Consumidor Final', 'nit' => 'CF', 'phone' => null, 'email' => null, 'address' => 'Ciudad de Guatemala'],
            ['name' => 'Cafe La Sexta', 'nit' => '7854123-6', 'phone' => '2234-8899', 'email' => 'compras@cafelasexta.gt', 'address' => 'Zona 1, Guatemala'],
            ['name' => 'Hotel Vista Clara', 'nit' => '4512789-1', 'phone' => '2365-4411', 'email' => 'eventos@vistaclara.gt', 'address' => 'Antigua Guatemala'],
        ])->each(fn (array $customer) => Customer::updateOrCreate(
            ['nit' => $customer['nit']],
            $customer + ['notes' => null],
        ));

        Customer::factory(12)->create();
    }
}
