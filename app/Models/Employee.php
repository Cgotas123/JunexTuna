<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'position',
        'department',
        'employment_type',
        'pay_frequency',
        'hire_date',
        'base_salary',
        'status',
        'employee_number',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'base_salary' => 'decimal:2',
    ];

    /**
     * Relationship with User - CORRECTED
     */
    public function user()
    {
        return $this->belongsTo(User::class); // Remove the email parameters
    }

    /**
     * Relationship with Attendance
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Relationship with Attendance Corrections
     */
    public function attendanceCorrections()
    {
        return $this->hasMany(AttendanceCorrection::class);
    }

    /**
     * Relationship with Payroll
     */
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    /**
     * Relationship with Leaves
     */
    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    /**
     * Get full name
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get today's attendance
     */
    public function todayAttendance()
    {
        return $this->attendances()
            ->whereDate('date', today())
            ->first();
    }

    /**
     * Check if clocked in today
     */
    public function isClockedInToday()
    {
        $attendance = $this->todayAttendance();
        return $attendance && $attendance->clock_in && !$attendance->clock_out;
    }

    /**
     * Check if completed attendance for today
     */
    public function hasCompletedAttendanceToday()
    {
        $attendance = $this->todayAttendance();
        return $attendance && $attendance->clock_in && $attendance->clock_out;
    }

    /**
     * Get this month's statistics
     */
    public function getMonthlyStats()
    {
        $attendances = $this->attendances()
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->get();

        return [
            'present_days' => $attendances->where('status', 'present')->count(),
            'absent_days' => $attendances->where('status', 'absent')->count(),
            'late_days' => $attendances->where('status', 'late')->count(),
            'total_hours' => $attendances->sum('total_hours'),
            'total_late_minutes' => $attendances->sum('late_minutes'),
            'total_overtime_hours' => $attendances->sum('overtime_hours'),
        ];
    }

    /**
     * Scope for active employees
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for inactive employees
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Create absent records for missing days in a period
     */
    public function createAbsentRecords($startDate, $endDate)
    {
        $currentDate = $startDate->copy();
        
        while ($currentDate <= $endDate) {
            // Only create records for weekdays
            if ($currentDate->isWeekday()) {
                $existingAttendance = $this->attendances()
                    ->whereDate('date', $currentDate)
                    ->first();
                
                if (!$existingAttendance) {
                    Attendance::create([
                        'employee_id' => $this->id,
                        'date' => $currentDate,
                        'status' => 'absent',
                        'total_hours' => 0,
                        'overtime_hours' => 0,
                        'late_minutes' => 0,
                    ]);
                }
            }
            $currentDate->addDay();
        }
    }
}