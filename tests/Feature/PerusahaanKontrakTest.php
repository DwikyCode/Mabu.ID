<?php

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Schedule;
use App\Models\User;
use App\Models\WorkContract;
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

test('accepting an applicant waits until work contract is generated before sending contract notification to worker', function () {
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

    // 2. Perusahaan menerima lamaran -> belum mengirim notifikasi sebelum kontrak dibuat
    $this->actingAs($employer)
        ->patch(route('perusahaan.pelamar.status', $application), [
            'status'          => JobApplication::STATUS_ACCEPTED,
            'interview_notes' => 'Silakan mulai hari Senin pukul 16:45.',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($worker->notifications()->count())->toBe(0);

    // 3. Perusahaan membuat kontrak kerja -> baru mengirim notifikasi berisi kontrak kerja ke pelamar
    $this->actingAs($employer)
        ->post(route('perusahaan.kontrak.store'), [
            'job_application_id' => $application->id,
            'start_date'         => '2026-12-26',
            'end_date'           => '2027-03-26',
            'schedule_summary'   => 'Shift Sore (17:00 - 21:00)',
            'wage_amount'        => 135000,
            'wage_unit'          => '/ shift',
            'additional_terms'   => 'Hadir 15 menit sebelum shift dimulai.',
        ])
        ->assertRedirect();

    $contract = WorkContract::where('job_application_id', $application->id)->firstOrFail();

    $notification = $worker->notifications()->first();
    expect($notification)->not->toBeNull()
        ->and($worker->notifications()->count())->toBe(1)
        ->and($notification->type)->toBe(WorkContractIssuedNotification::class)
        ->and($notification->read_at)->toBeNull()
        ->and($notification->data['kategori'])->toBe('kontrak')
        ->and($notification->data['judul'])->toBe('Lamaran Diterima & Kontrak Kerja Diterbitkan')
        ->and($notification->data['contract_number'])->toBe($contract->contract_number)
        ->and($notification->data['wage_label'])->toBe('Rp 135.000 / shift')
        ->and($notification->data['pesan'])->toContain($contract->contract_number)
        ->and($notification->data['pesan'])->toContain('Barista Shift Sore')
        ->and($notification->data['pesan'])->toContain('Kopi Nusantara')
        ->and($notification->data['pesan'])->toContain('Shift Sore (17:00 - 21:00)')
        ->and($notification->data['pesan'])->toContain('Rp 135.000 / shift')
        ->and($notification->data['pesan'])->toContain('Hadir 15 menit sebelum shift dimulai.');

    // 4. Sebelum tab notifikasi dibuka: API menunjukkan 1 belum dibaca & ikon lonceng di dashboard pekerja menampilkan titik merah
    $this->actingAs($worker)
        ->getJson(route('mabu.api.notifikasi'))
        ->assertOk()
        ->assertJsonPath('unread_count', 1)
        ->assertJsonPath('data.0.judul', 'Lamaran Diterima & Kontrak Kerja Diterbitkan')
        ->assertJsonPath('data.0.kategori', 'kontrak')
        ->assertJsonPath('data.0.data.contract_number', $contract->contract_number);

    $this->actingAs($worker)
        ->get(route('mabu.dashboard'))
        ->assertOk()
        ->assertSee(route('mabu.notifikasi'), false)
        ->assertSee('bg-red-600', false);

    // 5. Pekerja lain tidak bisa menandai notifikasi milik pekerja ini
    $this->actingAs($otherWorker)
        ->patchJson(route('mabu.notifikasi.read', $notification->id))
        ->assertNotFound();

    // 6. Setelah tab notifikasi dibuka: notifikasi tampil & titik merah pemberitahuan langsung hilang
    $this->actingAs($worker)
        ->get(route('mabu.notifikasi'))
        ->assertOk()
        ->assertSee('Lamaran Diterima &amp; Kontrak Kerja Diterbitkan', false)
        ->assertSee($contract->contract_number)
        ->assertSee('Barista Shift Sore')
        ->assertSee('Kopi Nusantara')
        ->assertDontSee('bg-red-600', false);

    expect($worker->unreadNotifications()->count())->toBe(0);

    $this->actingAs($worker)
        ->get(route('mabu.dashboard'))
        ->assertOk()
        ->assertDontSee('bg-red-600', false);

    // 7. Saat kontrak diperbarui, titik merah muncul lagi lalu hilang saat tab notifikasi dibuka atau ditandai baca
    $this->actingAs($employer)
        ->post(route('perusahaan.kontrak.store'), [
            'job_application_id' => $application->id,
            'start_date'         => '2026-12-26',
            'schedule_summary'   => 'Shift Sore (17:00 - 22:00)',
            'wage_amount'        => 150000,
            'wage_unit'          => '/ shift',
        ])
        ->assertRedirect();

    expect($worker->unreadNotifications()->count())->toBe(1);
    expect($worker->unreadNotifications()->first()->data['judul'])->toBe('Kontrak Kerja Diperbarui');

    $this->actingAs($worker)
        ->patchJson(route('mabu.notifikasi.read-all'))
        ->assertOk();

    expect($worker->unreadNotifications()->count())->toBe(0);
});

test('employer notification badge disappears once employer opens notification tab', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kopi Nusantara']);
    $worker = User::factory()->create(['name' => 'Rafi Ahmad']);
    $job = createEmployerJob($employer);

    // Awalnya tidak ada notifikasi belum dibaca -> titik merah tidak tampil
    $this->actingAs($employer)
        ->get(route('perusahaan.dashboard'))
        ->assertOk()
        ->assertDontSee('bg-red-600', false);

    // Pekerja melamar -> perusahaan mendapat notifikasi & titik merah muncul
    $this->actingAs($worker)
        ->post(route('mabu.lowongan.lamar', $job))
        ->assertRedirect();

    expect($employer->unreadNotifications()->count())->toBe(1);

    $this->actingAs($employer)
        ->get(route('perusahaan.dashboard'))
        ->assertOk()
        ->assertSee('bg-red-600', false);

    // Perusahaan membuka tab notifikasi -> notifikasi tampil & titik merah hilang
    $this->actingAs($employer)
        ->get(route('perusahaan.notifikasi'))
        ->assertOk()
        ->assertSee('Pelamar Baru Masuk')
        ->assertSee('Rafi Ahmad')
        ->assertDontSee('bg-red-600', false);

    expect($employer->unreadNotifications()->count())->toBe(0);

    $this->actingAs($employer)
        ->get(route('perusahaan.dashboard'))
        ->assertOk()
        ->assertDontSee('bg-red-600', false);
});

test('accepted job and generated work contract automatically sync work schedule into worker jadwal without touching manual schedules', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kopi Nusantara']);
    $employer->usaha()->create([
        'nama_usaha'  => 'Kopi Nusantara',
        'jenis_usaha' => 'kuliner',
        'alamat'      => 'Jl. Braga No. 12, Bandung',
    ]);

    $worker = User::factory()->create(['name' => 'Nadia Putri']);

    // Jadwal kuliah manual pekerja tidak boleh terhapus saat sinkronisasi jadwal kerja
    $manualSchedule = $worker->schedules()->create([
        'category'   => 'kuliah',
        'title'      => 'Rekayasa Perangkat Lunak',
        'day'        => 'Senin',
        'location'   => 'Gedung TULT',
        'start_time' => '08:00:00',
        'end_time'   => '10:00:00',
        'sks'        => 3,
    ]);

    $job = createEmployerJob($employer, [
        'title'     => 'Barista Shift Sore',
        'time_slot' => 'sore',
        'location'  => 'Jl. Braga No. 12, Bandung',
    ]);

    $application = JobApplication::create([
        'job_posting_id' => $job->id,
        'user_id'        => $worker->id,
        'status'         => JobApplication::STATUS_PENDING,
        'applied_at'     => now(),
    ]);

    // 1. Perusahaan menerima lamaran -> jadwal kerja awal otomatis masuk ke Manajemen Jadwal
    $this->actingAs($employer)
        ->patch(route('perusahaan.pelamar.status', $application), [
            'status' => JobApplication::STATUS_ACCEPTED,
        ])
        ->assertRedirect();

    $initialWorkSchedules = $worker->schedules()->where('category', 'kerja')->orderBy('id')->get();
    expect($initialWorkSchedules)->toHaveCount(5)
        ->and($initialWorkSchedules->pluck('day')->all())->toBe(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'])
        ->and($initialWorkSchedules->first()->title)->toBe('Barista Shift Sore - Kopi Nusantara')
        ->and($initialWorkSchedules->first()->start_time)->toBe('17:00:00')
        ->and($initialWorkSchedules->first()->end_time)->toBe('21:00:00');

    // 2. Perusahaan membuat kontrak dengan jadwal spesifik -> Manajemen Jadwal diperbarui tanpa duplikat
    $this->actingAs($employer)
        ->post(route('perusahaan.kontrak.store'), [
            'job_application_id' => $application->id,
            'start_date'         => '2026-12-26',
            'schedule_summary'   => 'Shift Sore (18:00 - 21:30), Senin, Rabu, Jumat',
            'wage_amount'        => 135000,
            'wage_unit'          => '/ shift',
        ])
        ->assertRedirect();

    $contract = WorkContract::where('job_application_id', $application->id)->firstOrFail();

    $contractSchedules = $worker->schedules()->where('category', 'kerja')->orderBy('id')->get();
    expect($contractSchedules)->toHaveCount(3)
        ->and($contractSchedules->pluck('day')->all())->toBe(['Senin', 'Rabu', 'Jumat'])
        ->and($contractSchedules->every(fn (Schedule $s) => $s->work_contract_id === $contract->id))->toBeTrue()
        ->and($contractSchedules->first()->start_time)->toBe('18:00:00')
        ->and($contractSchedules->first()->end_time)->toBe('21:30:00');

    // Jadwal kuliah manual tetap ada
    expect(Schedule::find($manualSchedule->id))->not->toBeNull();

    // Tampil di halaman Manajemen Jadwal pekerja
    $this->actingAs($worker)
        ->get(route('mabu.jadwal'))
        ->assertOk()
        ->assertSee('Barista Shift Sore - Kopi Nusantara')
        ->assertSee('18:00 - 21:30')
        ->assertSee('Rekayasa Perangkat Lunak');

    // 3. Perusahaan memperbarui jadwal di kontrak -> Manajemen Jadwal ikut terupdate
    $this->actingAs($employer)
        ->post(route('perusahaan.kontrak.store'), [
            'job_application_id' => $application->id,
            'start_date'         => '2026-12-26',
            'schedule_summary'   => 'Sabtu - Minggu (09:00 - 15:00)',
            'wage_amount'        => 150000,
            'wage_unit'          => '/ shift',
        ])
        ->assertRedirect();

    $updatedSchedules = $worker->schedules()->where('category', 'kerja')->orderBy('id')->get();
    expect($updatedSchedules)->toHaveCount(2)
        ->and($updatedSchedules->pluck('day')->all())->toBe(['Sabtu', 'Minggu'])
        ->and($updatedSchedules->first()->start_time)->toBe('09:00:00')
        ->and($updatedSchedules->first()->end_time)->toBe('15:00:00');
});

test('opening worker jadwal automatically backfills work schedules for existing accepted applications and contracts', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kedai Kopi']);
    $worker = User::factory()->create(['name' => 'Fajar Nugroho']);
    $job = createEmployerJob($employer, [
        'title'     => 'Barista',
        'time_slot' => 'akhir-pekan',
    ]);

    // Simulasikan lamaran & kontrak yang sudah ada di DB sebelum sinkronisasi berjalan
    $application = JobApplication::create([
        'job_posting_id' => $job->id,
        'user_id'        => $worker->id,
        'status'         => JobApplication::STATUS_ACCEPTED,
        'applied_at'     => now(),
    ]);

    WorkContract::create([
        'job_application_id' => $application->id,
        'job_posting_id'     => $job->id,
        'employer_id'        => $employer->id,
        'worker_id'          => $worker->id,
        'contract_number'    => 'KTR-20261226-0099',
        'company_name'       => 'Kedai Kopi',
        'worker_name'        => 'Fajar Nugroho',
        'position_title'     => 'Barista',
        'contract_type'      => 'part-time',
        'schedule_summary'   => 'Akhir Pekan (Sabtu - Minggu)',
        'start_date'         => '2026-12-26',
        'wage_amount'        => 120000,
        'status'             => WorkContract::STATUS_ISSUED,
        'issued_at'          => now(),
    ]);

    expect($worker->schedules()->where('category', 'kerja')->count())->toBe(0);

    $this->actingAs($worker)
        ->get(route('mabu.jadwal'))
        ->assertOk()
        ->assertSee('Barista - Kedai Kopi')
        ->assertSee('09:00 - 15:00');

    $synced = $worker->schedules()->where('category', 'kerja')->orderBy('id')->get();
    expect($synced)->toHaveCount(2)
        ->and($synced->pluck('day')->all())->toBe(['Sabtu', 'Minggu']);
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
