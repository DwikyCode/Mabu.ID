<?php

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\User;
use App\Models\WorkContract;
use App\Notifications\ApplicationAcceptedNotification;
use App\Notifications\WorkContractIssuedNotification;

function createEmployerJob(User $employer, array $overrides = []): JobPosting
{
    return JobPosting::create(array_merge([
        'user_id'       => $employer->id,
        'title'         => 'Barista Shift Sore',
        'company_name'  => 'Kopi Nusantara',
        'description'   => 'Meracik kopi dan melayani pelanggan.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'sore',
        'wage'          => 120000,
        'wage_unit'     => '/ shift',
        'location'      => 'Bandung',
        'is_remote'     => false,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ], $overrides));
}

test('incoming jobseeker application appears immediately on perusahaan kontrak page with manage and CV download actions', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kopi Nusantara']);
    $employer->usaha()->create([
        'nama_usaha'  => 'Kopi Nusantara',
        'jenis_usaha' => 'kuliner',
        'alamat'      => 'Jl. Braga No. 12, Bandung',
    ]);

    $worker = User::factory()->create(['name' => 'Budi Santoso']);
    $worker->dataDiri()->create([
        'campus'  => 'Telkom University',
        'major'   => 'Sistem Informasi',
        'address' => 'Bojongsoang, Bandung',
    ]);

    $job = createEmployerJob($employer);

    $application = JobApplication::create([
        'job_posting_id' => $job->id,
        'user_id'        => $worker->id,
        'status'         => JobApplication::STATUS_PENDING,
        'applied_at'     => now(),
    ]);

    $this->actingAs($employer)
        ->get(route('perusahaan.kontrak.index'))
        ->assertOk()
        ->assertSee('Daftar Pelamar Masuk')
        ->assertSee('Budi Santoso')
        ->assertSee('Barista Shift Sore')
        ->assertSee(route('perusahaan.pelamar.cv', $application), false)
        ->assertSee(route('perusahaan.pelamar.status', $application), false)
        ->assertSee('Terima')
        ->assertSee('Tolak');
});

test('employer can accept applicant, generate work contract in database, and worker sees it in dokumen', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kopi Nusantara']);
    $employer->usaha()->create([
        'nama_usaha'  => 'Kopi Nusantara',
        'jenis_usaha' => 'kuliner',
        'alamat'      => 'Jl. Braga No. 12, Bandung',
    ]);

    $worker = User::factory()->create(['name' => 'Siti Rahma']);
    $worker->dataDiri()->create([
        'campus'  => 'ITS Surabaya',
        'address' => 'Keputih, Surabaya',
    ]);

    $job = createEmployerJob($employer);

    $application = JobApplication::create([
        'job_posting_id' => $job->id,
        'user_id'        => $worker->id,
        'status'         => JobApplication::STATUS_PENDING,
        'applied_at'     => now(),
    ]);

    // 1. Perusahaan menerima pelamar
    $this->actingAs($employer)
        ->patch(route('perusahaan.pelamar.status', $application), [
            'status' => JobApplication::STATUS_ACCEPTED,
        ])
        ->assertRedirect();

    expect($application->fresh()->status)->toBe(JobApplication::STATUS_ACCEPTED);

    // 2. Perusahaan menerbitkan kontrak kerja
    $this->actingAs($employer)
        ->post(route('perusahaan.kontrak.store'), [
            'job_application_id' => $application->id,
            'start_date'         => '2026-12-26',
            'end_date'           => '2027-03-26',
            'schedule_summary'   => 'Shift Sore (17:00 - 21:00), Senin - Jumat',
            'wage_amount'        => 135000,
            'wage_unit'          => '/ shift',
            'additional_terms'   => 'Hadir 15 menit sebelum shift dimulai.',
        ])
        ->assertRedirect(route('perusahaan.kontrak.index', ['application' => $application->id]));

    $contract = WorkContract::where('job_application_id', $application->id)->first();
    expect($contract)->not->toBeNull()
        ->and($contract->employer_id)->toBe($employer->id)
        ->and($contract->worker_id)->toBe($worker->id)
        ->and($contract->company_name)->toBe('Kopi Nusantara')
        ->and($contract->worker_name)->toBe('Siti Rahma')
        ->and($contract->wage_amount)->toBe(135000)
        ->and($contract->wageLabel())->toBe('Rp 135.000 / shift');

    // 3. Kontrak muncul di halaman Riwayat Kontrak Kerja perusahaan
    $this->actingAs($employer)
        ->get(route('perusahaan.kontrak.index', ['application' => $application->id]))
        ->assertOk()
        ->assertSee($contract->contract_number)
        ->assertSee('Perbarui Kontrak Kerja')
        ->assertSee('Rp 135.000 / shift');

    // 4. Kontrak otomatis muncul di halaman Dokumen pekerja
    $this->actingAs($worker)
        ->get(route('mabu.dokumen'))
        ->assertOk()
        ->assertSee($contract->contract_number)
        ->assertSee('Kopi Nusantara')
        ->assertSee('Barista Shift Sore');
});

