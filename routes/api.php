<?php

use App\Http\Controllers\AuthController; // [cite: 94]
use App\Http\Controllers\StudentController; // [cite: 95]
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Auth routes [cite: 96]
Route::post('/register', [AuthController::class, 'register']); // [cite: 97]
Route::post('/login', [AuthController::class, 'login']); // [cite: 98]

// Student CRUD [cite: 99]
Route::get('/students', [StudentController::class, 'index']); // [cite: 100]
Route::post('/students', [StudentController::class, 'store']); // [cite: 100]
Route::get('/students/{id}', [StudentController::class, 'show']); // [cite: 100]
Route::put('/students/{id}', [StudentController::class, 'update']); // [cite: 100]
Route::delete('/students/{id}', [StudentController::class, 'destroy']); // [cite: 100]