<?php
// ProductSeeder
namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::factory(20)->create()->each(function ($product) {
            ProductImage::factory(2)->create(['product_id' => $product->id]);
        });
    }
}
