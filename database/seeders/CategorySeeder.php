<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Pompes', 'slug' => 'pompes', 'color' => '#2563eb', 'icon' => 'pump', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Irrigation', 'slug' => 'irrigation', 'color' => '#16a34a', 'icon' => 'droplet', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Énergie Solaire', 'slug' => 'energie-solaire', 'color' => '#d97706', 'icon' => 'sun', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Électricité Industrielle', 'slug' => 'electricite-industrielle', 'color' => '#7c3aed', 'icon' => 'zap', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Hydraulique', 'slug' => 'hydraulique', 'color' => '#0891b2', 'icon' => 'settings', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Moteurs', 'slug' => 'moteurs', 'color' => '#dc2626', 'icon' => 'cpu', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('categories')->insert($categories);
    }
}