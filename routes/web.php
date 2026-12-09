<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PayrollController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Self-service attendance & leaves
    Route::post('/attendance/check-in', [AttendanceController::class, 'selfCheckIn'])->name('attendance.check_in');
    Route::post('/attendance/check-out', [AttendanceController::class, 'selfCheckOut'])->name('attendance.check_out');

    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');

    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/payslips/{payslip}', [PayrollController::class, 'showPayslip'])->name('payslips.show');

    // HR & Admin routes
    Route::middleware('role:admin,hr')->group(function () {
        Route::get('/organization', [OrganizationController::class, 'index'])->name('organization.index');
        Route::post('/organization/departments', [OrganizationController::class, 'storeDepartment'])->name('organization.departments.store');
        Route::post('/organization/designations', [OrganizationController::class, 'storeDesignation'])->name('organization.designations.store');
        Route::post('/organization/branches', [OrganizationController::class, 'storeBranch'])->name('organization.branches.store');
        Route::post('/organization/shifts', [OrganizationController::class, 'storeShift'])->name('organization.shifts.store');
        Route::post('/organization/holidays', [OrganizationController::class, 'storeHoliday'])->name('organization.holidays.store');
        Route::delete('/organization/holidays/{holiday}', [OrganizationController::class, 'destroyHoliday'])->name('organization.holidays.destroy');

        Route::resource('employees', EmployeeController::class)->except(['destroy']);
        Route::post('/employees/{employee}/salary', [EmployeeController::class, 'updateSalary'])->name('employees.salary.update');

        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance/bulk', [AttendanceController::class, 'bulkStore'])->name('attendance.bulk');

        Route::post('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
    });

    // Payroll & Accounts routes (admin, hr, accounts)
    Route::middleware('role:admin,hr,accounts')->group(function () {
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');

        Route::post('/payroll/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
        Route::get('/payroll/{payrollRun}', [PayrollController::class, 'show'])->name('payroll.show');
        Route::post('/payroll/{payrollRun}/approve', [PayrollController::class, 'approve'])->name('payroll.approve');
        Route::post('/payroll/{payrollRun}/paid', [PayrollController::class, 'markPaid'])->name('payroll.paid');
        Route::get('/payroll/{payrollRun}/export-advice', [PayrollController::class, 'exportBankAdvice'])->name('payroll.export_advice');
    });
});
