<?php

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\User;

test('jobseeker dashboard renders without dummy data when database is empty', function () {
    $jobseeker = User::factory()->create(['name' => 'Budi Santoso']);

    $response = $this->actingAs($jobseeker)->get(route('mabu.dashboard'));

    $response->assertOk()
        ->assertSee('Halo, Budi!')
        ->assertSee('Belum ada lamaran yang diajukan')
        ->assertSee('Belum ada lowongan tersedia saat ini')
        ->assertDontSee('Halo, Andika!')
        ->assertDontSee('Kopi Kenangan')
        ->assertDontSee('Warkop Titik Kumpul')
        ->assertDontSee('Teh Solo Makmur')
        ->assertDontSee('Dapur Bunda');
});

test('jobseeker can apply to a published job and cancel a pending application', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kedai Nusantara']);
    $jobseeker = User::factory()->create(['name' => 'Siti Aminah']);

    $job = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Kasir Akhir Pekan',
        'company_name'  => 'Kedai Nusantara',
        'description'   => 'Melayani transaksi kasir.',
        'category'      => 'kasir-retail',
        'contract_type' => 'part-time',
        'time_slot'     => 'akhir-pekan',
        'wage'          => 110000,
        'wage_unit'     => '/ shift',
        'location'      => 'Bandung',
        'status'        => 'published',
        'published_at'  => now(),
    ]);

    $this->actingAs($jobseeker)
        ->from(route('mabu.lowongan'))
        ->post(route('mabu.lowongan.lamar', $job))
        ->assertRedirect(route('mabu.lowongan'));

    $application = JobApplication::where('user_id', $jobseeker->id)
        ->where('job_posting_id', $job->id)
        ->first();

    expect($application)->not->toBeNull()
        ->and($application->status)->toBe(JobApplication::STATUS_PENDING);

    // Lowongan page now marks the job as Sudah Dilamar
    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan'))
        ->assertOk()
        ->assertSee('Sudah Dilamar');

    // Employer can see the applicant on perusahaan dashboard & lowongan
    $this->actingAs($employer)
        ->get(route('perusahaan.dashboard'))
        ->assertOk()
        ->assertSee('Siti Aminah')
        ->assertSee('Kasir Akhir Pekan');

    // Dashboard now displays the real application from DB
    $this->actingAs($jobseeker)
        ->get(route('mabu.dashboard'))
        ->assertOk()
        ->assertSee('Kasir Akhir Pekan')
        ->assertSee('Kedai Nusantara')
        ->assertSee('Dikirim');

    // Duplicate application is prevented
    $this->actingAs($jobseeker)
        ->post(route('mabu.lowongan.lamar', $job))
        ->assertSessionHas('error');

    // Jobseeker can cancel pending application
    $this->actingAs($jobseeker)
        ->from(route('mabu.dashboard'))
        ->delete(route('mabu.lamaran.destroy', $application))
        ->assertRedirect(route('mabu.dashboard'));

    $this->assertDatabaseMissing('job_applications', ['id' => $application->id]);
});

test('employer can update applicant status and jobseeker sees it on dashboard', function () {
    $employer = User::factory()->employer()->create(['name' => 'Warung Maju']);
    $otherEmployer = User::factory()->employer()->create();
    $jobseeker = User::factory()->create(['name' => 'Rizky Pratama']);

    $job = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Crew Dapur Sore',
        'company_name'  => 'Warung Maju',
        'description'   => 'Membantu persiapan dapur.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'sore',
        'wage'          => 95000,
        'status'        => 'published',
        'published_at'  => now(),
    ]);

    $application = JobApplication::create([
        'job_posting_id' => $job->id,
        'user_id'        => $jobseeker->id,
        'status'         => JobApplication::STATUS_PENDING,
        'applied_at'     => now(),
    ]);

    // Other employer cannot update status
    $this->actingAs($otherEmployer)
        ->patch(route('perusahaan.pelamar.status', $application), [
            'status' => JobApplication::STATUS_ACCEPTED,
        ])
        ->assertForbidden();

    // Owning employer updates status to interview
    $this->actingAs($employer)
        ->patch(route('perusahaan.pelamar.status', $application), [
            'status'          => JobApplication::STATUS_INTERVIEW,
            'interview_notes' => 'Wawancara besok jam 10:00 WIB.',
        ])
        ->assertSessionHas('success');

    expect($application->fresh()->status)->toBe(JobApplication::STATUS_INTERVIEW);

    // Jobseeker sees updated status on dashboard
    $this->actingAs($jobseeker)
        ->get(route('mabu.dashboard'))
        ->assertOk()
        ->assertSee('Wawancara')
        ->assertSee('Cek Jadwal');
});

test('employer dashboard and lowongan pages render without dummy data when empty', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kedai Kopi Maju']);

    $this->actingAs($employer)
        ->get(route('perusahaan.dashboard'))
        ->assertOk()
        ->assertSee('Kedai Kopi Maju')
        ->assertSee('Belum ada pelamar yang masuk')
        ->assertSee('Belum ada lowongan dibuat')
        ->assertDontSee('Sego Njamoer')
        ->assertDontSee('Andika Candra')
        ->assertDontSee('Rian Pratama')
        ->assertDontSee("Nadia Imro'atun")
        ->assertDontSee('Royal Plaza');

    $this->actingAs($employer)
        ->get(route('perusahaan.lowongan.index'))
        ->assertOk()
        ->assertSee('Kedai Kopi Maju')
        ->assertSee('Belum ada lowongan dibuat')
        ->assertDontSee('Sego Njamoer')
        ->assertDontSee('Royal Plaza')
        ->assertDontSee('Tunjungan Plaza');
});

