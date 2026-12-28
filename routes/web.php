<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::redirect('/', '/login');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::resource('users', App\Http\Controllers\UserController::class)->except(['show', 'destroy']);
    Route::resource('departments', App\Http\Controllers\DepartmentController::class)->only(['index', 'store', 'update']);
    Route::resource('doctors', App\Http\Controllers\DoctorController::class)->except(['show', 'destroy']);
});
