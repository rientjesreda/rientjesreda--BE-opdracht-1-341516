<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\LeveringController;


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/magazijn', [MagazijnController::class, 'index'])->name('magazijn.index');
Route::get('/magazijn/{id}', [MagazijnController::class, 'show'])->name('magazijn.show');
Route::get('/leveringen/{id}', [LeveringController::class, 'show'])->name('leveringen.show');