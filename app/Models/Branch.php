<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'city', 'address', 'phone', 'is_head_office'];

    protected $casts = ['is_head_office' => 'boolean'];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
