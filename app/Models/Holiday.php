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

    // Scope for upcoming holidays
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now())->orderBy('date');
    }

    // Scope for this year
    public function scopeThisYear($query)
    {
        return $query->whereYear('date', now()->year);
    }

    // Scope for recurring holidays
    public function scopeRecurring($query)
    {
        return $query->where('is_recurring', true);
    }

    // Check if holiday is today
    public function getIsTodayAttribute()
    {
        return $this->date->isToday();
    }

    // Get holiday type with formatted name
    public function getFormattedTypeAttribute()
    {
        return str_replace('_', ' ', ucfirst($this->type));
    }
}