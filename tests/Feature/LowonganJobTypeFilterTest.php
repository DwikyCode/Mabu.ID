<?php

use App\Models\JobPosting;
use App\Models\User;

function jobTypePosting(User $employer, string $title, string $category, string $contractType, array $overrides = []): JobPosting
{
    return JobPosting::create(array_merge([
        'user_id'       => $employer->id,
        'title'         => $title,
        'description'   => 'Deskripsi lowongan.',
        'category'      => $category,
        'contract_type' => $contractType,
        'time_slot'     => 'sore',
        'wage'          => 100000,
        'location'      => 'Surabaya',
        'is_remote'     => false,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ], $overrides));
}

beforeEach(function () {
    $this->jobseeker = User::factory()->create();
    $this->employer = User::factory()->employer()->create();

    jobTypePosting($this->employer, 'Barista Part-Time', 'f-b', 'part-time');
    jobTypePosting($this->employer, 'Crew Event Harian', 'f-b', 'harian');
    jobTypePosting($this->employer, 'Magang Desain UMKM', 'desain-media', 'magang');
    jobTypePosting($this->employer, 'Kasir Retail Part-Time', 'kasir-retail', 'part-time');
    jobTypePosting($this->employer, 'Draft Part-Time', 'f-b', 'part-time', ['status' => JobPosting::STATUS_DRAFT]);
    jobTypePosting($this->employer, 'Closed Magang', 'desain-media', 'magang', ['status' => JobPosting::STATUS_CLOSED]);
});

test('jobseeker UI filter by single and multiple kontrak only shows published jobs with selected types', function () {
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['kontrak' => ['part-time']]))
        ->assertOk()
        ->assertSee('Barista Part-Time')
        ->assertSee('Kasir Retail Part-Time')
        ->assertDontSee('Crew Event Harian')
        ->assertDontSee('Magang Desain UMKM')
        ->assertDontSee('Draft Part-Time');

    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['kontrak' => ['harian', 'magang']]))
        ->assertOk()
        ->assertSee('Crew Event Harian')
        ->assertSee('Magang Desain UMKM')
        ->assertDontSee('Barista Part-Time')
        ->assertDontSee('Kasir Retail Part-Time')
        ->assertDontSee('Closed Magang');
});

test('jobseeker UI filter by bidang and combined kontrak + bidang narrows down jobs accurately', function () {
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['bidang' => ['f-b']]))
        ->assertOk()
        ->assertSee('Barista Part-Time')
        ->assertSee('Crew Event Harian')
        ->assertDontSee('Magang Desain UMKM')
        ->assertDontSee('Kasir Retail Part-Time');

    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', [
            'bidang'  => ['f-b'],
            'kontrak' => ['harian'],
        ]))
        ->assertOk()
        ->assertSee('Crew Event Harian')
        ->assertDontSee('Barista Part-Time')
        ->assertDontSee('Kasir Retail Part-Time')
        ->assertDontSee('Magang Desain UMKM');
});

test('invalid kontrak or bidang filter returns zero jobs instead of leaking all jobs', function () {
    $invalidKontrak = $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['kontrak' => ['full-time-tidak-ada']]))
        ->assertOk();

    expect($invalidKontrak->viewData('jobs')->total())->toBe(0);

    $invalidBidang = $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['bidang' => ['bidang-tidak-ada']]))
        ->assertOk();

    expect($invalidBidang->viewData('jobs')->total())->toBe(0);
});

test('lowongan API filters by kontrak, comma-separated values, jenis_pekerjaan alias, and bidang', function () {
    $this->actingAs($this->jobseeker)
        ->getJson(route('mabu.api.lowongan', ['kontrak' => 'part-time,magang']))
        ->assertOk()
        ->assertJsonPath('meta.total', 3)
        ->assertJsonPath('meta.filters.kontrak', ['part-time', 'magang'])
        ->assertJsonFragment([
            'title'               => 'Magang Desain UMKM',
            'contract_type'       => 'magang',
            'contract_type_label' => 'Magang UMKM',
            'category'            => 'desain-media',
            'category_label'      => 'Desain & Media',
        ]);

    $this->actingAs($this->jobseeker)
        ->getJson(route('mabu.api.lowongan', ['jenis_pekerjaan' => 'harian']))
        ->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.title', 'Crew Event Harian');

    $this->actingAs($this->jobseeker)
        ->getJson(route('mabu.api.lowongan', ['bidang' => ['kasir-retail'], 'kontrak' => ['part-time']]))
        ->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.title', 'Kasir Retail Part-Time');
});

test('jenis pekerjaan API returns published counts from database and enforces jobseeker auth', function () {
    $this->getJson(route('mabu.api.jenis-pekerjaan'))->assertUnauthorized();

    $this->actingAs($this->employer)
        ->getJson(route('mabu.api.jenis-pekerjaan'))
        ->assertForbidden();

    $this->actingAs($this->jobseeker)
        ->getJson(route('mabu.api.jenis-pekerjaan'))
        ->assertOk()
        ->assertJsonFragment(['value' => 'part-time', 'label' => 'Paruh Waktu (Part-Time)', 'total' => 2])
        ->assertJsonFragment(['value' => 'harian', 'label' => 'Harian / Kasual Event', 'total' => 1])
        ->assertJsonFragment(['value' => 'magang', 'label' => 'Magang UMKM', 'total' => 1])
        ->assertJsonFragment(['value' => 'f-b', 'label' => 'F&B & Barista', 'total' => 2])
        ->assertJsonFragment(['value' => 'kasir-retail', 'label' => 'Kasir & Retail', 'total' => 1])
        ->assertJsonFragment(['value' => 'desain-media', 'label' => 'Desain & Media', 'total' => 1]);
});

test('lowongan UI checkboxes are wired to search route and retain checked state', function () {
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['kontrak' => ['magang'], 'bidang' => ['desain-media']]))
        ->assertOk()
        ->assertSee('action="' . route('mabu.lowongan.search') . '"', false)
        ->assertSee('name="kontrak[]" value="magang"', false)
        ->assertSee('name="bidang[]" value="desain-media"', false)
        ->assertSee('Magang Desain UMKM');
});
