<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = LeaveApplication::with(['employee.department', 'leaveType', 'approver'])->latest();

        if (! $user->isHrOrAdmin() && $user->employee) {
            $query->where('employee_id', $user->employee->id);
        }

        $applications = $query->paginate(15);
        $leaveTypes = LeaveType::orderBy('name')->get();
        $employees = $user->isHrOrAdmin()
            ? Employee::where('status', 'active')->orderBy('first_name')->get()
            : collect([$user->employee])->filter();

        return view('leaves.index', compact('applications', 'leaveTypes', 'employees'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $employeeId = $user->isHrOrAdmin() && ! empty($data['employee_id'])
            ? (int) $data['employee_id']
            : $user->employee?->id;

        if (! $employeeId) {
            return back()->with('error', 'No employee profile found.');
        }

        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);
        $totalDays = $start->diffInDays($end) + 1;

        LeaveApplication::create([
            'employee_id' => $employeeId,
            'leave_type_id' => $data['leave_type_id'],
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'total_days' => $totalDays,
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Leave application submitted.');
    }

    public function approve(LeaveApplication $leave)
    {
        $leave->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        // Mark attendance records for approved leave dates
        $cursor = $leave->start_date->copy();
        while ($cursor->lte($leave->end_date)) {
            Attendance::updateOrCreate(
                ['employee_id' => $leave->employee_id, 'date' => $cursor->toDateString()],
                ['status' => 'leave', 'notes' => $leave->leaveType->name]
            );
            $cursor->addDay();
        }

        return back()->with('success', 'Leave application approved.');
    }

    public function reject(Request $request, LeaveApplication $leave)
    {
        $leave->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_reason' => $request->input('rejection_reason', 'Rejected by HR/Admin'),
        ]);

        return back()->with('success', 'Leave application rejected.');
    }
}
