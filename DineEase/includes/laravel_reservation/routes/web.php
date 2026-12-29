<?php

use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| DineEase Reservation Management Routes (Laravel 13 MVC Module)
|--------------------------------------------------------------------------
| Root URL redirects to /reservations so http://localhost:8000 works directly.
*/
Route::get('/', fn () => redirect()->route('reservations.index'));

Route::resource('reservations', ReservationController::class)
    ->parameters(['reservations' => 'id'])
    ->except(['show']);
