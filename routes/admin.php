<?php

use App\Http\Controllers\Admin\Pacientes\PacienteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.dashboard');
})->name('dashboard');

// Pacientes
Route::resource('pacientes', PacienteController::class)->except(['show']);