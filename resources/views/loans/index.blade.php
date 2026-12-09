@extends('layouts.app')

@section('title', 'Loans & Advances')
@section('header', 'Employee Loans & Salary Advances')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-800 mb-4">New Loan / Advance</h2>
        <form method="POST" action="{{ route('loans.store') }}" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block text-xs text-slate-600 mb-1">Employee</label>
                <select name="employee_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->employee_code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Title</label>
                <input type="text" name="title" placeholder="e.g. Eid Salary Advance" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Type</label>
                <select name="loan_type" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="salary_advance">Salary Advance</option>
                    <option value="personal_loan">Personal Loan</option>
                    <option value="pf_loan">Provident Fund Loan</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Principal (BDT)</label>
                    <input type="number" step="0.01" name="principal_amount" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Monthly EMI (BDT)</label>
                    <input type="number" step="0.01" name="monthly_installment" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Start Month</label>
                    <input type="number" name="start_month" value="{{ now()->month }}" min="1" max="12" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Start Year</label>
                    <input type="number" name="start_year" value="{{ now()->year }}" min="2020" max="2100" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
            </div>
            <button type="submit" class="w-full py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-medium">
                Save Loan
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden lg:col-span-2">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Employee</th>
                        <th class="px-4 py-3">Title &amp; Type</th>
                        <th class="px-4 py-3 text-right">Principal</th>
                        <th class="px-4 py-3 text-right">Monthly EMI</th>
                        <th class="px-4 py-3 text-right">Remaining</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($loans as $loan)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $loan->employee->full_name }}</td>
                            <td class="px-4 py-3">
                                <div>{{ $loan->title }}</div>
                                <div class="text-xs text-slate-500 uppercase">{{ str_replace('_', ' ', $loan->loan_type) }} • Starts {{ $loan->start_month }}/{{ $loan->start_year }}</div>
                            </td>
                            <td class="px-4 py-3 text-right">৳{{ number_format((float) $loan->principal_amount, 2) }}</td>
                            <td class="px-4 py-3 text-right">৳{{ number_format((float) $loan->monthly_installment, 2) }}</td>
                            <td class="px-4 py-3 text-right font-semibold">৳{{ number_format((float) $loan->remaining_amount, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $loan->status === 'active' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ ucfirst($loan->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">No active loans or advances.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $loans->links() }}</div>
    </div>
</div>
@endsection
