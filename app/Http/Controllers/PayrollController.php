<?php
// app/Http/Controllers/PayrollController.php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('employee')->latest()->get();
        $employees = Employee::active()->get();
        
        return view('payroll.index', compact('payrolls', 'employees'));
    }

    public function show(Payroll $payroll)
    {
        $payroll->load('employee');
        return view('payroll.show', compact('payroll'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'payroll_period' => 'required|string',
            'pay_date' => 'required|date',
        ]);

        $employees = Employee::active()->get();
        
        foreach ($employees as $employee) {
            // Calculate overtime hours
            $overtimeHours = $this->calculateOvertime($employee, $request->payroll_period);
            $overtimePay = $overtimeHours * ($employee->base_salary / 160) * 1.5; // Assuming 1.5x overtime rate

            // Calculate basic salary based on pay frequency
            $basicSalary = $this->calculateBasicSalary($employee);

            // Create payroll record
            Payroll::create([
                'employee_id' => $employee->id,
                'payroll_period' => $request->payroll_period,
                'pay_date' => $request->pay_date,
                'basic_salary' => $basicSalary,
                'overtime_pay' => $overtimePay,
                'bonuses' => 0, // Can be customized
                'allowances' => 0, // Can be customized
                'deductions' => 0, // Can be customized
                'tax_amount' => $this->calculateTax($basicSalary),
                'net_salary' => $basicSalary + $overtimePay - $this->calculateTax($basicSalary),
                'status' => 'processed',
            ]);
        }

        return redirect()->route('payroll.index')->with('success', 'Payroll processed successfully.');
    }

    private function calculateOvertime(Employee $employee, $period)
    {
        // Calculate overtime hours based on attendance records
        // This is a simplified version - implement based on your attendance system
        return 0;
    }

    private function calculateBasicSalary(Employee $employee)
    {
        // Calculate based on pay frequency
        switch ($employee->pay_frequency) {
            case 'weekly':
                return $employee->base_salary / 4;
            case 'bi_weekly':
                return $employee->base_salary / 2;
            case 'monthly':
            default:
                return $employee->base_salary;
        }
    }

    private function calculateTax($salary)
    {
        // Simplified tax calculation - implement actual tax logic
        return $salary * 0.15; // 15% tax
    }

    public function authorizePayroll(Payroll $payroll)
    {
        $payroll->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Payroll authorized successfully.');
    }

    public function disburse(Payroll $payroll)
    {
        $payroll->update(['status' => 'paid']);
        return redirect()->back()->with('success', 'Payroll disbursed successfully.');
    }
}