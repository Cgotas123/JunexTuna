<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollRecordItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_record_id', 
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
        'adjustment_notes'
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
    ];

    public function payrollRecord()
    {
        return $this->belongsTo(PayrollRecord::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}