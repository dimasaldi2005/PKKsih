<?php

use Illuminate\Support\Facades\Route;



// ================= FRONTEND =================
use App\Http\Controllers\frontend\BeritaController;
use App\Http\Controllers\frontend\GaleriController;
use App\Http\Controllers\frontend\LambangController;
use App\Http\Controllers\frontend\MarsController;
use App\Http\Controllers\frontend\PengumumanController;
use App\Http\Controllers\frontend\PokjaduaController;
use App\Http\Controllers\frontend\PokjaempatController;
use App\Http\Controllers\frontend\PokjasatuController;
use App\Http\Controllers\frontend\PokjatigaController;
use App\Http\Controllers\frontend\SejarahController;
use App\Http\Controllers\frontend\VisiMisiController;

// ================= HOME =================
Route::get('/', function () {
    return view('home');
})->name('home');


// ================= DASHBOARD =================
Route::get('/dashboard', function () {
    return view('backend.utama');
})->middleware(['auth'])->name('admin.dashboard');


// ================= FRONTEND =================
Route::prefix('frontend')->name('frontend.')->group(function () {

    Route::resource('berita', BeritaController::class);
    Route::resource('pengumuman', PengumumanController::class);
    Route::resource('lambang', LambangController::class);
    Route::resource('mars', MarsController::class);
    Route::resource('galeri', GaleriController::class);
    Route::resource('pokja1', PokjasatuController::class);
    Route::resource('pokja2', PokjaduaController::class);
    Route::resource('pokja3', PokjatigaController::class);
    Route::resource('pokja4', PokjaempatController::class);

    Route::resource('visimisi', VisiMisiController::class);
    Route::resource('sejarah', SejarahController::class);
});