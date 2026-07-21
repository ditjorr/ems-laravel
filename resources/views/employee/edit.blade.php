@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Edit Employee</h2>

    <form action="/employees/{{ $employee->id }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label>Nama</label>

            <input type="text"
                name="name"
                class="form-control"
                value="{{ $employee->name }}">

        </div>

        <div class="mb-3">

            <label>Email</label>

            <input type="email"
                name="email"
                class="form-control"
                value="{{ $employee->email }}">

        </div>

        <div class="mb-3">

            <label>No HP</label>

            <input type="text"
                name="phone"
                class="form-control"
                value="{{ $employee->phone }}">

        </div>

        <div class="mb-3">

            <label>Department</label>

            <input type="text"
                name="department"
                class="form-control"
                value="{{ $employee->department }}">

        </div>

        <div class="mb-3">

            <label>Position</label>

            <input type="text"
                name="position"
                class="form-control"
                value="{{ $employee->position }}">

        </div>

        <button class="btn btn-warning">

            Update Employee

        </button>

    </form>

</div>

@endsection