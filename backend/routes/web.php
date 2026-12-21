<?php

use App\Http\Controllers\WebPropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebPropertyController::class, 'index'])->name('home');
Route::get('/properties/{property}', [WebPropertyController::class, 'show'])->name('properties.show');
Route::view('/faqs', 'faqs')->name('faqs');
Route::post('/properties/{property}/book', [WebPropertyController::class, 'book'])->name('properties.book');

Route::get('/login', [WebPropertyController::class, 'showLogin'])->name('login');
Route::post('/login', [WebPropertyController::class, 'login']);
Route::get('/register', [WebPropertyController::class, 'showRegister'])->name('register');
Route::post('/register', [WebPropertyController::class, 'register']);
Route::post('/logout', [WebPropertyController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/my-properties', [WebPropertyController::class, 'myProperties'])->name('properties.mine');
    Route::get('/my-bookings', [WebPropertyController::class, 'myBookings'])->name('bookings.mine');
    Route::patch('/bookings/{booking}/status', [WebPropertyController::class, 'updateBookingStatus'])->name('bookings.status');
    Route::get('/post-property', [WebPropertyController::class, 'create'])->name('properties.create');
    Route::post('/post-property', [WebPropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [WebPropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [WebPropertyController::class, 'update'])->name('properties.update');
    Route::patch('/properties/{property}/toggle-status', [WebPropertyController::class, 'toggleStatus'])->name('properties.toggleStatus');
    Route::delete('/properties/{property}', [WebPropertyController::class, 'destroy'])->name('properties.destroy');
    Route::get('/profile/contact', [WebPropertyController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/contact', [WebPropertyController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/property-images/{image}', [WebPropertyController::class, 'destroyImage'])->name('property-images.destroy');
    Route::get('/inquiries', [WebPropertyController::class, 'inquiries'])->name('inquiries.index');
    Route::patch('/inquiries/{inquiry}/status', [WebPropertyController::class, 'updateInquiryStatus'])->name('inquiries.status');
    Route::get('/saved-properties', [WebPropertyController::class, 'SavedProperties'])->name('properties.saved');
    Route::post('/properties/{property}/toggle-save', [WebPropertyController::class, 'toggleSave'])->name('properties.toggleSave');
});

    Route::post('/properties/{property}/inquiries', [WebPropertyController::class, 'storeInquiry'])->name('inquiries.store');