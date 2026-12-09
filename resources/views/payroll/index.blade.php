@extends('layouts.app')

@section('title', 'Payroll Runs')
@section('header', 'Monthly Payroll Runs')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 p-5 mb-6">
    <h2 class="text-sm font-semibold text-slate-800 mb-3">Generate Monthly Payroll</h2>
    <form method="POST" action="{{ route('payroll.generate') }}" class="grid grid-cols-1 sm:grid-cols-6 gap-3 items-end text-sm">
        @csrf
        <div>
            <label class="block text-xs text-slate-600 mb-1">Month</label>
            <select name="month" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($m === now()->month)>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-600 mb-1">Year</label>
            <input type="number" name="year" value="{{ now()->year }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs text-slate-600 mb-1">Festival Bonus Name (Optional)</label>
            <input type="text" name="festival_bonus_name" placeholder="e.g. Eid-ul-Fitr Bonus" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="inline-flex items-center gap-2 text-xs text-slate-700 mb-2">
                <input type="checkbox" name="include_festival_bonus" value="1" class="rounded border-slate-300 text-emerald-600">
                Include 100% Basic Bonus
            </label>
        </div>
        <div>
            <button type="submit" class="w-full px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-medium">
                Generate Payroll
            </button>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-4 py-3">Period</th>
                <th class="px-4 py-3">Employees</th>
                <th class="px-4 py-3 text-right">Gross (BDT)</th>
                <th class="px-4 py-3 text-right">Deductions</th>
                <th class="px-4 py-3 text-right">Net Payable</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($runs as $run)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900">
                        {{ $run->title }}
                        @if($run->include_festival_bonus)
                            <span class="ml-1 text-xs px-2 py-0.5 rounded bg-purple-100 text-purple-700">+ {{ $run->festival_bonus_name }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ $run->total_employees }}</td>
                    <td class="px-4 py-3 text-right">৳{{ number_format((float) $run->total_gross, 2) }}</td>
                    <td class="px-4 py-3 text-right text-red-600">৳{{ number_format((float) $run->total_deductions, 2) }}</td>
                    <td class="px-4 py-3 text-right font-bold text-slate-900">৳{{ number_format((float) $run->total_net, 2) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $run->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($run->status === 'approved' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                            {{ ucfirst($run->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('payroll.show', $run) }}" class="text-emerald-600 hover:underline font-medium text-xs">View Sheet</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-slate-400">No payroll runs generated yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-slate-100">{{ $runs->links() }}</div>
</div>
@endsection
