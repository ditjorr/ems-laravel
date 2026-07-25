@extends('layouts.ems')

@section('content')

<div class="container mt-4">

    <h2>Edit Employee</h2>

    <form action="{{ route('employees.update', $employee->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- Nama --}}
        <div class="mb-3">

            <label>Nama</label>

            <input
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $employee->name) }}">

            @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        {{-- Email --}}
        <div class="mb-3">

            <label>Email</label>

            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $employee->email) }}">

            @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        {{-- No HP --}}
        <div class="mb-3">

            <label>No HP</label>

            <input
                type="text"
                name="phone"
                class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone', $employee->phone) }}">

            @error('phone')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        {{-- Gender --}}
        <div class="mb-3">

            <label>Gender</label>

            <select
                name="gender"
                class="form-control @error('gender') is-invalid @enderror">

                <option value="">-- Pilih Gender --</option>

                <option value="L"
                    {{ old('gender', $employee->gender) == 'L' ? 'selected' : '' }}>
                    Laki-laki
                </option>

                <option value="P"
                    {{ old('gender', $employee->gender) == 'P' ? 'selected' : '' }}>
                    Perempuan
                </option>

            </select>

            @error('gender')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        {{-- Tanggal Lahir --}}
        <div class="mb-3">

            <label>Tanggal Lahir</label>

            <input
                type="date"
                name="birth_date"
                class="form-control @error('birth_date') is-invalid @enderror"
                value="{{ old('birth_date', $employee->birth_date) }}">

            @error('birth_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        {{-- Alamat --}}
        <div class="mb-3">

            <label>Alamat</label>

            <textarea
                name="address"
                class="form-control @error('address') is-invalid @enderror"
                rows="3">{{ old('address', $employee->address) }}</textarea>

            @error('address')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        {{-- Department --}}
        <div class="mb-3">

            <label>Department</label>

            <select
                name="department_id"
                class="form-control @error('department_id') is-invalid @enderror">

                <option value="">-- Pilih Department --</option>

                @foreach($departments as $department)

                <option
                    value="{{ $department->id }}"
                    {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>

                    {{ $department->name }}

                </option>

                @endforeach

            </select>

            @error('department_id')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        {{-- Position --}}
        <div class="mb-3">

            <label>Position</label>

            <input
                type="text"
                name="position"
                class="form-control @error('position') is-invalid @enderror"
                value="{{ old('position', $employee->position) }}">

            @error('position')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        {{-- Salary --}}
        <div class="mb-3">

            <label>Salary</label>

            <input
                type="number"
                name="salary"
                class="form-control @error('salary') is-invalid @enderror"
                value="{{ old('salary', $employee->salary) }}">

            @error('salary')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        {{-- Foto Saat Ini --}}
        <div class="mb-3">

            <label>Foto Saat Ini</label>

            <br>

            @if($employee->photo)

            <img src="{{ asset('storage/' . $employee->photo) }}"
                alt="Foto Employee"
                width="120"
                class="img-thumbnail mb-2">

            @else

            <p class="text-muted">Belum ada foto.</p>

            @endif

        </div>

        {{-- Ganti Foto --}}
        <div class="mb-3">

            <label>Ganti Foto</label>

            <input
                type="file"
                name="photo"
                class="form-control @error('photo') is-invalid @enderror">

            <small class="text-muted">
                Kosongkan jika tidak ingin mengganti foto.
            </small>

            @error('photo')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        <button type="submit" class="btn btn-warning">

            Update Employee

        </button>

        <a href="{{ route('employees.index') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

@endsection