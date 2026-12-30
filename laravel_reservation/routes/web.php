<?php

use App\Http\Controllers\ReservationController;
use App\Support\PhpSessionReader;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| DineEase Reservation Management Routes (Laravel 13 MVC Module)
|--------------------------------------------------------------------------
| Root URL redirects to /reservations so http://localhost:8000 works directly.
*/
Route::get('/', function () {
    return PhpSessionReader::read(request())['is_admin']
        ? redirect()->route('reservations.index')
        : redirect()->route('reservations.create');
});

Route::resource('reservations', ReservationController::class)
    ->parameters(['reservations' => 'id'])
    ->except(['show']);
