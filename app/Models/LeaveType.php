<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'days_per_year',
        'is_paid',
        'carry_forward',
        'gender_specific',
        'description',
    ];

    protected $casts = [
        'days_per_year' => 'integer',
        'is_paid' => 'boolean',
        'carry_forward' => 'boolean',
    ];

    public function applications()
    {
        return $this->hasMany(LeaveApplication::class);
    }
}
