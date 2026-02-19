<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Products;
use App\Models\StockIn;
use App\Models\StockOut;

class StockMovementSeeder extends Seeder
{
    public function run()
    {
        // Ensure a category and product exist
        $category = \App\Models\Category::create(['name' => 'Sample Category', 'active' => true]);
        $product = Products::create([
            'name' => 'Product A',
            'category_id' => $category->id,
            'price' => 10.00,
            'active' => true
        ]);

        // Sample stock-in
        StockIn::create([
            'product_id' => $product->id,
            'quantity' => 100,
            'date' => '2025-08-30',
            'description' => 'Received from supplier'
        ]);

        // Sample stock-out
        StockOut::create([
            'product_id' => $product->id,
            'quantity' => 20,
            'date' => '2025-08-30',
            'description' => 'Sold to customer'
        ]);
    }
}
