@extends('layouts.app')

@section('title', $payrollRun->title)
@section('header', $payrollRun->title)

@section('content')
<div class="bg-white rounded-xl border border-slate-200 p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
    <div class="flex gap-6 text-sm">
        <div><span class="text-slate-500">Status:</span> <span class="font-semibold uppercase">{{ $payrollRun->status }}</span></div>
        <div><span class="text-slate-500">Employees:</span> <span class="font-semibold">{{ $payrollRun->total_employees }}</span></div>
        <div><span class="text-slate-500">Total Gross:</span> <span class="font-semibold">৳{{ number_format((float) $payrollRun->total_gross, 2) }}</span></div>
        <div><span class="text-slate-500">Total Net:</span> <span class="font-bold text-emerald-700">৳{{ number_format((float) $payrollRun->total_net, 2) }}</span></div>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('payroll.export_advice', $payrollRun) }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium hover:bg-slate-50">
            Export Bank/MFS Advice (CSV)
        </a>
        @if($payrollRun->status === 'draft')
            <form method="POST" action="{{ route('payroll.approve', $payrollRun) }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium">Approve Payroll</button>
            </form>
        @endif
        @if($payrollRun->status !== 'paid')
            <form method="POST" action="{{ route('payroll.paid', $payrollRun) }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium">Mark as Paid</button>
            </form>
        @endif
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr>
                    <th class="px-3 py-3">Employee</th>
                    <th class="px-3 py-3 text-right">Basic</th>
                    <th class="px-3 py-3 text-right">Allowances</th>
                    <th class="px-3 py-3 text-right">OT + Bonus</th>
                    <th class="px-3 py-3 text-right">Gross</th>
                    <th class="px-3 py-3 text-right">PF (Emp)</th>
                    <th class="px-3 py-3 text-right">Tax (TDS)</th>
                    <th class="px-3 py-3 text-right">Loan/Abs</th>
                    <th class="px-3 py-3 text-right">Net Payable</th>
                    <th class="px-3 py-3 text-right">Payslip</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($payrollRun->payslips as $ps)
                    @php($allowances = $ps->house_rent + $ps->medical_allowance + $ps->conveyance_allowance + $ps->other_allowance)
                    <tr>
                        <td class="px-3 py-2.5">
                            <div class="font-medium text-slate-900">{{ $ps->employee->full_name }}</div>
                            <div class="text-slate-400">{{ $ps->employee->employee_code }} • {{ $ps->payment_account }}</div>
                        </td>
                        <td class="px-3 py-2.5 text-right">৳{{ number_format((float) $ps->basic_salary, 2) }}</td>
                        <td class="px-3 py-2.5 text-right">৳{{ number_format((float) $allowances, 2) }}</td>
                        <td class="px-3 py-2.5 text-right">৳{{ number_format((float) ($ps->overtime_amount + $ps->festival_bonus), 2) }}</td>
                        <td class="px-3 py-2.5 text-right font-medium">৳{{ number_format((float) $ps->gross_earnings, 2) }}</td>
                        <td class="px-3 py-2.5 text-right text-red-600">৳{{ number_format((float) $ps->pf_employee, 2) }}</td>
                        <td class="px-3 py-2.5 text-right text-red-600">৳{{ number_format((float) $ps->income_tax_tds, 2) }}</td>
                        <td class="px-3 py-2.5 text-right text-red-600">৳{{ number_format((float) ($ps->loan_deduction + $ps->absent_deduction), 2) }}</td>
                        <td class="px-3 py-2.5 text-right font-bold text-emerald-700">৳{{ number_format((float) $ps->net_salary, 2) }}</td>
                        <td class="px-3 py-2.5 text-right">
                            <a href="{{ route('payslips.show', $ps) }}" class="text-emerald-600 hover:underline font-medium">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
