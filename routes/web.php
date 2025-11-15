<?php
use App\Http\Controllers\PacienteController;
use Illuminate\Support\Facades\Route;

// Puedes proteger con auth si quieres que solo entre la recepcionista
// Route::middleware(['auth'])->group(function () { ... });

Route::get('/', [PacienteController::class, 'index'])->name('pacientes.index');

Route::get('/pacientes/crear', [PacienteController::class, 'create'])->name('pacientes.create');
Route::post('/pacientes', [PacienteController::class, 'store'])->name('pacientes.store');

Route::get('/pacientes/listar', [PacienteController::class, 'list'])->name('pacientes.list');

Route::get('/pacientes/{cedula}/editar', [PacienteController::class, 'edit'])->name('pacientes.edit');
Route::put('/pacientes/{cedula}', [PacienteController::class, 'update'])->name('pacientes.update');

Route::delete('/pacientes/{cedula}', [PacienteController::class, 'destroy'])->name('pacientes.destroy');
