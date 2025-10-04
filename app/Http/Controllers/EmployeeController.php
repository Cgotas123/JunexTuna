<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function dashboard()
    {
        $totalEmployees   = Employee::count();
        $presentToday     = Employee::where('status', 'Present')->count();
        $absentToday      = Employee::where('status', 'Absent')->count();
        $payrollThisMonth = Employee::sum('salary'); 

        return view('dashboard', compact(
            'totalEmployees',
            'presentToday',
            'absentToday',
            'payrollThisMonth'
        ));
    }

    public function index()
    {
        $employees = Employee::latest()->paginate(10);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|unique:employees',
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'position'    => 'required|string|max:100',
            'email'       => 'required|email|unique:employees',
            'phone'       => 'required|string|max:20',
            'status'      => 'required|string',
            'hire_date'   => 'required|date',
            'salary'      => 'required|numeric|min:0',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee added successfully!');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_id' => 'required|unique:employees,employee_id,' . $employee->id,
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'position'    => 'required|string|max:100',
            'email'       => 'required|email|unique:employees,email,' . $employee->id,
            'phone'       => 'required|string|max:20',
            'status'      => 'required|string',
            'hire_date'   => 'required|date',
            'salary'      => 'required|numeric|min:0',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully!');
    }
}
