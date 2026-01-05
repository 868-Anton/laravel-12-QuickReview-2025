<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobPosted;

class JobController extends Controller
{
    // The "Index" Route and View
    public function index()
    {
        return view('jobs', [
            'jobs' => Job::with('employer')->latest()->simplePaginate(20), // This fetches every row from 'job_listings' and includes the employer relationship
        ]);
    }

    public function create(Request $request)
    {
        // The "Create" Route and View
        return view('jobs.create');
    }

    // The "Store" Route
    public function store(Request $request)
    {
        request()->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required'],
        ]);
        // If the user has an employer, use it, otherwise create one
        $employer = auth()->user()->employer ?? auth()->user()->employer()->create([
            'name' => auth()->user()->name.'\'s Company',
        ]);
        // Create a job for the employer
        $job = $employer->jobs()->create([
            'title' => request('title'),
            'salary' => request('salary'),
        ]);
        
        Mail::to($job->employer->user)->send(new JobPosted($job));

        return redirect('/jobs');
    }

    // The "Delete" Route and View
    public function delete(Job $job)
    {
        return view('jobs.delete', ['job' => $job]);
    }

    // The "Destroy" Route
    public function destroy(Job $job)
    {
        // 1. Delete the record
        $job->delete();

        // 2. Redirect to the job index page
        return redirect('/jobs');
    }

    // The "Edit" Route and View
    public function edit(Job $job)
    {
        // If the gate fails, Laravel throws a 403 Forbidden error automatically
        Gate::authorize('edit', $job);

        return view('jobs.edit', ['job' => $job]);
    }

    // The "Update" Route
    public function update(Job $job)
    {
        // 1. Validate
        request()->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required'],
        ]);

        // 2. Update the record
        $job->update([
            'title' => request('title'),
            'salary' => request('salary'),
        ]);

        // 3. Redirect to the job page
        return redirect('/jobs/'.$job->id);
    }

    // The "Show" Route and View
    public function show(Job $job)
    {
        return view('job', ['job' => $job]);
    }
}
