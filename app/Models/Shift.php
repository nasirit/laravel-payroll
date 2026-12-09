<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'start_time', 'end_time', 'grace_minutes', 'weekend_days', 'is_default'];

    protected $casts = [
        'weekend_days' => 'array',
        'is_default' => 'boolean',
        'grace_minutes' => 'integer',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function isWeekendDay(string $dayName): bool
    {
        $weekends = $this->weekend_days ?? ['Friday'];
        return in_array($dayName, $weekends, true);
    }
}
