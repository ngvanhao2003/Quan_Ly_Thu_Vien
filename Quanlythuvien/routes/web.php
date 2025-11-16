<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SachController;
use App\Http\Controllers\DocGiaController;
use App\Http\Controllers\MuonSachController;



Route::get('/', function () {
    return view('welcome');
});

Route::resource('muonsaches', MuonSachController::class);
Route::resource('saches', SachController::class);
Route::resource('docgias', DocGiaController::class);


