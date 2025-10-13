<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimeKeepingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;

        $attendances = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->paginate(20);

        $stats = [
            'total_days' => $attendances->count(),
            'present_days' => $attendances->where('status', 'present')->count(),
            'late_days' => $attendances->where('status', 'late')->count(),
            'total_hours' => $attendances->sum('total_hours'),
        ];

        return view('employee.timekeeping.index', compact('attendances', 'stats', 'employee'));
    }

    public function records()
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;

        $attendances = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->paginate(30);

        return view('employee.timekeeping.records', compact('attendances', 'employee'));
    }
}   