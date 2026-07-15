<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Rutas de doctores
    Route::get('/doctores', [AdminController::class, 'doctores'])->name('doctores');
    Route::get('/doctores/create', [AdminController::class, 'createDoctor'])->name('doctores.create');
    Route::post('/doctores', [AdminController::class, 'storeDoctor'])->name('doctores.store');
    Route::get('/doctores/{id}/edit', [AdminController::class, 'editDoctor'])->name('doctores.edit');
    Route::put('/doctores/{id}', [AdminController::class, 'updateDoctor'])->name('doctores.update');
    Route::delete('/doctores/{id}', [AdminController::class, 'destroyDoctor'])->name('doctores.destroy');
    
    // Rutas de pacientes
    Route::get('/pacientes', [AdminController::class, 'pacientes'])->name('pacientes');
    Route::get('/pacientes/create', [AdminController::class, 'createPaciente'])->name('pacientes.create');
    Route::post('/pacientes', [AdminController::class, 'storePaciente'])->name('pacientes.store');
    Route::get('/pacientes/{id}/edit', [AdminController::class, 'editPaciente'])->name('pacientes.edit');
    Route::put('/pacientes/{id}', [AdminController::class, 'updatePaciente'])->name('pacientes.update');
    Route::delete('/pacientes/{id}', [AdminController::class, 'destroyPaciente'])->name('pacientes.destroy');
    
    // Otras rutas
    Route::get('/citas', [AdminController::class, 'citas'])->name('citas');
    Route::get('/consultorios', [AdminController::class, 'consultorios'])->name('consultorios');
});

Route::middleware(['auth'])->prefix('paciente')->name('paciente.')->group(function () {
    Route::get('/dashboard', [PacienteController::class, 'dashboard'])->name('dashboard');
    Route::get('/solicitar-cita', [PacienteController::class, 'solicitarCita'])->name('solicitar-cita');
    Route::post('/solicitar-cita', [PacienteController::class, 'guardarCita'])->name('guardar-cita');
});