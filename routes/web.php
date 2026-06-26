<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [StudentController::class, 'index'])->name('students.index');
Route::get('/create', [StudentController::class, 'create'])->name('students.create');
Route::get('/store', [StudentController::class, 'store'])->name('students.store');
Route::get('/edit/{id}', [StudentController::class, 'edit'])->name('students.edit');
Route::get('/update/{id}', [StudentController::class, 'update'])->name('students.update');
Route::get('/delete/{id}', [StudentController::class, 'destory'])->name('students.delete');

Route::post('/attendance', [AttendanceController::class, 'markAttendance']);
