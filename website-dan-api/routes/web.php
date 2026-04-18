<?php

use App\Enums\StatusBooking;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
