<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\staffController;

Route::resource('/staff',staffController::class);
Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/about', 'about')->name('about');
Route::view('/services', 'services')->name('services');
Route::view('/contact', 'contact')->name('contact');