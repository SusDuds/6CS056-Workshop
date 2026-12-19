<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Data/search routes must be registered before resource routes.
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');

    // Students are shared institute records, so every authenticated user
    // can manage them.
    Route::resource('students', StudentController::class);

    // Course ownership is checked in the CourseController using a Gate.
    Route::resource('courses', CourseController::class);
});
