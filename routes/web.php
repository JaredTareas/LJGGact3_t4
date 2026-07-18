<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MotoController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('motos', MotoController::class);