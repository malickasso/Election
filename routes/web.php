<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\ZoneController;

Route::get('/', function () {
    return view('welcome');
});

// Routes admin
Route::prefix('admin')->name('admin.')->group(function () {
    require __DIR__ . '/admin.php';
});
Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'loginProcess'])->name('admin.login.process');

Route::middleware([AdminMiddleware::class])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users-management', [AdminController::class, 'usersManagement'])->name('admin.users-management');
    Route::get('/results-validation', [AdminController::class, 'resultsValidation'])->name('admin.results-validation');
    Route::get('/geography', [AdminController::class, 'geography'])->name('admin.geography');
    Route::get('/zones', [\App\Http\Controllers\Admin\ZoneController::class, 'index'])->name('admin.zones');
    Route::post('/zones', [App\Http\Controllers\Admin\ZoneController::class, 'store'])->name('admin.zones.store');
    Route::put('/zones/{zone}', [App\Http\Controllers\Admin\ZoneController::class, 'update'])->name('admin.zones.update');
    Route::delete('/zones/{zone}', [App\Http\Controllers\Admin\ZoneController::class, 'destroy'])->name('admin.zones.destroy');
});

// Route par défaut après authentification
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
