<?php

use App\Http\Controllers\GuestPage;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProcedureController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', [GuestPage::class, 'index'])->name('guest');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.auth');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [PatientController::class, 'index'])->name('dashboard');
    Route::get('/patients/search', [PatientController::class, 'search'])->name('search');
    Route::get('/patients/create', [PatientController::class, 'create'])->name('patient.submit');
    Route::get('/patients/show/{patient}', [PatientController::class, 'show']);
    Route::get('/patients/edit/{patient}', [PatientController::class, 'edit']);
    Route::post('/patients', [PatientController::class, 'store'])->name('store');
    Route::post('/patients/update', [PatientController::class, 'updateStatus'])->name('update.status');

    Route::get('/procedures', [ProcedureController::class, 'index']);
    Route::get('/procedures/create/{patient}', [ProcedureController::class, 'create']);
    Route::post('/procedures/store', [ProcedureController::class, 'store'])->name('procedure.store');
  
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
});




 


