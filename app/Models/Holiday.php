<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'date',
        'type',
        'description',
        'is_recurring',
        'pay_multiplier',
        'overtime_multiplier'
    ];

    protected $casts = [
        'date' => 'date',
        'is_recurring' => 'boolean',
        'pay_multiplier' => 'decimal:2',
        'overtime_multiplier' => 'decimal:2'
    ];

    // Get type badge color
    public function getTypeBadgeAttribute()
    {
        $colors = [
            'regular' => 'bg-blue-100 text-blue-800',
            'special' => 'bg-green-100 text-green-800',
            'national' => 'bg-red-100 text-red-800',
        ];

        return $colors[$this->type] ?? 'bg-gray-100 text-gray-800';
    }

    // Check if holiday is upcoming
    public function getIsUpcomingAttribute()
    {
        return $this->date->isFuture();
    }

    // Scope for recurring holidays
    public function scopeRecurring($query)
    {
        return $query->where('is_recurring', true);
    }

    // Scope for upcoming holidays
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->startOfDay());
    }

    // Get holiday types with default multipliers
    public static function getHolidayTypes()
    {
        return [
            'regular' => ['name' => 'Regular Holiday', 'pay_multiplier' => 2.0, 'overtime_multiplier' => 2.6],
            'special' => ['name' => 'Special Non-Working Holiday', 'pay_multiplier' => 1.3, 'overtime_multiplier' => 1.69],
            'national' => ['name' => 'National Holiday', 'pay_multiplier' => 2.0, 'overtime_multiplier' => 2.6],
        ];
    }

    public function getPayMultiplierAttribute($value)
    {
        if ($value !== null) {
            return $value;
        }

        $types = self::getHolidayTypes();
        return $types[$this->type]['pay_multiplier'] ?? 1.0;
    }

    public function getOvertimeMultiplierAttribute($value)
    {
        if ($value !== null) {
            return $value;
        }

        $types = self::getHolidayTypes();
        return $types[$this->type]['overtime_multiplier'] ?? 1.25;
    }
}