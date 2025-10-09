<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        // Department filter
        if ($request->has('department') && $request->department != '') {
            $query->where('department', $request->department);
        }

        // Status filter
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Employment type filter
        if ($request->has('employment_type') && $request->employment_type != '') {
            $query->where('employment_type', $request->employment_type);
        }

        $employees = $query->latest()->paginate(10);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        \Log::info('Employee Store Request:', $request->all());

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'required|string|max:20',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'employment_type' => 'required|in:full_time,part_time,contract,temporary',
            'base_salary' => 'required|numeric|min:0',
            'pay_frequency' => 'required|in:weekly,bi_weekly,monthly',
            'hire_date' => 'required|date',
        ]);

        try {
            \Log::info('Starting employee creation process');

            // Create user account first
            $user = User::create([
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'password' => Hash::make('password123'),
                'role' => 'employee',
            ]);

            \Log::info('User created with ID: ' . $user->id);

            // Generate employee ID
            $employeeId = 'EMP' . str_pad(Employee::count() + 1, 4, '0', STR_PAD_LEFT);

            // Create employee record
            $employee = Employee::create([
                'user_id' => $user->id,
                'employee_id' => $employeeId,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'department' => $request->department,
                'position' => $request->position,
                'employment_type' => $request->employment_type,
                'base_salary' => $request->base_salary,
                'pay_frequency' => $request->pay_frequency,
                'hire_date' => $request->hire_date,
                'status' => 'active',
            ]);

            \Log::info('Employee created successfully with ID: ' . $employee->id);

            return redirect()->route('employees.index')->with('success', 'Employee created successfully!');

        } catch (\Exception $e) {
            \Log::error('Error creating employee: ' . $e->getMessage());

            // Delete user if employee creation failed
            if (isset($user)) {
                $user->delete();
            }

            return redirect()->back()->with('error', 'Error creating employee: ' . $e->getMessage())->withInput();
        }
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
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'required|string|max:20',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'employment_type' => 'required|in:full_time,part_time,contract,temporary',
            'base_salary' => 'required|numeric|min:0',
            'pay_frequency' => 'required|in:weekly,bi_weekly,monthly',
            'hire_date' => 'required|date',
        ]);

        try {
            $employee->update($request->all());

            // Update user if exists
            if ($employee->user) {
                $employee->user->update([
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->email,
                ]);
            }

            return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating employee: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Employee $employee)
    {
        try {
            // Delete user if exists
            if ($employee->user) {
                $employee->user->delete();
            }
            
            $employee->delete();
            
            return redirect()->route('employees.index')->with('success', 'Employee deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error deleting employee: ' . $e->getMessage());
        }
    }
}