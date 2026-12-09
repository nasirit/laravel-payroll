<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveApplication;
use App\Models\PayrollRun;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = now()->toDateString();

        $totalEmployees = Employee::where('status', 'active')->count();
        $presentToday = Attendance::whereDate('date', $today)
            ->whereIn('status', ['present', 'late'])
            ->count();
        $pendingLeaves = LeaveApplication::where('status', 'pending')->count();
        $latestPayroll = PayrollRun::orderByDesc('year')->orderByDesc('month')->first();

        $recentLeaves = LeaveApplication::with(['employee.department', 'leaveType'])
            ->latest()
            ->take(5)
            ->get();

        $upcomingHolidays = Holiday::whereDate('date', '>=', $today)
            ->orderBy('date')
            ->take(5)
            ->get();

        $departments = Department::withCount(['employees' => fn ($q) => $q->where('status', 'active')])
            ->orderByDesc('employees_count')
            ->get();

        $myEmployee = $user->employee?->load(['department', 'designation', 'activeSalaryStructure']);

        return view('dashboard', compact(
            'totalEmployees',
            'presentToday',
            'pendingLeaves',
            'latestPayroll',
            'recentLeaves',
            'upcomingHolidays',
            'departments',
            'myEmployee'
        ));
    }
}
