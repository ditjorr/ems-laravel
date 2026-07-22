<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
                'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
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

        $photoName = null;

        if ($request->hasFile('photo')) {

            $photoName = $request->file('photo')->store('employees', 'public');
        }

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
            'photo' => $photoName,

        ]);

        return redirect('/employees')
            ->with('success', 'Employee berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $employee = Employee::findOrFail($id);

        return view('employee.edit', compact('employee'));
    }

    public function update(Request $request, int $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|max:20',
            'gender' => 'required',
            'birth_date' => 'nullable|date',
            'address' => 'nullable',
            'department' => 'required',
            'position' => 'required',
            'salary' => 'nullable|numeric',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Gunakan foto lama
        $photoName = $employee->photo;

        // Jika upload foto baru
        if ($request->hasFile('photo')) {

            // Hapus foto lama jika ada
            if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {

                Storage::disk('public')->delete($employee->photo);
            }

            // Simpan foto baru
            $photoName = $request->file('photo')->store('employees', 'public');
        }

        $employee->update([

            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'department' => $request->department,
            'position' => $request->position,
            'salary' => $request->salary,
            'photo' => $photoName,

        ]);

        return redirect('/employees')
            ->with('success', 'Employee berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $employee = Employee::findOrFail($id);

        // Hapus foto jika ada
        if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {

            Storage::disk('public')->delete($employee->photo);
        }

        $employee->delete();

        return redirect('/employees')
            ->with('success', 'Employee berhasil dihapus.');
    }
}
