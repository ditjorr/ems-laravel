<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    /**
     * Kolom yang boleh diisi secara mass assignment.
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Satu department memiliki banyak employee.
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
