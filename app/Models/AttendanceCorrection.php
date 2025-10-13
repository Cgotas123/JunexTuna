<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceCorrection extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'attendance_id',
        'current_clock_in',
        'current_clock_out',
        'requested_clock_in',
        'requested_clock_out',
        'correction_date',
        'correct_date',
        'correction_type',
        'reason',
        'status',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'correction_date' => 'date',
        'correct_date' => 'date',
        'processed_at' => 'datetime',
        'current_clock_in' => 'datetime',
        'current_clock_out' => 'datetime',
        'requested_clock_in' => 'datetime',
        'requested_clock_out' => 'datetime',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    // Status helpers
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    // Get status badge color
    public function getStatusBadgeAttribute()
    {
        $colors = [
            'pending' => 'bg-warning',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
        ];

        return $colors[$this->status] ?? 'bg-secondary';
    }

    // Format time for display
    public function getFormattedCurrentClockInAttribute()
    {
        return $this->current_clock_in ? $this->current_clock_in->format('h:i A') : 'Not clocked in';
    }

    public function getFormattedCurrentClockOutAttribute()
    {
        return $this->current_clock_out ? $this->current_clock_out->format('h:i A') : 'Not clocked out';
    }

    public function getFormattedRequestedClockInAttribute()
    {
        return $this->requested_clock_in ? $this->requested_clock_in->format('h:i A') : 'Not specified';
    }

    public function getFormattedRequestedClockOutAttribute()
    {
        return $this->requested_clock_out ? $this->requested_clock_out->format('h:i A') : 'Not specified';
    }
}