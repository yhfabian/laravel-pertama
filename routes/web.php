<?php

use App\Http\Controllers\BelajarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('belajar');
});

Route::view('/belajar1', 'belajar');
Route::view('/belajar2', 'belajar2');

Route::get('/belajar3', [BelajarController::class, 'index']);

