<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LowonganController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Guest routes for Lowongan
Route::middleware('guest')->group(function () {

    Route::get('/', [LowonganController::class, 'index'])
        ->name('guest.index');

    Route::get('/lowongan/{id}', [LowonganController::class, 'show'])
        ->name('guest.show');
});

// Admin routes for Lowongan
Route::middleware(['auth', 'authorize:admin'])
    ->prefix('admin')
    ->group(function () {

    Route::resource('lowongan', AdminController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dasboard', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/create', [AdminController::class, 'create'])->name('admin.create');
    Route::put('/update/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/delete/{id}', [AdminController::class, 'delete'])->name('admin.delete');

});


// Karyawan routes for Lowongan
Route::middleware(['auth'])
    ->prefix('karyawan')
    ->group(function () {

    Route::post('/lowongan/{id}/daftar', [KaryawanController::class, 'store'])
         ->name('lamaran.store');

    Route::get('/lamaran-saya', [KaryawanController::class, 'index'])
         ->name('lamaran.index');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', function () {
        return view('karyawan.dashboard');
    })->name('karyawan.dashboard');
});


require __DIR__.'/auth.php';
