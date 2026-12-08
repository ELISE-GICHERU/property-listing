<?php

use App\Http\Controllers\WebPropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebPropertyController::class, 'index'])->name('home');
Route::get('/properties/{property}', [WebPropertyController::class, 'show'])->name('properties.show');

Route::get('/login', [WebPropertyController::class, 'showLogin'])->name('login');
Route::post('/login', [WebPropertyController::class, 'login']);
Route::get('/register', [WebPropertyController::class, 'showRegister'])->name('register');
Route::post('/register', [WebPropertyController::class, 'register']);
Route::post('/logout', [WebPropertyController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/my-properties', [WebPropertyController::class, 'myProperties'])->name('properties.mine');
    Route::get('/post-property', [WebPropertyController::class, 'create'])->name('properties.create');
    Route::post('/post-property', [WebPropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [WebPropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [WebPropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{property}', [WebPropertyController::class, 'destroy'])->name('properties.destroy');
    Route::delete('/property-images/{image}', [WebPropertyController::class, 'destroyImage'])->name('property-images.destroy');
});