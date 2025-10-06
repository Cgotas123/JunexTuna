<?php
// app/Models/Employee.php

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
        'city',
        'state',
        'zip_code',
        'country',
        'date_of_birth',
        'hire_date',
        'position',
        'department',
        'employment_type',
        'base_salary',
        'pay_frequency',
        'bank_name',
        'bank_account_number',
        'social_security_number',
        'emergency_contact_name',
        'emergency_contact_phone',
        'status',
        'notes'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date' => 'date',
        'base_salary' => 'decimal:2',
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with Payroll
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    // Relationship with Attendance
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Relationship with Leaves
    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    // Full Name Accessor
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // Scope for active employees
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}