<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new jobseekers can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test Jobseeker',
        'email' => 'jobseeker@example.com',
        'phone' => '081234567890',
        'role' => User::ROLE_JOBSEEKER,
        'terms' => 'on',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    expect(auth()->user()->role)->toBe(User::ROLE_JOBSEEKER);
    $response->assertRedirect(route('mabu.profil', absolute: false));
});

test('new employers can register', function () {
    $response = $this->post('/register', [
        'name' => 'Kopi Kenangan UMKM',
        'email' => 'employer@example.com',
        'phone' => '081234567891',
        'role' => User::ROLE_EMPLOYER,
        'terms' => 'on',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    expect(auth()->user()->role)->toBe(User::ROLE_EMPLOYER);
    $response->assertRedirect(route('perusahaan.dashboard', absolute: false));
});

test('users cannot register as admin', function () {
    $response = $this->post('/register', [
        'name' => 'Fake Admin',
        'email' => 'fakeadmin@example.com',
        'phone' => '081234567899',
        'role' => User::ROLE_ADMIN,
        'terms' => 'on',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('role');
});
