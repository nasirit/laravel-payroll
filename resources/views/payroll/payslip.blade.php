@extends('layouts.app')

@section('title', 'Payslip - ' . $payslip->employee->full_name)
@section('header', 'Employee Payslip')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="no-print mb-4 flex justify-between items-center">
        <a href="{{ url()->previous() }}" class="text-sm text-slate-600 hover:underline">&larr; Back</a>
        <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium">Print Payslip</button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-8 shadow-sm">
        <div class="flex justify-between items-start border-b border-slate-200 pb-5 mb-5">
            <div>
                <h2 class="text-xl font-bold text-slate-900">BanglaHR &amp; Payroll</h2>
                <p class="text-xs text-slate-500">Salary Statement for {{ $payslip->payrollRun->title }}</p>
            </div>
            <div class="text-right text-xs text-slate-600">
                <div class="font-semibold text-slate-900">Payslip #{{ str_pad((string) $payslip->id, 6, '0', STR_PAD_LEFT) }}</div>
                <div>Status: <span class="uppercase font-semibold">{{ $payslip->status }}</span></div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-xs mb-6 bg-slate-50 p-4 rounded-lg">
            <div class="space-y-1">
                <div><span class="text-slate-500">Employee:</span> <span class="font-semibold">{{ $payslip->employee->full_name }} ({{ $payslip->employee->employee_code }})</span></div>
                <div><span class="text-slate-500">Department:</span> {{ $payslip->employee->department?->name }}</div>
                <div><span class="text-slate-500">Designation:</span> {{ $payslip->employee->designation?->title }}</div>
            </div>
            <div class="space-y-1">
                <div><span class="text-slate-500">e-TIN:</span> {{ $payslip->employee->tin_number ?? 'N/A' }}</div>
                <div><span class="text-slate-500">Payment Mode:</span> {{ strtoupper($payslip->payment_method) }} ({{ $payslip->payment_account }})</div>
                <div><span class="text-slate-500">Attendance:</span> {{ $payslip->present_days }}/{{ $payslip->working_days }} days (Absent: {{ $payslip->absent_days }})</div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm mb-6">
            <div>
                <h3 class="text-xs font-semibold uppercase text-slate-500 border-b pb-2 mb-2">Earnings (BDT)</h3>
                <div class="space-y-1.5">
                    <div class="flex justify-between"><span>Basic Salary</span><span>৳{{ number_format((float) $payslip->basic_salary, 2) }}</span></div>
                    <div class="flex justify-between"><span>House Rent Allowance</span><span>৳{{ number_format((float) $payslip->house_rent, 2) }}</span></div>
                    <div class="flex justify-between"><span>Medical Allowance</span><span>৳{{ number_format((float) $payslip->medical_allowance, 2) }}</span></div>
                    <div class="flex justify-between"><span>Conveyance Allowance</span><span>৳{{ number_format((float) $payslip->conveyance_allowance, 2) }}</span></div>
                    <div class="flex justify-between"><span>Other Allowance</span><span>৳{{ number_format((float) $payslip->other_allowance, 2) }}</span></div>
                    @if($payslip->overtime_amount > 0)
                        <div class="flex justify-between"><span>Overtime ({{ $payslip->overtime_hours }} hrs)</span><span>৳{{ number_format((float) $payslip->overtime_amount, 2) }}</span></div>
                    @endif
                    @if($payslip->festival_bonus > 0)
                        <div class="flex justify-between text-emerald-700 font-medium"><span>{{ $payslip->payrollRun->festival_bonus_name ?? 'Festival Bonus' }}</span><span>৳{{ number_format((float) $payslip->festival_bonus, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between font-bold border-t pt-2 mt-2">
                        <span>Gross Earnings</span>
                        <span>৳{{ number_format((float) $payslip->gross_earnings, 2) }}</span>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase text-slate-500 border-b pb-2 mb-2">Deductions (BDT)</h3>
                <div class="space-y-1.5">
                    <div class="flex justify-between"><span>Provident Fund (Employee)</span><span>৳{{ number_format((float) $payslip->pf_employee, 2) }}</span></div>
                    <div class="flex justify-between"><span>Income Tax (NBR TDS)</span><span>৳{{ number_format((float) $payslip->income_tax_tds, 2) }}</span></div>
                    <div class="flex justify-between"><span>Loan / Advance EMI</span><span>৳{{ number_format((float) $payslip->loan_deduction, 2) }}</span></div>
                    <div class="flex justify-between"><span>Absent Deduction</span><span>৳{{ number_format((float) $payslip->absent_deduction, 2) }}</span></div>
                    <div class="flex justify-between font-bold border-t pt-2 mt-2 text-red-700">
                        <span>Total Deductions</span>
                        <span>৳{{ number_format((float) $payslip->total_deductions, 2) }}</span>
                    </div>
                    <div class="text-xs text-slate-400 pt-2">
                        Employer PF Contribution (Memo): ৳{{ number_format((float) $payslip->pf_employer, 2) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4 flex items-center justify-between">
            <span class="text-sm font-semibold text-emerald-900">Net Payable Salary</span>
            <span class="text-2xl font-bold text-emerald-800">৳{{ number_format((float) $payslip->net_salary, 2) }}</span>
        </div>
    </div>
</div>
@endsection
