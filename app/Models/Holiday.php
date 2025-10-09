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
        'is_recurring'
    ];

    protected $casts = [
        'date' => 'date',
        'is_recurring' => 'boolean',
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
}