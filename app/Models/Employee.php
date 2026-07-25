<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = [
        'employee_code',
        'name',
        'email',
        'phone',
        'gender',
        'birth_date',
        'address',
        'department_id',
        'position',
        'salary',
        'photo',
    ];

    /**
     * Satu employee dimiliki oleh satu department.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
