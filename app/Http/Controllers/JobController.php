<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class JobController extends Controller
{
    //The "Index" Route and View
    function index(){
            return view('jobs', [
        'jobs' => Job::with('employer')->latest()->simplePaginate(20) // This fetches every row from 'job_listings' and includes the employer relationship
    ]);
    }
    
    


    function create(Request $request){
    //The "Create" Route and View
    return view('jobs.create');
}

//The "Store" Route
function store(Request $request){
    request()->validate([
        'title' => ['required', 'min:3'],
        'salary' => ['required'],
    ]);
   Job::create([
        'title' => request('title'),
        'salary' => request('salary'),
        'employer_id' => 1 // Hardcode for now, we'll link users soon!
    ]);

    return redirect('/jobs');
}


//The "Delete" Route and View
function delete(Job $job){
    return view('jobs.delete', ['job' => $job]);
}

//The "Destroy" Route    
function destroy(Job $job){
    // 1. Delete the record
    $job->delete();

    // 2. Redirect to the job index page    
    return redirect('/jobs');
}

//The "Edit" Route and View
function edit(Job $job){
    return view('jobs.edit', ['job' => $job]);
}

//The "Update" Route    
function update(Job $job){
    // 1. Validate  
    request()->validate([
        'title' => ['required', 'min:3'],
        'salary' => ['required']
    ]);

    // 2. Update the record 
    $job->update([
        'title' => request('title'),
        'salary' => request('salary'),
    ]);

    // 3. Redirect to the job page
    return redirect('/jobs/' . $job->id);
}

//The "Show" Route and View
function show(Job $job){
    return view('job', ['job' => $job]);
}

}
