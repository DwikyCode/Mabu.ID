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
