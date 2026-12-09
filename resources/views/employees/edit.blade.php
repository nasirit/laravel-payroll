@extends('layouts.app')

@section('title', 'Edit Employee')
@section('header', 'Edit Employee: ' . $employee->full_name)

@section('content')
<form method="POST" action="{{ route('employees.update', $employee) }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-6 max-w-4xl">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">First Name *</label>
            <input type="text" name="first_name" value="{{ old('first_name', $employee->first_name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Last Name *</label>
            <input type="text" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Phone *</label>
            <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Gender *</label>
            <select name="gender" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach(['male', 'female', 'other'] as $g)
                    <option value="{{ $g }}" @selected($employee->gender === $g)>{{ ucfirst($g) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">NID Number</label>
            <input type="text" name="nid_number" value="{{ old('nid_number', $employee->nid_number) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">e-TIN Number</label>
            <input type="text" name="tin_number" value="{{ old('tin_number', $employee->tin_number) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Tax Category</label>
            <select name="tax_category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="general" @selected($employee->tax_category === 'general')>General (৳3,50,000)</option>
                <option value="female_senior" @selected($employee->tax_category === 'female_senior')>Female / Senior (৳4,00,000)</option>
                <option value="disabled" @selected($employee->tax_category === 'disabled')>Disabled (৳4,75,000)</option>
                <option value="freedom_fighter" @selected($employee->tax_category === 'freedom_fighter')>Freedom Fighter (৳5,00,000)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Department</label>
            <select name="department_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach($departments as $d)
                    <option value="{{ $d->id }}" @selected($employee->department_id === $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Designation</label>
            <select name="designation_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach($designations as $d)
                    <option value="{{ $d->id }}" @selected($employee->designation_id === $d->id)>{{ $d->title }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Branch</label>
            <select name="branch_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" @selected($employee->branch_id === $b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Shift</label>
            <select name="shift_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach($shifts as $s)
                    <option value="{{ $s->id }}" @selected($employee->shift_id === $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Employment Type</label>
            <select name="employment_type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach(['permanent', 'probation', 'contractual'] as $t)
                    <option value="{{ $t }}" @selected($employee->employment_type === $t)>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
            <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach(['active', 'on_leave', 'resigned', 'terminated'] as $st)
                    <option value="{{ $st }}" @selected($employee->status === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Payment Method</label>
            <select name="payment_method" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach(['bank', 'bkash', 'nagad', 'rocket', 'cash'] as $pm)
                    <option value="{{ $pm }}" @selected($employee->payment_method === $pm)>{{ strtoupper($pm) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Bank Name</label>
            <input type="text" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Bank Account No</label>
            <input type="text" name="bank_account_no" value="{{ old('bank_account_no', $employee->bank_account_no) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">MFS Number (bKash/Nagad)</label>
            <input type="text" name="mfs_number" value="{{ old('mfs_number', $employee->mfs_number) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t">
        <a href="{{ route('employees.show', $employee) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm">Cancel</a>
        <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">Save Changes</button>
    </div>
</form>
@endsection
