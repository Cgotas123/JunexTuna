<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OvertimeRule;

class OvertimeRulesSeeder extends Seeder
{
    public function run()
    {
        $rules = [
            [
                'name' => 'Daily Overtime',
                'rule_type' => 'daily_ot',
                'multiplier' => 1.25,
                'min_hours' => 8.0,
                'max_hours' => null,
                'applies_to_weekends' => false,
                'applies_to_holidays' => false,
                'is_active' => true
            ],
            [
                'name' => 'Rest Day Overtime',
                'rule_type' => 'rest_day_ot',
                'multiplier' => 1.30,
                'min_hours' => 0.0,
                'max_hours' => 8.0,
                'applies_to_weekends' => true,
                'applies_to_holidays' => false,
                'is_active' => true
            ],
            [
                'name' => 'Rest Day Overtime (Excess of 8 hours)',
                'rule_type' => 'rest_day_ot',
                'multiplier' => 1.69,
                'min_hours' => 8.0,
                'max_hours' => null,
                'applies_to_weekends' => true,
                'applies_to_holidays' => false,
                'is_active' => true
            ],
            [
                'name' => 'Holiday Overtime',
                'rule_type' => 'holiday_ot',
                'multiplier' => 2.60,
                'min_hours' => 8.0,
                'max_hours' => null,
                'applies_to_weekends' => false,
                'applies_to_holidays' => true,
                'is_active' => true
            ],
            [
                'name' => 'Night Differential',
                'rule_type' => 'night_differential',
                'multiplier' => 1.10,
                'min_hours' => 0.0,
                'max_hours' => null,
                'applies_to_weekends' => true,
                'applies_to_holidays' => true,
                'is_active' => true
            ]
        ];

        foreach ($rules as $rule) {
            OvertimeRule::create($rule);
        }
    }
}
