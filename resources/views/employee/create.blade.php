@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Tambah Employee</h2>

    <form action="{{ url('/employees') }}" method="POST">

        @csrf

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

        @enderror
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email"
        name="email"
        class="form-control"
        value="{{ old('email') }}">

    @error('email')

    <div class="text-danger">

        {{ $message }}

    </div>

    @enderror
</div>

<div class="mb-3">
    <label>No HP</label>
    <input type="text" name="phone" class="form-control">
</div>

<div class="mb-3">
    <label>Gender</label>

    <select name="gender" class="form-control">

        <option value="">-- Pilih Gender --</option>

        <option value="L">Laki-laki</option>

        <option value="P">Perempuan</option>

    </select>

</div>

<div class="mb-3">

    <label>Tanggal Lahir</label>

    <input type="date"
        name="birth_date"
        class="form-control">

</div>

<div class="mb-3">

    <label>Alamat</label>

    <textarea name="address"
        class="form-control"
        rows="3"></textarea>

</div>

<div class="mb-3">

    <label>Department</label>

    <input type="text"
        name="department"
        class="form-control">

</div>

<div class="mb-3">

    <label>Position</label>

    <input type="text"
        name="position"
        class="form-control">

</div>

<div class="mb-3">

    <label>Salary</label>

    <input type="number"
        name="salary"
        class="form-control">

</div>

<button class="btn btn-success">

    Simpan Employee

</button>

</form>

</div>

@endsection