@extends('layout.master')

@section('title', 'Edit Data Karyawan')

@section('content')
<div class="card shadow-sm p-4">
    <h2 class="mb-4 text-warning">Edit Data Karyawan</h2>

    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Nama -->
        <div class="mb-3">
            <label class="form-label">Nama Karyawan (5 - 20 karakter)</label>
            <input type="text" name="name" value="{{ old('name', $employee->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Umur -->
        <div class="mb-3">
            <label class="form-label">Umur Karyawan (Minimal 21 tahun)</label>
            <input type="number" name="age" value="{{ old('age', $employee->age) }}" class="form-control @error('age') is-invalid @enderror">
            @error('age')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Alamat -->
        <div class="mb-3">
            <label class="form-label">Alamat Karyawan (10 - 40 karakter)</label>
            <input type="text" name="address" value="{{ old('address', $employee->address) }}" class="form-control @error('address') is-invalid @enderror">
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Nomor Telepon -->
        <div class="mb-3">
            <label class="form-label">Nomor Telp (9 - 12 karakter, mulai dari 08)</label>
            <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="form-control @error('phone') is-invalid @enderror">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-4">Simpan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection