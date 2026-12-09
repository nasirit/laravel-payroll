<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLoan extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'title',
        'loan_type',
        'principal_amount',
        'monthly_installment',
        'remaining_amount',
        'start_month',
        'start_year',
        'status',
        'notes',
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'monthly_installment' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'start_month' => 'integer',
        'start_year' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function isEligibleForPeriod(int $month, int $year): bool
    {
        if ($this->status !== 'active' || (float) $this->remaining_amount <= 0) {
            return false;
        }
        return ($year > $this->start_year) || ($year === $this->start_year && $month >= $this->start_month);
    }
}
