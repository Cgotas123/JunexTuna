<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxTable extends Model
{
    use HasFactory;

    protected $fillable = [
        'year',
        'bracket_min',
        'bracket_max',
        'tax_rate',
        'base_tax',
        'excess_rate',
        'description',
        'is_active'
    ];

    protected $casts = [
        'bracket_min' => 'decimal:2',
        'bracket_max' => 'decimal:2',
        'tax_rate' => 'decimal:4',
        'base_tax' => 'decimal:2',
        'excess_rate' => 'decimal:4',
        'is_active' => 'boolean'
    ];

    public function scopeForYear($query, $year)
    {
        return $query->where('year', $year)->where('is_active', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function calculateTax($income, $year = null)
    {
        $year = $year ?? now()->year;
        
        $brackets = self::forYear($year)
            ->orderBy('bracket_min')
            ->get();

        if ($brackets->isEmpty()) {
            // Fallback to hardcoded 2023 rates if no tax table exists
            return self::calculateFallbackTax($income);
        }

        foreach ($brackets as $bracket) {
            if ($income >= $bracket->bracket_min && 
                ($bracket->bracket_max === null || $income <= $bracket->bracket_max)) {
                
                $excess = $income - $bracket->bracket_min;
                return $bracket->base_tax + ($excess * $bracket->excess_rate);
            }
        }

        return 0;
    }

    private static function calculateFallbackTax($income)
    {
        // Philippines Withholding Tax Table 2023 (fallback)
        if ($income <= 20833) {
            return 0;
        } elseif ($income <= 33333) {
            return ($income - 20833) * 0.15;
        } elseif ($income <= 66667) {
            return ($income - 33333) * 0.20 + 1875;
        } elseif ($income <= 166667) {
            return ($income - 66667) * 0.25 + 8541.80;
        } elseif ($income <= 666667) {
            return ($income - 166667) * 0.30 + 33541.80;
        } else {
            return ($income - 666667) * 0.35 + 183541.80;
        }
    }

    public function getFormattedBracketAttribute()
    {
        $min = '₱' . number_format($this->bracket_min, 2);
        $max = $this->bracket_max ? '₱' . number_format($this->bracket_max, 2) : 'Above';
        return "{$min} - {$max}";
    }
}
