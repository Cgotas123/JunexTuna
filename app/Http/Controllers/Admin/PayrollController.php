<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\PayrollItem;
use App\Models\PayrollBonus;
use App\Models\OvertimeRule;
use App\Models\TaxTable;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('employee')->latest()->paginate(20);
        
        $stats = [
            'total_payrolls' => Payroll::count(),
            'pending' => Payroll::where('status', 'pending')->count(),
            'authorized' => Payroll::where('status', 'authorized')->count(),
            'disbursed' => Payroll::where('status', 'disbursed')->count(),
        ];
        
        return view('admin.payroll.index', compact('payrolls', 'stats'));
    }

    public function show(Payroll $payroll)
    {
        $payroll->load('employee');
        
        if (!$payroll->employee) {
            return redirect()->route('admin.payroll.index')->with('error', 'Employee not found for this payroll record.');
        }
        
        return view('admin.payroll.show', compact('payroll'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'payroll_period' => 'required|string',
            'pay_date' => 'required|date',
            'batch_bonus_amount' => 'nullable|numeric|min:0',
            'batch_bonus_type' => 'nullable|string',
            'batch_allowance_amount' => 'nullable|numeric|min:0',
            'batch_allowance_type' => 'nullable|string',
        ]);

        $employees = Employee::where('status', 'active')->get();
        
        if ($employees->isEmpty()) {
            return redirect()->back()->with('error', 'No active employees found.');
        }

        $periodDates = $this->parsePayrollPeriod($request->payroll_period);
        
        foreach ($employees as $employee) {
            $existingPayroll = Payroll::where('employee_id', $employee->id)
                ->where('payroll_period', $request->payroll_period)
                ->first();
                
            if ($existingPayroll) {
                continue;
            }

            // Ensure all days in period are tracked (create absent records for missing days)
            $employee->createAbsentRecords($periodDates['start'], $periodDates['end']);
            
            // Calculate all components
            $basicSalary = $this->calculateBasicSalary($employee);
            $attendanceData = $this->calculateAttendanceAdjustments($employee, $periodDates);
            $overtimePay = $this->calculateOvertime($employee, $periodDates);
            $holidayPay = $this->calculateHolidayPay($employee, $periodDates);
            $lateDeductions = $this->calculateLateDeductions($employee, $periodDates);
            $absentDeductions = $this->calculateAbsentDeductions($employee, $periodDates);
            
            // Calculate gross salary (before deductions)
            $grossSalary = $basicSalary + $overtimePay + $holidayPay;
            
            // Calculate government contributions
            $sssContribution = $this->calculateSSS($grossSalary);
            $philhealthContribution = $this->calculatePhilhealth($grossSalary);
            $pagibigContribution = $this->calculatePagibig($grossSalary);
            
            // Calculate tax based on taxable income (after contributions)
            $taxableIncome = $grossSalary - ($sssContribution + $philhealthContribution + $pagibigContribution);
            $taxAmount = TaxTable::calculateTax($taxableIncome, now()->year);
            
            // Total deductions
            $totalDeductions = $taxAmount + $sssContribution + $philhealthContribution + $pagibigContribution + $lateDeductions + $absentDeductions;
            
            // Final net salary (gross - deductions)
            $netSalary = $grossSalary - $totalDeductions;
            $netSalary = max(0, $netSalary); // Ensure non-negative

            $payroll = Payroll::create([
                'employee_id' => $employee->id,
                'payroll_period' => $request->payroll_period,
                'pay_date' => $request->pay_date,
                'basic_salary' => $basicSalary,
                'overtime_pay' => $overtimePay,
                'holiday_pay' => $holidayPay,
                'bonuses' => 0,
                'allowances' => 0,
                'sss_contribution' => $sssContribution,
                'philhealth_contribution' => $philhealthContribution,
                'pagibig_contribution' => $pagibigContribution,
                'tax_amount' => $taxAmount,
                'late_deductions' => $lateDeductions,
                'absent_deductions' => $absentDeductions,
                'total_deductions' => $totalDeductions,
                'gross_salary' => $grossSalary,
                'net_salary' => $netSalary,
                'status' => 'pending',
                'days_worked' => $attendanceData['days_worked'],
                'days_absent' => $attendanceData['days_absent'],
                'late_minutes' => $attendanceData['late_minutes'],
                'overtime_hours' => $attendanceData['overtime_hours'],
                'working_days' => $attendanceData['working_days'],
            ]);

            // Store detailed breakdown
            PayrollItem::create([
                'payroll_id' => $payroll->id,
                'employee_id' => $employee->id,
                'basic_salary' => $basicSalary,
                'overtime_pay' => $overtimePay,
                'holiday_pay' => $holidayPay,
                'sss_contribution' => $sssContribution,
                'philhealth_contribution' => $philhealthContribution,
                'pagibig_contribution' => $pagibigContribution,
                'tax_amount' => $taxAmount,
                'late_deductions' => $lateDeductions,
                'absent_deductions' => $absentDeductions,
                'net_salary' => $netSalary,
                'days_worked' => $attendanceData['days_worked'],
                'overtime_hours' => $attendanceData['overtime_hours'],
                'adjustment_notes' => $attendanceData['adjustment_notes']
            ]);

            // Add batch bonuses if specified
            if ($request->batch_bonus_amount > 0) {
                PayrollBonus::create([
                    'payroll_id' => $payroll->id,
                    'employee_id' => $employee->id,
                    'bonus_type' => $request->batch_bonus_type ?? 'other',
                    'amount' => $request->batch_bonus_amount,
                    'description' => 'Batch bonus applied during payroll processing',
                    'is_taxable' => true,
                    'applied_date' => now()
                ]);

                // Update payroll totals
                $payroll->bonuses += $request->batch_bonus_amount;
                $payroll->gross_salary += $request->batch_bonus_amount;
                $payroll->net_salary += $request->batch_bonus_amount;
                $payroll->save();
            }

            // Add batch allowances if specified
            if ($request->batch_allowance_amount > 0) {
                PayrollBonus::create([
                    'payroll_id' => $payroll->id,
                    'employee_id' => $employee->id,
                    'bonus_type' => $request->batch_allowance_type ?? 'allowance',
                    'amount' => $request->batch_allowance_amount,
                    'description' => 'Batch allowance applied during payroll processing',
                    'is_taxable' => false,
                    'applied_date' => now()
                ]);

                // Update payroll totals
                $payroll->allowances += $request->batch_allowance_amount;
                $payroll->net_salary += $request->batch_allowance_amount;
                $payroll->save();
            }
        }

        return redirect()->route('admin.payroll.index')->with('success', 'Payroll processed successfully.');
    }

    private function calculateAttendanceAdjustments(Employee $employee, $periodDates)
    {
        $daysWorked = 0;
        $daysAbsent = 0;
        $lateMinutes = 0;
        $overtimeHours = 0;
        $workingDays = 0;
        $adjustmentNotes = [];

        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$periodDates['start'], $periodDates['end']])
            ->get();

        // Calculate working days (excluding weekends)
        $currentDate = $periodDates['start']->copy();
        while ($currentDate <= $periodDates['end']) {
            if ($currentDate->isWeekday()) {
                $workingDays++;
            }
            $currentDate->addDay();
        }

        foreach ($attendances as $attendance) {
            if ($attendance->status === 'present') {
                $daysWorked++;
                
                // Calculate late minutes
                if ($attendance->clock_in) {
                    $scheduledTime = Carbon::parse($attendance->date->format('Y-m-d') . ' 09:00:00');
                    $clockInTime = Carbon::parse($attendance->clock_in);
                    if ($clockInTime->gt($scheduledTime)) {
                        $lateMinutes += $clockInTime->diffInMinutes($scheduledTime);
                        $adjustmentNotes[] = "Late on " . $attendance->date->format('M d') . " (" . $clockInTime->diffInMinutes($scheduledTime) . " mins)";
                    }
                }

                // Calculate overtime
                if ($attendance->clock_out) {
                    $scheduledEnd = Carbon::parse($attendance->date->format('Y-m-d') . ' 17:00:00');
                    $clockOutTime = Carbon::parse($attendance->clock_out);
                    if ($clockOutTime->gt($scheduledEnd)) {
                        $overtime = $clockOutTime->diffInHours($scheduledEnd);
                        $overtimeHours += $overtime;
                        $adjustmentNotes[] = "Overtime on " . $attendance->date->format('M d') . " (" . $overtime . " hours)";
                    }
                }
            } elseif ($attendance->status === 'absent') {
                $daysAbsent++;
                $adjustmentNotes[] = "Absent on " . $attendance->date->format('M d');
            } elseif ($attendance->status === 'half_day') {
                $daysWorked += 0.5;
                $daysAbsent += 0.5;
                $adjustmentNotes[] = "Half day on " . $attendance->date->format('M d');
            }
        }

        return [
            'days_worked' => $daysWorked,
            'days_absent' => $daysAbsent,
            'late_minutes' => $lateMinutes,
            'overtime_hours' => $overtimeHours,
            'working_days' => $workingDays,
            'adjustment_notes' => implode(', ', $adjustmentNotes)
        ];
    }

    private function calculateAbsentDeductions(Employee $employee, $periodDates)
    {
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$periodDates['start'], $periodDates['end']])
            ->where('status', 'absent')
            ->count();

        $dailyRate = $employee->base_salary / 22; // Assuming 22 working days per month
        return max(0, $attendances * $dailyRate); // Ensure no negative values
    }

    private function calculateLateDeductions(Employee $employee, $periodDates)
    {
        $lateMinutes = 0;
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$periodDates['start'], $periodDates['end']])
            ->where('status', 'present')
            ->get();

        foreach ($attendances as $attendance) {
            if ($attendance->clock_in) {
                $scheduledTime = Carbon::parse($attendance->date->format('Y-m-d') . ' 09:00:00');
                $clockInTime = Carbon::parse($attendance->clock_in);
                if ($clockInTime->gt($scheduledTime)) {
                    $lateMinutes += $clockInTime->diffInMinutes($scheduledTime);
                }
            }
        }

        $hourlyRate = $employee->base_salary / 160; // 160 hours per month
        $deductionPerMinute = $hourlyRate / 60;
        
        return max(0, $lateMinutes * $deductionPerMinute); // Ensure no negative values
    }

    private function calculateHolidayPay(Employee $employee, $periodDates)
    {
        $holidayPay = 0;
        $holidays = Holiday::whereBetween('date', [$periodDates['start'], $periodDates['end']])->get();
        
        foreach ($holidays as $holiday) {
            $attendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $holiday->date)
                ->where('status', 'present')
                ->first();
            
            if ($attendance) {
                $dailyRate = $employee->base_salary / 22;
                $multiplier = $holiday->pay_multiplier ?? 2.0;
                $holidayPay += $dailyRate * $multiplier;
            }
        }

        return $holidayPay;
    }

    private function calculateOvertime(Employee $employee, $periodDates)
    {
        $totalOvertimePay = 0;
        $hourlyRate = $employee->base_salary / 160;
        
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$periodDates['start'], $periodDates['end']])
            ->where('status', 'present')
            ->get();

        foreach ($attendances as $attendance) {
            if (!$attendance->clock_out) continue;
            
            $date = Carbon::parse($attendance->date);
            $scheduledEnd = Carbon::parse($attendance->date->format('Y-m-d') . ' 17:00:00');
            $clockOutTime = Carbon::parse($attendance->clock_out);
            
            if ($clockOutTime->lte($scheduledEnd)) continue;
            
            $overtimeHours = $clockOutTime->diffInHours($scheduledEnd);
            $isWeekend = $date->isWeekend();
            $isHoliday = Holiday::whereDate('date', $date)->exists();
            
            // Get applicable overtime rules
            $rules = OvertimeRule::active()->get();
            $applicableMultiplier = 1.25; // Default
            
            foreach ($rules as $rule) {
                $applies = false;
                
                switch ($rule->rule_type) {
                    case 'daily_ot':
                        $applies = !$isWeekend && !$isHoliday && $overtimeHours >= $rule->min_hours;
                        break;
                    case 'rest_day_ot':
                        $applies = $isWeekend && $overtimeHours >= $rule->min_hours;
                        if ($rule->max_hours && $overtimeHours > $rule->max_hours) {
                            $applies = false;
                        }
                        break;
                    case 'holiday_ot':
                        $applies = $isHoliday && $overtimeHours >= $rule->min_hours;
                        break;
                }
                
                if ($applies) {
                    $applicableMultiplier = max($applicableMultiplier, $rule->multiplier);
                }
            }
            
            $overtimePay = $overtimeHours * $hourlyRate * $applicableMultiplier;
            $totalOvertimePay += max(0, $overtimePay); // Ensure no negative values
        }

        return $totalOvertimePay;
    }

    // PHILIPPINE GOVERNMENT CONTRIBUTIONS

    private function calculateSSS($grossSalary)
    {
        // SSS Contribution Table 2024
        $sssTable = [
            [4250, 4749.99, 180],
            [4750, 5249.99, 202.50],
            [5250, 5749.99, 225],
            [5750, 6249.99, 247.50],
            [6250, 6749.99, 270],
            [6750, 7249.99, 292.50],
            [7250, 7749.99, 315],
            [7750, 8249.99, 337.50],
            [8250, 8749.99, 360],
            [8750, 9249.99, 382.50],
            [9250, 9749.99, 405],
            [9750, 10249.99, 427.50],
            [10250, 10749.99, 450],
            [10750, 11249.99, 472.50],
            [11250, 11749.99, 495],
            [11750, 12249.99, 517.50],
            [12250, 12749.99, 540],
            [12750, 13249.99, 562.50],
            [13250, 13749.99, 585],
            [13750, 14249.99, 607.50],
            [14250, 14749.99, 630],
            [14750, 15249.99, 652.50],
            [15250, 15749.99, 675],
            [15750, 16249.99, 697.50],
            [16250, 16749.99, 720],
            [16750, 17249.99, 742.50],
            [17250, 17749.99, 765],
            [17750, 18249.99, 787.50],
            [18250, 18749.99, 810],
            [18750, 19249.99, 832.50],
            [19250, 19749.99, 855],
            [19750, 20249.99, 877.50],
            [20250, 20749.99, 900],
            [20750, 21249.99, 922.50],
            [21250, 21749.99, 945],
            [21750, 22249.99, 967.50],
            [22250, 22749.99, 990],
            [22750, 23249.99, 1012.50],
            [23250, 23749.99, 1035],
            [23750, 24249.99, 1057.50],
            [24250, 24749.99, 1080],
            [24750, 25249.99, 1102.50],
            [25250, 25749.99, 1125],
            [25750, 26249.99, 1147.50],
            [26250, 26749.99, 1170],
            [26750, 27249.99, 1192.50],
            [27250, 27749.99, 1215],
            [27750, 28249.99, 1237.50],
            [28250, 28749.99, 1260],
            [28750, 29249.99, 1282.50],
            [29250, 29749.99, 1350] // Maximum contribution
        ];

        foreach ($sssTable as $bracket) {
            if ($grossSalary >= $bracket[0] && $grossSalary <= $bracket[1]) {
                return $bracket[2];
            }
        }

        return 1350; // Maximum contribution
    }

    private function calculatePhilhealth($grossSalary)
    {
        // PhilHealth Contribution (3% shared between employer and employee)
        // Employee pays 1.5%
        $premiumRate = 0.015;
        $maxSalaryBase = 100000; // Maximum monthly salary base
        
        $salaryBase = min($grossSalary, $maxSalaryBase);
        return $salaryBase * $premiumRate;
    }

    private function calculatePagibig($grossSalary)
    {
        // Pag-IBIG Contribution
        if ($grossSalary <= 1500) {
            return $grossSalary * 0.01; // 1% for salaries ≤ 1,500
        } else {
            return min($grossSalary * 0.02, 100); // 2% with maximum of ₱100
        }
    }

    private function calculateBasicSalary(Employee $employee)
    {
        if (!$employee->base_salary || $employee->base_salary <= 0) {
            return 0;
        }

        return $employee->base_salary; // Monthly salary
    }

    private function calculateWithholdingTax($taxableIncome)
    {
        // Philippines Withholding Tax Table 2023
        if ($taxableIncome <= 20833) {
            return 0;
        } elseif ($taxableIncome <= 33333) {
            return ($taxableIncome - 20833) * 0.15;
        } elseif ($taxableIncome <= 66667) {
            return ($taxableIncome - 33333) * 0.20 + 1875;
        } elseif ($taxableIncome <= 166667) {
            return ($taxableIncome - 66667) * 0.25 + 8541.80;
        } elseif ($taxableIncome <= 666667) {
            return ($taxableIncome - 166667) * 0.30 + 33541.80;
        } else {
            return ($taxableIncome - 666667) * 0.35 + 183541.80;
        }
    }

    private function parsePayrollPeriod($period)
    {
        $period = trim($period);

        // Case 1: Explicit date range "YYYY-MM-DD to YYYY-MM-DD"
        if (stripos($period, ' to ') !== false) {
            [$startStr, $endStr] = array_map('trim', explode(' to ', $period));
            return [
                'start' => Carbon::parse($startStr)->startOfDay(),
                'end' => Carbon::parse($endStr)->endOfDay(),
            ];
        }

        // Case 2: "Month YYYY" e.g., "September 2025"
        if (preg_match('/^[a-zA-Z]+\s+\d{4}$/', $period)) {
            $dt = Carbon::parse($period . '-01');
            return [
                'start' => $dt->copy()->startOfMonth(),
                'end' => $dt->copy()->endOfMonth(),
            ];
        }

        // Case 3: "YYYY-MM"
        if (preg_match('/^\d{4}-\d{2}$/', $period)) {
            $dt = Carbon::createFromFormat('Y-m', $period)->startOfMonth();
            return [
                'start' => $dt->copy()->startOfMonth(),
                'end' => $dt->copy()->endOfMonth(),
            ];
        }

        // Case 4: "MM-YYYY"
        if (preg_match('/^\d{2}-\d{4}$/', $period)) {
            [$m, $y] = explode('-', $period);
            $dt = Carbon::createFromFormat('Y-m', $y . '-' . $m)->startOfMonth();
            return [
                'start' => $dt->copy()->startOfMonth(),
                'end' => $dt->copy()->endOfMonth(),
            ];
        }

        // Case 5: Single date "YYYY-MM-DD"
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $period)) {
            $dt = Carbon::createFromFormat('Y-m-d', $period);
            return [
                'start' => $dt->copy()->startOfDay(),
                'end' => $dt->copy()->endOfDay(),
            ];
        }

        // Fallback: Use current month
        return [
            'start' => now()->startOfMonth(),
            'end' => now()->endOfMonth()
        ];
    }

    public function generatePayslip(Payroll $payroll)
    {
        $payroll->load(['employee', 'bonuses']);
        
        if (!$payroll->employee) {
            return redirect()->route('admin.payroll.index')->with('error', 'Employee not found for this payroll record.');
        }
        
        return view('admin.payroll.payslip', compact('payroll'));
    }

    public function generatePayslipPdf(Payroll $payroll)
    {
        $payroll->load(['employee', 'bonuses']);
        
        if (!$payroll->employee) {
            return redirect()->route('admin.payroll.index')->with('error', 'Employee not found for this payroll record.');
        }

        $pdf = Pdf::loadView('admin.payroll.payslip-pdf', compact('payroll'));
        
        $filename = 'payslip-' . $payroll->employee->employee_id . '-' . str_replace(' ', '-', $payroll->payroll_period) . '.pdf';
        
        return $pdf->download($filename);
    }

    public function addBonus(Request $request, Payroll $payroll)
    {
        $request->validate([
            'bonus_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'is_taxable' => 'boolean'
        ]);

        PayrollBonus::create([
            'payroll_id' => $payroll->id,
            'employee_id' => $payroll->employee_id,
            'bonus_type' => $request->bonus_type,
            'amount' => $request->amount,
            'description' => $request->description,
            'is_taxable' => $request->boolean('is_taxable', true),
            'applied_date' => now()
        ]);

        // Recalculate payroll totals
        $this->recalculatePayroll($payroll);

        return redirect()->back()->with('success', 'Bonus added successfully.');
    }

    public function removeBonus(PayrollBonus $bonus)
    {
        $payroll = $bonus->payroll;
        $bonus->delete();

        // Recalculate payroll totals
        $this->recalculatePayroll($payroll);

        return redirect()->back()->with('success', 'Bonus removed successfully.');
    }

    private function recalculatePayroll(Payroll $payroll)
    {
        $bonuses = $payroll->bonuses;
        $totalBonuses = $bonuses->where('is_taxable', true)->sum('amount');
        $totalAllowances = $bonuses->where('is_taxable', false)->sum('amount');

        $payroll->bonuses = $totalBonuses;
        $payroll->allowances = $totalAllowances;
        
        // Recalculate gross and net salary
        $grossSalary = $payroll->basic_salary + $payroll->overtime_pay + $payroll->holiday_pay + $totalBonuses - $payroll->absent_deductions;
        $payroll->gross_salary = $grossSalary;
        
        // Recalculate tax on new taxable income
        $taxableIncome = $grossSalary - ($payroll->sss_contribution + $payroll->philhealth_contribution + $payroll->pagibig_contribution);
        $payroll->tax_amount = TaxTable::calculateTax($taxableIncome, now()->year);
        
        // Recalculate total deductions and net salary
        $payroll->total_deductions = $payroll->tax_amount + $payroll->sss_contribution + $payroll->philhealth_contribution + $payroll->pagibig_contribution + $payroll->late_deductions + $payroll->absent_deductions;
        $payroll->net_salary = $grossSalary + $totalAllowances - $payroll->total_deductions;
        
        $payroll->save();
    }

    public function authorizePayroll(Payroll $payroll)
    {
        if ($payroll->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending payrolls can be authorized.');
        }

        $payroll->update([
            'status' => 'authorized',
            'authorized_at' => now(),
            'authorized_by' => auth()->user()->name,
        ]);

        return redirect()->back()->with('success', 'Payroll authorized successfully.');
    }

    public function disburse(Payroll $payroll)
    {
        if ($payroll->status !== 'authorized') {
            return redirect()->back()->with('error', 'Only authorized payrolls can be disbursed.');
        }

        $payroll->update([
            'status' => 'disbursed',
            'disbursed_at' => now(),
            'disbursed_by' => auth()->user()->name,
        ]);

        return redirect()->back()->with('success', 'Payroll marked as disbursed.');
    }

    public function destroy(Payroll $payroll)
    {
        PayrollItem::where('payroll_id', $payroll->id)->delete();
        $payroll->delete();

        return redirect()->route('admin.payroll.index')->with('success', 'Payroll record deleted successfully.');
    }
}