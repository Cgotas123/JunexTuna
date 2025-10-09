<?php

namespace App\Http\Controllers;

use App\Models\AttendanceCorrection;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceCorrectionController extends Controller
{
    public function index()
    {
        $query = AttendanceCorrection::with(['employee', 'attendance']);

        if (Auth::user()->is_admin) {
            $corrections = $query->latest()->get();
        } else {
            // FIX: Use employee_id for non-admin users
            $corrections = $query->where('employee_id', Auth::id())
                               ->latest()
                               ->get();
        }

        // Debug: Check what data we're getting
        logger('=== CORRECTIONS INDEX DEBUG ===');
        logger('User ID: ' . Auth::id());
        logger('Is Admin: ' . (Auth::user()->is_admin ? 'Yes' : 'No'));
        logger('Total corrections found: ' . $corrections->count());
        
        foreach ($corrections as $index => $correction) {
            logger("Correction {$index}: ID: {$correction->id}, Employee: {$correction->employee_id}, Status: {$correction->status}");
        }

        $stats = [
            'total_requests' => $corrections->count(),
            'pending' => $corrections->where('status', 'pending')->count(),
            'approved' => $corrections->where('status', 'approved')->count(),
            'rejected' => $corrections->where('status', 'rejected')->count(),
        ];

        return view('attendance-corrections.index', compact('corrections', 'stats'));
    }

    public function create()
    {
        if (Auth::user()->is_admin) {
            $employees = Employee::all();
        } else {
            $employees = collect([Auth::user()]);
        }

        $userId = Auth::id();
        
        // FIXED: Get ALL attendance records, not just those with clock_in
        $attendances = Attendance::where('employee_id', $userId)
            ->whereDate('date', '>=', now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get();

        // Debug logging to check what data we're getting
        logger('=== ATTENDANCE RECORDS DEBUG ===');
        logger('User ID: ' . $userId);
        logger('Total records found: ' . $attendances->count());
        
        foreach ($attendances as $index => $attendance) {
            logger("Record {$index}: Date: {$attendance->date}, Clock In: {$attendance->clock_in}, Clock Out: {$attendance->clock_out}");
        }

        return view('attendance-corrections.create', compact('attendances', 'employees'));
    }

    public function store(Request $request)
    {
        logger('=== ATTENDANCE CORRECTION SUBMISSION ===');
        logger('All form data:', $request->all());

        // Validate required fields
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_id' => 'required|exists:attendances,id',
            'requested_clock_in' => 'required|date_format:H:i',
            'requested_clock_out' => 'required|date_format:H:i',
            'correction_date' => 'required|date',
            'reason' => 'required|string|min:10|max:1000',
        ]);

        logger('Validation passed:', $validated);

        // Check permissions
        if (!Auth::user()->is_admin && $request->employee_id != Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        // Get the original attendance record
        $attendance = Attendance::find($request->attendance_id);
        if (!$attendance) {
            return redirect()->back()->with('error', 'Attendance record not found.');
        }

        // Verify attendance belongs to employee
        if ($attendance->employee_id != $request->employee_id) {
            logger('Attendance employee mismatch:', [
                'attendance_employee_id' => $attendance->employee_id,
                'request_employee_id' => $request->employee_id
            ]);
            return redirect()->back()->with('error', 'Invalid attendance record for selected employee.');
        }

        // Validate time logic
        if ($request->requested_clock_in >= $request->requested_clock_out) {
            return redirect()->back()->with('error', 'Clock out time must be after clock in time.');
        }

        // Determine correction type
        $correctionType = $this->determineCorrectionType(
            $attendance->clock_in, 
            $attendance->clock_out, 
            $request->requested_clock_in, 
            $request->requested_clock_out
        );

        try {
            // Create correction record
            $correctionData = [
                'employee_id' => $request->employee_id,
                'attendance_id' => $request->attendance_id,
                'current_clock_in' => $attendance->clock_in,
                'current_clock_out' => $attendance->clock_out,
                'requested_clock_in' => $request->requested_clock_in,
                'requested_clock_out' => $request->requested_clock_out,
                'correction_date' => $request->correction_date,
                'correction_type' => $correctionType,
                'reason' => $request->reason,
                'status' => 'pending',
            ];

            logger('Creating correction with data:', $correctionData);

            $correction = AttendanceCorrection::create($correctionData);

            logger('Correction created successfully:', ['id' => $correction->id]);

            return redirect()->route('attendance.corrections')
                ->with('success', 'Correction request submitted successfully!');

        } catch (\Exception $e) {
            logger('Error creating correction:', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Failed to submit correction request: ' . $e->getMessage());
        }
    }

    public function edit(AttendanceCorrection $correction)
    {
        if ($correction->employee_id != Auth::id() && !Auth::user()->is_admin) {
            return redirect()->route('attendance.corrections')->with('error', 'Unauthorized action.');
        }

        if ($correction->status != 'pending') {
            return redirect()->route('attendance.corrections')->with('error', 'Cannot edit a processed request.');
        }

        if (Auth::user()->is_admin) {
            $employees = Employee::all();
        } else {
            $employees = collect([Auth::user()]);
        }

        $attendances = Attendance::where('employee_id', $correction->employee_id)
            ->whereDate('date', '>=', now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get();

        return view('attendance-corrections.edit', compact('correction', 'attendances', 'employees'));
    }

    public function update(Request $request, AttendanceCorrection $correction)
    {
        if ($correction->employee_id != Auth::id() && !Auth::user()->is_admin) {
            return redirect()->route('attendance.corrections')->with('error', 'Unauthorized action.');
        }

        if ($correction->status != 'pending') {
            return redirect()->route('attendance.corrections')->with('error', 'Cannot update a processed request.');
        }

        $validated = $request->validate([
            'requested_clock_in' => 'required|date_format:H:i',
            'requested_clock_out' => 'required|date_format:H:i',
            'correction_date' => 'required|date',
            'reason' => 'required|string|min:10|max:1000',
        ]);

        if ($request->requested_clock_in >= $request->requested_clock_out) {
            return redirect()->back()->with('error', 'Clock out time must be after clock in time.');
        }

        // Update correction type
        $correctionType = $this->determineCorrectionType(
            $correction->current_clock_in, 
            $correction->current_clock_out, 
            $request->requested_clock_in, 
            $request->requested_clock_out
        );

        $correction->update([
            'requested_clock_in' => $request->requested_clock_in,
            'requested_clock_out' => $request->requested_clock_out,
            'correction_date' => $request->correction_date,
            'correction_type' => $correctionType,
            'reason' => $request->reason,
        ]);

        return redirect()->route('attendance.corrections')->with('success', 'Correction request updated successfully.');
    }

    public function destroy(AttendanceCorrection $correction)
    {
        if ($correction->employee_id != Auth::id() && !Auth::user()->is_admin) {
            return redirect()->route('attendance.corrections')->with('error', 'Unauthorized action.');
        }

        if ($correction->status != 'pending' && !Auth::user()->is_admin) {
            return redirect()->route('attendance.corrections')->with('error', 'Cannot delete a processed request.');
        }

        $correction->delete();

        return redirect()->route('attendance.corrections')->with('success', 'Correction request deleted successfully.');
    }

    public function approve(AttendanceCorrection $correction)
    {
        if (!Auth::user()->is_admin) {
            return redirect()->route('attendance.corrections')->with('error', 'Unauthorized action.');
        }

        if ($correction->status != 'pending') {
            return redirect()->route('attendance.corrections')->with('error', 'Request already processed.');
        }

        try {
            // Update the original attendance record
            $attendance = $correction->attendance;
            
            $attendance->clock_in = $correction->requested_clock_in;
            $attendance->clock_out = $correction->requested_clock_out;

            // Recalculate hours
            if ($attendance->clock_in && $attendance->clock_out) {
                $attendance->total_hours = $this->calculateTotalHours($attendance->clock_in, $attendance->clock_out);
                $attendance->late_minutes = $this->calculateLateMinutes($attendance->clock_in);
            }

            $attendance->save();

            // Update correction status
            $correction->update([
                'status' => 'approved',
                'processed_by' => Auth::id(),
                'processed_at' => now(),
            ]);

            return redirect()->route('attendance.corrections')->with('success', 'Correction approved and attendance updated successfully.');

        } catch (\Exception $e) {
            logger('Error approving correction:', ['error' => $e->getMessage()]);
            return redirect()->route('attendance.corrections')->with('error', 'Failed to approve correction: ' . $e->getMessage());
        }
    }

    public function reject(AttendanceCorrection $correction)
    {
        if (!Auth::user()->is_admin) {
            return redirect()->route('attendance.corrections')->with('error', 'Unauthorized action.');
        }

        if ($correction->status != 'pending') {
            return redirect()->route('attendance.corrections')->with('error', 'Request already processed.');
        }

        $correction->update([
            'status' => 'rejected',
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        return redirect()->route('attendance.corrections')->with('success', 'Correction request rejected.');
    }

    /**
     * Determine the type of correction based on time changes
     */
    private function determineCorrectionType($currentIn, $currentOut, $requestedIn, $requestedOut)
    {
        $changes = [];
        
        // Handle null values properly
        $currentIn = $currentIn ?? '';
        $currentOut = $currentOut ?? '';
        $requestedIn = $requestedIn ?? '';
        $requestedOut = $requestedOut ?? '';
        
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
        } else {
            return 'no_change';
        }
    }

    private function calculateTotalHours($clockIn, $clockOut)
    {
        try {
            $start = Carbon::parse($clockIn);
            $end = Carbon::parse($clockOut);
            return round($end->diffInMinutes($start) / 60, 2);
        } catch (\Exception $e) {
            logger('Error calculating total hours:', ['clockIn' => $clockIn, 'clockOut' => $clockOut, 'error' => $e->getMessage()]);
            return 0;
        }
    }

    private function calculateLateMinutes($clockIn)
    {
        try {
            $clockInTime = Carbon::parse($clockIn);
            $startTime = Carbon::parse('09:00:00');
            
            if ($clockInTime->gt($startTime)) {
                return $clockInTime->diffInMinutes($startTime);
            }
            
            return 0;
        } catch (\Exception $e) {
            logger('Error calculating late minutes:', ['clockIn' => $clockIn, 'error' => $e->getMessage()]);
            return 0;
        }
    }

    public function getEmployeeAttendances($employeeId)
    {
        $attendances = Attendance::where('employee_id', $employeeId)
            ->whereDate('date', '>=', now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get()
            ->map(function ($attendance) {
                return [
                    'id' => $attendance->id,
                    'date' => $attendance->date->format('M d, Y'),
                    'clock_in' => $attendance->clock_in ? Carbon::parse($attendance->clock_in)->format('h:i A') : 'Not clocked in',
                    'clock_out' => $attendance->clock_out ? Carbon::parse($attendance->clock_out)->format('h:i A') : 'Not clocked out',
                    'clock_in_raw' => $attendance->clock_in,
                    'clock_out_raw' => $attendance->clock_out,
                ];
            });

        return response()->json($attendances);
    }
}