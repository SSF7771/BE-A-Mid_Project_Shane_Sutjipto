@extends('layout.master')

@section('title', 'Employee List')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Daftar Karyawan</h2>
    <a href="{{ route('employees.create') }}" class="btn btn-success">Tambah Karyawan</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered bg-white shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Alamat</th>
            <th>No Telp</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $e)
        <tr>
            <td>{{ $e->name }}</td>
            <td>{{ $e->age }}</td>
            <td>{{ $e->address }}</td>
            <td>{{ $e->phone }}</td>
            <td>
                <a href="{{ route('employees.edit', $e->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('employees.destroy', $e->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Apakah yakin ingin dihapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection