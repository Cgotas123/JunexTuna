<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get employee statistics
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        
        // Get today's attendance
        $todayAttendance = Attendance::whereDate('date', today())->count();
        $todayPresent = Attendance::whereDate('date', today())
            ->where('status', 'present')
            ->count();
        
        // Get pending correction requests
        $pendingCorrections = AttendanceCorrection::where('status', 'pending')->count();
        
        // Get pending payroll (not yet authorized)
        $pendingPayroll = Payroll::where('status', 'pending')->count();
        
        // Get recent activities
        $recentActivities = $this->getRecentActivities();
        
        // Get weekly attendance data
        $weeklyAttendance = $this->getWeeklyAttendanceData();
        
        return view('admin.dashboard', compact(
            'totalEmployees',
            'activeEmployees', 
            'todayAttendance',
            'todayPresent',
            'pendingCorrections',
            'pendingPayroll',
            'recentActivities',
            'weeklyAttendance'
        ));
    }
    
    private function getRecentActivities()
    {
        $activities = collect();
        
        // Recent employee registrations
        $recentEmployees = Employee::with('user')
            ->latest()
            ->take(3)
            ->get();
            
        foreach ($recentEmployees as $employee) {
            $activities->push([
                'type' => 'employee_registered',
                'title' => 'New Employee Registered',
                'description' => $employee->first_name . ' ' . $employee->last_name . ' joined the team',
                'time' => $employee->created_at,
                'icon' => 'fas fa-user-plus',
                'color' => 'bg-primary-light'
            ]);
        }
        
        // Recent attendance records
        $recentAttendance = Attendance::with('employee')
            ->latest()
            ->take(3)
            ->get();
            
        foreach ($recentAttendance as $attendance) {
            $activities->push([
                'type' => 'attendance_recorded',
                'title' => 'Attendance Recorded',
                'description' => $attendance->employee->first_name . ' ' . $attendance->employee->last_name . ' clocked in',
                'time' => $attendance->created_at,
                'icon' => 'fas fa-clock',
                'color' => 'bg-success-light'
            ]);
        }
        
        // Recent correction requests
        $recentCorrections = AttendanceCorrection::with('employee')
            ->latest()
            ->take(3)
            ->get();
            
        foreach ($recentCorrections as $correction) {
            $activities->push([
                'type' => 'correction_requested',
                'title' => 'Correction Request Submitted',
                'description' => $correction->employee->first_name . ' ' . $correction->employee->last_name . ' requested time correction',
                'time' => $correction->created_at,
                'icon' => 'fas fa-edit',
                'color' => 'bg-warning-light'
            ]);
        }
        
        return $activities->sortByDesc('time')->take(5);
    }
    
    private function getWeeklyAttendanceData()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        
        $weeklyData = [];
        
        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $dayName = $date->format('D');
            
            $totalEmployees = Employee::where('status', 'active')->count();
            $presentToday = Attendance::whereDate('date', $date)
                ->where('status', 'present')
                ->count();
            
            $attendanceRate = $totalEmployees > 0 ? ($presentToday / $totalEmployees) * 100 : 0;
            
            $weeklyData[] = [
                'day' => $dayName,
                'date' => $date->format('M d'),
                'present' => $presentToday,
                'total' => $totalEmployees,
                'rate' => round($attendanceRate, 1)
            ];
        }
        
        return $weeklyData;
    }
}
