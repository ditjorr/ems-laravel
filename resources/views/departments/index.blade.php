@extends('layouts.ems')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold">
        Department Management
    </h2>

    <a href="{{ route('departments.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Add Department
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <form method="GET"
            action="{{ route('departments.index') }}"
            class="row g-2 mb-3">

            <div class="col-md-4">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search department..."
                    value="{{ $search }}">

            </div>

            <div class="col-auto">

                <button class="btn btn-outline-primary">

                    <i class="bi bi-search"></i>
                    Search

                </button>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="70">No</th>

                        <th>Department Name</th>

                        <th width="180">Employees</th>

                        <th width="200">Created At</th>

                        <th width="150">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($departments as $department)

                    <tr>

                        <td>
                            {{ $loop->iteration + ($departments->firstItem() - 1) }}
                        </td>

                        <td>

                            {{ $department->name }}

                        </td>

                        <td>

                            {{ $department->employees_count }}

                        </td>

                        <td>

                            {{ $department->created_at->format('d M Y') }}

                        </td>

                        <td>

                            <a href="#"
                                class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <button
                                class="btn btn-danger btn-sm">

                                Delete

                            </button>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5"
                            class="text-center">

                            No departments found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $departments->links() }}

        </div>

    </div>

</div>

@endsection