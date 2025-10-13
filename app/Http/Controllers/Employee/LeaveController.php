<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LeaveController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;

        $leaves = Leave::where('employee_id', $employee->id)
            ->latest()
            ->paginate(20);

        $stats = [
            'total' => Leave::where('employee_id', $employee->id)->count(),
            'pending' => Leave::where('employee_id', $employee->id)->where('status', 'pending')->count(),
            'approved' => Leave::where('employee_id', $employee->id)->where('status', 'approved')->count(),
            'rejected' => Leave::where('employee_id', $employee->id)->where('status', 'rejected')->count(),
        ];

        return view('employee.leaves.index', compact('leaves', 'stats'));
    }

    public function create()
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }

        return view('employee.leaves.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:sick,vacation,personal,emergency',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10|max:1000',
        ]);

        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        $employee = $user->employee;

        // Calculate days
        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $days = $startDate->diffInDays($endDate) + 1;

        // Check if dates are weekends only
        $weekdays = 0;
        $current = $startDate->copy();
        while ($current <= $endDate) {
            if ($current->isWeekday()) {
                $weekdays++;
            }
            $current->addDay();
        }

        if ($weekdays == 0) {
            return redirect()->back()->with('error', 'Leave cannot be requested for weekends only.');
        }

        try {
            Leave::create([
                'employee_id' => $employee->id,
                'type' => $validated['type'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'days' => $days,
                'reason' => $validated['reason'],
                'status' => 'pending',
            ]);

            return redirect()->route('employee.leaves.index')
                ->with('success', 'Leave request submitted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to submit leave request.');
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        
        if (!$user->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }

        $leave = Leave::where('id', $id)
            ->where('employee_id', $user->employee->id)
            ->firstOrFail();

        return view('employee.leaves.show', compact('leave'));
    }
}