<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        'department',
        'position',
        'salary',
        'photo'

    ];
}
