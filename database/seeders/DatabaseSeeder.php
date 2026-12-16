<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin', 'password' => Hash::make('password'), 'role' => 'admin',
        ]);
        User::updateOrCreate(['email' => 'viewer@example.com'], [
            'name' => 'Viewer', 'password' => Hash::make('password'), 'role' => 'viewer',
        ]);

        $samples = [
            ['LAP-001', 'Laptop Kantor Lenovo', 'Elektronik', true],
            ['PRN-001', 'Printer Epson L3210', 'Elektronik', true],
            ['MEJ-001', 'Meja Kerja 120cm', 'Furnitur', true],
            ['KRS-001', 'Kursi Ergonomis', 'Furnitur', false],
            ['RTR-001', 'Router Mikrotik', 'Jaringan', true],
        ];
        foreach ($samples as [$code, $name, $cat, $active]) {
            Equipment::firstOrCreate(['code' => $code], [
                'name' => $name,
                'category_id' => Category::where('name', $cat)->value('id'),
                'is_active' => $active,
            ]);
        }
    }
}
