@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Edit Employee</h2>

    <form action="{{ url('/employees/'.$employee->id) }}"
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
                class="form-control"
                value="{{ old('phone', $employee->phone) }}">

        </div>

        {{-- Gender --}}
        <div class="mb-3">

            <label>Gender</label>

            <select name="gender" class="form-control">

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

        </div>

        {{-- Tanggal Lahir --}}
        <div class="mb-3">

            <label>Tanggal Lahir</label>

            <input
                type="date"
                name="birth_date"
                class="form-control"
                value="{{ old('birth_date', $employee->birth_date) }}">

        </div>

        {{-- Alamat --}}
        <div class="mb-3">

            <label>Alamat</label>

            <textarea
                name="address"
                class="form-control"
                rows="3">{{ old('address', $employee->address) }}</textarea>

        </div>

        {{-- Department --}}
        <div class="mb-3">

            <label>Department</label>

            <input
                type="text"
                name="department"
                class="form-control"
                value="{{ old('department', $employee->department) }}">

        </div>

        {{-- Position --}}
        <div class="mb-3">

            <label>Position</label>

            <input
                type="text"
                name="position"
                class="form-control"
                value="{{ old('position', $employee->position) }}">

        </div>

        {{-- Salary --}}
        <div class="mb-3">

            <label>Salary</label>

            <input
                type="number"
                name="salary"
                class="form-control"
                value="{{ old('salary', $employee->salary) }}">

        </div>

        {{-- Foto Saat Ini --}}
        <div class="mb-3">

            <label>Foto Saat Ini</label>

            <br>

            @if($employee->photo)

            <img src="{{ asset('storage/'.$employee->photo) }}"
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
                class="form-control">

            <small class="text-muted">
                Kosongkan jika tidak ingin mengganti foto.
            </small>

            @error('photo')

            <div class="text-danger">

                {{ $message }}

            </div>

            @enderror

        </div>

        <button type="submit" class="btn btn-warning">

            Update Employee

        </button>

        <a href="{{ url('/employees') }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

@endsection