<?php

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Schedule;
use App\Models\User;

test('rekomendasi shows empty state when jobseeker has no KRS schedule', function () {
    $jobseeker = User::factory()->create();

    $this->actingAs($jobseeker)
        ->get(route('mabu.rekomendasi'))
        ->assertOk()
        ->assertSee('Belum ada rekomendasi lowongan')
        ->assertSee('Belum ada waktu luang');
});

test('rekomendasi matches evening (17:00+) and weekend jobs when classes are 08:00-16:00 on weekdays', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kedai Sore']);
    $jobseeker = User::factory()->create();

    foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $day) {
        $jobseeker->schedules()->create([
            'category'   => 'kuliah',
            'title'      => 'Kuliah ' . $day,
            'day'        => $day,
            'start_time' => '08:00',
            'end_time'   => '16:00',
            'sks'        => 3,
        ]);
    }

    $morningJob = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Kasir Pagi',
        'description'   => 'Shift pagi.',
        'category'      => 'kasir-retail',
        'contract_type' => 'part-time',
        'time_slot'     => 'pagi',
        'wage'          => 90000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    $eveningJob = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Barista Shift 17:00',
        'description'   => 'Shift sore mulai jam 17:00.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'sore',
        'wage'          => 120000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    $weekendJob = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Crew Akhir Pekan',
        'description'   => 'Kerja Sabtu & Minggu.',
        'category'      => 'f-b',
        'contract_type' => 'harian',
        'time_slot'     => 'akhir-pekan',
        'wage'          => 150000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    $this->actingAs($jobseeker)
        ->get(route('mabu.rekomendasi'))
        ->assertOk()
        ->assertSee('Barista Shift 17:00')
        ->assertSee('Crew Akhir Pekan')
        ->assertDontSee('Kasir Pagi');

    // Once applied, eveningJob is excluded from recommendations
    JobApplication::create([
        'job_posting_id' => $eveningJob->id,
        'user_id'        => $jobseeker->id,
        'status'         => JobApplication::STATUS_PENDING,
        'applied_at'     => now(),
    ]);

    $this->actingAs($jobseeker)
        ->get(route('mabu.rekomendasi'))
        ->assertOk()
        ->assertDontSee('Barista Shift 17:00')
        ->assertSee('Crew Akhir Pekan');
});

test('rekomendasi only shows weekend jobs when weekdays are busy until 21:00', function () {
    $employer = User::factory()->employer()->create(['name' => 'Event Organizer']);
    $jobseeker = User::factory()->create();

    foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $day) {
        $jobseeker->schedules()->create([
            'category'   => 'kuliah',
            'title'      => 'Kuliah Penuh ' . $day,
            'day'        => $day,
            'start_time' => '08:00',
            'end_time'   => '21:00',
            'sks'        => 4,
        ]);
    }

    JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Barista Sore Weekday',
        'description'   => 'Shift sore.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'sore',
        'wage'          => 120000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Crew Sabtu Minggu',
        'description'   => 'Khusus akhir pekan.',
        'category'      => 'f-b',
        'contract_type' => 'harian',
        'time_slot'     => 'akhir-pekan',
        'wage'          => 160000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    $this->actingAs($jobseeker)
        ->get(route('mabu.rekomendasi'))
        ->assertOk()
        ->assertSee('Crew Sabtu Minggu')
        ->assertDontSee('Barista Sore Weekday');
});

test('rekomendasi matches jobs based on worker skills like Public Speaking even without KRS schedule', function () {
    $employer = User::factory()->employer()->create(['name' => 'Studio Event']);
    $jobseeker = User::factory()->create();
    $jobseeker->profile()->update([
        'skills' => ['Public Speaking'],
    ]);

    JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Host Live & MC Event',
        'description'   => 'Membutuhkan kemampuan komunikasi dan presentasi di depan audiens.',
        'category'      => 'tutor-edukasi',
        'contract_type' => 'harian',
        'time_slot'     => 'akhir-pekan',
        'wage'          => 180000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Admin Gudang Logistik',
        'description'   => 'Mencatat stok barang keluar masuk gudang.',
        'category'      => 'admin-operasional',
        'contract_type' => 'part-time',
        'time_slot'     => 'pagi',
        'wage'          => 100000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    $this->actingAs($jobseeker)
        ->get(route('mabu.rekomendasi'))
        ->assertOk()
        ->assertSee('Host Live &amp; MC Event', false)
        ->assertSee('keahlian Public Speaking')
        ->assertDontSee('Admin Gudang Logistik');
});

test('rekomendasi matches barista jobs based on worker pengalaman', function () {
    $employer = User::factory()->employer()->create(['name' => 'Kopi Nusantara']);
    $jobseeker = User::factory()->create();
    $jobseeker->pengalaman()->create([
        'job_type'    => 'part_time',
        'position'    => 'Barista',
        'company'     => 'Kedai Kopi Lama',
        'start_date'  => '2025-01-01',
        'is_current'  => false,
        'description' => 'Meracik espresso dan latte art untuk pelanggan.',
    ]);

    JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Barista Part-Time Kedai Kopi',
        'description'   => 'Meracik minuman kopi dan melayani pelanggan.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'sore',
        'wage'          => 130000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Desainer Grafis Banner',
        'description'   => 'Membuat desain poster promosi.',
        'category'      => 'desain-media',
        'contract_type' => 'part-time',
        'time_slot'     => 'fleksibel',
        'wage'          => 120000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    $this->actingAs($jobseeker)
        ->get(route('mabu.rekomendasi'))
        ->assertOk()
        ->assertSee('Barista Part-Time Kedai Kopi')
        ->assertSee('pengalaman Barista')
        ->assertDontSee('Desainer Grafis Banner');
});

test('rekomendasi prioritizes profile-matched jobs above schedule-only jobs when KRS is synced', function () {
    $employer = User::factory()->employer()->create(['name' => 'Mitra Kampus']);
    $jobseeker = User::factory()->create();

    foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $day) {
        $jobseeker->schedules()->create([
            'category'   => 'kuliah',
            'title'      => 'Kuliah ' . $day,
            'day'        => $day,
            'start_time' => '08:00',
            'end_time'   => '16:00',
            'sks'        => 3,
        ]);
    }

    $jobseeker->profile()->update([
        'skills'    => ['Public Speaking'],
        'interests' => ['F&B & Barista'],
    ]);
    $jobseeker->pengalaman()->create([
        'job_type'   => 'part_time',
        'position'   => 'Barista',
        'company'    => 'Kedai Kampus',
        'start_date' => '2025-02-01',
        'is_current' => true,
    ]);

    $scheduleOnlyJob = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Admin Input Data Sore',
        'description'   => 'Input laporan harian di spreadsheet.',
        'category'      => 'admin-operasional',
        'contract_type' => 'part-time',
        'time_slot'     => 'sore',
        'wage'          => 110000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ]);

    $baristaJob = JobPosting::create([
        'user_id'       => $employer->id,
        'title'         => 'Barista Shift Sore',
        'description'   => 'Menyeduh kopi dan menyapa pelanggan dengan ramah.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'sore',
        'wage'          => 125000,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now()->subMinute(),
    ]);

    $response = $this->actingAs($jobseeker)
        ->get(route('mabu.rekomendasi'))
        ->assertOk();

    $recommendations = $response->viewData('recommendations');
    expect($recommendations->pluck('id')->all())->toBe([$baristaJob->id, $scheduleOnlyJob->id]);
    expect($recommendations->first()->match_percentage)->toBeGreaterThan($recommendations->last()->match_percentage);
    expect($recommendations->first()->match_reason)->toContain('pengalaman Barista');
});
