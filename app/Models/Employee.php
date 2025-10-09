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
        'base_salary' => 'decimal:2',
        'hire_date' => 'date',
        'date_of_birth' => 'date',
    ];

    // Scope for active employees
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function payrollItems()
    {
        return $this->hasMany(PayrollItem::class);
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getFormattedBaseSalaryAttribute()
    {
        return '₱' . number_format($this->base_salary, 2);
    }

    // Generate employee ID
    public static function generateEmployeeId()
    {
        $latest = self::latest()->first();
        $number = $latest ? intval(substr($latest->employee_id, 3)) + 1 : 1;
        return 'EMP' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}