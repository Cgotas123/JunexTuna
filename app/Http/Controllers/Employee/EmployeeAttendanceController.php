<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EmployeeAttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;

        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())
            ->first();

        $monthlyAttendances = Attendance::where('employee_id', $employee->id)
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->orderBy('date', 'desc')
            ->get();

        $stats = [
            'present_days' => $monthlyAttendances->where('status', 'present')->count(),
            'absent_days' => $monthlyAttendances->where('status', 'absent')->count(),
            'late_days' => $monthlyAttendances->where('status', 'late')->count(),
            'total_hours' => $monthlyAttendances->sum('total_hours'),
            'total_late_minutes' => $monthlyAttendances->sum('late_minutes'),
        ];

        return view('employee.attendance.index', compact('todayAttendance', 'monthlyAttendances', 'stats', 'employee'));
    }

    public function clockIn(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;

        $existingAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())
            ->first();

        if ($existingAttendance && $existingAttendance->clock_in) {
            return redirect()->back()->with('error', 'You have already clocked in today.');
        }

        $clockInTime = now();
        $scheduledStart = Carbon::parse(today()->format('Y-m-d') . ' 09:00:00');
        $lateMinutes = $clockInTime->gt($scheduledStart) ? $clockInTime->diffInMinutes($scheduledStart) : 0;
        $status = $lateMinutes > 0 ? 'late' : 'present';

        if ($existingAttendance) {
            $existingAttendance->update([
                'clock_in' => $clockInTime,
                'status' => $status,
                'late_minutes' => $lateMinutes,
            ]);
        } else {
            Attendance::create([
                'employee_id' => $employee->id,
                'date' => today(),
                'clock_in' => $clockInTime,
                'status' => $status,
                'late_minutes' => $lateMinutes,
                'total_hours' => 0, // Will be updated on clock out
                'overtime_hours' => 0, // Will be updated on clock out
            ]);
        }

        $message = $lateMinutes > 0 
            ? "Clocked in at " . $clockInTime->format('h:i A') . " (Late by {$lateMinutes} minutes)"
            : "Clocked in successfully at " . $clockInTime->format('h:i A');

        return redirect()->back()->with('success', $message);
    }

    public function clockOut(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())
            ->first();

        if (!$attendance || !$attendance->clock_in) {
            return redirect()->back()->with('error', 'Please clock in first.');
        }

        if ($attendance->clock_out) {
            return redirect()->back()->with('error', 'You have already clocked out today.');
        }

        $clockOutTime = now();
        $scheduledEnd = Carbon::parse(today()->format('Y-m-d') . ' 17:00:00');
        
        $totalHours = $clockOutTime->diffInMinutes(Carbon::parse($attendance->clock_in)) / 60;
        $overtimeHours = $clockOutTime->gt($scheduledEnd) 
            ? $clockOutTime->diffInMinutes($scheduledEnd) / 60 
            : 0;

        $attendance->update([
            'clock_out' => $clockOutTime,
            'total_hours' => round($totalHours, 2),
            'overtime_hours' => round($overtimeHours, 2),
        ]);

        $message = "Clocked out successfully at " . $clockOutTime->format('h:i A');
        if ($overtimeHours > 0) {
            $message .= " (Overtime: " . round($overtimeHours, 2) . " hours)";
        }

        return redirect()->back()->with('success', $message);
    }

    public function history()
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;

        $attendances = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->paginate(20);

        return view('employee.attendance.history', compact('attendances', 'employee'));
    }
}