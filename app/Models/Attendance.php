<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'date',
        'clock_in',
        'clock_out',
        'late_minutes',
        'overtime_hours',
        'total_hours',
        'status',
        'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
    ];

    // Relationship with Employee
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Calculate total hours worked
    public function calculateTotalHours()
    {
        if ($this->clock_in && $this->clock_out) {
            $start = Carbon::parse($this->clock_in);
            $end = Carbon::parse($this->clock_out);
            return round($end->diffInMinutes($start) / 60, 2);
        }
        return 0;
    }

    // Calculate late minutes (assuming 9:00 AM as start time)
    public function calculateLateMinutes()
    {
        if ($this->clock_in) {
            $clockInTime = Carbon::parse($this->clock_in);
            $startTime = Carbon::parse('09:00');
            
            if ($clockInTime->gt($startTime)) {
                return $clockInTime->diffInMinutes($startTime);
            }
        }
        return 0;
    }

    // Scope for today's attendance
    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    // Scope for current week
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('date', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    // Scope for current month
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('date', now()->month)
                    ->whereYear('date', now()->year);
    }
}