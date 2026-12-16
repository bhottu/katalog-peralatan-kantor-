<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Elektronik', 'Furnitur', 'Alat Tulis', 'Jaringan', 'Perlengkapan Umum'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
