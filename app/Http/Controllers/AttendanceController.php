<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function clockIn(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id'
        ]);

        $attendance = Attendance::create([
            'employee_id' => $request->employee_id,
            'date' => now()->toDateString(),
            'clock_in' => now(),
            'status' => 'present'
        ]);

        return redirect()->back()->with('success', 'Clock in recorded successfully.');
    }

    public function clockOut(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id'
        ]);

        $attendance = Attendance::where('employee_id', $request->employee_id)
            ->where('date', now()->toDateString())
            ->first();

        if ($attendance) {
            $attendance->update([
                'clock_out' => now(),
                'hours_worked' => $this->calculateHours($attendance->clock_in, now())
            ]);

            return redirect()->back()->with('success', 'Clock out recorded successfully.');
        }

        return redirect()->back()->with('error', 'No clock in found for today.');
    }

    public function requestCorrection(Request $request)
    {
        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'reason' => 'required|string',
            'correct_date' => 'required|date',
            'correct_clock_in' => 'nullable',
            'correct_clock_out' => 'nullable'
        ]);

        AttendanceCorrection::create([
            'attendance_id' => $request->attendance_id,
            'employee_id' => Auth::id(),
            'reason' => $request->reason,
            'correct_date' => $request->correct_date,
            'correct_clock_in' => $request->correct_clock_in,
            'correct_clock_out' => $request->correct_clock_out,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Correction request submitted successfully.');
    }

    public function correctionRequests()
    {
        $corrections = AttendanceCorrection::with(['attendance', 'employee'])
            ->where('status', 'pending')
            ->get();

        return view('attendance.corrections', compact('corrections'));
    }

    public function approveCorrection($id)
    {
        $correction = AttendanceCorrection::findOrFail($id);
        
        $correction->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now()
        ]);

        // Update the original attendance record
        $correction->attendance->update([
            'date' => $correction->correct_date,
            'clock_in' => $correction->correct_clock_in,
            'clock_out' => $correction->correct_clock_out,
            'needs_correction' => false
        ]);

        return redirect()->back()->with('success', 'Correction approved successfully.');
    }

    public function rejectCorrection($id)
    {
        $correction = AttendanceCorrection::findOrFail($id);
        
        $correction->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now()
        ]);

        return redirect()->back()->with('success', 'Correction rejected successfully.');
    }

    private function calculateHours($clockIn, $clockOut)
    {
        $diff = $clockOut->diffInMinutes($clockIn);
        return round($diff / 60, 2);
    }
}