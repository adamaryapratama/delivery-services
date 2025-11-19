<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserManagementController;

// Master
use App\Http\Controllers\MasterArmadaController;
use App\Http\Controllers\MasterDriverController;
use App\Http\Controllers\MasterHargaArmadaController;
use App\Http\Controllers\MasterDropPointController;

// Transaksi Sewa
use App\Http\Controllers\TransaksiSewaController;

// contoh role middleware

// Route::middleware(['auth', 'role:superadmin'])->group(function () {
//     Route::resource('users', UserController::class);
// });

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function () {
//     return view('auth.login');
// })->middleware(['auth', 'verified']);

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::resource('users', UserManagementController::class);
// });


// Master 
Route::resource('master-armada', MasterArmadaController::class);
Route::resource('master-driver', MasterDriverController::class);
Route::resource('master-harga-armada', MasterHargaArmadaController::class);
Route::resource('master-drop-point', MasterDropPointController::class);
Route::resource('users', UserManagementController::class);

// Transaksi Sewa
Route::resource('transaksi-sewa', TransaksiSewaController::class);


Route::post('transaksi-sewa/{id}/start', [TransaksiSewaController::class, 'start'])
    ->name('transaksi-sewa.start');

Route::post('transaksi-sewa/{id}/finish', [TransaksiSewaController::class, 'finish'])
    ->name('transaksi-sewa.finish');

Route::post('transaksi-sewa/{id}/batal', [TransaksiSewaController::class, 'batal'])
    ->name('transaksi-sewa.batal');


require __DIR__.'/auth.php';
