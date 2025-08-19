<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'showLogin'])->name('show.login');
Route::post('/', [UserController::class, 'login'])->name('login');

Route::get('/forgot-password', [UserController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [UserController::class, 'sendResetLink'])->name('password.email');

Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

/**
* Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

* Route::get('/members/create', [GymMemberController::class, 'create'])->name('gym_members.create');
* Route::post('/members', [GymMemberController::class, 'store'])->name('gym_members.store');
**/
