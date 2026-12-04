<?php

use App\Http\Controllers\MountainController;
use App\Http\Controllers\TrailController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('mountains', MountainController::class);
Route::resource('trails', TrailController::class);
