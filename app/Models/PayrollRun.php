<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollRun extends Model
{
    use HasFactory;

    protected $fillable = [
        'month',
        'year',
        'title',
        'status',
        'include_festival_bonus',
        'festival_bonus_name',
        'festival_bonus_percent',
        'total_employees',
        'total_gross',
        'total_deductions',
        'total_net',
        'generated_by',
        'approved_by',
        'approved_at',
        'paid_at',
    ];

    protected $casts = [
        'month' => 'integer',
        'year' => 'integer',
        'include_festival_bonus' => 'boolean',
        'festival_bonus_percent' => 'decimal:2',
        'total_gross' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'total_net' => 'decimal:2',
        'approved_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
