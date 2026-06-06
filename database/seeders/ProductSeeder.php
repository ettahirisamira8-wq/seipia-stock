<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // POMPES (category_id: 1, supplier_id: 1 ou 2)
            ['name' => 'Pompe immergée 4"', 'sku' => 'PMP-IMM-4', 'category_id' => 1, 'supplier_id' => 1, 'purchase_price' => 1800, 'selling_price' => 2400, 'quantity' => 15, 'min_stock' => 3, 'unit' => 'unité', 'active' => true],
            ['name' => 'Pompe immergée 6"', 'sku' => 'PMP-IMM-6', 'category_id' => 1, 'supplier_id' => 1, 'purchase_price' => 3200, 'selling_price' => 4200, 'quantity' => 8, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Pompe horizontale', 'sku' => 'PMP-HOR-01', 'category_id' => 1, 'supplier_id' => 2, 'purchase_price' => 2200, 'selling_price' => 2900, 'quantity' => 10, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Pompe verticale', 'sku' => 'PMP-VER-01', 'category_id' => 1, 'supplier_id' => 2, 'purchase_price' => 2500, 'selling_price' => 3300, 'quantity' => 6, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Pompe monobloc', 'sku' => 'PMP-MON-01', 'category_id' => 1, 'supplier_id' => 1, 'purchase_price' => 1500, 'selling_price' => 2000, 'quantity' => 12, 'min_stock' => 3, 'unit' => 'unité', 'active' => true],
            ['name' => 'Pompe submersible eaux usées', 'sku' => 'PMP-SUB-EU', 'category_id' => 1, 'supplier_id' => 2, 'purchase_price' => 2800, 'selling_price' => 3700, 'quantity' => 5, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Surpresseur', 'sku' => 'PMP-SUP-01', 'category_id' => 1, 'supplier_id' => 1, 'purchase_price' => 1200, 'selling_price' => 1600, 'quantity' => 9, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],

            // IRRIGATION (category_id: 2, supplier_id: 3)
            ['name' => 'Tuyau PEHD 16mm', 'sku' => 'IRR-TUY-16', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 0.80, 'selling_price' => 1.20, 'quantity' => 5000, 'min_stock' => 500, 'unit' => 'mètre', 'active' => true],
            ['name' => 'Tuyau PEHD 32mm', 'sku' => 'IRR-TUY-32', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 1.50, 'selling_price' => 2.20, 'quantity' => 3000, 'min_stock' => 300, 'unit' => 'mètre', 'active' => true],
            ['name' => 'Tuyau PEHD 63mm', 'sku' => 'IRR-TUY-63', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 3.20, 'selling_price' => 4.50, 'quantity' => 2000, 'min_stock' => 200, 'unit' => 'mètre', 'active' => true],
            ['name' => 'Goutteur 2L/h', 'sku' => 'IRR-GOU-2L', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 0.50, 'selling_price' => 0.80, 'quantity' => 10000, 'min_stock' => 1000, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Goutteur 4L/h', 'sku' => 'IRR-GOU-4L', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 0.60, 'selling_price' => 0.90, 'quantity' => 8000, 'min_stock' => 1000, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Vanne PVC 1"', 'sku' => 'IRR-VAN-1', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 35, 'selling_price' => 55, 'quantity' => 150, 'min_stock' => 20, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Filtre à sable', 'sku' => 'IRR-FIL-SAB', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 850, 'selling_price' => 1200, 'quantity' => 12, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Filtre à disque', 'sku' => 'IRR-FIL-DIS', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 420, 'selling_price' => 600, 'quantity' => 20, 'min_stock' => 3, 'unit' => 'unité', 'active' => true],
            ['name' => 'Raccord union PE 32mm', 'sku' => 'IRR-RAC-32', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 8, 'selling_price' => 14, 'quantity' => 500, 'min_stock' => 50, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Coude PE 63mm', 'sku' => 'IRR-COU-63', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 18, 'selling_price' => 28, 'quantity' => 300, 'min_stock' => 30, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Té PE 63mm', 'sku' => 'IRR-TE-63', 'category_id' => 2, 'supplier_id' => 3, 'purchase_price' => 22, 'selling_price' => 35, 'quantity' => 250, 'min_stock' => 25, 'unit' => 'pièce', 'active' => true],

            // ÉNERGIE SOLAIRE (category_id: 3, supplier_id: 4)
            ['name' => 'Panneau solaire 450W', 'sku' => 'SOL-PAN-450', 'category_id' => 3, 'supplier_id' => 4, 'purchase_price' => 1100, 'selling_price' => 1500, 'quantity' => 40, 'min_stock' => 5, 'unit' => 'unité', 'active' => true],
            ['name' => 'Panneau solaire 550W', 'sku' => 'SOL-PAN-550', 'category_id' => 3, 'supplier_id' => 4, 'purchase_price' => 1400, 'selling_price' => 1900, 'quantity' => 30, 'min_stock' => 5, 'unit' => 'unité', 'active' => true],
            ['name' => 'Onduleur solaire 5KW', 'sku' => 'SOL-OND-5K', 'category_id' => 3, 'supplier_id' => 4, 'purchase_price' => 3500, 'selling_price' => 4800, 'quantity' => 10, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Onduleur solaire 10KW', 'sku' => 'SOL-OND-10K', 'category_id' => 3, 'supplier_id' => 4, 'purchase_price' => 6500, 'selling_price' => 8800, 'quantity' => 6, 'min_stock' => 1, 'unit' => 'unité', 'active' => true],
            ['name' => 'Batterie solaire 200Ah', 'sku' => 'SOL-BAT-200', 'category_id' => 3, 'supplier_id' => 4, 'purchase_price' => 1800, 'selling_price' => 2400, 'quantity' => 20, 'min_stock' => 4, 'unit' => 'unité', 'active' => true],
            ['name' => 'Contrôleur solaire MPPT', 'sku' => 'SOL-CTR-MPPT', 'category_id' => 3, 'supplier_id' => 4, 'purchase_price' => 650, 'selling_price' => 900, 'quantity' => 15, 'min_stock' => 3, 'unit' => 'unité', 'active' => true],
            ['name' => 'Support panneau solaire', 'sku' => 'SOL-SUP-01', 'category_id' => 3, 'supplier_id' => 4, 'purchase_price' => 280, 'selling_price' => 420, 'quantity' => 50, 'min_stock' => 5, 'unit' => 'unité', 'active' => true],

            // ÉLECTRICITÉ INDUSTRIELLE (category_id: 4, supplier_id: 5)
            ['name' => 'Armoire électrique IP65', 'sku' => 'ELC-ARM-IP65', 'category_id' => 4, 'supplier_id' => 5, 'purchase_price' => 1200, 'selling_price' => 1700, 'quantity' => 8, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Coffret commande pompe', 'sku' => 'ELC-COF-PMP', 'category_id' => 4, 'supplier_id' => 5, 'purchase_price' => 850, 'selling_price' => 1200, 'quantity' => 12, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Disjoncteur triphasé 32A', 'sku' => 'ELC-DIS-32', 'category_id' => 4, 'supplier_id' => 5, 'purchase_price' => 180, 'selling_price' => 260, 'quantity' => 50, 'min_stock' => 10, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Contacteur 25A', 'sku' => 'ELC-CON-25', 'category_id' => 4, 'supplier_id' => 5, 'purchase_price' => 120, 'selling_price' => 180, 'quantity' => 60, 'min_stock' => 10, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Relais thermique', 'sku' => 'ELC-REL-TH', 'category_id' => 4, 'supplier_id' => 5, 'purchase_price' => 95, 'selling_price' => 145, 'quantity' => 45, 'min_stock' => 10, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Câble électrique 3x2.5mm', 'sku' => 'ELC-CAB-325', 'category_id' => 4, 'supplier_id' => 5, 'purchase_price' => 12, 'selling_price' => 18, 'quantity' => 1000, 'min_stock' => 100, 'unit' => 'mètre', 'active' => true],
            ['name' => 'Variateur de fréquence 7.5KW', 'sku' => 'ELC-VAR-75', 'category_id' => 4, 'supplier_id' => 5, 'purchase_price' => 2800, 'selling_price' => 3800, 'quantity' => 7, 'min_stock' => 1, 'unit' => 'unité', 'active' => true],

            // HYDRAULIQUE (category_id: 5, supplier_id: 6)
            ['name' => 'Clapet anti-retour 2"', 'sku' => 'HYD-CLA-2', 'category_id' => 5, 'supplier_id' => 6, 'purchase_price' => 85, 'selling_price' => 130, 'quantity' => 80, 'min_stock' => 10, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Manomètre pression 10bar', 'sku' => 'HYD-MAN-10', 'category_id' => 5, 'supplier_id' => 6, 'purchase_price' => 65, 'selling_price' => 100, 'quantity' => 60, 'min_stock' => 10, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Débitmètre', 'sku' => 'HYD-DEB-01', 'category_id' => 5, 'supplier_id' => 6, 'purchase_price' => 380, 'selling_price' => 550, 'quantity' => 15, 'min_stock' => 3, 'unit' => 'unité', 'active' => true],
            ['name' => 'Réservoir anti-bélier 50L', 'sku' => 'HYD-RES-50', 'category_id' => 5, 'supplier_id' => 6, 'purchase_price' => 450, 'selling_price' => 650, 'quantity' => 10, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Robinetterie industrielle 3"', 'sku' => 'HYD-ROB-3', 'category_id' => 5, 'supplier_id' => 6, 'purchase_price' => 220, 'selling_price' => 330, 'quantity' => 35, 'min_stock' => 5, 'unit' => 'pièce', 'active' => true],
            ['name' => 'Soupape hydraulique', 'sku' => 'HYD-SOU-01', 'category_id' => 5, 'supplier_id' => 6, 'purchase_price' => 160, 'selling_price' => 240, 'quantity' => 25, 'min_stock' => 5, 'unit' => 'pièce', 'active' => true],

            // MOTEURS (category_id: 6, supplier_id: 1)
            ['name' => 'Moteur électrique 3CV', 'sku' => 'MOT-ELC-3CV', 'category_id' => 6, 'supplier_id' => 1, 'purchase_price' => 1400, 'selling_price' => 1900, 'quantity' => 10, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Moteur électrique 5.5CV', 'sku' => 'MOT-ELC-55', 'category_id' => 6, 'supplier_id' => 1, 'purchase_price' => 2200, 'selling_price' => 3000, 'quantity' => 8, 'min_stock' => 2, 'unit' => 'unité', 'active' => true],
            ['name' => 'Moteur électrique 10CV', 'sku' => 'MOT-ELC-10', 'category_id' => 6, 'supplier_id' => 1, 'purchase_price' => 3800, 'selling_price' => 5200, 'quantity' => 5, 'min_stock' => 1, 'unit' => 'unité', 'active' => true],
            ['name' => 'Moteur diesel 10CV', 'sku' => 'MOT-DIE-10', 'category_id' => 6, 'supplier_id' => 1, 'purchase_price' => 4500, 'selling_price' => 6000, 'quantity' => 4, 'min_stock' => 1, 'unit' => 'unité', 'active' => true],
            ['name' => 'Groupe électrogène 5KVA', 'sku' => 'MOT-GRP-5K', 'category_id' => 6, 'supplier_id' => 1, 'purchase_price' => 5500, 'selling_price' => 7500, 'quantity' => 3, 'min_stock' => 1, 'unit' => 'unité', 'active' => true],
            ['name' => 'Groupe électrogène 10KVA', 'sku' => 'MOT-GRP-10K', 'category_id' => 6, 'supplier_id' => 1, 'purchase_price' => 9500, 'selling_price' => 13000, 'quantity' => 2, 'min_stock' => 1, 'unit' => 'unité', 'active' => true],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert(array_merge($product, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}