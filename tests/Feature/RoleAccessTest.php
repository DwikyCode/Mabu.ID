<?php

use App\Models\JobPosting;
use App\Models\User;

test('guests are redirected to login for protected role routes', function () {
    $this->get(route('mabu.dashboard'))->assertRedirect(route('login'));
    $this->get(route('perusahaan.dashboard'))->assertRedirect(route('login'));
    $this->get(route('admin.main'))->assertRedirect(route('login'));
});

test('jobseeker can access mabu routes but not employer or admin routes', function () {
    $jobseeker = User::factory()->create();

    $this->actingAs($jobseeker)->get(route('mabu.dashboard'))->assertOk();
    $this->actingAs($jobseeker)->get(route('mabu.profil'))->assertOk();
    $this->actingAs($jobseeker)->get(route('mabu.cv'))->assertOk()->assertSee('Generate CV');
    $this->actingAs($jobseeker)->get(route('mabu.generate-cv'))->assertOk()->assertSee('Generate CV');
    $this->actingAs($jobseeker)->get(route('perusahaan.dashboard'))->assertForbidden();
    $this->actingAs($jobseeker)->get(route('admin.main'))->assertForbidden();
});

test('employer can access perusahaan routes and manage own job postings', function () {
    $employer = User::factory()->employer()->create();
    $otherEmployer = User::factory()->employer()->create();

    $this->actingAs($employer)->get(route('perusahaan.dashboard'))->assertOk();
    $this->actingAs($employer)->get(route('perusahaan.lowongan.index'))->assertOk();
    $this->actingAs($employer)->get(route('perusahaan.lowongan.create'))->assertOk();
    $this->actingAs($employer)->get(route('mabu.dashboard'))->assertForbidden();
    $this->actingAs($employer)->get(route('admin.main'))->assertForbidden();

    $createResponse = $this->actingAs($employer)->post(route('perusahaan.lowongan.store'), [
        'title' => 'Barista Shift Sore',
        'description' => 'Menyiapkan kopi dan melayani pelanggan.',
        'category' => 'f-b',
        'contract_type' => 'part-time',
        'time_slot' => 'sore',
        'wage' => 100000,
        'wage_unit' => '/ shift',
        'location' => 'Bandung',
    ]);

    $createResponse->assertRedirect(route('perusahaan.lowongan.index'));
    $this->assertDatabaseHas('job_postings', [
        'user_id' => $employer->id,
        'title' => 'Barista Shift Sore',
        'status' => 'published',
    ]);

    $otherJob = JobPosting::create([
        'user_id' => $otherEmployer->id,
        'title' => 'Kasir Pagi',
        'description' => 'Melayani kasir.',
        'category' => 'kasir-retail',
        'contract_type' => 'part-time',
        'time_slot' => 'pagi',
        'wage' => 90000,
        'status' => 'published',
        'published_at' => now(),
    ]);

    $this->actingAs($employer)
        ->delete(route('perusahaan.lowongan.destroy', $otherJob))
        ->assertForbidden();
});

test('admin can access admin routes but not jobseeker or employer routes', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin.main'))->assertOk();
    $this->actingAs($admin)->get(route('admin.kelola-user'))->assertOk();
    $this->actingAs($admin)->get(route('admin.kelola-perusahaan'))->assertOk();
    $this->actingAs($admin)->get(route('admin.profil'))->assertOk();
    $this->actingAs($admin)->get(route('mabu.dashboard'))->assertForbidden();
    $this->actingAs($admin)->get(route('perusahaan.dashboard'))->assertForbidden();
});

test('dashboard route redirects according to user role', function () {
    $jobseeker = User::factory()->create();
    $employer = User::factory()->employer()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($jobseeker)->get(route('dashboard'))->assertRedirect(route('mabu.dashboard', absolute: false));
    $this->actingAs($employer)->get(route('dashboard'))->assertRedirect(route('perusahaan.dashboard', absolute: false));
    $this->actingAs($admin)->get(route('dashboard'))->assertRedirect(route('admin.main', absolute: false));
});
