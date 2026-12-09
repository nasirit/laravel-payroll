@extends('layouts.app')

@section('title', 'Leave Management')
@section('header', 'Leave Applications')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-4">Apply for Leave</h2>
        <form method="POST" action="{{ route('leaves.store') }}" class="space-y-3 text-sm">
            @csrf
            @if(auth()->user()->isHrOrAdmin())
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Employee</label>
                    <select name="employee_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->employee_code }})</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div>
                <label class="block text-xs text-slate-600 mb-1">Leave Type</label>
                <select name="leave_type_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    @foreach($leaveTypes as $lt)
                        <option value="{{ $lt->id }}">{{ $lt->name }} ({{ $lt->days_per_year }} days/yr)</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Start Date</label>
                    <input type="date" name="start_date" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">End Date</label>
                    <input type="date" name="end_date" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Reason</label>
                <textarea name="reason" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
            </div>
            <button type="submit" class="w-full py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-medium">
                Submit Application
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden lg:col-span-2">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Employee</th>
                        <th class="px-4 py-3">Type &amp; Dates</th>
                        <th class="px-4 py-3">Days</th>
                        <th class="px-4 py-3">Status</th>
                        @if(auth()->user()->isHrOrAdmin())
                            <th class="px-4 py-3 text-right">Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($applications as $app)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $app->employee->full_name }}</div>
                                <div class="text-xs text-slate-500">{{ $app->employee->department?->name }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $app->leaveType->name }}</div>
                                <div class="text-xs text-slate-500">{{ $app->start_date->format('d M') }} - {{ $app->end_date->format('d M Y') }}</div>
                                <div class="text-xs text-slate-400">{{ $app->reason }}</div>
                            </td>
                            <td class="px-4 py-3 font-medium">{{ $app->total_days }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $app->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($app->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ ucfirst($app->status) }}
                                </span>
                            </td>
                            @if(auth()->user()->isHrOrAdmin())
                                <td class="px-4 py-3 text-right space-x-1">
                                    @if($app->status === 'pending')
                                        <form method="POST" action="{{ route('leaves.approve', $app) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('leaves.reject', $app) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded bg-red-600 text-white text-xs">Reject</button>
                                        </form>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">No leave applications found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $applications->links() }}</div>
    </div>
</div>
@endsection
