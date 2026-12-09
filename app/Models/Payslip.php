<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payslip extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_run_id',
        'employee_id',
        'working_days',
        'present_days',
        'absent_days',
        'leave_days',
        'overtime_hours',
        'basic_salary',
        'house_rent',
        'medical_allowance',
        'conveyance_allowance',
        'other_allowance',
        'overtime_amount',
        'festival_bonus',
        'other_earnings',
        'gross_earnings',
        'pf_employee',
        'pf_employer',
        'income_tax_tds',
        'loan_deduction',
        'absent_deduction',
        'other_deductions',
        'total_deductions',
        'net_salary',
        'payment_method',
        'payment_account',
        'status',
    ];

    protected $casts = [
        'present_days' => 'decimal:1',
        'absent_days' => 'decimal:1',
        'leave_days' => 'decimal:1',
        'overtime_hours' => 'decimal:2',
        'basic_salary' => 'decimal:2',
        'house_rent' => 'decimal:2',
        'medical_allowance' => 'decimal:2',
        'conveyance_allowance' => 'decimal:2',
        'other_allowance' => 'decimal:2',
        'overtime_amount' => 'decimal:2',
        'festival_bonus' => 'decimal:2',
        'other_earnings' => 'decimal:2',
        'gross_earnings' => 'decimal:2',
        'pf_employee' => 'decimal:2',
        'pf_employer' => 'decimal:2',
        'income_tax_tds' => 'decimal:2',
        'loan_deduction' => 'decimal:2',
        'absent_deduction' => 'decimal:2',
        'other_deductions' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    public function payrollRun()
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
