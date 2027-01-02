<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;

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
    Route::get('doctors/{doctor}/schedule', [App\Http\Controllers\DoctorScheduleController::class, 'edit'])->name('schedules.edit');
    Route::put('doctors/{doctor}/schedule', [App\Http\Controllers\DoctorScheduleController::class, 'update'])->name('schedules.update');
});

Route::middleware(['auth', 'role:Admin,Receptionist'])->group(function(){
    Route::resource('patients', App\Http\Controllers\PatientController::class)->except(['show', 'destroy']);
    Route::resource('appointments', AppointmentController::class)->only(['create', 'store', 'edit', 'update']);
});

Route::middleware(['auth', 'role:Admin,Receptionist,Doctor'])->group(function () {
    Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('appointments/{appointment}/status', [AppointmentController::class, 'status'])->name('appointments.status');
});

Route::get('patients/{patient}', [App\Http\Controllers\PatientController::class, 'show'])
    ->middleware(['auth', 'role:Admin,Doctor'])->whereNumber('patient')->name('patients.show');

Route::post('patients/{patient}/records', [App\Http\Controllers\MedicalRecordController::class, 'store'])
    ->middleware(['auth', 'role:Doctor'])->name('records.store');