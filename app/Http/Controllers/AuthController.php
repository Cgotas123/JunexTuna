<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Admin registration code - change this to whatever you want
    private $adminRegistrationCode = 'admin2025';

    public function showLogin()
    {
        return view('register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            
            $user = auth()->user();
            
            if ($user->is_admin) {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Administrator!');
            } else {
                return redirect()->route('employee.dashboard')->with('success', 'Welcome back!');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'user_type' => 'required|in:employee,admin',
            'admin_code' => 'nullable|string', // Add admin code field
        ]);

        // ADMIN CODE VALIDATION
        if ($validated['user_type'] === 'admin') {
            if (empty($validated['admin_code'])) {
                return redirect()->back()->withErrors([
                    'admin_code' => 'Admin registration code is required for administrator accounts.'
                ])->withInput();
            }

            if ($validated['admin_code'] !== $this->adminRegistrationCode) {
                return redirect()->back()->withErrors([
                    'admin_code' => 'Invalid admin registration code. Please contact system administrator.'
                ])->withInput();
            }
        }

        // Create User
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_admin' => $validated['user_type'] === 'admin',
        ]);

        // If user is employee, create employee record WITH user_id
        if ($validated['user_type'] === 'employee') {
            $nameParts = explode(' ', $validated['name'], 2);
            
            // Generate employee ID
            $employeeId = 'EMP' . str_pad(Employee::count() + 1, 4, '0', STR_PAD_LEFT);
            
            Employee::create([
                'user_id' => $user->id,
                'employee_id' => $employeeId,
                'first_name' => $nameParts[0],
                'last_name' => $nameParts[1] ?? '',
                'email' => $validated['email'],
                'position' => 'Staff',
                'department' => 'General',
                'employment_type' => 'full_time',
                'base_salary' => 25000.00, // Default salary
                'pay_frequency' => 'monthly',
                'status' => 'active',
                'hire_date' => now(),
            ]);
        }

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Account created successfully!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }

    /**
     * ADMIN ACCESS CONTROL - Middleware to check if user is admin
     */
    public function checkAdminAccess()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (!auth()->user()->is_admin) {
            return redirect()->route('employee.dashboard')->with('error', 'Access denied. Administrator privileges required.');
        }

        return true;
    }
}