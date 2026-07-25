@extends('layouts.ems')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Employee List</h2>

    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Tambah Employee
    </a>

</div>

<form method="GET" action="{{ route('employees.index') }}" class="mb-3">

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

            <button
                type="submit"
                class="btn btn-primary w-100">

                Cari

            </button>

        </div>

        <div class="col-md-2">

            <a href="{{ route('employees.index') }}"
                class="btn btn-secondary w-100">

                Reset

            </a>

        </div>

    </div>

</form>

<table class="table table-bordered table-hover align-middle">

    <thead class="table-dark">

        <tr>

            <th width="60">No</th>
            <th width="80">Foto</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Department</th>
            <th>Position</th>
            <th width="170">Aksi</th>

        </tr>

    </thead>

    <tbody>

        @forelse($employees as $employee)

        <tr>

            <td>

                {{ $loop->iteration + ($employees->firstItem() - 1) }}

            </td>

            <td>

                @if($employee->photo)

                <img
                    src="{{ asset('storage/' . $employee->photo) }}"
                    alt="Foto Employee"
                    width="60"
                    height="60"
                    class="rounded object-fit-cover">

                @else

                <span>-</span>

                @endif

            </td>

            <td>

                {{ $employee->employee_code }}

            </td>

            <td>

                {{ $employee->name }}

            </td>

            <td>

                {{ $employee->department?->name ?? '-' }}

            </td>

            <td>

                {{ $employee->position }}

            </td>

            <td>

                <a
                    href="{{ route('employees.edit', $employee->id) }}"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form
                    action="{{ route('employees.destroy', $employee->id) }}"
                    method="POST"
                    class="delete-form d-inline">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger btn-sm">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="7" class="text-center">

                Belum ada data.

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

<div class="mt-3">

    {{ $employees->links() }}

</div>

@endsection