test('employer can update and toggle status of own job posting', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kedai Kopi Maju']);
    $otherEmployer = User::factory()->employer()->create();

    $job = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Barista Pagi',
        'company_name'  => 'Kedai Kopi Maju',
        'description'   => 'Membuat kopi pagi.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'pagi',
        'wage'          => 100000,
        'status'        => 'published',
        'published_at'  => now(),
    ]);

    $this->actingAs($otherEmployer)
        ->patch(route('perusahaan.lowongan.update', $job), ['status' => 'closed'])
        ->assertForbidden();

    $this->actingAs($employer)
        ->patch(route('perusahaan.lowongan.update', $job), [
            'title'  => 'Barista Pagi Updated',
            'status' => 'closed',
        ])
        ->assertSessionHas('success');

    expect($job->fresh())
        ->title->toBe('Barista Pagi Updated')
        ->status->toBe('closed');
});

test('accepting an applicant marks job posting as completed and hides it from jobseekers', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kopi Nusantara']);
    $jobseeker1 = User::factory()->create(['name' => 'Pelamar Satu']);
    $jobseeker2 = User::factory()->create(['name' => 'Pelamar Dua']);

    $job = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Barista Shift Malam',
        'company_name'  => 'Kopi Nusantara',
        'description'   => 'Meracik kopi malam.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'sore',
        'wage'          => 130000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    $app1 = JobApplication::create([
        'job_posting_id' => $job->id,
        'user_id'        => $jobseeker1->id,
        'status'         => JobApplication::STATUS_PENDING,
        'applied_at'     => now(),
    ]);

    $app2 = JobApplication::create([
        'job_posting_id' => $job->id,
        'user_id'        => $jobseeker2->id,
        'status'         => JobApplication::STATUS_PENDING,
        'applied_at'     => now(),
    ]);

    // Before acceptance, jobseeker2's dashboard or lowongan shows the published job
    $this->actingAs($jobseeker2)
        ->get(route('mabu.lowongan'))
        ->assertOk()
        ->assertSee('Barista Shift Malam');

    // Employer accepts app1 -> job becomes completed
    $this->actingAs($employer)
        ->patch(route('perusahaan.pelamar.status', $app1), [
            'status' => JobApplication::STATUS_ACCEPTED,
        ])
        ->assertSessionHas('success');

    expect($app1->fresh()->status)->toBe(JobApplication::STATUS_ACCEPTED)
        ->and($job->fresh()->status)->toBe(JobPosting::STATUS_COMPLETED);

    // Job is no longer visible on jobseeker portal
    $this->actingAs($jobseeker2)
        ->get(route('mabu.lowongan'))
        ->assertOk()
        ->assertDontSee('Barista Shift Malam');

    // Employer sees Selesai (Complete) status
    $this->actingAs($employer)
        ->get(route('perusahaan.lowongan.index'))
        ->assertOk()
        ->assertSee('Selesai (Complete)');

    // Another applicant cannot also be accepted for the already completed job
    $this->actingAs($employer)
        ->patch(route('perusahaan.pelamar.status', $app2), [
            'status' => JobApplication::STATUS_ACCEPTED,
        ])
        ->assertSessionHas('error');

    expect($app2->fresh()->status)->toBe(JobApplication::STATUS_PENDING);
});

test('jobseeker can click a job to view lowongan detail and apply from detail page', function () {
    $employer = User::factory()->employer()->create(['name' => 'Roastery Bandung']);
    $jobseeker = User::factory()->create(['name' => 'Dewi Lestari']);

    $job = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Asisten Roaster',
        'company_name'  => 'Roastery Bandung',
        'description'   => 'Membantu proses roasting biji kopi.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'pagi',
        'wage'          => 145000,
        'wage_unit'     => '/ shift',
        'location'      => 'Dago, Bandung',
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    $draftJob = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Draft Internal',
        'description'   => 'Belum tayang.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'pagi',
        'wage'          => 100000,
        'status'        => JobPosting::STATUS_DRAFT,
    ]);

    $detailUrl = route('mabu.lowongan.detail', $job);

    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan'))
        ->assertOk()
        ->assertSee($detailUrl);

    $this->actingAs($jobseeker)
        ->get($detailUrl)
        ->assertOk()
        ->assertSee('Asisten Roaster')
        ->assertSee('Roastery Bandung')
        ->assertSee('Dago, Bandung')
        ->assertSee('Rp 145.000')
        ->assertDontSee('Kopi Kenangan')
        ->assertDontSee('SIAKAD ITS');

    // Draft job detail is not accessible
    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.detail', $draftJob))
        ->assertNotFound();

    // Apply from detail page with cover_note
    $this->actingAs($jobseeker)
        ->from($detailUrl)
        ->post(route('mabu.lowongan.lamar', $job), [
            'cover_note' => 'Siap bekerja shift pagi.',
        ])
        ->assertRedirect($detailUrl);

    $this->assertDatabaseHas('job_applications', [
        'job_posting_id' => $job->id,
        'user_id'        => $jobseeker->id,
        'cover_note'     => 'Siap bekerja shift pagi.',
    ]);
});
