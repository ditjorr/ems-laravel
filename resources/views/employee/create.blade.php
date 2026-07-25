@extends('layouts.ems')

@section('content')

<div class="container mt-4">

    <h2>Tambah Employee</h2>

    <form action="{{ url('/employees') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label>Nama</label>

            <input
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}">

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
                value="{{ old('email') }}">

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
                value="{{ old('phone') }}">
        </div>

        {{-- Gender --}}
        <div class="mb-3">
            <label>Gender</label>

            <select name="gender" class="form-control">

                <option value="">-- Pilih Gender --</option>

                <option value="L"
                    {{ old('gender') == 'L' ? 'selected' : '' }}>
                    Laki-laki
                </option>

                <option value="P"
                    {{ old('gender') == 'P' ? 'selected' : '' }}>
                    Perempuan
                </option>

            </select>

            @error('gender')
            <div class="text-danger">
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
                class="form-control"
                value="{{ old('birth_date') }}">

        </div>

        {{-- Alamat --}}
        <div class="mb-3">

            <label>Alamat</label>

            <textarea
                name="address"
                class="form-control"
                rows="3">{{ old('address') }}</textarea>

        </div>

        {{-- Department --}}
        <div class="mb-3">

            <label>Department</label>

            <input
                type="text"
                name="department"
                class="form-control"
                value="{{ old('department') }}">

            @error('department')
            <div class="text-danger">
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
                class="form-control"
                value="{{ old('position') }}">

            @error('position')
            <div class="text-danger">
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
                class="form-control"
                value="{{ old('salary') }}">

        </div>

        {{-- Foto Employee --}}
        <div class="mb-3">

            <label>Foto Employee</label>

            <input
                type="file"
                name="photo"
                class="form-control">

            @error('photo')
            <div class="text-danger">
                {{ $message }}
            </div>
            @enderror

        </div>

        <button type="submit" class="btn btn-success">

            Simpan Employee

        </button>

    </form>

</div>

@endsection