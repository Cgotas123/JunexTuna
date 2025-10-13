<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OvertimeRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'rule_type',
        'multiplier',
        'min_hours',
        'max_hours',
        'applies_to_weekends',
        'applies_to_holidays',
        'is_active'
    ];

    protected $casts = [
        'multiplier' => 'decimal:2',
        'min_hours' => 'decimal:2',
        'max_hours' => 'decimal:2',
        'applies_to_weekends' => 'boolean',
        'applies_to_holidays' => 'boolean',
        'is_active' => 'boolean'
    ];

    // Rule types
    public static function getRuleTypes()
    {
        return [
            'daily_ot' => 'Daily Overtime (>8 hours)',
            'rest_day_ot' => 'Rest Day Overtime',
            'holiday_ot' => 'Holiday Overtime',
            'night_differential' => 'Night Differential (10PM-6AM)',
            'weekend_premium' => 'Weekend Premium'
        ];
    }

    public function getRuleTypeNameAttribute()
    {
        $types = self::getRuleTypes();
        return $types[$this->rule_type] ?? 'Unknown';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForType($query, $type)
    {
        return $query->where('rule_type', $type);
    }
}
