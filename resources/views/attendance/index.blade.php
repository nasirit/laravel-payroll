@extends('layouts.app')

@section('title', 'Daily Attendance')
@section('header', 'Daily Attendance Sheet')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
    <form method="GET" class="flex items-center gap-2">
        <label class="text-sm font-medium text-slate-700">Date:</label>
        <input type="date" name="date" value="{{ $date }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
        <button type="submit" class="px-4 py-1.5 rounded-lg bg-slate-800 text-white text-sm font-medium">Load Date</button>
    </form>
</div>

<form method="POST" action="{{ route('attendance.bulk') }}" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    @csrf
    <input type="hidden" name="date" value="{{ $date }}">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Employee</th>
                    <th class="px-4 py-3">Shift</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Check In</th>
                    <th class="px-4 py-3">Check Out</th>
                    <th class="px-4 py-3">Overtime (hrs)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($employees as $emp)
                    @php($att = $attendances->get($emp->id))
                    <tr>
                        <td class="px-4 py-2.5">
                            <div class="font-medium text-slate-900">{{ $emp->full_name }}</div>
                            <div class="text-xs text-slate-500">{{ $emp->employee_code }} • {{ $emp->department?->name }}</div>
                        </td>
                        <td class="px-4 py-2.5 text-xs text-slate-600">{{ $emp->shift?->name }}</td>
                        <td class="px-4 py-2.5">
                            <select name="records[{{ $emp->id }}][status]" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                @foreach(['present', 'late', 'absent', 'leave', 'half_day', 'weekend', 'holiday'] as $st)
                                    <option value="{{ $st }}" @selected(($att?->status ?? 'present') === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-4 py-2.5">
                            <input type="time" name="records[{{ $emp->id }}][check_in]" value="{{ $att?->check_in ? substr($att->check_in, 0, 5) : '09:00' }}" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                        </td>
                        <td class="px-4 py-2.5">
                            <input type="time" name="records[{{ $emp->id }}][check_out]" value="{{ $att?->check_out ? substr($att->check_out, 0, 5) : '18:00' }}" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                        </td>
                        <td class="px-4 py-2.5">
                            <input type="number" step="0.5" min="0" max="16" name="records[{{ $emp->id }}][overtime_hours]" value="{{ $att?->overtime_hours ?? 0 }}" class="w-20 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100 flex justify-end">
        <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">
            Save Attendance
        </button>
    </div>
</form>
@endsection
