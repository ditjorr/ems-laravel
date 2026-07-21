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
        $request->validate(
            [
                'name' => 'required|max:100',
                'email' => 'required|email|unique:employees,email',
                'phone' => 'nullable|max:20',
                'gender' => 'required',
                'birth_date' => 'nullable|date',
                'address' => 'nullable',
                'department' => 'required',
                'position' => 'required',
                'salary' => 'nullable|numeric',
            ],
            [
                'name.required' => 'Nama wajib diisi.',
                'name.max' => 'Nama maksimal 100 karakter.',

                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',

                'gender.required' => 'Gender wajib dipilih.',

                'department.required' => 'Department wajib diisi.',

                'position.required' => 'Position wajib diisi.',

                'salary.numeric' => 'Salary harus berupa angka.',
            ]
        );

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

        return redirect('/employees')
            ->with('success', 'Employee berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);

        return view('employee.edit', compact('employee'));
    }
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->update([

            'name' => $request->name,

            'email' => $request->email,

            'phone' => $request->phone,

            'department' => $request->department,

            'position' => $request->position,

        ]);

        return redirect('/employees')
            ->with('success', 'Employee berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();

        return redirect('/employees')
            ->with('success', 'Employee berhasil dihapus.');
    }
}
