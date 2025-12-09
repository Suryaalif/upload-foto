<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua route web aplikasi ada di sini.
|
*/

// Jika buka halaman utama → langsung ke /photos
Route::get('/', function () {
    return redirect('/photos');
});

// Route login, register, logout bawaan Laravel UI
Auth::routes();

// Group route yang hanya boleh diakses setelah login
Route::middleware(['auth'])->group(function () {

    // Halaman utama upload foto
    Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');

    // Proses upload foto
    Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');

});
