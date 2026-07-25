@extends('layouts.ems')

@section('content')

<div class="container mt-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">Dashboard</h2>

        <small class="text-muted">
            {{ now()->translatedFormat('l, d F Y') }}
        </small>

    </div>

    {{-- Statistik --}}
    <div class="row">

        {{-- Total Employee --}}
        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card border-0 shadow bg-primary text-white h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small>Total Employee</small>

                            <h2 class="fw-bold mb-0">
                                {{ $totalEmployee }}
                            </h2>

                        </div>

                        <i class="bi bi-people-fill fs-1 opacity-75"></i>

                    </div>

                </div>

            </div>

        </div>

        {{-- Department --}}
        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card border-0 shadow bg-success text-white h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small>Department</small>

                            <h2 class="fw-bold mb-0">
                                {{ $totalDepartment }}
                            </h2>

                        </div>

                        <i class="bi bi-building fs-1 opacity-75"></i>

                    </div>

                </div>

            </div>

        </div>

        {{-- Laki-laki --}}
        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card border-0 shadow bg-info text-white h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small>Laki-laki</small>

                            <h2 class="fw-bold mb-0">
                                {{ $totalMale }}
                            </h2>

                        </div>

                        <i class="bi bi-person-fill fs-1 opacity-75"></i>

                    </div>

                </div>

            </div>

        </div>

        {{-- Perempuan --}}
        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card border-0 shadow bg-danger text-white h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small>Perempuan</small>

                            <h2 class="fw-bold mb-0">
                                {{ $totalFemale }}
                            </h2>

                        </div>

                        <i class="bi bi-person-heart fs-1 opacity-75"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Content --}}
    <div class="row">

        {{-- Employee Terbaru --}}
        <div class="col-lg-8 mb-4">

            <div class="card shadow border-0 h-100">

                <div class="card-header bg-white">

                    <strong>Employee Terbaru</strong>

                </div>

                <div class="card-body p-0">

                    <table class="table table-hover mb-0">

                        <thead class="table-light">

                            <tr>

                                <th width="60">No</th>
                                <th>Nama</th>
                                <th>Department</th>
                                <th>Position</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($latestEmployees as $index => $employee)

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>{{ $employee->name }}</td>

                                <td>{{ $employee->department?->name ?? '-' }}</td>

                                <td>{{ $employee->position }}</td>

                            </tr>

                            @empty

                            <tr>

                                <td colspan="4" class="text-center py-4">

                                    Belum ada data employee.

                                </td>

                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- Quick Actions --}}
        <div class="col-lg-4 mb-4">

            <div class="card shadow border-0 h-100">

                <div class="card-header bg-white">

                    <strong>Quick Actions</strong>

                </div>

                <div class="card-body d-grid gap-3">

                    <a href="{{ route('employees.create') }}"
                        class="btn btn-success">

                        <i class="bi bi-person-plus-fill"></i>

                        Tambah Employee

                    </a>

                    <button class="btn btn-secondary" disabled>

                        <i class="bi bi-file-earmark-excel-fill"></i>

                        Export Excel (Coming Soon)

                    </button>

                    <button class="btn btn-danger" disabled>

                        <i class="bi bi-file-earmark-pdf-fill"></i>

                        Export PDF (Coming Soon)

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection