@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Employee List</h2>

    <button class="btn btn-primary">
        + Tambah Employee
    </button>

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

        <tr>

            <td colspan="5" class="text-center">

                Belum ada data

            </td>

        </tr>

    </tbody>

</table>

@endsection