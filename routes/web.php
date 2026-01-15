<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkirController;
use App\Http\Controllers\AuthController;



Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect('/login');
});



Route::middleware('auth')->group(function () {

    // PARKIR
    Route::get('/parkir', [ParkirController::class, 'index'])->name('parkir.index');
    Route::get('/parkir/create', [ParkirController::class, 'create'])->name('parkir.create');
    Route::post('/parkir', [ParkirController::class, 'store'])->name('parkir.store');

   
    Route::get('/parkir/{id}/edit', [ParkirController::class, 'edit'])->name('parkir.edit');
    Route::put('/parkir/{id}', [ParkirController::class, 'update'])->name('parkir.update');

    
    Route::delete('/parkir/{id}', [ParkirController::class, 'destroy'])->name('parkir.destroy');

    // LAPORAN
    Route::get('/parkir/laporan', [ParkirController::class, 'laporan'])->name('parkir.laporan');
   
    Route::get('/parkir/laporan/pdf', [ParkirController::class, 'laporanPDF'])
    ->name('parkir.laporan.pdf');


    // AUTOCOMPLETE
    Route::get('/pemilik-suggest', [ParkirController::class, 'suggestPemilik']);
    Route::get('/kendaraan-suggest', [ParkirController::class, 'suggestKendaraan']);
});
