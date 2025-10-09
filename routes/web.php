<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\TimekeepingController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\AttendanceCorrectionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes (Login & Registration)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('home');
    })->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Employees CRUD
    Route::resource('employees', EmployeeController::class);

    // Timekeeping Routes
    Route::get('/timekeeping', [TimekeepingController::class, 'index'])->name('timekeeping.index');
    Route::get('/timekeeping/records', [TimekeepingController::class, 'records'])->name('timekeeping.records');
    Route::get('/timekeeping/create', [TimekeepingController::class, 'create'])->name('timekeeping.create');
    Route::post('/timekeeping', [TimekeepingController::class, 'store'])->name('timekeeping.store');
    Route::get('/timekeeping/{attendance}/edit', [TimekeepingController::class, 'edit'])->name('timekeeping.edit');
    Route::put('/timekeeping/{attendance}', [TimekeepingController::class, 'update'])->name('timekeeping.update');
    Route::delete('/timekeeping/{attendance}', [TimekeepingController::class, 'destroy'])->name('timekeeping.destroy');
    Route::post('/timekeeping/quick-mark', [TimekeepingController::class, 'quickMark'])->name('timekeeping.quick-mark');
    Route::post('/timekeeping/bulk-action', [TimekeepingController::class, 'bulkAction'])->name('timekeeping.bulk-action');
    Route::post('/timekeeping/manual-clock-in', [TimekeepingController::class, 'manualClockIn'])->name('timekeeping.manual-clock-in');
    Route::post('/timekeeping/manual-clock-out', [TimekeepingController::class, 'manualClockOut'])->name('timekeeping.manual-clock-out');
    
    // Present/Absence Routes
    Route::post('/timekeeping/mark-present', [TimekeepingController::class, 'markPresent'])->name('timekeeping.mark-present');
    Route::post('/timekeeping/mark-absent', [TimekeepingController::class, 'markAbsent'])->name('timekeeping.mark-absent');

    // Attendance Routes (Clock In/Out)
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clockIn');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clockOut');

    // Leave Routes
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
    Route::put('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::put('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');

    // Payroll Routes
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::post('/payroll/process', [PayrollController::class, 'process'])->name('payroll.process');
    Route::get('/payroll/{payroll}', [PayrollController::class, 'show'])->name('payroll.show');
    Route::get('/payroll/{payroll}/payslip', [PayrollController::class, 'generatePayslip'])->name('payroll.payslip');
    Route::put('/payroll/{payroll}/authorize', [PayrollController::class, 'authorizePayroll'])->name('payroll.authorize');
    Route::post('/payroll/{payroll}/disburse', [PayrollController::class, 'disburse'])->name('payroll.disburse');
    Route::delete('/payroll/{payroll}', [PayrollController::class, 'destroy'])->name('payroll.destroy');
    
    // Additional Payroll Routes for Enhanced Features
    Route::get('/payroll/{payroll}/items', [PayrollController::class, 'payrollItems'])->name('payroll.items');
    Route::post('/payroll/{payroll}/recalculate', [PayrollController::class, 'recalculate'])->name('payroll.recalculate');
    Route::put('/payroll/{payroll}/update-status', [PayrollController::class, 'updateStatus'])->name('payroll.update-status');
    Route::get('/payroll/reports/summary', [PayrollController::class, 'summaryReport'])->name('payroll.summary-report');
    Route::get('/payroll/reports/tax', [PayrollController::class, 'taxReport'])->name('payroll.tax-report');

    // Holiday Routes
    Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
    Route::get('/holidays/create', [HolidayController::class, 'create'])->name('holidays.create');
    Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
    Route::get('/holidays/{holiday}/edit', [HolidayController::class, 'edit'])->name('holidays.edit');
    Route::put('/holidays/{holiday}', [HolidayController::class, 'update'])->name('holidays.update');
    Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

    // Attendance Correction Routes (FIXED)
    Route::prefix('attendance-corrections')->group(function () {
        Route::get('/', [AttendanceCorrectionController::class, 'index'])->name('attendance.corrections');
        Route::get('/create', [AttendanceCorrectionController::class, 'create'])->name('attendance.corrections.create');
        Route::post('/', [AttendanceCorrectionController::class, 'store'])->name('attendance.corrections.store');
        Route::get('/{correction}/edit', [AttendanceCorrectionController::class, 'edit'])->name('attendance.corrections.edit');
        Route::put('/{correction}', [AttendanceCorrectionController::class, 'update'])->name('attendance.corrections.update');
        Route::delete('/{correction}', [AttendanceCorrectionController::class, 'destroy'])->name('attendance.corrections.destroy');
        Route::post('/{correction}/approve', [AttendanceCorrectionController::class, 'approve'])->name('attendance.corrections.approve');
        Route::post('/{correction}/reject', [AttendanceCorrectionController::class, 'reject'])->name('attendance.corrections.reject');
        
        // AJAX route for loading employee attendances
        Route::get('/employee/{employeeId}/attendances', [AttendanceCorrectionController::class, 'getEmployeeAttendances'])->name('attendance.corrections.employee.attendances');
    });
});

/*
|--------------------------------------------------------------------------
| Default Route
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});