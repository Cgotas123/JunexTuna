<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Clock In
    public function clockIn(Request $request)
    {
        $user = Auth::user();
        
        // Check if user has an employee record
        if (!$user->employee) {
            return redirect()->route('timekeeping.index')->with('error', 'Employee record not found. Please contact administrator.');
        }

        $employee = $user->employee;

        // Check if already clocked in today
        $existingAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())
            ->first();

        if ($existingAttendance) {
            return redirect()->route('timekeeping.index')->with('error', 'You have already clocked in today.');
        }

        // Create attendance record
        Attendance::create([
            'employee_id' => $employee->id,
            'date' => today(),
            'clock_in' => now(),
            'status' => 'present',
        ]);

        return redirect()->route('timekeeping.index')->with('success', 'Clocked in successfully at ' . now()->format('h:i A'));
    }

    // Clock Out
    public function clockOut(Request $request)
    {
        $user = Auth::user();
        
        // Check if user has an employee record
        if (!$user->employee) {
            return redirect()->route('timekeeping.index')->with('error', 'Employee record not found. Please contact administrator.');
        }

        $employee = $user->employee;

        // Find today's attendance
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())
            ->first();

        if (!$attendance) {
            return redirect()->route('timekeeping.index')->with('error', 'Please clock in first.');
        }

        if ($attendance->clock_out) {
            return redirect()->route('timekeeping.index')->with('error', 'You have already clocked out today.');
        }

        // Update clock out time and calculate hours
        $attendance->update([
            'clock_out' => now(),
            'total_hours' => $attendance->calculateTotalHours(),
            'late_minutes' => $attendance->calculateLateMinutes(),
        ]);

        return redirect()->route('timekeeping.index')->with('success', 'Clocked out successfully at ' . now()->format('h:i A'));
    }

    // Show correction requests
    public function correctionRequests()
    {
        $user = Auth::user();
        
        if ($user->employee) {
            // Regular users see only their corrections
            $corrections = AttendanceCorrection::with(['employee', 'attendance'])
                ->where('employee_id', $user->employee->id)
                ->latest()
                ->get();
        } else {
            // Admin or users without employee records see empty list
            $corrections = collect();
        }

        return view('attendance.corrections', compact('corrections'));
    }

    // Request correction
    public function requestCorrection(Request $request)
    {
        $request->validate([
            'correction_date' => 'required|date',
            'requested_clock_in' => 'required|date_format:H:i',
            'requested_clock_out' => 'required|date_format:H:i',
            'reason' => 'required|string|max:500',
        ]);

        $user = Auth::user();
        
        // Check if user has an employee record
        if (!$user->employee) {
            return redirect()->route('attendance.corrections')->with('error', 'Employee record not found. Please contact administrator.');
        }

        $employee = $user->employee;

        // Find or create attendance record
        $attendance = Attendance::firstOrCreate(
            [
                'employee_id' => $employee->id,
                'date' => $request->correction_date,
            ],
            [
                'status' => 'present',
            ]
        );

        // Create correction request
        AttendanceCorrection::create([
            'attendance_id' => $attendance->id,
            'employee_id' => $employee->id,
            'correction_date' => $request->correction_date,
            'requested_clock_in' => $request->requested_clock_in,
            'requested_clock_out' => $request->requested_clock_out,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('attendance.corrections')->with('success', 'Correction request submitted successfully.');
    }

    // Approve correction
    public function approveCorrection($id)
    {
        $correction = AttendanceCorrection::findOrFail($id);
        
        // Update attendance record
        $attendance = $correction->attendance;
        $attendance->update([
            'clock_in' => $correction->requested_clock_in,
            'clock_out' => $correction->requested_clock_out,
            'total_hours' => $attendance->calculateTotalHours(),
            'late_minutes' => $attendance->calculateLateMinutes(),
        ]);

        // Update correction status
        $correction->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'admin_notes' => 'Correction approved by admin.',
        ]);

        return redirect()->route('attendance.corrections')->with('success', 'Correction request approved.');
    }

    // Reject correction
    public function rejectCorrection($id)
    {
        $correction = AttendanceCorrection::findOrFail($id);
        
        $correction->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'admin_notes' => 'Correction rejected by admin.',
        ]);

        return redirect()->route('attendance.corrections')->with('success', 'Correction request rejected.');
    }

    // Get today's attendance for dashboard
    public function getTodayAttendance()
    {
        return Attendance::with('employee')
            ->whereDate('date', today())
            ->get();
    }

    // Get attendance statistics
    public function getAttendanceStats()
    {
        $today = today();
        
        $clockedInToday = Attendance::whereDate('date', $today)
            ->whereNotNull('clock_in')
            ->count();

        $pendingRequests = AttendanceCorrection::pending()->count();

        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();
        $thisWeek = Attendance::whereBetween('date', [$weekStart, $weekEnd])
            ->count();

        $absences = Attendance::whereDate('date', $today)
            ->where('status', 'absent')
            ->count();

        return [
            'clocked_in_today' => $clockedInToday,
            'pending_requests' => $pendingRequests,
            'this_week' => $thisWeek,
            'absences' => $absences,
        ];
    }

    // Check if user is admin (for admin features)
    private function isAdmin()
    {
        $user = Auth::user();
        return $user && ($user->isAdmin || $user->role == 'admin');
    }
}