<?php

namespace App\Http\Controllers;

use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PayrollController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (! $user->canManagePayroll()) {
            $payslips = $user->employee
                ? Payslip::with('payrollRun')->where('employee_id', $user->employee->id)->latest()->paginate(12)
                : collect();

            return view('payroll.my_payslips', compact('payslips'));
        }

        $runs = PayrollRun::orderByDesc('year')->orderByDesc('month')->paginate(12);
        return view('payroll.index', compact('runs'));
    }

    public function generate(Request $request, PayrollService $payrollService)
    {
        $data = $request->validate([
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'include_festival_bonus' => ['boolean'],
            'festival_bonus_name' => ['nullable', 'string', 'max:100'],
            'festival_bonus_percent' => ['nullable', 'numeric', 'min:0', 'max:200'],
        ]);

        $existing = PayrollRun::where('month', $data['month'])->where('year', $data['year'])->first();
        if ($existing && $existing->status === 'paid') {
            return back()->with('error', 'Cannot regenerate a payroll run that is already marked as paid.');
        }

        $run = $payrollService->generate(
            (int) $data['month'],
            (int) $data['year'],
            Auth::user(),
            $request->boolean('include_festival_bonus'),
            $data['festival_bonus_name'] ?? null,
            (float) ($data['festival_bonus_percent'] ?? 100.0)
        );

        return redirect()->route('payroll.show', $run)->with('success', 'Payroll generated successfully.');
    }

    public function show(PayrollRun $payrollRun)
    {
        $payrollRun->load(['payslips.employee.department', 'payslips.employee.designation', 'generator', 'approver']);
        return view('payroll.show', compact('payrollRun'));
    }

    public function approve(PayrollRun $payrollRun, PayrollService $payrollService)
    {
        if ($payrollRun->status !== 'draft') {
            return back()->with('error', 'Only draft payroll runs can be approved.');
        }
        $payrollService->approve($payrollRun, Auth::user());
        return back()->with('success', 'Payroll run approved.');
    }

    public function markPaid(PayrollRun $payrollRun, PayrollService $payrollService)
    {
        if ($payrollRun->status === 'paid') {
            return back()->with('error', 'Payroll run is already paid.');
        }
        $payrollService->markPaid($payrollRun);
        return back()->with('success', 'Payroll run marked as paid and loan installments updated.');
    }

    public function showPayslip(Payslip $payslip)
    {
        $user = Auth::user();
        if (! $user->canManagePayroll() && $user->employee?->id !== $payslip->employee_id) {
            abort(403);
        }

        $payslip->load(['payrollRun', 'employee.department', 'employee.designation', 'employee.branch']);
        return view('payroll.payslip', compact('payslip'));
    }

    public function exportBankAdvice(PayrollRun $payrollRun): StreamedResponse
    {
        $payrollRun->load('payslips.employee');
        $filename = "bank_mfs_advice_{$payrollRun->year}_{$payrollRun->month}.csv";

        return response()->streamDownload(function () use ($payrollRun) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Employee Code',
                'Employee Name',
                'Payment Method',
                'Bank / MFS Account',
                'Routing No',
                'Net Salary (BDT)',
            ]);

            foreach ($payrollRun->payslips as $payslip) {
                $emp = $payslip->employee;
                fputcsv($handle, [
                    $emp->employee_code,
                    $emp->full_name,
                    strtoupper($payslip->payment_method),
                    $payslip->payment_account,
                    $emp->bank_routing_no ?? '',
                    number_format((float) $payslip->net_salary, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
