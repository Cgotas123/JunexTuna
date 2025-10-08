<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    // Relationship with Corrections
    public function corrections()
    {
        return $this->hasMany(AttendanceCorrection::class);
    }

    // Calculate total hours worked
    public function calculateTotalHours()
    {
        if ($this->clock_in && $this->clock_out) {
            $start = \Carbon\Carbon::parse($this->clock_in);
            $end = \Carbon\Carbon::parse($this->clock_out);
            $this->total_hours = $start->diffInHours($end);
            return $this->total_hours;
        }
        return 0;
    }

    // Check if employee is late
    public function calculateLateMinutes()
    {
        if ($this->clock_in) {
            $scheduledTime = \Carbon\Carbon::parse('09:00:00'); // Adjust as needed
            $clockInTime = \Carbon\Carbon::parse($this->clock_in);
            
            if ($clockInTime->gt($scheduledTime)) {
                $this->late_minutes = $clockInTime->diffInMinutes($scheduledTime);
                return $this->late_minutes;
            }
        }
        return 0;
    }

    // Scope for today's attendance
    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    // Scope for date range
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }
}