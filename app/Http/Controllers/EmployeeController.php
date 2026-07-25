<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $employees = Employee::with('department')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('department', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->paginate(5)
            ->withQueryString();

        return view('employee.index', compact('employees', 'search'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();

        return view('employee.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => [
                    'required',
                    'min:3',
                    'max:100',
                    'regex:/^[A-Za-z\s]+$/'
                ],

                'email' => [
                    'required',
                    'email',
                    'unique:employees,email'
                ],

                'phone' => [
                    'required',
                    'digits_between:10,15'
                ],

                'gender' => [
                    'required',
                    'in:L,P'
                ],

                'birth_date' => [
                    'required',
                    'date',
                    'before:today'
                ],

                'address' => [
                    'required',
                    'min:5',
                    'max:255'
                ],

                'department_id' => [
                    'required',
                    'exists:departments,id'
                ],

                'position' => [
                    'required',
                    'min:2',
                    'max:100'
                ],

                'salary' => [
                    'required',
                    'numeric',
                    'min:0'
                ],

                'photo' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png',
                    'max:2048'
                ],
            ],
            [
                'name.required' => 'Nama wajib diisi.',
                'name.min' => 'Nama minimal 3 karakter.',
                'name.max' => 'Nama maksimal 100 karakter.',
                'name.regex' => 'Nama hanya boleh berisi huruf dan spasi.',

                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',

                'phone.required' => 'Nomor HP wajib diisi.',
                'phone.digits_between' => 'Nomor HP harus terdiri dari 10 sampai 15 digit.',

                'gender.required' => 'Gender wajib dipilih.',
                'gender.in' => 'Gender tidak valid.',

                'birth_date.required' => 'Tanggal lahir wajib diisi.',
                'birth_date.date' => 'Format tanggal lahir tidak valid.',
                'birth_date.before' => 'Tanggal lahir tidak boleh melebihi hari ini.',

                'address.required' => 'Alamat wajib diisi.',
                'address.min' => 'Alamat minimal 5 karakter.',
                'address.max' => 'Alamat maksimal 255 karakter.',

                'department_id.required' => 'Department wajib dipilih.',
                'department_id.exists' => 'Department tidak valid.',

                'position.required' => 'Position wajib diisi.',
                'position.min' => 'Position minimal 2 karakter.',
                'position.max' => 'Position maksimal 100 karakter.',

                'salary.required' => 'Salary wajib diisi.',
                'salary.numeric' => 'Salary harus berupa angka.',
                'salary.min' => 'Salary tidak boleh kurang dari 0.',

                'photo.image' => 'File harus berupa gambar.',
                'photo.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
                'photo.max' => 'Ukuran foto maksimal 2 MB.',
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
            'department_id' => $request->department_id,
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

        $departments = Department::orderBy('name')->get();

        return view('employee.edit', compact(
            'employee',
            'departments'
        ));
    }

    public function update(Request $request, int $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate(
            [
                'name' => [
                    'required',
                    'min:3',
                    'max:100',
                    'regex:/^[A-Za-z\s]+$/'
                ],

                'email' => [
                    'required',
                    'email',
                    'unique:employees,email,' . $employee->id,
                ],

                'phone' => [
                    'required',
                    'digits_between:10,15'
                ],

                'gender' => [
                    'required',
                    'in:L,P'
                ],

                'birth_date' => [
                    'required',
                    'date',
                    'before:today'
                ],

                'address' => [
                    'required',
                    'min:5',
                    'max:255'
                ],

                'department_id' => [
                    'required',
                    'exists:departments,id'
                ],

                'position' => [
                    'required',
                    'min:2',
                    'max:100'
                ],

                'salary' => [
                    'required',
                    'numeric',
                    'min:0'
                ],

                'photo' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png',
                    'max:2048'
                ],
            ],
            [
                'name.required' => 'Nama wajib diisi.',
                'name.min' => 'Nama minimal 3 karakter.',
                'name.max' => 'Nama maksimal 100 karakter.',
                'name.regex' => 'Nama hanya boleh berisi huruf dan spasi.',

                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',

                'phone.required' => 'Nomor HP wajib diisi.',
                'phone.digits_between' => 'Nomor HP harus terdiri dari 10 sampai 15 digit.',

                'gender.required' => 'Gender wajib dipilih.',
                'gender.in' => 'Gender tidak valid.',

                'birth_date.required' => 'Tanggal lahir wajib diisi.',
                'birth_date.date' => 'Format tanggal lahir tidak valid.',
                'birth_date.before' => 'Tanggal lahir tidak boleh melebihi hari ini.',

                'address.required' => 'Alamat wajib diisi.',
                'address.min' => 'Alamat minimal 5 karakter.',
                'address.max' => 'Alamat maksimal 255 karakter.',

                'department_id.required' => 'Department wajib dipilih.',
                'department_id.exists' => 'Department tidak valid.',

                'position.required' => 'Position wajib diisi.',
                'position.min' => 'Position minimal 2 karakter.',
                'position.max' => 'Position maksimal 100 karakter.',

                'salary.required' => 'Salary wajib diisi.',
                'salary.numeric' => 'Salary harus berupa angka.',
                'salary.min' => 'Salary tidak boleh kurang dari 0.',

                'photo.image' => 'File harus berupa gambar.',
                'photo.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
                'photo.max' => 'Ukuran foto maksimal 2 MB.',
            ]
        );

        $photoName = $employee->photo;

        if ($request->hasFile('photo')) {

            if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
                Storage::disk('public')->delete($employee->photo);
            }

            $photoName = $request->file('photo')->store('employees', 'public');
        }

        $employee->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'department_id' => $request->department_id,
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

        if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
            Storage::disk('public')->delete($employee->photo);
        }

        $employee->delete();

        return redirect('/employees')
            ->with('success', 'Employee berhasil dihapus.');
    }
}
