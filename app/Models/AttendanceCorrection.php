<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceCorrection extends Model
{
    use HasFactory;

    protected $fillable = [
        'attendance_id', 'employee_id', 'reason', 'correct_date',
        'correct_clock_in', 'correct_clock_out', 'status', 
        'manager_notes', 'reviewed_by', 'reviewed_at'
    ];

    protected $casts = [
        'correct_date' => 'date',
        'correct_clock_in' => 'datetime',
        'correct_clock_out' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}