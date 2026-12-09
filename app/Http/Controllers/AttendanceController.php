<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $employees = Employee::with(['department', 'shift'])
            ->where('status', 'active')
            ->orderBy('employee_code')
            ->get();

        $attendances = Attendance::whereDate('date', $date)
            ->get()
            ->keyBy('employee_id');

        return view('attendance.index', compact('date', 'employees', 'attendances'));
    }

    public function bulkStore(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'records' => ['required', 'array'],
            'records.*.status' => ['required', 'in:present,late,absent,leave,holiday,weekend,half_day'],
            'records.*.check_in' => ['nullable', 'string'],
            'records.*.check_out' => ['nullable', 'string'],
            'records.*.overtime_hours' => ['nullable', 'numeric', 'min:0', 'max:16'],
        ]);

        $date = Carbon::parse($data['date'])->toDateString();

        foreach ($data['records'] as $employeeId => $record) {
            $employee = Employee::with('shift')->find($employeeId);
            if (! $employee) {
                continue;
            }

            $lateMinutes = 0;
            if (! empty($record['check_in']) && $employee->shift) {
                $shiftStart = Carbon::parse($date . ' ' . $employee->shift->start_time);
                $checkIn = Carbon::parse($date . ' ' . $record['check_in']);
                $graceEnd = $shiftStart->copy()->addMinutes($employee->shift->grace_minutes);
                if ($checkIn->gt($graceEnd)) {
                    $lateMinutes = (int) $shiftStart->diffInMinutes($checkIn);
                }
            }

            Attendance::updateOrCreate(
                ['employee_id' => $employee->id, 'date' => $date],
                [
                    'status' => $record['status'],
                    'check_in' => $record['check_in'] ?: null,
                    'check_out' => $record['check_out'] ?: null,
                    'late_minutes' => $lateMinutes,
                    'overtime_hours' => $record['overtime_hours'] ?? 0,
                ]
            );
        }

        return back()->with('success', "Attendance saved for {$date}.");
    }

    public function selfCheckIn()
    {
        $employee = Auth::user()->employee;
        if (! $employee) {
            return back()->with('error', 'No employee profile linked to your account.');
        }

        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');
        $shift = $employee->shift;

        $status = 'present';
        $lateMinutes = 0;

        if ($shift) {
            $shiftStart = Carbon::parse($today . ' ' . $shift->start_time);
            $graceEnd = $shiftStart->copy()->addMinutes($shift->grace_minutes);
            if (now()->gt($graceEnd)) {
                $status = 'late';
                $lateMinutes = (int) $shiftStart->diffInMinutes(now());
            }
        }

        Attendance::updateOrCreate(
            ['employee_id' => $employee->id, 'date' => $today],
            [
                'check_in' => $nowTime,
                'status' => $status,
                'late_minutes' => $lateMinutes,
            ]
        );

        return back()->with('success', 'Checked in at ' . now()->format('h:i A'));
    }

    public function selfCheckOut()
    {
        $employee = Auth::user()->employee;
        if (! $employee) {
            return back()->with('error', 'No employee profile linked to your account.');
        }

        $today = now()->toDateString();
        $attendance = Attendance::where('employee_id', $employee->id)->whereDate('date', $today)->first();
        if (! $attendance) {
            return back()->with('error', 'Please check in first.');
        }

        $overtimeHours = 0;
        if ($employee->shift) {
            $shiftEnd = Carbon::parse($today . ' ' . $employee->shift->end_time);
            if (now()->gt($shiftEnd)) {
                $overtimeHours = round($shiftEnd->diffInMinutes(now()) / 60, 2);
            }
        }

        $attendance->update([
            'check_out' => now()->format('H:i:s'),
            'overtime_hours' => $overtimeHours,
        ]);

        return back()->with('success', 'Checked out at ' . now()->format('h:i A'));
    }
}
