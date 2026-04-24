<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Route::get('/notes', [NoteController::class, 'dashboard'])->name('notes.dashboard');
// Route::post('/notes', [NoteController::class, 'store']);
// Route::put('/notes/{note}', [NoteController::class, 'update']);
// Route::delete('/notes/{note}', [NoteController::class, 'destroy']);
// Route::get('/home', [NoteController::class, 'home'])->name('notes.home');

Route::post('/notes', [NoteController::class, 'store']);
Route::delete('/notes/{note}', [NoteController::class, 'destroy']);
Route::get('/register', [AuthController::class, 'index'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');
Route::post('/', [AuthController::class, 'login']);
Route::get('/dashboard', [NoteController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



