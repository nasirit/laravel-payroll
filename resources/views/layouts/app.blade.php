<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BanglaHR & Payroll')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen flex">
    @auth
    <aside class="no-print w-64 bg-emerald-950 text-emerald-50 flex-shrink-0 flex flex-col">
        <div class="p-5 border-b border-emerald-900">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-500 text-white font-bold text-lg">৳</span>
                <div>
                    <div class="font-bold text-base leading-tight">BanglaHR</div>
                    <div class="text-xs text-emerald-300">HR &amp; Payroll (BD)</div>
                </div>
            </a>
        </div>

        <nav class="flex-1 p-3 space-y-1 text-sm">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-emerald-800 text-white font-medium' : 'hover:bg-emerald-900/70 text-emerald-100' }}">
                Dashboard
            </a>

            @if(auth()->user()->isHrOrAdmin())
                <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-emerald-400">HR Management</div>
                <a href="{{ route('employees.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('employees.*') ? 'bg-emerald-800 text-white font-medium' : 'hover:bg-emerald-900/70 text-emerald-100' }}">
                    Employees
                </a>
                <a href="{{ route('organization.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('organization.*') ? 'bg-emerald-800 text-white font-medium' : 'hover:bg-emerald-900/70 text-emerald-100' }}">
                    Organization &amp; Holidays
                </a>
                <a href="{{ route('attendance.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('attendance.*') ? 'bg-emerald-800 text-white font-medium' : 'hover:bg-emerald-900/70 text-emerald-100' }}">
                    Daily Attendance
                </a>
            @endif

            <a href="{{ route('leaves.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('leaves.*') ? 'bg-emerald-800 text-white font-medium' : 'hover:bg-emerald-900/70 text-emerald-100' }}">
                Leave Management
            </a>

            <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-emerald-400">Payroll &amp; Finance</div>
            <a href="{{ route('payroll.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('payroll.*') || request()->routeIs('payslips.*') ? 'bg-emerald-800 text-white font-medium' : 'hover:bg-emerald-900/70 text-emerald-100' }}">
                {{ auth()->user()->canManagePayroll() ? 'Payroll Runs' : 'My Payslips' }}
            </a>
            @if(auth()->user()->canManagePayroll())
                <a href="{{ route('loans.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('loans.*') ? 'bg-emerald-800 text-white font-medium' : 'hover:bg-emerald-900/70 text-emerald-100' }}">
                    Loans &amp; Advances
                </a>
            @endif
        </nav>

        <div class="p-4 border-t border-emerald-900 text-xs">
            <div class="font-medium text-white">{{ auth()->user()->name }}</div>
            <div class="text-emerald-300 uppercase tracking-wide mt-0.5">{{ auth()->user()->role }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-1.5 rounded bg-emerald-900 hover:bg-emerald-800 text-emerald-100">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>
    @endauth

    <div class="flex-1 flex flex-col min-w-0">
        @auth
        <header class="no-print bg-white border-b border-slate-200 px-6 py-3.5 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-slate-800">@yield('header', 'Dashboard')</h1>
            <div class="text-xs text-slate-500">
                Asia/Dhaka • {{ now()->format('d M Y, h:i A') }}
            </div>
        </header>
        @endauth

        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="no-print mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="no-print mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="no-print mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
