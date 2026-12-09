<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryStructure extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'gross_salary',
        'basic_salary',
        'house_rent',
        'medical_allowance',
        'conveyance_allowance',
        'other_allowance',
        'pf_employee_percent',
        'pf_employer_percent',
        'is_tax_applicable',
        'is_overtime_eligible',
        'effective_from',
        'is_active',
    ];

    protected $casts = [
        'gross_salary' => 'decimal:2',
        'basic_salary' => 'decimal:2',
        'house_rent' => 'decimal:2',
        'medical_allowance' => 'decimal:2',
        'conveyance_allowance' => 'decimal:2',
        'other_allowance' => 'decimal:2',
        'pf_employee_percent' => 'decimal:2',
        'pf_employer_percent' => 'decimal:2',
        'is_tax_applicable' => 'boolean',
        'is_overtime_eligible' => 'boolean',
        'is_active' => 'boolean',
        'effective_from' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Standard Bangladesh corporate salary breakdown from Gross Salary:
     * Basic 55%, House Rent 27.5% (50% of basic), Medical 10% (of gross or basic), Conveyance + Other.
     */
    public static function breakdownFromGross(float $gross): array
    {
        $basic = round($gross * 0.55, 2);
        $houseRent = round($gross * 0.25, 2);
        $medical = round($gross * 0.10, 2);
        $conveyance = round($gross * 0.05, 2);
        $other = round($gross - ($basic + $houseRent + $medical + $conveyance), 2);

        return [
            'gross_salary' => $gross,
            'basic_salary' => $basic,
            'house_rent' => $houseRent,
            'medical_allowance' => $medical,
            'conveyance_allowance' => $conveyance,
            'other_allowance' => $other,
        ];
    }
}
