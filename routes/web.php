<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\TimekeepingController;
use App\Http\Controllers\HolidayController;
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
    
    // Timekeeping CRUD Routes
Route::get('/timekeeping/records', [TimekeepingController::class, 'records'])->name('timekeeping.records');
Route::get('/timekeeping/create', [TimekeepingController::class, 'create'])->name('timekeeping.create');
Route::post('/timekeeping', [TimekeepingController::class, 'store'])->name('timekeeping.store');
Route::get('/timekeeping/{attendance}/edit', [TimekeepingController::class, 'edit'])->name('timekeeping.edit');
Route::put('/timekeeping/{attendance}', [TimekeepingController::class, 'update'])->name('timekeeping.update');
Route::delete('/timekeeping/{attendance}', [TimekeepingController::class, 'destroy'])->name('timekeeping.destroy');

// Present/Absence Routes
Route::post('/timekeeping/mark-present', [TimekeepingController::class, 'markPresent'])->name('timekeeping.mark-present');
Route::post('/timekeeping/mark-absent', [TimekeepingController::class, 'markAbsent'])->name('timekeeping.mark-absent');
Route::post('/timekeeping/quick-mark', [TimekeepingController::class, 'quickMark'])->name('timekeeping.quick-mark');
Route::post('/timekeeping/bulk-action', [TimekeepingController::class, 'bulkAction'])->name('timekeeping.bulk-action');
    
    // Attendance Routes (Clock In/Out)
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clockIn');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clockOut');
    Route::get('/attendance/corrections', [AttendanceController::class, 'correctionRequests'])->name('attendance.corrections');
    Route::post('/attendance/corrections', [AttendanceController::class, 'requestCorrection'])->name('attendance.requestCorrection');
    Route::put('/attendance/corrections/{id}/approve', [AttendanceController::class, 'approveCorrection'])->name('attendance.approveCorrection');
    Route::put('/attendance/corrections/{id}/reject', [AttendanceController::class, 'rejectCorrection'])->name('attendance.rejectCorrection');

    // Leave Routes
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
    Route::put('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::put('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');

    // Payroll Routes
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::post('/payroll/process', [PayrollController::class, 'process'])->name('payroll.process');
    Route::post('/payroll/adjustments', [PayrollController::class, 'storeAdjustment'])->name('payroll.adjustments');
    Route::put('/payroll/{payroll}/authorize', [PayrollController::class, 'authorizePayroll'])->name('payroll.authorize');
    Route::post('/payroll/{payroll}/disburse', [PayrollController::class, 'disburse'])->name('payroll.disburse');
    Route::get('/payroll/{payroll}', [PayrollController::class, 'show'])->name('payroll.show');

    // Holiday Routes
    Route::resource('holidays', HolidayController::class);
});

/*
|--------------------------------------------------------------------------
| Default Route
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});