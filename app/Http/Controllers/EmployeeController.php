<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $employees = Employee::when($search, function ($query) use ($search) {

            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('department', 'like', "%{$search}%");
        })
            ->paginate(5)
            ->withQueryString();

        return view('employee.index', compact('employees', 'search'));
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
        $lastEmployee = Employee::orderBy('id', 'desc')->first();

        if ($lastEmployee) {
            $lastNumber = (int) substr($lastEmployee->employee_code, 4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $employeeCode = 'EMP-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        Employee::create([
            'employee_code' => $employeeCode,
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

        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|max:20',
            'department' => 'required',
            'position' => 'required',
        ]);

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
