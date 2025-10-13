<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TaxTable;

class TaxTablesSeeder extends Seeder
{
    public function run()
    {
        // Philippines Tax Table 2024
        $taxBrackets2024 = [
            [
                'year' => 2024,
                'bracket_min' => 0,
                'bracket_max' => 20833,
                'tax_rate' => 0.00,
                'base_tax' => 0,
                'excess_rate' => 0.00,
                'description' => 'Tax-exempt bracket',
                'is_active' => true
            ],
            [
                'year' => 2024,
                'bracket_min' => 20833.01,
                'bracket_max' => 33333,
                'tax_rate' => 0.15,
                'base_tax' => 0,
                'excess_rate' => 0.15,
                'description' => '15% tax bracket',
                'is_active' => true
            ],
            [
                'year' => 2024,
                'bracket_min' => 33333.01,
                'bracket_max' => 66667,
                'tax_rate' => 0.20,
                'base_tax' => 1875,
                'excess_rate' => 0.20,
                'description' => '20% tax bracket',
                'is_active' => true
            ],
            [
                'year' => 2024,
                'bracket_min' => 66667.01,
                'bracket_max' => 166667,
                'tax_rate' => 0.25,
                'base_tax' => 8541.80,
                'excess_rate' => 0.25,
                'description' => '25% tax bracket',
                'is_active' => true
            ],
            [
                'year' => 2024,
                'bracket_min' => 166667.01,
                'bracket_max' => 666667,
                'tax_rate' => 0.30,
                'base_tax' => 33541.80,
                'excess_rate' => 0.30,
                'description' => '30% tax bracket',
                'is_active' => true
            ],
            [
                'year' => 2024,
                'bracket_min' => 666667.01,
                'bracket_max' => null,
                'tax_rate' => 0.35,
                'base_tax' => 183541.80,
                'excess_rate' => 0.35,
                'description' => '35% tax bracket (highest)',
                'is_active' => true
            ]
        ];

        foreach ($taxBrackets2024 as $bracket) {
            TaxTable::create($bracket);
        }

        // Copy 2024 rates to 2025 (can be modified later)
        foreach ($taxBrackets2024 as $bracket) {
            $bracket['year'] = 2025;
            TaxTable::create($bracket);
        }
    }
}
