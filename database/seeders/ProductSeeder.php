<?php

namespace Database\Seeders;

use App\Data\PortalData;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Produk unggulan Unit Usaha Kampus (termasuk satu produk stok habis).
     */
    public function run(): void
    {
        foreach (PortalData::products() as $product) {
            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                [
                    'name' => $product['name'],
                    'category' => $product['category'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'unit' => $product['unit'],
                    'image' => $product['image'],
                    'status' => $product['status'],
                ]
            );
        }
    }
}
