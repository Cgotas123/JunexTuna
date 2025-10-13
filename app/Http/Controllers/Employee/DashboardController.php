<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('login')->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;
        
        // Get all employees for the directory
        $employees = Employee::where('status', 'active')
            ->orderBy('first_name')
            ->get();

        // Get today's attendance
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())
            ->first();

        // Get monthly stats
        $monthlyStats = $employee->getMonthlyStats();

        // Get recent attendance
        $recentAttendance = Attendance::where('employee_id', $employee->id)
            ->latest()
            ->take(5)
            ->get();

        return view('employee.dashboard', compact(
            'employee',
            'employees',
            'todayAttendance',
            'monthlyStats',
            'recentAttendance'
        ));
    }
}
