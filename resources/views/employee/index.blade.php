@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Employee List</h2>

    <a href="{{ url('/employees/create') }}" class="btn btn-primary">
        + Tambah Employee
    </a>

</div>

<form method="GET" action="{{ url('/employees') }}" class="mb-3">

    <div class="row">

        <div class="col-md-6">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari nama, email atau department..."
                value="{{ $search }}">

        </div>

        <div class="col-md-2">

            <button class="btn btn-primary">

                Cari

            </button>

        </div>

    </div>

</form>

<table class="table table-bordered table-hover">

    <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Department</th>
            <th>Position</th>
            <th>Aksi</th>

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
            <td>

                <a href="/employees/{{ $employee->id }}/edit"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>
                <form action="/employees/{{ $employee->id }}"
                    method="POST"
                    style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">

                        Delete

                    </button>

                </form>

            </td>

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
<div class="mt-3">

    {{ $employees->links() }}

</div>

@endsection