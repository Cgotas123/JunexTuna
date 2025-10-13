<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceCorrection;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CorrectionController extends Controller
{
    public function index()
    {
        $corrections = AttendanceCorrection::with(['employee', 'attendance'])
            ->latest()
            ->paginate(20);

        $stats = [
            'total' => AttendanceCorrection::count(),
            'pending' => AttendanceCorrection::where('status', 'pending')->count(),
            'approved' => AttendanceCorrection::where('status', 'approved')->count(),
            'rejected' => AttendanceCorrection::where('status', 'rejected')->count(),
        ];

        return view('admin.corrections.index', compact('corrections', 'stats'));
    }

    public function approve(Request $request, $id)
    {
        $correction = AttendanceCorrection::findOrFail($id);
        
        if ($correction->status !== 'pending') {
            return redirect()->back()->with('error', 'This correction request has already been processed.');
        }

        try {
            // Update the attendance record
            $attendance = $correction->attendance;
            $attendance->update([
                'clock_in' => $correction->requested_clock_in,
                'clock_out' => $correction->requested_clock_out,
                'status' => $this->determineStatus($correction->requested_clock_in, $correction->requested_clock_out),
                'late_minutes' => $this->calculateLateMinutes($correction->requested_clock_in),
                'total_hours' => $this->calculateTotalHours($correction->requested_clock_in, $correction->requested_clock_out),
                'overtime_hours' => $this->calculateOvertimeHours($correction->requested_clock_in, $correction->requested_clock_out),
            ]);

            // Update correction status
            $correction->update([
                'status' => 'approved',
                'processed_at' => now(),
                'processed_by' => auth()->user()->name,
            ]);

            return redirect()->back()->with('success', 'Correction request approved successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to approve correction request.');
        }
    }

    public function reject(Request $request, $id)
    {
        $correction = AttendanceCorrection::findOrFail($id);
        
        if ($correction->status !== 'pending') {
            return redirect()->back()->with('error', 'This correction request has already been processed.');
        }

        $correction->update([
            'status' => 'rejected',
            'processed_at' => now(),
            'processed_by' => auth()->user()->name,
        ]);

        return redirect()->back()->with('success', 'Correction request rejected.');
    }

    private function determineStatus($clockIn, $clockOut)
    {
        $clockInTime = Carbon::parse($clockIn);
        $expectedTime = Carbon::parse('09:00:00');
        
        if ($clockInTime->gt($expectedTime)) {
            return 'late';
        }
        
        return 'present';
    }

    private function calculateLateMinutes($clockIn)
    {
        $clockInTime = Carbon::parse($clockIn);
        $expectedTime = Carbon::parse('09:00:00');
        
        if ($clockInTime->gt($expectedTime)) {
            return $clockInTime->diffInMinutes($expectedTime);
        }
        
        return 0;
    }

    private function calculateTotalHours($clockIn, $clockOut)
    {
        $start = Carbon::parse($clockIn);
        $end = Carbon::parse($clockOut);
        
        return $end->diffInHours($start) + ($end->diffInMinutes($start) % 60) / 60;
    }

    private function calculateOvertimeHours($clockIn, $clockOut)
    {
        $start = Carbon::parse($clockIn);
        $end = Carbon::parse($clockOut);
        $endOfDay = Carbon::parse('17:00:00');
        
        if ($end->gt($endOfDay)) {
            return $end->diffInHours($endOfDay) + ($end->diffInMinutes($endOfDay) % 60) / 60;
        }
        
        return 0;
    }
}
