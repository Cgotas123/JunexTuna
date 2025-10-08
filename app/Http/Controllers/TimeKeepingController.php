<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\AttendanceCorrection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimekeepingController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('employee')
            ->whereDate('date', today())
            ->get();
            
        $employees = Employee::all();
        
        // Get statistics
        $attendanceController = new AttendanceController();
        $stats = $attendanceController->getAttendanceStats();
        
        return view('timekeeping.index', compact('attendances', 'employees', 'stats'));
    }

    // Show all attendance records with filters
    public function records(Request $request)
    {
        $query = Attendance::with('employee')->latest();

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        } else {
            // Default to current month
            $query->whereMonth('date', now()->month);
        }

        // Filter by employee
        if ($request->has('employee_id') && $request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $attendances = $query->paginate(20);
        $employees = Employee::active()->get();

        return view('timekeeping.records', compact('attendances', 'employees'));
    }

    // Show form to create manual attendance
    public function create()
    {
        $employees = Employee::active()->get();
        return view('timekeeping.create', compact('employees'));
    }

    // Store manual attendance record
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'clock_in' => 'nullable|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,half_day',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if attendance already exists for this employee on this date
        $existingAttendance = Attendance::where('employee_id', $request->employee_id)
            ->whereDate('date', $request->date)
            ->first();

        if ($existingAttendance) {
            return redirect()->route('timekeeping.records')->with('error', 'Attendance record already exists for this employee on the selected date.');
        }

        $attendanceData = [
            'employee_id' => $request->employee_id,
            'date' => $request->date,
            'status' => $request->status,
            'notes' => $request->notes,
        ];

        // Only add clock_in/clock_out if status is present or late
        if (in_array($request->status, ['present', 'late', 'half_day'])) {
            $attendanceData['clock_in'] = $request->clock_in;
            $attendanceData['clock_out'] = $request->clock_out;
        } else {
            // For absent status, clear clock in/out times
            $attendanceData['clock_in'] = null;
            $attendanceData['clock_out'] = null;
            $attendanceData['total_hours'] = 0;
            $attendanceData['late_minutes'] = 0;
        }

        $attendance = Attendance::create($attendanceData);

        // Calculate hours and late minutes if clock_out is provided and status is present/late
        if ($request->clock_out && in_array($request->status, ['present', 'late', 'half_day'])) {
            $attendance->update([
                'total_hours' => $attendance->calculateTotalHours(),
                'late_minutes' => $attendance->calculateLateMinutes(),
            ]);
        }

        return redirect()->route('timekeeping.records')->with('success', 'Attendance record created successfully.');
    }

    // Show form to edit attendance
    public function edit(Attendance $attendance)
    {
        $employees = Employee::active()->get();
        return view('timekeeping.edit', compact('attendance', 'employees'));
    }

    // Update attendance record
    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'clock_in' => 'nullable|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,half_day',
            'notes' => 'nullable|string|max:500',
        ]);

        $attendanceData = [
            'employee_id' => $request->employee_id,
            'date' => $request->date,
            'status' => $request->status,
            'notes' => $request->notes,
        ];

        // Handle clock in/out based on status
        if (in_array($request->status, ['present', 'late', 'half_day'])) {
            $attendanceData['clock_in'] = $request->clock_in;
            $attendanceData['clock_out'] = $request->clock_out;
            
            // Calculate hours if both times are provided
            if ($request->clock_in && $request->clock_out) {
                $tempAttendance = new Attendance($attendanceData);
                $attendanceData['total_hours'] = $tempAttendance->calculateTotalHours();
                $attendanceData['late_minutes'] = $tempAttendance->calculateLateMinutes();
            }
        } else {
            // For absent status, clear clock in/out times and hours
            $attendanceData['clock_in'] = null;
            $attendanceData['clock_out'] = null;
            $attendanceData['total_hours'] = 0;
            $attendanceData['late_minutes'] = 0;
        }

        $attendance->update($attendanceData);

        return redirect()->route('timekeeping.records')->with('success', 'Attendance record updated successfully.');
    }

    // Delete attendance record
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('timekeeping.records')->with('success', 'Attendance record deleted successfully.');
    }

    // Mark employee as present
    public function markPresent(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
        ]);

        // Check if attendance already exists
        $existingAttendance = Attendance::where('employee_id', $request->employee_id)
            ->whereDate('date', $request->date)
            ->first();

        if ($existingAttendance) {
            return redirect()->back()->with('error', 'Attendance record already exists for this employee on the selected date.');
        }

        Attendance::create([
            'employee_id' => $request->employee_id,
            'date' => $request->date,
            'status' => 'present',
            'clock_in' => '09:00', // Default clock in time
            'clock_out' => '17:00', // Default clock out time
            'total_hours' => 8, // Default 8 hours
            'late_minutes' => 0,
        ]);

        return redirect()->route('timekeeping.records')->with('success', 'Employee marked as present successfully.');
    }

    // Mark employee as absent
    public function markAbsent(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'reason' => 'nullable|string|max:500',
        ]);

        // Check if attendance already exists
        $existingAttendance = Attendance::where('employee_id', $request->employee_id)
            ->whereDate('date', $request->date)
            ->first();

        if ($existingAttendance) {
            return redirect()->back()->with('error', 'Attendance record already exists for this employee on the selected date.');
        }

        Attendance::create([
            'employee_id' => $request->employee_id,
            'date' => $request->date,
            'status' => 'absent',
            'notes' => $request->reason,
            'clock_in' => null,
            'clock_out' => null,
            'total_hours' => 0,
            'late_minutes' => 0,
        ]);

        return redirect()->route('timekeeping.records')->with('success', 'Employee marked as absent successfully.');
    }

    // Quick mark present/absent for multiple employees
    public function quickMark(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'employees' => 'required|array',
            'status' => 'required|in:present,absent',
        ]);

        $date = $request->date;
        $status = $request->status;
        $markedCount = 0;

        foreach ($request->employees as $employeeId) {
            // Check if attendance already exists
            $existingAttendance = Attendance::where('employee_id', $employeeId)
                ->whereDate('date', $date)
                ->first();

            if (!$existingAttendance) {
                $attendanceData = [
                    'employee_id' => $employeeId,
                    'date' => $date,
                    'status' => $status,
                ];

                if ($status === 'present') {
                    $attendanceData['clock_in'] = '09:00';
                    $attendanceData['clock_out'] = '17:00';
                    $attendanceData['total_hours'] = 8;
                    $attendanceData['late_minutes'] = 0;
                } else {
                    $attendanceData['clock_in'] = null;
                    $attendanceData['clock_out'] = null;
                    $attendanceData['total_hours'] = 0;
                    $attendanceData['late_minutes'] = 0;
                }

                Attendance::create($attendanceData);
                $markedCount++;
            }
        }

        $message = $markedCount . ' employee(s) marked as ' . $status . ' successfully.';
        if ($markedCount < count($request->employees)) {
            $message .= ' Some employees already had attendance records for this date.';
        }

        return redirect()->route('timekeeping.records')->with('success', $message);
    }

    // Bulk actions
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,mark_present,mark_absent',
            'attendance_ids' => 'required|array',
        ]);

        $attendanceIds = $request->attendance_ids;

        switch ($request->action) {
            case 'delete':
                Attendance::whereIn('id', $attendanceIds)->delete();
                $message = 'Selected attendance records deleted successfully.';
                break;
            
            case 'mark_present':
                Attendance::whereIn('id', $attendanceIds)->update([
                    'status' => 'present',
                    'clock_in' => '09:00',
                    'clock_out' => '17:00',
                    'total_hours' => 8,
                    'late_minutes' => 0
                ]);
                $message = 'Selected records marked as present.';
                break;
            
            case 'mark_absent':
                Attendance::whereIn('id', $attendanceIds)->update([
                    'status' => 'absent',
                    'clock_in' => null,
                    'clock_out' => null,
                    'total_hours' => 0,
                    'late_minutes' => 0
                ]);
                $message = 'Selected records marked as absent.';
                break;
        }

        return redirect()->route('timekeeping.records')->with('success', $message);
    }
}