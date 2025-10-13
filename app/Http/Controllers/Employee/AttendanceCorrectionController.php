<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\AttendanceCorrection;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceCorrectionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;

        $corrections = AttendanceCorrection::with(['attendance'])
            ->where('employee_id', $employee->id)
            ->latest()
            ->paginate(20);

        // Get stats from separate queries
        $stats = [
            'total_requests' => AttendanceCorrection::where('employee_id', $employee->id)->count(),
            'pending' => AttendanceCorrection::where('employee_id', $employee->id)->where('status', 'pending')->count(),
            'approved' => AttendanceCorrection::where('employee_id', $employee->id)->where('status', 'approved')->count(),
            'rejected' => AttendanceCorrection::where('employee_id', $employee->id)->where('status', 'rejected')->count(),
        ];

        return view('employee.corrections.index', compact('corrections', 'stats'));
    }

    public function create()
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;

        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', '>=', now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get();

        if ($attendances->isEmpty()) {
            return redirect()->route('employee.corrections.index')
                ->with('error', 'No attendance records found for the last 30 days. Please clock in/out first to create attendance records.');
        }

        return view('employee.corrections.create', compact('attendances'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'requested_clock_in' => 'required|date_format:H:i',
            'requested_clock_out' => 'required|date_format:H:i',
            'reason' => 'required|string|min:10|max:1000',
        ]);

        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;
        $attendance = Attendance::findOrFail($request->attendance_id);

        if ($attendance->employee_id != $employee->id) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        if ($request->requested_clock_in >= $request->requested_clock_out) {
            return redirect()->back()->with('error', 'Clock out time must be after clock in time.');
        }

        $correctionType = $this->determineCorrectionType(
            $attendance->clock_in, 
            $attendance->clock_out, 
            $request->requested_clock_in, 
            $request->requested_clock_out
        );

        try {
            AttendanceCorrection::create([
                'employee_id' => $employee->id,
                'attendance_id' => $attendance->id,
                'current_clock_in' => $attendance->clock_in,
                'current_clock_out' => $attendance->clock_out,
                'requested_clock_in' => $attendance->date->format('Y-m-d') . ' ' . $request->requested_clock_in . ':00',
                'requested_clock_out' => $attendance->date->format('Y-m-d') . ' ' . $request->requested_clock_out . ':00',
                'correction_date' => $attendance->date,
                'correct_date' => $attendance->date,
                'correction_type' => $correctionType,
                'reason' => $request->reason,
                'status' => 'pending',
            ]);

            return redirect()->route('employee.corrections.index')
                ->with('success', 'Correction request submitted successfully!');

        } catch (\Exception $e) {
            \Log::error('Correction request failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to submit correction request: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }

        $correction = AttendanceCorrection::with(['attendance'])
            ->where('id', $id)
            ->where('employee_id', $user->employee->id)
            ->firstOrFail();

        return view('employee.corrections.show', compact('correction'));
    }

    private function determineCorrectionType($currentIn, $currentOut, $requestedIn, $requestedOut)
    {
        $changes = [];
        
        $currentIn = $currentIn ? Carbon::parse($currentIn)->format('H:i') : '';
        $currentOut = $currentOut ? Carbon::parse($currentOut)->format('H:i') : '';
        
        if ($currentIn != $requestedIn) {
            $changes[] = 'clock_in';
        }
        
        if ($currentOut != $requestedOut) {
            $changes[] = 'clock_out';
        }

        if (count($changes) === 2) {
            return 'both_times';
        } elseif (count($changes) === 1) {
            return $changes[0];
        }
        
        return 'no_change';
    }
}