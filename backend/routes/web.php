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
    Route::get('/post-property', [WebPropertyController::class, 'create'])->name('properties.create');
    Route::post('/post-property', [WebPropertyController::class, 'store'])->name('properties.store');
});