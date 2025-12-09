<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\PhotoController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\Auth\OtpResetPasswordController;

/*
|--------------------------------------------------------------------------
| HOME REDIRECT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/photos');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);

Auth::routes();

/*
|--------------------------------------------------------------------------
| OTP RESET PASSWORD
|--------------------------------------------------------------------------
*/
Route::get('/forgot-password', [OtpResetPasswordController::class, 'showEmailForm'])
    ->name('password.otp.request');

Route::post('/forgot-password', [OtpResetPasswordController::class, 'sendOtp'])
    ->name('password.otp.send');

Route::get('/verify-otp', [OtpResetPasswordController::class, 'showOtpForm'])
    ->name('password.otp.verify');

Route::post('/verify-otp', [OtpResetPasswordController::class, 'verifyOtp'])
    ->name('password.otp.check');

Route::get('/reset-password', [OtpResetPasswordController::class, 'showResetForm'])
    ->name('password.reset.form');

Route::post('/reset-password', [OtpResetPasswordController::class, 'resetPassword'])
    ->name('password.reset.otp');

/*
|--------------------------------------------------------------------------
| LOGIN REQUIRED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PHOTO ROUTES
    |--------------------------------------------------------------------------
    */
    Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');
    Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
    Route::delete('/photos/{id}', [PhotoController::class, 'destroy'])->name('photos.destroy');
    Route::get('/photos/download/{id}', [PhotoController::class, 'download'])->name('photos.download');
    Route::get('/photos/category/{id}', [PhotoController::class, 'filter'])->name('photos.filter');

    /*
    |--------------------------------------------------------------------------
    | FAVORITES ROUTES
    |--------------------------------------------------------------------------
    */
    Route::post('/favorite/{photoId}', [FavoriteController::class, 'toggle'])
        ->name('favorite.toggle');

    Route::get('/favorites', [FavoriteController::class, 'index'])
        ->name('favorites.index');


    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES (ADMIN + SUPER ADMIN)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->group(function () {

        // CATEGORY MANAGEMENT
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN ONLY ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:super_admin'])->group(function () {

        // ROLE MANAGEMENT (khusus super_admin)
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles/update/{id}', [RoleController::class, 'update'])->name('roles.update');

        // UNLOCK AKUN USER
        Route::post('/roles/unlock/{id}', [RoleController::class, 'unlock'])
            ->name('roles.unlock');

        // Extra fitur Super Admin
        Route::get('/system/logs', function () {
            return "Fitur khusus SUPER ADMIN: System Logs";
        })->name('system.logs');

        Route::get('/system/settings', function () {
            return "Fitur khusus SUPER ADMIN: System Settings";
        })->name('system.settings');
    });

});
