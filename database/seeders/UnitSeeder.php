<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    public function run()
    {
        $units = [
            ['name' => 'Unit A', 'note' => 'This is Unit A', 'active' => true],
            ['name' => 'Unit B', 'note' => 'This is Unit B', 'active' => false],
            ['name' => 'Unit C', 'note' => null, 'active' => true],
        ];
        foreach ($units as $unit) { Unit::create($unit); }
    }
}
