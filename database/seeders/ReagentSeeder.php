<?php

namespace Database\Seeders;

use App\Models\Reagent;
use Illuminate\Database\Seeder;

class ReagentSeeder extends Seeder
{
    /**
     * Seed the reagents table with sample data.
     */
    public function run(): void
    {
        $reagents = [
            // Normal stock items
            [
                'name' => 'Blood Collection Tubes (EDTA)',
                'item_code' => 'INV-101',
                'category' => 'Consumable',
                'quantity' => 1200,
                'unit' => 'Pieces',
                'minimum_level' => 200,
                'supplier' => 'MedSupply Pakistan',
            ],
            [
                'name' => 'Microscope Slides',
                'item_code' => 'INV-104',
                'category' => 'Consumable',
                'quantity' => 500,
                'unit' => 'Pieces',
                'minimum_level' => 100,
                'supplier' => 'LabEquip Co.',
            ],
            [
                'name' => 'Normal Saline 0.9%',
                'item_code' => 'INV-106',
                'category' => 'Chemical',
                'quantity' => 80,
                'unit' => 'Bottles',
                'minimum_level' => 20,
                'supplier' => 'Pharma Solutions',
            ],
            [
                'name' => 'Petri Dishes',
                'item_code' => 'INV-107',
                'category' => 'Glassware',
                'quantity' => 250,
                'unit' => 'Pieces',
                'minimum_level' => 50,
                'supplier' => 'LabEquip Co.',
            ],
            [
                'name' => 'Nitrile Gloves (M)',
                'item_code' => 'INV-110',
                'category' => 'PPE',
                'quantity' => 30,
                'unit' => 'Boxes',
                'minimum_level' => 10,
                'supplier' => 'SafeHands Ltd.',
            ],
            [
                'name' => 'Alcohol Swabs',
                'item_code' => 'INV-111',
                'category' => 'Consumable',
                'quantity' => 400,
                'unit' => 'Pieces',
                'minimum_level' => 100,
                'supplier' => 'MedSupply Pakistan',
            ],

            // Low stock items (quantity <= minimum_level)
            [
                'name' => 'Glucose Reagent Kit',
                'item_code' => 'INV-102',
                'category' => 'Reagent',
                'quantity' => 8,
                'unit' => 'Kits',
                'minimum_level' => 10,
                'supplier' => 'BioLab Reagents',
            ],
            [
                'name' => 'Disposable Syringes (5ml)',
                'item_code' => 'INV-103',
                'category' => 'Consumable',
                'quantity' => 85,
                'unit' => 'Pieces',
                'minimum_level' => 200,
                'supplier' => 'MedSupply Pakistan',
            ],
            [
                'name' => 'Urine Test Strips',
                'item_code' => 'INV-105',
                'category' => 'Reagent',
                'quantity' => 12,
                'unit' => 'Boxes',
                'minimum_level' => 20,
                'supplier' => 'DiagnostiChem',
            ],
            [
                'name' => 'CBC Reagent Pack',
                'item_code' => 'INV-108',
                'category' => 'Reagent',
                'quantity' => 7,
                'unit' => 'Packs',
                'minimum_level' => 15,
                'supplier' => 'BioLab Reagents',
            ],
            [
                'name' => 'Centrifuge Tubes (15ml)',
                'item_code' => 'INV-112',
                'category' => 'Consumable',
                'quantity' => 30,
                'unit' => 'Pieces',
                'minimum_level' => 50,
                'supplier' => 'LabEquip Co.',
            ],

            // Critical stock items (quantity <= 25% of minimum_level)
            [
                'name' => 'Liver Function Test Kit',
                'item_code' => 'INV-109',
                'category' => 'Reagent',
                'quantity' => 2,
                'unit' => 'Kits',
                'minimum_level' => 10,
                'supplier' => 'DiagnostiChem',
            ],
            [
                'name' => 'HbA1c Reagent',
                'item_code' => 'INV-113',
                'category' => 'Reagent',
                'quantity' => 1,
                'unit' => 'Kits',
                'minimum_level' => 8,
                'supplier' => 'BioLab Reagents',
            ],
            [
                'name' => 'Thyroid Test Kit (TSH)',
                'item_code' => 'INV-114',
                'category' => 'Reagent',
                'quantity' => 0,
                'unit' => 'Kits',
                'minimum_level' => 5,
                'supplier' => 'DiagnostiChem',
            ],
            [
                'name' => 'Blood Culture Bottles',
                'item_code' => 'INV-115',
                'category' => 'Consumable',
                'quantity' => 3,
                'unit' => 'Bottles',
                'minimum_level' => 20,
                'supplier' => 'MedSupply Pakistan',
            ],
        ];

        foreach ($reagents as $data) {
            $data['last_updated'] = now();
            Reagent::create($data);
        }
    }
}
