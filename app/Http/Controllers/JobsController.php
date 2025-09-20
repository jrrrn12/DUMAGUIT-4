<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JobsController extends Controller
{
    private $jobs = [
        ['id' => 1, 'title' => 'Web Developer', 'description' => 'Build websites using Laravel'],
        ['id' => 2, 'title' => 'Mobile App Developer', 'description' => 'Develop Android & iOS apps'],
        ['id' => 3, 'title' => 'UI/UX Designer', 'description' => 'Design user interfaces and experiences'],
    ];

    public function index()
    {
        $jobs = $this->jobs;
        return view('jobs', compact('jobs'));
    }

    public function show($id)
    {
        $job = collect($this->jobs)->firstWhere('id', $id);
        if (!$job) abort(404, 'Job not found');
        return view('job', compact('job'));
    }
}
