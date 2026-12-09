@extends('layouts.app')

@section('title', 'Dashboard - BanglaHR & Payroll')
@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Active Employees</div>
        <div class="text-3xl font-bold text-slate-900 mt-2">{{ $totalEmployees }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Present Today</div>
        <div class="text-3xl font-bold text-emerald-600 mt-2">{{ $presentToday }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Pending Leaves</div>
        <div class="text-3xl font-bold text-amber-600 mt-2">{{ $pendingLeaves }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Latest Net Payroll</div>
        <div class="text-2xl font-bold text-slate-900 mt-2">
            ৳{{ number_format((float) ($latestPayroll?->total_net ?? 0), 2) }}
        </div>
        <div class="text-xs text-slate-400 mt-1">{{ $latestPayroll?->title ?? 'No runs yet' }}</div>
    </div>
</div>

@if($myEmployee)
<div class="bg-white rounded-xl border border-slate-200 p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <div class="text-sm font-semibold text-slate-900">
            {{ $myEmployee->full_name }} ({{ $myEmployee->employee_code }})
        </div>
        <div class="text-xs text-slate-500">
            {{ $myEmployee->designation?->title }} • {{ $myEmployee->department?->name }}
            @if($myEmployee->activeSalaryStructure)
                • Gross: ৳{{ number_format((float) $myEmployee->activeSalaryStructure->gross_salary, 2) }}
            @endif
        </div>
    </div>
    <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('attendance.check_in') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">
                Check In
            </button>
        </form>
        <form method="POST" action="{{ route('attendance.check_out') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium">
                Check Out
            </button>
        </form>
    </div>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-4">Department Headcount</h2>
        <div class="space-y-3">
            @foreach($departments as $dept)
                <div class="flex items-center justify-between text-sm">
                    <span class="text-slate-700">{{ $dept->name }}</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 font-medium text-xs">{{ $dept->employees_count }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-4">Recent Leave Requests</h2>
        <div class="space-y-3">
            @forelse($recentLeaves as $leave)
                <div class="text-sm border-b border-slate-100 pb-2 last:border-0">
                    <div class="flex justify-between">
                        <span class="font-medium text-slate-800">{{ $leave->employee->full_name }}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $leave->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($leave->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                            {{ ucfirst($leave->status) }}
                        </span>
                    </div>
                    <div class="text-xs text-slate-500">{{ $leave->leaveType->name }} • {{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M') }} ({{ $leave->total_days }}d)</div>
                </div>
            @empty
                <div class="text-sm text-slate-400">No recent leave requests.</div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-4">Upcoming Bangladesh Holidays</h2>
        <div class="space-y-3">
            @forelse($upcomingHolidays as $holiday)
                <div class="flex items-center justify-between text-sm border-b border-slate-100 pb-2 last:border-0">
                    <div>
                        <div class="font-medium text-slate-800">{{ $holiday->title }}</div>
                        <div class="text-xs text-slate-500 uppercase">{{ $holiday->type }}</div>
                    </div>
                    <div class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded">
                        {{ $holiday->date->format('d M Y') }}
                    </div>
                </div>
            @empty
                <div class="text-sm text-slate-400">No upcoming holidays configured.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
