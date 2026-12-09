@extends('layouts.app')

@section('title', $employee->full_name)
@section('header', $employee->full_name . ' (' . $employee->employee_code . ')')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3 text-sm">
        <div class="flex justify-between items-center border-b pb-3">
            <h2 class="font-semibold text-slate-800">Profile Details</h2>
            <a href="{{ route('employees.edit', $employee) }}" class="text-xs text-emerald-600 hover:underline font-medium">Edit Profile</a>
        </div>
        <div><span class="text-slate-500">Department:</span> <span class="font-medium">{{ $employee->department?->name }}</span></div>
        <div><span class="text-slate-500">Designation:</span> <span class="font-medium">{{ $employee->designation?->title }}</span></div>
        <div><span class="text-slate-500">Branch:</span> <span class="font-medium">{{ $employee->branch?->name }}</span></div>
        <div><span class="text-slate-500">Shift:</span> <span class="font-medium">{{ $employee->shift?->name }}</span></div>
        <div><span class="text-slate-500">Joining Date:</span> <span class="font-medium">{{ $employee->joining_date->format('d M Y') }}</span></div>
        <div><span class="text-slate-500">Type / Status:</span> <span class="font-medium uppercase">{{ $employee->employment_type }} / {{ $employee->status }}</span></div>
        <div><span class="text-slate-500">NID:</span> <span class="font-medium">{{ $employee->nid_number ?? 'N/A' }}</span></div>
        <div><span class="text-slate-500">e-TIN:</span> <span class="font-medium">{{ $employee->tin_number ?? 'N/A' }}</span></div>
        <div><span class="text-slate-500">Tax Category:</span> <span class="font-medium uppercase">{{ str_replace('_', ' ', $employee->tax_category) }}</span></div>
        <div><span class="text-slate-500">Payment:</span> <span class="font-medium">{{ $employee->payment_account_summary }}</span></div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 lg:col-span-2">
        <h2 class="text-sm font-semibold text-slate-800 border-b pb-3 mb-4">Salary Structure (BDT)</h2>
        @php($sal = $employee->activeSalaryStructure)
        <form method="POST" action="{{ route('employees.salary.update', $employee) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs text-slate-600 mb-1">Gross Salary</label>
                <input type="number" step="0.01" name="gross_salary" value="{{ $sal?->gross_salary ?? 0 }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Basic Salary</label>
                <input type="number" step="0.01" name="basic_salary" value="{{ $sal?->basic_salary ?? 0 }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">House Rent</label>
                <input type="number" step="0.01" name="house_rent" value="{{ $sal?->house_rent ?? 0 }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Medical Allowance</label>
                <input type="number" step="0.01" name="medical_allowance" value="{{ $sal?->medical_allowance ?? 0 }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Conveyance Allowance</label>
                <input type="number" step="0.01" name="conveyance_allowance" value="{{ $sal?->conveyance_allowance ?? 0 }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">Other Allowance</label>
                <input type="number" step="0.01" name="other_allowance" value="{{ $sal?->other_allowance ?? 0 }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">PF Employee (%)</label>
                <input type="number" step="0.01" name="pf_employee_percent" value="{{ $sal?->pf_employee_percent ?? 8 }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5">
            </div>
            <div>
                <label class="block text-xs text-slate-600 mb-1">PF Employer (%)</label>
                <input type="number" step="0.01" name="pf_employer_percent" value="{{ $sal?->pf_employer_percent ?? 8 }}" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5">
            </div>
            <div class="flex flex-col justify-center gap-1 pt-3">
                <label class="inline-flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_tax_applicable" value="1" @checked($sal?->is_tax_applicable ?? true)>
                    NBR Tax Applicable
                </label>
                <label class="inline-flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_overtime_eligible" value="1" @checked($sal?->is_overtime_eligible ?? false)>
                    Overtime Eligible
                </label>
            </div>
            <div class="sm:col-span-3 flex justify-end">
                <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">
                    Update Salary Structure
                </button>
            </div>
        </form>

        @if($taxPreview)
            <div class="mt-6 pt-5 border-t border-slate-200">
                <h3 class="text-xs font-semibold text-slate-700 uppercase mb-3">NBR Income Tax Act 2023 Projection</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <div class="text-slate-500">Annual Gross</div>
                        <div class="font-bold text-slate-900 mt-0.5">৳{{ number_format($taxPreview['annual_gross'], 2) }}</div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <div class="text-slate-500">Exempted (1/3 or 4.5L)</div>
                        <div class="font-bold text-emerald-700 mt-0.5">৳{{ number_format($taxPreview['exemption'], 2) }}</div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <div class="text-slate-500">Annual Tax</div>
                        <div class="font-bold text-slate-900 mt-0.5">৳{{ number_format($taxPreview['annual_tax'], 2) }}</div>
                    </div>
                    <div class="p-3 bg-emerald-50 rounded-lg">
                        <div class="text-emerald-700">Monthly TDS</div>
                        <div class="font-bold text-emerald-900 mt-0.5">৳{{ number_format($taxPreview['monthly_tds'], 2) }}</div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
