<?php
// app/Models/Payroll.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'payroll_period',
        'pay_date',
        'basic_salary',
        'overtime_pay',
        'bonuses',
        'allowances',
        'deductions',
        'tax_amount',
        'net_salary',
        'status',
        'notes'
    ];

    protected $casts = [
        'pay_date' => 'date',
        'basic_salary' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'bonuses' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    // Relationship with Employee
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Calculate net salary
    public function calculateNetSalary()
    {
        $this->net_salary = ($this->basic_salary + $this->overtime_pay + $this->bonuses + $this->allowances) 
                          - ($this->deductions + $this->tax_amount);
        return $this->net_salary;
    }

    // Scope for current payrolls
    public function scopeCurrentPeriod($query, $period)
    {
        return $query->where('payroll_period', $period);
    }
}