<?php

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobPosted;


//create a test to see if jobs are reachable 
test('jobs are reachable', function () {
    $response = $this->get('/jobs');
    $response->assertStatus(200);
});

//create a test guest cannot see the create job page
test('guest cannot see the create job page', function () {
    $response = $this->get('/jobs/create');
    $response->assertRedirect('/login');
});

//create a test an authenticated user can see the create job page
test('authenticated user can see the create job page', function () {
    $user = User::factory()->create();
    $response = $this->actingAs($user)->get('/jobs/create');
    $response->assertStatus(200);
});


test('it queues an email when a job is created', function () {
    Mail::fake(); // Tell Laravel not to send real mail

    $user = User::factory()->create();

    // Simulate a form post
    $this->actingAs($user)->post('/jobs', [
        'title' => 'Software Engineer',
        'salary' => '$100,000'
    ]);

    // Assert: Was the email sent (pushed to the queue)?
    Mail::assertQueued(JobPosted::class);
});



