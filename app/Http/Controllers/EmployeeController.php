<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();

        return view('employee.index', compact('employees'));
    }

    public function create()
    {
        return view('employee.create');
    }

    public function store(Request $request)
    {
        Employee::create([

            'employee_code' => 'EMP-' . time(),

            'name' => $request->name,

            'email' => $request->email,

            'phone' => $request->phone,

            'gender' => $request->gender,

            'birth_date' => $request->birth_date,

            'address' => $request->address,

            'department' => $request->department,

            'position' => $request->position,

            'salary' => $request->salary,

            'photo' => null,

        ]);

        return redirect('/employees');
    }
}
