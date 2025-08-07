<?php

use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/patients',[PatientController::class,'index'])->name('Patients.index');
Route::get('/patients/create',[PatientController::class,'create'])->name('Patients.create');
Route::post('/patients',[PatientController::class,'store'])->name('Patients.store');
Route::get('/patients/{id}',[PatientController::class,'show'])->name('Patients.show');
Route::get('/patients/{id}/edit',[PatientController::class,'edit'])->name('Patients.edit');
Route::put('/patients/{id}',[PatientController::class,'update'])->name('Patients.update');
Route::delete('/patients/{id}',[PatientController::class,'destroy'])->name('Patients.destroy');
