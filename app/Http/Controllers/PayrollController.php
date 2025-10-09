<?php
namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\PayrollItem;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('employee')->latest()->get();
        $employees = Employee::where('status', 'active')->get();
        
        return view('payroll.index', compact('payrolls', 'employees'));
    }

    public function show(Payroll $payroll)
    {
        $payroll->load('employee');
        
        if (!$payroll->employee) {
            return redirect()->route('payroll.index')->with('error', 'Employee not found for this payroll record.');
        }
        
        return view('payroll.show', compact('payroll'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'payroll_period' => 'required|string',
            'pay_date' => 'required|date',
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

            // Calculate all components
            $basicSalary = $this->calculateBasicSalary($employee);
            $attendanceData = $this->calculateAttendanceAdjustments($employee, $periodDates);
            $overtimePay = $this->calculateOvertime($employee, $periodDates);
            $holidayPay = $this->calculateHolidayPay($employee, $periodDates);
            $lateDeductions = $this->calculateLateDeductions($employee, $periodDates);
            $absentDeductions = $this->calculateAbsentDeductions($employee, $periodDates);
            
            // Calculate gross salary (before deductions)
            $grossSalary = $basicSalary + $overtimePay + $holidayPay - $absentDeductions;
            
            // Calculate government contributions
            $sssContribution = $this->calculateSSS($grossSalary);
            $philhealthContribution = $this->calculatePhilhealth($grossSalary);
            $pagibigContribution = $this->calculatePagibig($grossSalary);
            
            // Calculate tax based on taxable income (after contributions)
            $taxableIncome = $grossSalary - ($sssContribution + $philhealthContribution + $pagibigContribution);
            $taxAmount = $this->calculateWithholdingTax($taxableIncome);
            
            // Total deductions
            $totalDeductions = $taxAmount + $sssContribution + $philhealthContribution + $pagibigContribution + $lateDeductions + $absentDeductions;
            
            // Final net salary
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
                'status' => 'processed',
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
        }

        return redirect()->route('payroll.index')->with('success', 'Payroll processed successfully.');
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
        return $attendances * $dailyRate;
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
        
        return $lateMinutes * $deductionPerMinute;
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
                // Double pay for holiday work
                $holidayPay += $dailyRate * 2;
            }
        }

        return $holidayPay;
    }

    private function calculateOvertime(Employee $employee, $periodDates)
    {
        $overtimeHours = 0;
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$periodDates['start'], $periodDates['end']])
            ->where('status', 'present')
            ->get();

        foreach ($attendances as $attendance) {
            if ($attendance->clock_out) {
                $scheduledEnd = Carbon::parse($attendance->date->format('Y-m-d') . ' 17:00:00');
                $clockOutTime = Carbon::parse($attendance->clock_out);
                if ($clockOutTime->gt($scheduledEnd)) {
                    $overtimeHours += $clockOutTime->diffInHours($scheduledEnd);
                }
            }
        }

        $hourlyRate = $employee->base_salary / 160;
        return $overtimeHours * $hourlyRate * 1.25; // 25% overtime premium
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

    private function calculateBasicSalary(Employee $employee)
    {
        if (!$employee->base_salary || $employee->base_salary <= 0) {
            return 0;
        }

        return $employee->base_salary; // Monthly salary
    }

    private function parsePayrollPeriod($period)
    {
        if (preg_match('/^[a-zA-Z]+\s+\d{4}$/', $period)) {
            return [
                'start' => Carbon::parse($period)->startOfMonth(),
                'end' => Carbon::parse($period)->endOfMonth()
            ];
        }
        elseif (strpos($period, '-') !== false) {
            $dates = explode('-', $period);
            return [
                'start' => Carbon::parse(trim($dates[0])),
                'end' => Carbon::parse(trim($dates[1]))
            ];
        } else {
            return [
                'start' => now()->startOfMonth(),
                'end' => now()->endOfMonth()
            ];
        }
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

    public function generatePayslip(Payroll $payroll)
    {
        $payroll->load('employee');
        
        if (!$payroll->employee) {
            return redirect()->route('payroll.index')->with('error', 'Employee not found for this payroll record.');
        }
        
        return view('payroll.payslip', compact('payroll'));
    }

    public function destroy(Payroll $payroll)
    {
        PayrollItem::where('payroll_id', $payroll->id)->delete();
        $payroll->delete();

        return redirect()->route('payroll.index')->with('success', 'Payroll record deleted successfully.');
    }
}