<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubjectController;  // <-- ADDED     
use App\Http\Controllers\TaskController; // <-- ADDED
use App\Http\Controllers\StudySessionController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProgressController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('subjects', SubjectController::class);   // <-- ADDED
    Route::resource('tasks', TaskController::class);  // <-- ADDED
    Route::resource('study-sessions', StudySessionController::class)->only(['index', 'store', 'destroy']); 
    Route::resource('notes', NoteController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::post('/notes/{note}/summarize', [NoteController::class, 'summarize'])
    ->name('notes.summarize')
    ->middleware('throttle:5,1');    Route::get('/progress', [ProgressController::class, 'index'])->name('progress.index');
    Route::get('/progress/data', [ProgressController::class, 'data'])->name('progress.data');
});

require __DIR__.'/auth.php';