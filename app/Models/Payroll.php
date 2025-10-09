<?php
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
        'holiday_pay',
        'bonuses',
        'allowances',
        'deductions',
        'tax_amount',
        'net_salary',
        'status',
        'notes',
        'days_worked',
        'days_absent',
        'late_minutes'
    ];

    protected $casts = [
        'pay_date' => 'date',
        'basic_salary' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'holiday_pay' => 'decimal:2',
        'bonuses' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function items()
    {
        return $this->hasMany(PayrollItem::class);
    }

    public function calculateNetSalary()
    {
        $this->net_salary = ($this->basic_salary + $this->overtime_pay + $this->holiday_pay + $this->bonuses + $this->allowances) 
                          - ($this->deductions + $this->tax_amount);
        return $this->net_salary;
    }

    public function scopeCurrentPeriod($query, $period)
    {
        return $query->where('payroll_period', $period);
    }

    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case 'paid':
                return '#48bb78';
            case 'approved':
                return '#4299e1';
            case 'processed':
                return '#ed8936';
            case 'draft':
            default:
                return '#a0aec0';
        }
    }

    public function getFormattedNetSalaryAttribute()
    {
        return '₱' . number_format($this->net_salary, 2);
    }
}