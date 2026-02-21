<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Products; // ប្រើឈ្មោះ Model របស់អ្នក

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Products::create([
            'name' => 'ផលិតផលតេស្ត ០១',
            'category_id' => 1, // ប្រាកដថាមាន ID នេះក្នុងតារាង categories
            'unit_id' => 1,     // ប្រាកដថាមាន ID នេះក្នុងតារាង units
            'price' => 10.50,
            'qty' => 50,
            'active' => true,
            'desc' => 'ការពិពណ៌នាអំពីផលិតផលតេស្ត',
        ]);

        // អ្នកអាចបន្ថែមច្រើនទៀត...
    }
}
