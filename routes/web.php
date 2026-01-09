<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::resource('employees', EmployeeController::class);
Route::get('/', [EmployeeController::class, 'index']); // Redirect home ke daftar karyawan