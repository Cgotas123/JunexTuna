<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\CorrectionController;
use App\Http\Controllers\Admin\LeaveController as AdminLeaveController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\EmployeeAttendanceController;
use App\Http\Controllers\Employee\AttendanceCorrectionController;
use App\Http\Controllers\Employee\LeaveController as EmployeeLeaveController;
use App\Http\Controllers\Employee\TimeKeepingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes (Login & Registration)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // Login route - show login form
    Route::get('/login', function () {
        return view('login'); // Show the login form
    })->name('login');
    
    Route::post('/login', [AuthController::class, 'login']);
    
    // Directly use your existing register view
    Route::get('/register', function () {
        return view('register'); // Your existing register.blade.php in views folder
    })->name('register');
    
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard redirect based on user role
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('employee.dashboard');
        }
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE ROUTES (Self-Service) - Employee Access Only
    |--------------------------------------------------------------------------
    */
    Route::prefix('employee')->name('employee.')->middleware(\App\Http\Middleware\EmployeeMiddleware::class)->group(function () {
        // Employee Dashboard
        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');

        // Employee Attendance - Clock In/Out
        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [EmployeeAttendanceController::class, 'index'])->name('index');
            Route::post('/clock-in', [EmployeeAttendanceController::class, 'clockIn'])->name('clock-in');
            Route::post('/clock-out', [EmployeeAttendanceController::class, 'clockOut'])->name('clock-out');
            Route::get('/history', [EmployeeAttendanceController::class, 'history'])->name('history');
        });

        // Employee Timekeeping - View History
        Route::prefix('timekeeping')->name('timekeeping.')->group(function () {
            Route::get('/', [TimeKeepingController::class, 'index'])->name('index');
            Route::get('/records', [TimeKeepingController::class, 'records'])->name('records');
        });

        // Employee Correction Requests
        Route::prefix('corrections')->name('corrections.')->group(function () {
            Route::get('/', [AttendanceCorrectionController::class, 'index'])->name('index');
            Route::get('/create', [AttendanceCorrectionController::class, 'create'])->name('create');
            Route::post('/', [AttendanceCorrectionController::class, 'store'])->name('store');
            Route::get('/{correction}', [AttendanceCorrectionController::class, 'show'])->name('show');
        });

        // Employee Leave Management
        Route::prefix('leaves')->name('leaves.')->group(function () {
            Route::get('/', [EmployeeLeaveController::class, 'index'])->name('index');
            Route::get('/create', [EmployeeLeaveController::class, 'create'])->name('create');
            Route::post('/', [EmployeeLeaveController::class, 'store'])->name('store');
            Route::get('/{leave}', [EmployeeLeaveController::class, 'show'])->name('show');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES (For Admin Users Only)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\AdminMiddleware::class)->group(function () {
        // Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Employees CRUD
        Route::resource('employees', EmployeeController::class);

        // Admin Timekeeping Management
        Route::prefix('timekeeping')->name('timekeeping.')->group(function () {
            Route::get('/', function () {
                return view('admin.timekeeping.index');
            })->name('index');
            
            Route::get('/records', function () {
                return view('admin.timekeeping.records');
            })->name('records');
        });

        // Admin Correction Management
        Route::prefix('corrections')->name('corrections.')->group(function () {
            Route::get('/', [CorrectionController::class, 'index'])->name('index');
            Route::post('/{correction}/approve', [CorrectionController::class, 'approve'])->name('approve');
            Route::post('/{correction}/reject', [CorrectionController::class, 'reject'])->name('reject');
        });

        // Admin Leave Management
        Route::prefix('leaves')->name('leaves.')->group(function () {
            Route::get('/', [AdminLeaveController::class, 'index'])->name('index');
            Route::put('/{leave}/approve', [AdminLeaveController::class, 'approve'])->name('approve');
            Route::put('/{leave}/reject', [AdminLeaveController::class, 'reject'])->name('reject');
        });

        // Payroll Management
        Route::prefix('payroll')->name('payroll.')->group(function () {
            Route::get('/', [PayrollController::class, 'index'])->name('index');
            Route::post('/process', [PayrollController::class, 'process'])->name('process');
            Route::get('/{payroll}', [PayrollController::class, 'show'])->name('show');
            Route::get('/{payroll}/payslip', [PayrollController::class, 'generatePayslip'])->name('payslip');
            Route::get('/{payroll}/payslip/pdf', [PayrollController::class, 'generatePayslipPdf'])->name('payslip.pdf');
            Route::post('/{payroll}/bonus', [PayrollController::class, 'addBonus'])->name('bonus.add');
            Route::delete('/bonus/{bonus}', [PayrollController::class, 'removeBonus'])->name('bonus.remove');
            Route::put('/{payroll}/authorize', [PayrollController::class, 'authorizePayroll'])->name('authorize');
            Route::post('/{payroll}/disburse', [PayrollController::class, 'disburse'])->name('disburse');
            Route::delete('/{payroll}', [PayrollController::class, 'destroy'])->name('destroy');
        });

        // Holiday Management
        Route::resource('holidays', HolidayController::class);

        // Overtime Rules Management
        Route::prefix('overtime-rules')->name('overtime-rules.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\OvertimeRuleController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\OvertimeRuleController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\OvertimeRuleController::class, 'store'])->name('store');
            Route::get('/{overtimeRule}', [\App\Http\Controllers\Admin\OvertimeRuleController::class, 'show'])->name('show');
            Route::get('/{overtimeRule}/edit', [\App\Http\Controllers\Admin\OvertimeRuleController::class, 'edit'])->name('edit');
            Route::put('/{overtimeRule}', [\App\Http\Controllers\Admin\OvertimeRuleController::class, 'update'])->name('update');
            Route::delete('/{overtimeRule}', [\App\Http\Controllers\Admin\OvertimeRuleController::class, 'destroy'])->name('destroy');
            Route::patch('/{overtimeRule}/toggle', [\App\Http\Controllers\Admin\OvertimeRuleController::class, 'toggle'])->name('toggle');
        });

        // Tax Tables Management
        Route::prefix('tax-tables')->name('tax-tables.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\TaxTableController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\TaxTableController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\TaxTableController::class, 'store'])->name('store');
            Route::get('/{taxTable}/edit', [\App\Http\Controllers\Admin\TaxTableController::class, 'edit'])->name('edit');
            Route::put('/{taxTable}', [\App\Http\Controllers\Admin\TaxTableController::class, 'update'])->name('update');
            Route::delete('/{taxTable}', [\App\Http\Controllers\Admin\TaxTableController::class, 'destroy'])->name('destroy');
            Route::post('/copy-year', [\App\Http\Controllers\Admin\TaxTableController::class, 'copyYear'])->name('copy-year');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Default Route - Show login form
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('employee.dashboard');
        }
    }
    return redirect()->route('login'); // Redirect to login form
});

// Test route for debugging corrections
Route::get('/test-correction', function () {
    $employee = \App\Models\Employee::first();
    if (!$employee) {
        return 'No employee found';
    }
    
    $attendance = \App\Models\Attendance::where('employee_id', $employee->id)->first();
    if (!$attendance) {
        return 'No attendance found for employee: ' . $employee->first_name;
    }
    
    try {
        $correction = \App\Models\AttendanceCorrection::create([
            'employee_id' => $employee->id,
            'attendance_id' => $attendance->id,
            'current_clock_in' => $attendance->clock_in,
            'current_clock_out' => $attendance->clock_out,
            'requested_clock_in' => '08:30:00',
            'requested_clock_out' => '17:30:00',
            'correction_date' => $attendance->date,
            'correction_type' => 'both_times',
            'reason' => 'Test correction request',
            'status' => 'pending',
        ]);
        return 'Correction created successfully! ID: ' . $correction->id;
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});