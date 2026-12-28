<?php

use App\Models\User;
use App\Services\CampusOtpService;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200)
        ->assertSee('Verifikasi OTP Email Akun Kampus')
        ->assertSee('Kirim Kode OTP ke Email Kampus');
});

test('jobseekers cannot register without campus email otp verification', function () {
    $response = $this->post('/register', [
        'name' => 'Test Jobseeker',
        'email' => 'jobseeker@gmail.com',
        'phone' => '081234567890',
        'role' => User::ROLE_JOBSEEKER,
        'terms' => 'on',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('email');
});

test('jobseekers with valid campus domain still cannot register without otp verification', function () {
    $response = $this->post('/register', [
        'name' => 'Test Jobseeker',
        'email' => 'belumotp@student.telkomuniversity.ac.id',
        'phone' => '081234567890',
        'role' => User::ROLE_JOBSEEKER,
        'terms' => 'on',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('campus_email');
});

test('new jobseekers can register after campus email otp verification', function () {
    $response = $this->withSession([
        CampusOtpService::SESSION_VERIFIED_KEY => [
            'provider'    => 'campus_email_otp',
            'email'       => 'bagas@student.telkomuniversity.ac.id',
            'campus'      => 'Telkom University',
            'verified_at' => now()->toIso8601String(),
            'expires_at'  => now()->addMinutes(30)->toIso8601String(),
        ],
    ])->post('/register', [
        'name' => 'Bagas Pratama',
        'email' => 'bagas@student.telkomuniversity.ac.id',
        'phone' => '081234567890',
        'role' => User::ROLE_JOBSEEKER,
        'terms' => 'on',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $user = auth()->user();

    expect($user->role)->toBe(User::ROLE_JOBSEEKER)
        ->and($user->email)->toBe('bagas@student.telkomuniversity.ac.id')
        ->and($user->hasVerifiedCampusSso())->toBeTrue()
        ->and($user->campus_name)->toBe('Telkom University')
        ->and($user->dataDiri?->campus)->toBe('Telkom University');

    $response->assertRedirect(route('mabu.profil', absolute: false));
});

test('new employers can register without campus email otp', function () {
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
