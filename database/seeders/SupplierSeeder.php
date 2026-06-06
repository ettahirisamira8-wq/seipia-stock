<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['name' => 'GRUNDFOS Maroc', 'email' => 'contact@grundfos.ma', 'phone' => '0522-441100', 'city' => 'Casablanca', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'PEDROLLO Maroc', 'email' => 'info@pedrollo.ma', 'phone' => '0522-302020', 'city' => 'Casablanca', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'IRRITEC Maroc', 'email' => 'contact@irritec.ma', 'phone' => '0528-765432', 'city' => 'Agadir', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'SUNPOWER Solar', 'email' => 'info@sunpower.ma', 'phone' => '0522-889900', 'city' => 'Casablanca', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'SCHNEIDER Electric', 'email' => 'maroc@schneider.com', 'phone' => '0522-775566', 'city' => 'Casablanca', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'LOCAL HYDRAULIQUE', 'email' => 'contact@localhydro.ma', 'phone' => '0528-112233', 'city' => 'Ouled Teima', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('suppliers')->insert($suppliers);
    }
}