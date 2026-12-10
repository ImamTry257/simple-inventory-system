<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'sku' => 'EL-001',
                'name' => 'Laptop ASUS Vivobook 14',
                'category' => 'Elektronik',
                'price' => 8500000,
                'stock' => 12,
                'description' => 'Laptop kerja 14 inci',
            ],
            [
                'sku' => 'EL-002',
                'name' => 'Mouse Wireless Logitech',
                'category' => 'Elektronik',
                'price' => 250000,
                'stock' => 4,
                'description' => 'Mouse wireless',
            ],
            [
                'sku' => 'ATK-001',
                'name' => 'Kertas A4 80gsm',
                'category' => 'ATK',
                'price' => 55000,
                'stock' => 50,
                'description' => 'Kertas HVS A4 80gsm (1 rim)',
            ],
            [
                'sku' => 'ATK-002',
                'name' => 'Pulpen Gel Hitam',
                'category' => 'ATK',
                'price' => 5000,
                'stock' => 3,
                'description' => 'Pulpen gel tinta hitam',
            ],
            [
                'sku' => 'FR-001',
                'name' => 'Kursi Kantor Ergonomis',
                'category' => 'Furnitur',
                'price' => 1250000,
                'stock' => 8,
                'description' => 'Kursi kantor adjustable',
            ],
            [
                'sku' => 'AKS-001',
                'name' => 'USB Hub 4 Port',
                'category' => 'Aksesoris',
                'price' => 120000,
                'stock' => 0,
                'description' => 'USB hub 4 port USB 3.0',
            ],
        ];

        foreach ($products as $data) {
            $category = Category::where('name', $data['category'])->firstOrFail();

            Product::updateOrCreate(
                ['sku' => $data['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                    'description' => $data['description'],
                ]
            );
        }
    }
}