test('employer can reject applicant and cannot generate contract for unaccepted application', function () {
    $employer = User::factory()->employer()->create();
    $worker = User::factory()->create(['name' => 'Andi Wijaya']);
    $job = createEmployerJob($employer);

    $application = JobApplication::create([
        'job_posting_id' => $job->id,
        'user_id'        => $worker->id,
        'status'         => JobApplication::STATUS_PENDING,
        'applied_at'     => now(),
    ]);

    $this->actingAs($employer)
        ->patch(route('perusahaan.pelamar.status', $application), [
            'status' => JobApplication::STATUS_REJECTED,
        ])
        ->assertRedirect();

    expect($application->fresh()->status)->toBe(JobApplication::STATUS_REJECTED);

    $this->actingAs($employer)
        ->post(route('perusahaan.kontrak.store'), [
            'job_application_id' => $application->id,
            'start_date'         => '2026-12-26',
            'schedule_summary'   => 'Shift Sore',
            'wage_amount'        => 120000,
        ])
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(WorkContract::count())->toBe(0);
});

test('employer can download applicant generated CV as PDF and other employers are forbidden', function () {
    $employer = User::factory()->employer()->create();
    $otherEmployer = User::factory()->employer()->create();
    $worker = User::factory()->create(['name' => 'Rina Kartika']);
    $worker->profile()->update(['skills' => ['Public Speaking', 'Barista']]);
    $worker->dataDiri()->create([
        'education_level' => 'mahasiswa',
        'campus'          => 'Telkom University',
        'major'           => 'Informatika',
    ]);
    $worker->pengalaman()->create([
        'job_type'   => 'part_time',
        'position'   => 'Barista',
        'company'    => 'Kedai Kampus',
        'start_date' => '2025-01-01',
        'is_current' => true,
    ]);

    $job = createEmployerJob($employer);
    $application = JobApplication::create([
        'job_posting_id' => $job->id,
        'user_id'        => $worker->id,
        'status'         => JobApplication::STATUS_PENDING,
        'applied_at'     => now(),
    ]);

    $response = $this->actingAs($employer)
        ->get(route('perusahaan.pelamar.cv', $application))
        ->assertOk();

    expect($response->headers->get('content-type'))->toContain('application/pdf');
    expect($response->headers->get('content-disposition'))->toContain('CV-rina-kartika.pdf');
    expect(substr($response->getContent(), 0, 4))->toBe('%PDF');

    $this->actingAs($otherEmployer)
        ->get(route('perusahaan.pelamar.cv', $application))
        ->assertForbidden();
});

