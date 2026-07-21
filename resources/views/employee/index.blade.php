@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Employee List</h2>

    <a href="{{ url('/employees/create') }}" class="btn btn-primary">
        + Tambah Employee
    </a>

</div>

<table class="table table-bordered table-hover">

    <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Department</th>
            <th>Position</th>

        </tr>

    </thead>

    <tbody>

        @forelse($employees as $employee)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $employee->employee_code }}</td>

            <td>{{ $employee->name }}</td>

            <td>{{ $employee->department }}</td>

            <td>{{ $employee->position }}</td>

        </tr>

        @empty

        <tr>

            <td colspan="5" class="text-center">

                Belum ada data

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

@endsection