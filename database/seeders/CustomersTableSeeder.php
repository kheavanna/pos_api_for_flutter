<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('customers')->insert([
            [
                'first_name' => 'Sok',
                'last_name' => 'Pich',
                'email' => 'sok.pich@example.com',
                'phone' => '012345678',
                'address' => 'Phnom Penh, Cambodia',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Srey',
                'last_name' => 'Leak',
                'email' => 'srey.leak@example.com',
                'phone' => '098765432',
                'address' => 'Siem Reap, Cambodia',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