test('accepting an applicant sends accepted notification to worker and shows on worker notification page and api', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kopi Nusantara']);
    $employer->usaha()->create([
        'nama_usaha'  => 'Kopi Nusantara',
        'jenis_usaha' => 'kuliner',
        'alamat'      => 'Jl. Braga No. 12, Bandung',
    ]);

    $worker = User::factory()->create(['name' => 'Siti Rahma']);
    $otherWorker = User::factory()->create(['name' => 'Doni Saputra']);
    $job = createEmployerJob($employer);

    // 1. Pekerja melamar lowongan
    $this->actingAs($worker)
        ->post(route('mabu.lowongan.lamar', $job))
        ->assertRedirect();

    $application = JobApplication::where('job_posting_id', $job->id)
        ->where('user_id', $worker->id)
        ->firstOrFail();

    expect($worker->notifications()->count())->toBe(0);

    // 2. Perusahaan menerima lamaran
    $this->actingAs($employer)
        ->patch(route('perusahaan.pelamar.status', $application), [
            'status'          => JobApplication::STATUS_ACCEPTED,
            'interview_notes' => 'Silakan mulai hari Senin pukul 16:45.',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    // 3. Notifikasi lamaran diterima tersimpan untuk pekerja
    $notification = $worker->notifications()->first();
    expect($notification)->not->toBeNull()
        ->and($notification->type)->toBe(ApplicationAcceptedNotification::class)
        ->and($notification->read_at)->toBeNull()
        ->and($notification->data['kategori'])->toBe('lowongan')
        ->and($notification->data['judul'])->toBe('Lamaran Diterima!')
        ->and($notification->data['pesan'])->toContain('Barista Shift Sore')
        ->and($notification->data['pesan'])->toContain('Kopi Nusantara')
        ->and($notification->data['pesan'])->toContain('Silakan mulai hari Senin pukul 16:45.');

    // 4. Ikon notifikasi di layout pekerja mengarah ke route notifikasi & notifikasi muncul di halaman Notifikasi POV Pekerja
    $this->actingAs($worker)
        ->get(route('mabu.dashboard'))
        ->assertOk()
        ->assertSee(route('mabu.notifikasi'), false);

    $this->actingAs($worker)
        ->get(route('mabu.notifikasi'))
        ->assertOk()
        ->assertSee('Lamaran Diterima!')
        ->assertSee('Barista Shift Sore')
        ->assertSee('Kopi Nusantara')
        ->assertSee('Belum Dibaca (1)');

    // 5. Notifikasi muncul di API JSON POV Pekerja
    $this->actingAs($worker)
        ->getJson(route('mabu.api.notifikasi'))
        ->assertOk()
        ->assertJsonPath('unread_count', 1)
        ->assertJsonPath('data.0.judul', 'Lamaran Diterima!')
        ->assertJsonPath('data.0.kategori', 'lowongan');

    // 6. Pekerja lain tidak bisa menandai notifikasi milik pekerja ini
    $this->actingAs($otherWorker)
        ->patchJson(route('mabu.notifikasi.read', $notification->id))
        ->assertNotFound();

    // 7. Pekerja menandai notifikasi sebagai sudah dibaca
    $this->actingAs($worker)
        ->patchJson(route('mabu.notifikasi.read', $notification->id))
        ->assertOk();

    expect($worker->unreadNotifications()->count())->toBe(0);

    // 8. Saat kontrak diterbitkan, pekerja juga mendapat notifikasi kategori kontrak
    $this->actingAs($employer)
        ->post(route('perusahaan.kontrak.store'), [
            'job_application_id' => $application->id,
            'start_date'         => '2026-12-26',
            'schedule_summary'   => 'Shift Sore (17:00 - 21:00)',
            'wage_amount'        => 135000,
            'wage_unit'          => '/ shift',
        ])
        ->assertRedirect();

    $contractNotif = $worker->notifications()
        ->where('type', WorkContractIssuedNotification::class)
        ->first();

    expect($contractNotif)->not->toBeNull()
        ->and($contractNotif->data['kategori'])->toBe('kontrak')
        ->and($contractNotif->data['judul'])->toBe('Kontrak Kerja Diterbitkan');

    $this->actingAs($worker)
        ->patchJson(route('mabu.notifikasi.read-all'))
        ->assertOk();

    expect($worker->unreadNotifications()->count())->toBe(0);
});

test('rejecting an applicant does not send accepted notification to worker', function () {
    $employer = User::factory()->employer()->create();
    $worker = User::factory()->create();
    $job = createEmployerJob($employer);

    $application = JobApplication::create([
        'job_posting_id' => $job->id,
        'user_id'        => $worker->id,
        'status'         => JobApplication::STATUS_PENDING,
        'applied_at'     => now(),
    ]);

    $this->actingAs($employer)
        ->patch(route('perusahaan.pelamar.status', $application), [
            'status' => JobApplication::STATUS_REJECTED,
        ])
        ->assertRedirect();

    expect($worker->notifications()->count())->toBe(0);
});
