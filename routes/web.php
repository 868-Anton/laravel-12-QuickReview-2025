<?php

use Illuminate\Support\Facades\Route;
use App\Models\Job;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contact', fn () => view('contact'));
Route::get('/about', fn () => view('about'));


Route::get('/jobs', function () {
    return view('jobs', [
        'jobs' => Job::all() // This fetches every row from 'job_listings'
    ]);
});    

Route::get('/jobs/{id}', function ($id) {
    // find() is an Eloquent method that looks for the Primary Key (ID)
    $job = Job::findOrFail($id);

    return view('job', ['job' => $job]);
});