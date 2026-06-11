<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VisitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('register', [AuthController::class, 'register'])->name('register');
Route::post('forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    // profile
    Route::resource('profile', ProfileController::class)->only(['index', 'update']);
    Route::post('profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');

    // place
    Route::resource('place', PlaceController::class);

    // visit
    Route::resource('place/{id}/visit', VisitController::class);

    // Menu
    Route::post('/upload-photo-menu', [MenuController::class, 'uploadPhotoMenu'])->name('upload-photo-menu');
});
