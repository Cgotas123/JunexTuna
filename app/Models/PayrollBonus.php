<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollBonus extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_id',
        'employee_id',
        'bonus_type',
        'amount',
        'description',
        'is_taxable',
        'applied_date'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_taxable' => 'boolean',
        'applied_date' => 'date'
    ];

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public static function getBonusTypes()
    {
        return [
            'performance' => 'Performance Bonus',
            'holiday' => 'Holiday Bonus',
            '13th_month' => '13th Month Pay',
            'overtime_premium' => 'Overtime Premium',
            'night_differential' => 'Night Differential',
            'hazard_pay' => 'Hazard Pay',
            'allowance' => 'General Allowance',
            'transportation' => 'Transportation Allowance',
            'meal' => 'Meal Allowance',
            'commission' => 'Commission',
            'other' => 'Other'
        ];
    }

    public function getBonusTypeNameAttribute()
    {
        $types = self::getBonusTypes();
        return $types[$this->bonus_type] ?? 'Unknown';
    }

}
