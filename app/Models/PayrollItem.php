<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_id', 
        'employee_id', 
        'basic_salary', 
        'overtime_pay',
        'holiday_pay',
        'late_deductions',
        'absent_deductions',
        'adjustments',
        'tax_amount',
        'net_salary', 
        'days_worked', 
        'overtime_hours', 
        'adjustment_notes',
        'sss_contribution',
        'philhealth_contribution',
        'pagibig_contribution'
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'holiday_pay' => 'decimal:2',
        'late_deductions' => 'decimal:2',
        'absent_deductions' => 'decimal:2',
        'adjustments' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'sss_contribution' => 'decimal:2',
        'philhealth_contribution' => 'decimal:2',
        'pagibig_contribution' => 'decimal:2',
    ];

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getFormattedBasicSalaryAttribute()
    {
        return '₱' . number_format($this->basic_salary, 2);
    }

    public function getFormattedOvertimePayAttribute()
    {
        return '₱' . number_format($this->overtime_pay, 2);
    }

    public function getFormattedHolidayPayAttribute()
    {
        return '₱' . number_format($this->holiday_pay, 2);
    }

    public function getFormattedNetSalaryAttribute()
    {
        return '₱' . number_format($this->net_salary, 2);
    }

    public function getFormattedTaxAmountAttribute()
    {
        return '₱' . number_format($this->tax_amount, 2);
    }
}