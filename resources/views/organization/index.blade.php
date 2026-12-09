@extends('layouts.app')

@section('title', 'Organization & Holidays')
@section('header', 'Organization & Bangladesh Holidays')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Departments -->
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Departments</h2>
        <form method="POST" action="{{ route('organization.departments.store') }}" class="flex gap-2 mb-4">
            @csrf
            <input type="text" name="name" placeholder="Department Name" required class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <input type="text" name="code" placeholder="Code (e.g. ENG)" required class="w-28 rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-sm font-medium">Add</button>
        </form>
        <div class="divide-y divide-slate-100 text-sm">
            @foreach($departments as $dept)
                <div class="py-2 flex justify-between">
                    <span><span class="font-medium">{{ $dept->name }}</span> <span class="text-xs text-slate-400">({{ $dept->code }})</span></span>
                    <span class="text-xs text-slate-500">{{ $dept->employees_count }} employees</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Designations -->
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Designations</h2>
        <form method="POST" action="{{ route('organization.designations.store') }}" class="flex gap-2 mb-4">
            @csrf
            <input type="text" name="title" placeholder="Designation Title" required class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <input type="text" name="grade" placeholder="Grade" class="w-24 rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-sm font-medium">Add</button>
        </form>
        <div class="divide-y divide-slate-100 text-sm">
            @foreach($designations as $des)
                <div class="py-2 flex justify-between">
                    <span><span class="font-medium">{{ $des->title }}</span> @if($des->grade)<span class="text-xs text-slate-400">({{ $des->grade }})</span>@endif</span>
                    <span class="text-xs text-slate-500">{{ $des->employees_count }} employees</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Branches -->
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Branches / Locations</h2>
        <form method="POST" action="{{ route('organization.branches.store') }}" class="grid grid-cols-3 gap-2 mb-4">
            @csrf
            <input type="text" name="name" placeholder="Branch Name" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <input type="text" name="code" placeholder="Code" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <div class="flex gap-2">
                <input type="text" name="city" placeholder="City" value="Dhaka" required class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-sm font-medium">Add</button>
            </div>
        </form>
        <div class="divide-y divide-slate-100 text-sm">
            @foreach($branches as $branch)
                <div class="py-2 flex justify-between">
                    <span><span class="font-medium">{{ $branch->name }}</span> — {{ $branch->city }}</span>
                    <span class="text-xs text-slate-500">{{ $branch->employees_count }} employees</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Shifts -->
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Work Shifts</h2>
        <form method="POST" action="{{ route('organization.shifts.store') }}" class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-4">
            @csrf
            <input type="text" name="name" placeholder="Shift Name" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <input type="time" name="start_time" value="09:00" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <input type="time" name="end_time" value="18:00" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <div class="flex gap-2">
                <input type="number" name="grace_minutes" value="15" min="0" class="w-16 rounded-lg border border-slate-300 px-2 py-1.5 text-sm" title="Grace minutes">
                <button type="submit" class="flex-1 px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-sm font-medium">Add</button>
            </div>
        </form>
        <div class="divide-y divide-slate-100 text-sm">
            @foreach($shifts as $shift)
                <div class="py-2 flex justify-between">
                    <span>
                        <span class="font-medium">{{ $shift->name }}</span>
                        <span class="text-xs text-slate-500">({{ substr($shift->start_time, 0, 5) }} - {{ substr($shift->end_time, 0, 5) }}, Weekend: {{ implode(', ', $shift->weekend_days ?? ['Friday']) }})</span>
                    </span>
                    <span class="text-xs text-slate-500">{{ $shift->employees_count }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Holidays -->
<div class="bg-white rounded-xl border border-slate-200 p-5 mt-6">
    <h2 class="text-sm font-semibold text-slate-800 mb-3">Bangladesh Public &amp; Festival Holidays</h2>
    <form method="POST" action="{{ route('organization.holidays.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2 mb-4">
        @csrf
        <input type="text" name="title" placeholder="Holiday Title (e.g. Eid-ul-Fitr)" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
        <input type="date" name="date" required class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
        <select name="type" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <option value="govt">Govt Holiday</option>
            <option value="festival">Festival Holiday</option>
            <option value="company">Company Holiday</option>
        </select>
        <button type="submit" class="px-4 py-1.5 rounded-lg bg-emerald-600 text-white text-sm font-medium">Add Holiday</button>
    </form>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 uppercase bg-slate-50">
                <tr>
                    <th class="px-3 py-2">Date</th>
                    <th class="px-3 py-2">Title</th>
                    <th class="px-3 py-2">Type</th>
                    <th class="px-3 py-2 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($holidays as $holiday)
                    <tr>
                        <td class="px-3 py-2 font-medium">{{ $holiday->date->format('d M Y (D)') }}</td>
                        <td class="px-3 py-2">{{ $holiday->title }}</td>
                        <td class="px-3 py-2 uppercase text-xs">{{ $holiday->type }}</td>
                        <td class="px-3 py-2 text-right">
                            <form method="POST" action="{{ route('organization.holidays.destroy', $holiday) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
