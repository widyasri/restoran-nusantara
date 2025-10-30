<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\KategoriMenuController;
use App\Http\Controllers\ChefController;

// Halaman dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Semua route CRUD Menu
Route::resource('menus', MenuController::class);

// Semua route CRUD Kategori Menu
Route::resource('kategori-menus', KategoriMenuController::class);

// Semua route CRUD Chef
Route::resource('chefs', ChefController::class);
