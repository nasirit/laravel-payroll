@extends('layouts.app')

@section('title', 'Employees')
@section('header', 'Employees Directory')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, code, phone..."
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm w-64">
        <select name="department_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" @selected(request('department_id') == $dept->id)>{{ $dept->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Filter</button>
    </form>

    <a href="{{ route('employees.create') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">
        + Add Employee
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">Employee</th>
                    <th class="px-4 py-3">Department &amp; Designation</th>
                    <th class="px-4 py-3">Payment</th>
                    <th class="px-4 py-3 text-right">Gross (BDT)</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($employees as $emp)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700">{{ $emp->employee_code }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $emp->full_name }}</div>
                            <div class="text-xs text-slate-500">{{ $emp->phone }} • {{ $emp->email }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-slate-800">{{ $emp->designation?->title }}</div>
                            <div class="text-xs text-slate-500">{{ $emp->department?->name }} • {{ $emp->branch?->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            <span class="uppercase font-medium">{{ $emp->payment_method }}</span><br>
                            {{ $emp->payment_account_summary }}
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-slate-900">
                            ৳{{ number_format((float) ($emp->activeSalaryStructure?->gross_salary ?? 0), 2) }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $emp->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ ucfirst(str_replace('_', ' ', $emp->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('employees.show', $emp) }}" class="text-emerald-600 hover:underline text-xs font-medium">View</a>
                            <a href="{{ route('employees.edit', $emp) }}" class="text-slate-600 hover:underline text-xs font-medium">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-400">No employees found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">
        {{ $employees->links() }}
    </div>
</div>
@endsection
