<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class insertproduct extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'category_id' => 1, // Makanan
                'name' => 'Nasi Goreng',
                'price' => 15000,
                'stock' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2, // Minuman
                'name' => 'Es Teh',
                'price' => 5000,
                'stock' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3, // Snack
                'name' => 'Keripik',
                'price' => 8000,
                'stock' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            ]);
    }
}
