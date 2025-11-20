<?php

use Illuminate\Support\Facades\Route;

Route::get('/employee', [App\Http\Controllers\EmployeeController::class, 'index']);
Route::delete('/employee', [App\Http\Controllers\EmployeeController::class, 'destroyMany'])->name('employee.destroyMany');
