@extends('layouts.app')

@section('title', 'My Payslips')
@section('header', 'My Payslips')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-4 py-3">Period</th>
                <th class="px-4 py-3 text-right">Gross</th>
                <th class="px-4 py-3 text-right">Deductions</th>
                <th class="px-4 py-3 text-right">Net Salary</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($payslips as $ps)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $ps->payrollRun->title }}</td>
                    <td class="px-4 py-3 text-right">৳{{ number_format((float) $ps->gross_earnings, 2) }}</td>
                    <td class="px-4 py-3 text-right text-red-600">৳{{ number_format((float) $ps->total_deductions, 2) }}</td>
                    <td class="px-4 py-3 text-right font-bold">৳{{ number_format((float) $ps->net_salary, 2) }}</td>
                    <td class="px-4 py-3 uppercase text-xs">{{ $ps->status }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('payslips.show', $ps) }}" class="text-emerald-600 hover:underline font-medium text-xs">View Payslip</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-slate-400">No payslips available yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
