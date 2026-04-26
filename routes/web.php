<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\AttendanceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [EmployeeController::class, 'index']);

Route::prefix('admin')->group(function () {
    // Route Employee
    Route::resource('employees', EmployeeController::class);

    // Route Position
    Route::resource('positions', PositionController::class);

    // Route Departemen
    Route::resource('departments', DepartmentController::class);

    // Route Payrolls
    Route::resource('payrolls', PayrollController::class);

    // Route Attendances
    Route::resource('attendances', AttendanceController::class);
});
