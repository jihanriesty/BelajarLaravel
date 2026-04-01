<?php

namespace Database\Seeders;

use App\Models\category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class insertcategory extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        category::create([
            'category_name' => 'makan'
        ]);

        category::create([
            'category_name' => 'minum'
        ]);

        category::create([
            'category_name' => 'snack'
        ]);
    }
}
