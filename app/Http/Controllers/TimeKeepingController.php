<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimekeepingController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('employee')
            ->whereDate('date', today())
            ->get();
            
        $employees = Employee::all();
        
        return view('timekeeping.index', compact('attendances', 'employees'));
    }
}