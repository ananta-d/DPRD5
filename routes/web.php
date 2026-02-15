<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\MasyarakatAuthController;
use App\Http\Controllers\Auth\PetugasAuthController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Masyarakat\DashboardController as MasyarakatDashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| PILIH ROLE LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('auth.role');
})->name('role');

/*
|--------------------------------------------------------------------------
| MASYARAKAT
|--------------------------------------------------------------------------
*/

// Login & Register masyarakat
Route::get('/masyarakat/login', [MasyarakatAuthController::class, 'showLogin'])
    ->name('masyarakat.login');

Route::post('/masyarakat/login', [MasyarakatAuthController::class, 'login']);

Route::get('/masyarakat/register', [MasyarakatAuthController::class, 'showRegister'])
    ->name('masyarakat.register');

Route::post('/masyarakat/register', [MasyarakatAuthController::class, 'register']);

// Dashboard masyarakat
Route::get('/masyarakat/dashboard', [MasyarakatDashboardController::class, 'index'])
    ->middleware('auth:masyarakat')
    ->name('masyarakat.dashboard');

/*
|--------------------------------------------------------------------------
| PETUGAS & ADMIN (SATU LOGIN)
|--------------------------------------------------------------------------
*/

// Login petugas (admin & petugas masuk dari sini)
Route::get('/petugas/login', [PetugasAuthController::class, 'showLogin'])
    ->name('petugas.login');

Route::post('/petugas/login', [PetugasAuthController::class, 'login'])
->name('petugas.login.process');

Route::post('/petugas/logout', [PetugasAuthController::class, 'logout'])
    ->name('petugas.logout');

// Dashboard ADMIN
Route::middleware('auth:petugas')->group(function () {

    // DASHBOARD ADMIN
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    // DASHBOARD PETUGAS
    Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])
        ->middleware('role:petugas')
        ->name('petugas.dashboard');
});

