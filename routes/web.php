<?php

use App\Http\Controllers\FlightController;
use Illuminate\Support\Facades\Route;

Route::get('/',              [FlightController::class, 'index'])->name('flights.index');
Route::get('/book/{flight}', [FlightController::class, 'bookForm'])->name('flights.book');
Route::post('/book/{flight}',[FlightController::class, 'bookStore'])->name('flights.book.store');
Route::get('/confirm/{ref}', [FlightController::class, 'confirm'])->name('booking.confirm');
Route::get('/my-bookings',   [FlightController::class, 'myBookings'])->name('my.bookings');
