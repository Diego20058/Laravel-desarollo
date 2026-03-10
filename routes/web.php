<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Student1Controller;
use App\Http\Controllers\CursosController;
use App\Http\Controllers\DocentesController;


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/student1', [Student1Controller::class, 'index'])->name('student1.index');
    Route::get('/student1/create', [Student1Controller::class, 'create'])->name('student1.create');
    
    Route::get('/cursos', [CursosController::class, 'index'])->name('cursos.index');

    Route::get('/docentes', [DocentesController::class, 'index'])->name('docentes.index');

    });

require __DIR__.'/auth.php';
