@extends('layouts.app')

@section('title', 'Sign In - BanglaHR & Payroll')

@section('content')
<div class="min-h-[85vh] flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        <div class="flex items-center gap-3 mb-6">
            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-600 text-white font-bold text-2xl">৳</span>
            <div>
                <h2 class="text-xl font-bold text-slate-900">BanglaHR &amp; Payroll</h2>
                <p class="text-xs text-slate-500">Bangladesh Labour Act &amp; NBR Tax Compliant</p>
            </div>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600">
                    Remember me
                </label>
            </div>
            <button type="submit" class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 text-sm transition">
                Sign In
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-200 text-xs text-slate-500 space-y-1">
            <div class="font-semibold text-slate-700">Demo Accounts (password: <code class="bg-slate-100 px-1 rounded">password123</code>):</div>
            <div>Admin: <code class="bg-slate-100 px-1 rounded">admin@banglahr.com</code></div>
            <div>HR Manager: <code class="bg-slate-100 px-1 rounded">hr@banglahr.com</code></div>
            <div>Employee: <code class="bg-slate-100 px-1 rounded">rahim@banglahr.com</code></div>
        </div>
    </div>
</div>
@endsection
