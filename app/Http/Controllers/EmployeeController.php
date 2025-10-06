<?php
// app/Http/Controllers/EmployeeController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules;

class EmployeeController extends Controller
{
    public function index()
    {
        // Use paginate instead of get() to enable pagination
        $employees = Employee::with('user')->latest()->paginate(10); // 10 employees per page
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:employees',
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'employment_type' => 'required|in:full_time,part_time,contract,temporary',
            'base_salary' => 'required|numeric|min:0',
            'pay_frequency' => 'required|in:monthly,bi_weekly,weekly',
            'hire_date' => 'required|date',
        ]);

        try {
            // ✅ CRITICAL FIX: Check if user already exists with this email
            $existingUser = User::where('email', $request->email)->first();
            
            if ($existingUser) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'The email address "'.$request->email.'" is already registered in the system. Please use a different email address.');
            }

            // Generate employee ID
            $latestEmployee = Employee::latest()->first();
            $nextId = $latestEmployee ? intval(substr($latestEmployee->employee_id, 3)) + 1 : 1;
            $employeeId = 'EMP' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            // Create user account
            $user = User::create([
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'password' => Hash::make('password123'), // Default password
            ]);

            // Build employee data array with column existence checks
            $employeeData = [];

            // Required fields - check if they exist in table
            $requiredFields = [
                'user_id' => $user->id,
                'employee_id' => $employeeId,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'hire_date' => $request->hire_date,
                'position' => $request->position,
                'department' => $request->department,
                'employment_type' => $request->employment_type,
                'base_salary' => $request->base_salary,
                'pay_frequency' => $request->pay_frequency,
                'status' => 'active',
            ];

            foreach ($requiredFields as $column => $value) {
                if (Schema::hasColumn('employees', $column)) {
                    $employeeData[$column] = $value;
                }
            }

            // Optional fields - only add if they exist in table and request
            $optionalFields = [
                'address', 'city', 'state', 'zip_code', 'country', 'date_of_birth',
                'bank_name', 'bank_account_number', 'social_security_number',
                'emergency_contact_name', 'emergency_contact_phone', 'notes'
            ];

            foreach ($optionalFields as $field) {
                if (Schema::hasColumn('employees', $field) && $request->filled($field)) {
                    $employeeData[$field] = $request->$field;
                }
            }

            // Create employee record
            $employee = Employee::create($employeeData);

            return redirect()->route('employees.index')->with('success', 'Employee created successfully.');

        } catch (\Exception $e) {
            // If user was created but employee failed, delete the user
            if (isset($user)) {
                $user->delete();
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating employee: ' . $e->getMessage());
        }
    }

    public function show(Employee $employee)
    {
        $employee->load('payrolls');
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
            'email' => 'required|string|email|max:255|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'employment_type' => 'required|in:full_time,part_time,contract,temporary',
            'base_salary' => 'required|numeric|min:0',
            'pay_frequency' => 'required|in:monthly,bi_weekly,weekly',
        ]);

        try {
            // Build update data with column existence checks
            $updateData = [];

            $fieldsToUpdate = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'position' => $request->position,
                'department' => $request->department,
                'employment_type' => $request->employment_type,
                'base_salary' => $request->base_salary,
                'pay_frequency' => $request->pay_frequency,
            ];

            foreach ($fieldsToUpdate as $column => $value) {
                if (Schema::hasColumn('employees', $column)) {
                    $updateData[$column] = $value;
                }
            }

            $employee->update($updateData);

            // Update user email if changed
            if ($employee->user && $employee->user->email !== $request->email) {
                $employee->user->update(['email' => $request->email]);
            }

            return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating employee: ' . $e->getMessage());
        }
    }

    public function destroy(Employee $employee)
    {
        try {
            // Check if status column exists before updating
            if (Schema::hasColumn('employees', 'status')) {
                $employee->update(['status' => 'terminated']);
            } else {
                $employee->delete();
            }
            
            return redirect()->route('employees.index')->with('success', 'Employee terminated successfully.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error terminating employee: ' . $e->getMessage());
        }
    }
}