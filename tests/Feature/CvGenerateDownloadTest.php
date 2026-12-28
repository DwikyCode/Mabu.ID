<?php

use App\Models\User;

test('guests cannot generate or download cv', function () {
    $this->post(route('mabu.cv.generate'))->assertRedirect(route('login'));
    $this->get(route('mabu.cv.download'))->assertRedirect(route('login'));
});

test('non-jobseeker cannot generate or download cv', function () {
    $employer = User::factory()->employer()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($employer)->post(route('mabu.cv.generate'))->assertForbidden();
    $this->actingAs($employer)->get(route('mabu.cv.download'))->assertForbidden();

    $this->actingAs($admin)->post(route('mabu.cv.generate'))->assertForbidden();
    $this->actingAs($admin)->get(route('mabu.cv.download'))->assertForbidden();
});

test('jobseeker can download cv directly without generating first', function () {
    $jobseeker = User::factory()->create(['name' => 'Siti Aminah']);

    $this->actingAs($jobseeker)
        ->get(route('mabu.cv'))
        ->assertOk()
        ->assertSee('data-tombol-download-besar', false)
        ->assertSee(route('mabu.cv.download'));

    $response = $this->actingAs($jobseeker)->get(route('mabu.cv.download'));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
    expect($response->headers->get('content-disposition'))->toContain('CV-siti-aminah.pdf');
    expect(substr($response->getContent(), 0, 4))->toBe('%PDF');
});

test('jobseeker can generate cv and download it as pdf', function () {
    $jobseeker = User::factory()->create([
        'name'  => 'Budi Santoso',
        'email' => 'budi@example.com',
        'phone' => '081234567890',
    ]);

    $jobseeker->dataDiri()->create([
        'address'         => 'Bandung',
        'education_level' => 'mahasiswa',
        'campus'          => 'Telkom University',
        'major'           => 'Informatika',
        'semester'        => 5,
        'bio'             => 'Mahasiswa aktif yang siap bekerja part-time.',
    ]);

    $jobseeker->profile()->update([
        'skills'       => ['Laravel', 'Komunikasi'],
        'interests'    => ['Teknologi'],
        'linkedin_url' => 'https://linkedin.com/in/budi-santoso',
    ]);

    $jobseeker->pengalaman()->create([
        'job_type'    => 'part_time',
        'position'    => 'Barista',
        'company'     => 'Kopi Kita',
        'start_date'  => '2025-01-01',
        'is_current'  => true,
        'description' => 'Melayani pelanggan dan meracik minuman.',
    ]);

    $generateResponse = $this->actingAs($jobseeker)->post(route('mabu.cv.generate'));
    $generateResponse->assertRedirect(route('mabu.cv'));
    $generateResponse->assertSessionHas('cv_hasil');

    $this->actingAs($jobseeker)
        ->get(route('mabu.cv'))
        ->assertOk()
        ->assertSee('BUDI SANTOSO')
        ->assertSee('Download CV')
        ->assertSee(route('mabu.cv.download'));

    $downloadResponse = $this->actingAs($jobseeker)->get(route('mabu.cv.download'));

    $downloadResponse->assertOk();
    $downloadResponse->assertHeader('content-type', 'application/pdf');
    expect($downloadResponse->headers->get('content-disposition'))->toContain('CV-budi-santoso.pdf');
    expect(substr($downloadResponse->getContent(), 0, 4))->toBe('%PDF');
});
