<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Products;
use App\Models\Category;
use App\Models\Unit;
use App\Models\StockIn;

class PurchaseSeeder extends Seeder
{
    public function run()
    {
        $category = Category::create(['name' => 'Sample Category', 'active' => true]);
        $unit = Unit::create(['name' => 'Piece']);

        $product = Products::create([
            'name' => 'Product A',
            'desc' => 'Sample product',
            'price' => 10.00,
            'qty' => 0,
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'active' => true,
            'image' => null
        ]);

        StockIn::create([
            'product_id' => $product->id,
            'quantity' => 100,
            'date' => '2025-08-30',
            'cost' => 500.00,
            'description' => 'Purchased from supplier'
        ]);

        $product->increment('qty', 100);
    }
}
