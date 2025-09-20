<?php

use Illuminate\Support\Facades\Route;
use App\Models\Job; 

Route::get('/', function () {
    return view('home');
});

Route::get('/jobs', function () {
    return view('jobs', [
        'jobs' => Job::all() // Fetch all jobs from the model
    ]);
});

Route::get('/jobs/{id}', function ($id) {
    return view('job', [
        'job' => Job::find($id) // Fetch a single job by ID
    ]);
});
