<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('jobseekers are redirected to mabu dashboard on login', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('mabu.dashboard', absolute: false));
});

test('employers are redirected to perusahaan dashboard on login', function () {
    $user = User::factory()->employer()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('perusahaan.dashboard', absolute: false));
});

test('admins are redirected to admin dashboard on login', function () {
    $user = User::factory()->admin()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('admin.main', absolute: false));
});

test('users can authenticate using phone number', function () {
    $user = User::factory()->create(['phone' => '081299998888']);

    $response = $this->post('/login', [
        'email' => '081299998888',
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('mabu.dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect(route('home', absolute: false));
});

test('authenticated employer can still open login and register and switch to jobseeker', function () {
    $employer = User::factory()->employer()->create();
    $jobseeker = User::factory()->create();

    $this->actingAs($employer)->get(route('login'))->assertOk();
    $this->actingAs($employer)->get(route('register'))->assertOk();

    $response = $this->actingAs($employer)->post('/login', [
        'email' => $jobseeker->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($jobseeker);
    $response->assertRedirect(route('mabu.dashboard', absolute: false));
});
