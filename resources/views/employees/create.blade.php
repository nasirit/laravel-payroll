@extends('layouts.app')

@section('title', 'Add Employee')
@section('header', 'Add New Employee')

@section('content')
<form method="POST" action="{{ route('employees.store') }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-6 max-w-4xl">
    @csrf

    <div>
        <h3 class="text-sm font-semibold text-slate-800 border-b pb-2 mb-4">Personal &amp; Statutory Information (Bangladesh)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Employee Code *</label>
                <input type="text" name="employee_code" value="{{ old('employee_code', $nextCode) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">First Name *</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Last Name *</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Phone (BD) *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="017XXXXXXXX" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Gender *</label>
                <select name="gender" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">NID Number</label>
                <input type="text" name="nid_number" value="{{ old('nid_number') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">e-TIN Number</label>
                <input type="text" name="tin_number" value="{{ old('tin_number') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">NBR Tax Category *</label>
                <select name="tax_category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="general">General (৳3,50,000)</option>
                    <option value="female_senior">Female / Senior 65+ (৳4,00,000)</option>
                    <option value="disabled">Disabled Person (৳4,75,000)</option>
                    <option value="freedom_fighter">Gazetted Freedom Fighter (৳5,00,000)</option>
                </select>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-sm font-semibold text-slate-800 border-b pb-2 mb-4">Employment Details</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Department *</label>
                <select name="department_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Designation *</label>
                <select name="designation_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach($designations as $d)
                        <option value="{{ $d->id }}">{{ $d->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Branch *</label>
                <select name="branch_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Shift *</label>
                <select name="shift_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach($shifts as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Joining Date *</label>
                <input type="date" name="joining_date" value="{{ old('joining_date', now()->toDateString()) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Employment Type *</label>
                <select name="employment_type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="permanent">Permanent (Festival Bonus Eligible)</option>
                    <option value="probation">Probation</option>
                    <option value="contractual">Contractual</option>
                </select>
            </div>
            <input type="hidden" name="status" value="active">
        </div>
    </div>

    <div>
        <h3 class="text-sm font-semibold text-slate-800 border-b pb-2 mb-4">Salary &amp; Payment (Bank / bKash / Nagad)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Monthly Gross Salary (BDT) *</label>
                <input type="number" step="0.01" name="gross_salary" value="{{ old('gross_salary', 50000) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">PF Employee %</label>
                <input type="number" step="0.01" name="pf_employee_percent" value="{{ old('pf_employee_percent', 8) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">PF Employer %</label>
                <input type="number" step="0.01" name="pf_employer_percent" value="{{ old('pf_employer_percent', 8) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Payment Method *</label>
                <select name="payment_method" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="bank">Bank Transfer (BEFTN/NPSB)</option>
                    <option value="bkash">bKash</option>
                    <option value="nagad">Nagad</option>
                    <option value="rocket">Rocket</option>
                    <option value="cash">Cash</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Bank Name</label>
                <input type="text" name="bank_name" value="{{ old('bank_name') }}" placeholder="e.g. Dutch-Bangla Bank" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Bank Account No / MFS No</label>
                <input type="text" name="bank_account_no" value="{{ old('bank_account_no') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        <div class="mt-3 flex gap-6 text-sm">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_tax_applicable" value="1" checked class="rounded border-slate-300 text-emerald-600">
                Apply NBR Income Tax (TDS)
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_overtime_eligible" value="1" class="rounded border-slate-300 text-emerald-600">
                Overtime Eligible (2x Basic Hourly)
            </label>
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t">
        <a href="{{ route('employees.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm">Cancel</a>
        <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">Create Employee</button>
    </div>
</form>
@endsection
