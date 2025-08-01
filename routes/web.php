<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookingTypeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TimeSlotController;
use Illuminate\Support\Facades\Route;
// use App\Http\Middleware\isAuth;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/users', [ProfileController::class, 'index2']);

// CategoryController
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/create', [CategoryController::class, 'create']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
Route::get('/categories/{category}/edit', [CategoryController::class, 'edit']);
Route::put('/categories/{category}', [CategoryController::class, 'update']);

// BookingTypeController
Route::get('/bookingtypes', [BookingTypeController::class, 'index']);
Route::get('/bookingtypes/create', [BookingTypeController::class, 'create']);
Route::post('/bookingtypes', [BookingTypeController::class, 'store']);
Route::delete('/bookingtypes/{booking_type}', [BookingTypeController::class, 'destroy']);
// Route::get('/bookingtypes/{booking_type}/edit', [BookingTypeController::class, 'edit']);
Route::put('/bookingtypes/{booking_type}', [BookingTypeController::class, 'update']);

// BookingController
Route::get('/bookings_day_pass', [BookingController::class, 'index'])->middleware('isAuth');
Route::get('/bookings_meeting_rooms', [BookingController::class, 'index2'])->middleware('isAuth');
Route::get('/bookings_day_pass/create', [BookingController::class, 'create']);
Route::get('/bookings_meeting_rooms/create/{booking_type}', [BookingController::class, 'create2']);
Route::post('/bookings_day_pass', [BookingController::class, 'store']);
Route::post('/bookings_meeting_rooms', [BookingController::class, 'store2']);

Route::delete('/bookings/{booking}', [BookingController::class, 'delete']);
Route::get('/dashboard', [BookingController::class, 'show'])->middleware(['auth', 'verified'])->name('dashboard');

//Route::put('/bookings/{booking}', [BookingController::class, 'update']);

// TimeSlotController
Route::get('/bookings/{booking_type}/time_slots', [TimeSlotController::class, 'index']);

// ProfileController
Route::get('/mybookings', [ProfileController::class, 'index'])->middleware('isAuth');
Route::delete('/users/{user}', [ProfileController::class, 'destroy2']);

require __DIR__.'/auth.php';
