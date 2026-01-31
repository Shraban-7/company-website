<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $this->saveCategories();
        $this->saveProducts();
    }

    private function saveCategories()
    {
        $categories = ['Web Development', 'App Development', 'UI/UX', 'Graphic Design', 'SEO', 'Digital Marketing'];

        foreach ($categories as $category) {
            ProductCategory::create(['name' => $category]);
        }
    }

    private function saveProducts()
    {
        $products = [
            [
                'category_id' => 2,
                'title' => 'TallyKhata',
                'description' => 'Digital Financial Records',
                'short_description' => 'Digital Financial Records',
                'banner' => 'products/tallykhata.png',
                'link' => 'https://tallykhata.slashsofttech.xyz',
            ]
        ];

        foreach($products as $product) {
            Product::create($product);
        }
    }
}
