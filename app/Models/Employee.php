<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_code',
        'first_name',
        'last_name',
        'email',
        'phone',
        'gender',
        'date_of_birth',
        'nid_number',
        'tin_number',
        'tax_category',
        'marital_status',
        'blood_group',
        'present_address',
        'permanent_address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'department_id',
        'designation_id',
        'branch_id',
        'shift_id',
        'reporting_manager_id',
        'joining_date',
        'confirmation_date',
        'employment_type',
        'status',
        'payment_method',
        'bank_name',
        'bank_branch',
        'bank_account_no',
        'bank_routing_no',
        'mfs_number',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'joining_date' => 'date',
        'confirmation_date' => 'date',
    ];

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getPaymentAccountSummaryAttribute(): string
    {
        if ($this->payment_method === 'bank') {
            return trim(($this->bank_name ?? 'Bank') . ' - ' . ($this->bank_account_no ?? 'N/A'));
        }
        if (in_array($this->payment_method, ['bkash', 'nagad', 'rocket'], true)) {
            return strtoupper($this->payment_method) . ' - ' . ($this->mfs_number ?? 'N/A');
        }
        return 'Cash';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function reportingManager()
    {
        return $this->belongsTo(Employee::class, 'reporting_manager_id');
    }

    public function salaryStructures()
    {
        return $this->hasMany(SalaryStructure::class);
    }

    public function activeSalaryStructure()
    {
        return $this->hasOne(SalaryStructure::class)->where('is_active', true)->latest('effective_from');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveApplications()
    {
        return $this->hasMany(LeaveApplication::class);
    }

    public function loans()
    {
        return $this->hasMany(EmployeeLoan::class);
    }

    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }
}
