<?php

namespace Database\Seeders;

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
        // Productos de ejemplo para una tienda o ferretería
        $products = [
            [
                'code' => '001',
                'name' => 'Coca Cola 600ml',
                'description' => 'Refresco Coca Cola 600ml',
                'price' => 15.00,
                'cost' => 10.00,
                'stock' => 50,
                'min_stock' => 10,
            ],
            [
                'code' => '002',
                'name' => 'Pan Bimbo Blanco',
                'description' => 'Pan de caja blanco grande',
                'price' => 35.00,
                'cost' => 28.00,
                'stock' => 20,
                'min_stock' => 5,
            ],
            [
                'code' => '003',
                'name' => 'Aceite 1L',
                'description' => 'Aceite vegetal 1 litro',
                'price' => 45.00,
                'cost' => 35.00,
                'stock' => 8,
                'min_stock' => 10, // Este tiene stock bajo
            ],
            [
                'code' => '004',
                'name' => 'Azúcar 1kg',
                'description' => 'Azúcar refinada bolsa de 1kg',
                'price' => 22.00,
                'cost' => 18.00,
                'stock' => 30,
                'min_stock' => 10,
            ],
            [
                'code' => '005',
                'name' => 'Jabón de tocador',
                'description' => 'Jabón de baño individual',
                'price' => 12.00,
                'cost' => 8.00,
                'stock' => 100,
                'min_stock' => 20,
            ],
            [
                'code' => '006',
                'name' => 'Papel Higiénico 4 rollos',
                'description' => 'Papel higiénico paquete 4 piezas',
                'price' => 28.00,
                'cost' => 22.00,
                'stock' => 3,
                'min_stock' => 15, // Este también tiene stock bajo
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
