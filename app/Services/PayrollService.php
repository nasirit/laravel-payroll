<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    public function __construct(protected BangladeshTaxService $taxService)
    {
    }

    /**
     * Generate or regenerate a draft payroll run for a given month and year.
     */
    public function generate(
        int $month,
        int $year,
        User $generator,
        bool $includeFestivalBonus = false,
        ?string $festivalBonusName = null,
        float $festivalBonusPercent = 100.0
    ): PayrollRun {
        return DB::transaction(function () use (
            $month,
            $year,
            $generator,
            $includeFestivalBonus,
            $festivalBonusName,
            $festivalBonusPercent
        ) {
            $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfDay();
            $endOfMonth = $startOfMonth->copy()->endOfMonth();
            $daysInMonth = $startOfMonth->daysInMonth;

            $payrollRun = PayrollRun::updateOrCreate(
                ['month' => $month, 'year' => $year],
                [
                    'title' => $startOfMonth->format('F Y') . ' Payroll',
                    'status' => 'draft',
                    'include_festival_bonus' => $includeFestivalBonus,
                    'festival_bonus_name' => $includeFestivalBonus ? ($festivalBonusName ?: 'Festival Bonus') : null,
                    'festival_bonus_percent' => $festivalBonusPercent,
                    'generated_by' => $generator->id,
                ]
            );

            // Clear existing payslips when regenerating a draft
            $payrollRun->payslips()->delete();

            $holidayDates = Holiday::whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
                ->pluck('date')
                ->map(fn ($d) => Carbon::parse($d)->toDateString())
                ->toArray();

            $employees = Employee::with(['activeSalaryStructure', 'shift', 'loans'])
                ->whereIn('status', ['active', 'on_leave'])
                ->whereDate('joining_date', '<=', $endOfMonth->toDateString())
                ->get();

            $totalGross = 0.0;
            $totalDeductions = 0.0;
            $totalNet = 0.0;
            $count = 0;

            foreach ($employees as $employee) {
                $salary = $employee->activeSalaryStructure;
                if (! $salary) {
                    continue;
                }

                $workingDays = $this->countWorkingDays($startOfMonth, $endOfMonth, $employee->shift?->weekend_days ?? ['Friday'], $holidayDates);

                $attendances = Attendance::where('employee_id', $employee->id)
                    ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
                    ->get();

                $presentDays = (float) $attendances->whereIn('status', ['present', 'late'])->count()
                    + ((float) $attendances->where('status', 'half_day')->count() * 0.5);
                $leaveDays = (float) $attendances->where('status', 'leave')->count();
                $absentDays = (float) $attendances->where('status', 'absent')->count()
                    + ((float) $attendances->where('status', 'half_day')->count() * 0.5);
                $overtimeHours = (float) $attendances->sum('overtime_hours');

                $basic = (float) $salary->basic_salary;
                $houseRent = (float) $salary->house_rent;
                $medical = (float) $salary->medical_allowance;
                $conveyance = (float) $salary->conveyance_allowance;
                $otherAllowance = (float) $salary->other_allowance;
                $grossBase = (float) $salary->gross_salary;

                // BD Labour Act: Overtime = 2x basic hourly rate (basic / 208 hours)
                $overtimeAmount = $salary->is_overtime_eligible && $overtimeHours > 0
                    ? round(($basic / 208) * 2 * $overtimeHours, 2)
                    : 0.0;

                // Festival bonus for permanent/confirmed employees
                $festivalBonus = 0.0;
                if ($includeFestivalBonus && $employee->employment_type === 'permanent') {
                    $festivalBonus = round($basic * ($festivalBonusPercent / 100), 2);
                }

                $grossEarnings = round($grossBase + $overtimeAmount + $festivalBonus, 2);

                // Deductions
                $pfEmployee = round($basic * ((float) $salary->pf_employee_percent / 100), 2);
                $pfEmployer = round($basic * ((float) $salary->pf_employer_percent / 100), 2);

                $taxResult = $salary->is_tax_applicable
                    ? $this->taxService->calculate($grossBase, $employee->tax_category ?? 'general')
                    : ['monthly_tds' => 0.0];
                $incomeTaxTds = (float) $taxResult['monthly_tds'];

                $absentDeduction = $absentDays > 0
                    ? round(($grossBase / $daysInMonth) * $absentDays, 2)
                    : 0.0;

                $loanDeduction = 0.0;
                foreach ($employee->loans as $loan) {
                    if ($loan->isEligibleForPeriod($month, $year)) {
                        $loanDeduction += min((float) $loan->monthly_installment, (float) $loan->remaining_amount);
                    }
                }
                $loanDeduction = round($loanDeduction, 2);

                $deductionSum = round($pfEmployee + $incomeTaxTds + $loanDeduction + $absentDeduction, 2);
                $netSalary = max(0.0, round($grossEarnings - $deductionSum, 2));

                Payslip::create([
                    'payroll_run_id' => $payrollRun->id,
                    'employee_id' => $employee->id,
                    'working_days' => $workingDays,
                    'present_days' => $presentDays,
                    'absent_days' => $absentDays,
                    'leave_days' => $leaveDays,
                    'overtime_hours' => $overtimeHours,
                    'basic_salary' => $basic,
                    'house_rent' => $houseRent,
                    'medical_allowance' => $medical,
                    'conveyance_allowance' => $conveyance,
                    'other_allowance' => $otherAllowance,
                    'overtime_amount' => $overtimeAmount,
                    'festival_bonus' => $festivalBonus,
                    'other_earnings' => 0,
                    'gross_earnings' => $grossEarnings,
                    'pf_employee' => $pfEmployee,
                    'pf_employer' => $pfEmployer,
                    'income_tax_tds' => $incomeTaxTds,
                    'loan_deduction' => $loanDeduction,
                    'absent_deduction' => $absentDeduction,
                    'other_deductions' => 0,
                    'total_deductions' => $deductionSum,
                    'net_salary' => $netSalary,
                    'payment_method' => $employee->payment_method,
                    'payment_account' => $employee->payment_account_summary,
                    'status' => 'pending',
                ]);

                $totalGross += $grossEarnings;
                $totalDeductions += $deductionSum;
                $totalNet += $netSalary;
                $count++;
            }

            $payrollRun->update([
                'total_employees' => $count,
                'total_gross' => round($totalGross, 2),
                'total_deductions' => round($totalDeductions, 2),
                'total_net' => round($totalNet, 2),
            ]);

            return $payrollRun->fresh(['payslips.employee']);
        });
    }

    public function approve(PayrollRun $payrollRun, User $approver): PayrollRun
    {
        $payrollRun->update([
            'status' => 'approved',
            'approved_by' => $approver->id,
            'approved_at' => now(),
        ]);

        return $payrollRun;
    }

    public function markPaid(PayrollRun $payrollRun): PayrollRun
    {
        return DB::transaction(function () use ($payrollRun) {
            $payrollRun->load('payslips.employee.loans');

            foreach ($payrollRun->payslips as $payslip) {
                $payslip->update(['status' => 'paid']);

                // Settle loan installments if deducted
                if ((float) $payslip->loan_deduction > 0) {
                    $toDeduct = (float) $payslip->loan_deduction;
                    foreach ($payslip->employee->loans as $loan) {
                        if ($toDeduct <= 0) {
                            break;
                        }
                        if ($loan->isEligibleForPeriod($payrollRun->month, $payrollRun->year)) {
                            $installment = min((float) $loan->monthly_installment, (float) $loan->remaining_amount, $toDeduct);
                            $newRemaining = max(0.0, round((float) $loan->remaining_amount - $installment, 2));
                            $loan->update([
                                'remaining_amount' => $newRemaining,
                                'status' => $newRemaining <= 0 ? 'completed' : 'active',
                            ]);
                            $toDeduct -= $installment;
                        }
                    }
                }
            }

            $payrollRun->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            return $payrollRun;
        });
    }

    protected function countWorkingDays(Carbon $start, Carbon $end, array $weekendDays, array $holidayDates): int
    {
        $count = 0;
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $isWeekend = in_array($cursor->format('l'), $weekendDays, true);
            $isHoliday = in_array($cursor->toDateString(), $holidayDates, true);
            if (! $isWeekend && ! $isHoliday) {
                $count++;
            }
            $cursor->addDay();
        }
        return $count;
    }
}
