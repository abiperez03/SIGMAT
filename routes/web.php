<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Página principal (login / registro)
Route::get('/', function () {
    return view('index'); // tu index.blade.php
})->name('home');

// Autenticación
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/recuperar-password', [AuthController::class, 'recuperarPassword'])->name('recuperar-password');

// Usuario
Route::get('/usuario', function () {
    return view('usuario.inicio'); // carpeta Usuario, archivo inicio.blade.php
})->name('usuario.inicio');

// Encargado de área
Route::get('/area', function () {
    return view('areas.inicio'); // carpeta Areas, archivo inicio.blade.php
})->name('area.inicio');

// Supervisor general
Route::get('/supervisor', function () {
    return view('supervisor.inicio'); // carpeta SupervisorGeneral, archivo inicio.blade.php
})->name('supervisor.inicio');

