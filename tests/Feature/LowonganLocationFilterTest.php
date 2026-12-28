<?php

use App\Models\JobPosting;
use App\Models\User;

function createPublishedJob(User $employer, array $overrides = []): JobPosting
{
    return JobPosting::create(array_merge([
        'user_id'       => $employer->id,
        'title'         => 'Barista Part-Time',
        'description'   => 'Melayani pelanggan.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'sore',
        'wage'          => 100000,
        'location'      => 'Surabaya',
        'is_remote'     => false,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ], $overrides));
}

test('jobseeker can filter jobs by lokasi keyword matching job location or usaha alamat', function () {
    $jobseeker = User::factory()->create();

    $employerA = User::factory()->employer()->create(['name' => 'Kopi Keputih']);
    $employerB = User::factory()->employer()->create(['name' => 'Warung Bandung']);
    $employerB->usaha()->create([
        'nama_usaha'  => 'Warung Bandung',
        'jenis_usaha' => 'kuliner',
        'alamat'      => 'Jl. Bojongsoang No. 12, Bandung',
    ]);

    createPublishedJob($employerA, [
        'title'    => 'Barista Keputih',
        'location' => 'Keputih, Surabaya',
    ]);

    createPublishedJob($employerB, [
        'title'    => 'Kasir Bojongsoang',
        'location' => null,
    ]);

    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.search', ['lokasi' => 'Keputih']))
        ->assertOk()
        ->assertSee('Barista Keputih')
        ->assertDontSee('Kasir Bojongsoang');

    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.search', ['lokasi' => 'Bojongsoang']))
        ->assertOk()
        ->assertSee('Kasir Bojongsoang')
        ->assertDontSee('Barista Keputih');
});

test('jobseeker can filter remote and non-remote jobs', function () {
    $jobseeker = User::factory()->create();
    $employer = User::factory()->employer()->create();

    createPublishedJob($employer, [
        'title'     => 'Desainer Remote',
        'location'  => 'Jakarta',
        'is_remote' => true,
    ]);

    createPublishedJob($employer, [
        'title'     => 'Barista Onsite',
        'location'  => 'Keputih, Surabaya',
        'is_remote' => false,
    ]);

    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.search', ['remote' => '1']))
        ->assertOk()
        ->assertSee('Desainer Remote')
        ->assertDontSee('Barista Onsite');

    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.search', ['lokasi' => 'remote']))
        ->assertOk()
        ->assertSee('Desainer Remote')
        ->assertDontSee('Barista Onsite');

    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.search', ['remote' => '0']))
        ->assertOk()
        ->assertSee('Barista Onsite')
        ->assertDontSee('Desainer Remote');
});

test('jobseeker can filter jobs around their own profile address or campus with sekitar_saya', function () {
    $jobseeker = User::factory()->create();
    $jobseeker->dataDiri()->create([
        'address' => 'Jl. Sukolilo Park No. 5, Surabaya',
        'campus'  => 'ITS',
    ]);

    $employer = User::factory()->employer()->create();

    createPublishedJob($employer, [
        'title'    => 'Admin Sukolilo',
        'location' => 'Sukolilo, Surabaya',
    ]);

    createPublishedJob($employer, [
        'title'    => 'Tutor Depok',
        'location' => 'Kukusan, Depok',
    ]);

    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.search', ['sekitar_saya' => '1']))
        ->assertOk()
        ->assertSee('Admin Sukolilo')
        ->assertDontSee('Tutor Depok');
});

test('jobseeker can filter jobs by radius in km from explicit coordinates or worker campus', function () {
    $jobseeker = User::factory()->create();
    $jobseeker->dataDiri()->create([
        'campus' => 'ITS Surabaya',
    ]);

    $employer = User::factory()->employer()->create();

    // ~1.1 km from ITS (-7.282356, 112.794925)
    createPublishedJob($employer, [
        'title'     => 'Kafe Dekat ITS',
        'location'  => 'Keputih, Surabaya',
        'latitude'  => -7.291000,
        'longitude' => 112.800000,
    ]);

    // ~4.1 km from ITS
    createPublishedJob($employer, [
        'title'     => 'Toko Mulyorejo',
        'location'  => 'Mulyorejo, Surabaya',
        'latitude'  => -7.265467,
        'longitude' => 112.758665,
    ]);

    // ~15 km from ITS
    createPublishedJob($employer, [
        'title'     => 'Gudang Sidoarjo',
        'location'  => 'Waru, Sidoarjo',
        'latitude'  => -7.356000,
        'longitude' => 112.728000,
    ]);

    // Remote job without coordinates
    createPublishedJob($employer, [
        'title'     => 'Sosmed Remote',
        'location'  => 'Fleksibel',
        'is_remote' => true,
        'latitude'  => null,
        'longitude' => null,
    ]);

    // Radius < 2 km: only Kafe Dekat ITS
    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.search', ['radius' => '2']))
        ->assertOk()
        ->assertSee('Kafe Dekat ITS')
        ->assertDontSee('Toko Mulyorejo')
        ->assertDontSee('Gudang Sidoarjo')
        ->assertDontSee('Sosmed Remote');

    // Radius < 5 km with include_remote=1: Kafe Dekat ITS + Toko Mulyorejo + Sosmed Remote
    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.search', ['radius' => '5', 'include_remote' => '1']))
        ->assertOk()
        ->assertSee('Kafe Dekat ITS')
        ->assertSee('Toko Mulyorejo')
        ->assertSee('Sosmed Remote')
        ->assertDontSee('Gudang Sidoarjo');

    // Explicit coordinates near Telkom University (-6.973007, 107.630495)
    createPublishedJob($employer, [
        'title'     => 'Kopi Telkom',
        'location'  => 'Dayeuhkolot, Bandung',
        'latitude'  => -6.975000,
        'longitude' => 107.632000,
    ]);

    $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.search', [
            'lat'    => '-6.973007',
            'lng'    => '107.630495',
            'radius' => '2',
        ]))
        ->assertOk()
        ->assertSee('Kopi Telkom')
        ->assertDontSee('Kafe Dekat ITS');
});

test('sort=nearest orders jobs by distance ascending and places jobs without coordinates last', function () {
    $jobseeker = User::factory()->create();
    $employer = User::factory()->employer()->create();

    $noCoords = createPublishedJob($employer, [
        'title'        => 'Job Tanpa Koordinat',
        'latitude'     => null,
        'longitude'    => null,
        'published_at' => now(),
    ]);

    $far = createPublishedJob($employer, [
        'title'        => 'Job Jauh',
        'latitude'     => -7.356000,
        'longitude'    => 112.728000,
        'published_at' => now()->subMinute(),
    ]);

    $near = createPublishedJob($employer, [
        'title'        => 'Job Terdekat',
        'latitude'     => -7.285000,
        'longitude'    => 112.796000,
        'published_at' => now()->subMinutes(2),
    ]);

    $response = $this->actingAs($jobseeker)
        ->get(route('mabu.lowongan.search', ['sort' => 'nearest']))
        ->assertOk();

    $jobs = $response->viewData('jobs');
    $orderedIds = collect($jobs->items())->pluck('id')->all();

    expect($orderedIds)->toBe([$near->id, $far->id, $noCoords->id]);
    expect($jobs->items()[0]->getAttribute('distance_km'))->toBeFloat()->toBeLessThan(1.0);
    expect($jobs->items()[2]->getAttribute('distance_km'))->toBeNull();
});
