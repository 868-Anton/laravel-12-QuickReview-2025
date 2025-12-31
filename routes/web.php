<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


// Public Job Board Routes

Route::resource('jobs', JobController::class);
Route::get('jobs/{job}/delete', [JobController::class, 'delete']);

// Static Pages
Route::view('/about', 'about');
Route::view('/contact', 'contact');