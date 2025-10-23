<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');


Route::view('register', 'register')->name('register');

Route::resource('login', LoginController::class)->only('index', 'store');
Route::get('logout', [LoginController::class, 'logout'])->name('logout');
