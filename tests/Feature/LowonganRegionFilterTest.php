<?php

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

function regionJob(User $employer, string $title, ?string $location, array $overrides = []): JobPosting
{
    return JobPosting::create(array_merge([
        'user_id'       => $employer->id,
        'title'         => $title,
        'description'   => 'Deskripsi lowongan.',
        'category'      => 'f-b',
        'contract_type' => 'part-time',
        'time_slot'     => 'sore',
        'wage'          => 100000,
        'location'      => $location,
        'is_remote'     => false,
        'status'        => JobPosting::STATUS_PUBLISHED,
        'published_at'  => now(),
    ], $overrides));
}

function fakeWilayahIdApi(): void
{
    Http::fake([
        'https://wilayah.id/api/provinces.json' => Http::response([
            'data' => [
                ['code' => '31', 'name' => 'DKI Jakarta'],
                ['code' => '32', 'name' => 'Jawa Barat'],
                ['code' => '35', 'name' => 'Jawa Timur'],
            ],
        ]),
        'https://wilayah.id/api/regencies/31.json' => Http::response([
            'data' => [
                ['code' => '31.71', 'name' => 'Kota Administrasi Jakarta Pusat'],
                ['code' => '31.74', 'name' => 'Kota Administrasi Jakarta Selatan'],
            ],
        ]),
        'https://wilayah.id/api/regencies/32.json' => Http::response([
            'data' => [
                ['code' => '32.04', 'name' => 'Kabupaten Bandung'],
                ['code' => '32.17', 'name' => 'Kabupaten Bandung Barat'],
                ['code' => '32.73', 'name' => 'Kota Bandung'],
            ],
        ]),
        'https://wilayah.id/api/regencies/35.json' => Http::response([
            'data' => [
                ['code' => '35.15', 'name' => 'Kabupaten Sidoarjo'],
                ['code' => '35.73', 'name' => 'Kota Malang'],
                ['code' => '35.78', 'name' => 'Kota Surabaya'],
            ],
        ]),
        'https://wilayah.id/api/districts/35.78.json' => Http::response([
            'data' => [
                ['code' => '35.78.08', 'name' => 'Gubeng'],
                ['code' => '35.78.09', 'name' => 'Sukolilo'],
            ],
        ]),
        'https://wilayah.id/api/districts/32.04.json' => Http::response([
            'data' => [
                ['code' => '32.04.12', 'name' => 'Dayeuhkolot'],
            ],
        ]),
        'https://wilayah.id/api/villages/35.78.09.json' => Http::response([
            'data' => [
                ['code' => '35.78.09.1001', 'name' => 'Keputih'],
                ['code' => '35.78.09.1002', 'name' => 'Gebang Putih'],
            ],
        ]),
        'https://wilayah.id/api/villages/35.78.08.json' => Http::response([
            'data' => [
                ['code' => '35.78.08.1001', 'name' => 'Airlangga'],
            ],
        ]),
    ]);
}

beforeEach(function () {
    Cache::flush();
    fakeWilayahIdApi();

    $this->jobseeker = User::factory()->create();
    $this->employer = User::factory()->employer()->create();

    regionJob($this->employer, 'Barista Keputih', 'Keputih, Surabaya');
    regionJob($this->employer, 'Kasir Waru', 'Waru, Sidoarjo');
    regionJob($this->employer, 'Tutor Dayeuhkolot', 'Dayeuhkolot, Bandung');
    regionJob($this->employer, 'Admin Lembang', 'Lembang, Bandung Barat');
    regionJob($this->employer, 'Desainer Jaksel', 'Kebayoran Baru, Jakarta Selatan');
    regionJob($this->employer, 'Draft Malang', 'Lowokwaru, Malang', ['status' => JobPosting::STATUS_DRAFT]);
});

test('filter kota using wilayah.id code or slug only shows jobs in the selected city', function () {
    // Pakai kode wilayah.id: 35.78 = Kota Surabaya
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['provinsi' => '35', 'kota' => '35.78']))
        ->assertOk()
        ->assertSee('Barista Keputih')
        ->assertDontSee('Kasir Waru')
        ->assertDontSee('Tutor Dayeuhkolot')
        ->assertDontSee('Desainer Jaksel');

    // Pakai kode wilayah.id: 32.73 = Kota Bandung tidak ikut menampilkan Bandung Barat (32.17)
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['provinsi' => '32', 'kota' => '32.73']))
        ->assertOk()
        ->assertSee('Tutor Dayeuhkolot')
        ->assertDontSee('Admin Lembang');

    // Pakai kode wilayah.id: 31.74 = Kota Administrasi Jakarta Selatan
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['provinsi' => '31', 'kota' => '31.74']))
        ->assertOk()
        ->assertSee('Desainer Jaksel')
        ->assertDontSee('Barista Keputih');

    // Backward-compatible: pakai slug tanpa kode wilayah.id
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['kota' => 'bandung']))
        ->assertOk()
        ->assertSee('Tutor Dayeuhkolot')
        ->assertDontSee('Admin Lembang');
});

test('filter provinsi using wilayah.id code or slug only shows jobs in that province', function () {
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['provinsi' => '35']))
        ->assertOk()
        ->assertSee('Barista Keputih')
        ->assertSee('Kasir Waru')
        ->assertDontSee('Tutor Dayeuhkolot')
        ->assertDontSee('Admin Lembang')
        ->assertDontSee('Desainer Jaksel')
        ->assertDontSee('Draft Malang');

    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['provinsi' => 'jawa-barat', 'kota' => '32.17']))
        ->assertOk()
        ->assertSee('Admin Lembang')
        ->assertDontSee('Tutor Dayeuhkolot');
});

test('unknown provinsi or kota returns no jobs instead of all jobs', function () {
    $response = $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['kota' => '99.99']))
        ->assertOk();

    expect($response->viewData('jobs')->total())->toBe(0);
});

test('location dropdown options come from wilayah.id public api', function () {
    $response = $this->actingAs($this->jobseeker)->get(route('mabu.lowongan'))->assertOk();

    expect($response->viewData('provinces'))->toBe([
        '31' => 'DKI Jakarta',
        '32' => 'Jawa Barat',
        '35' => 'Jawa Timur',
    ]);
    expect($response->viewData('cities'))->toBe([]);

    $filtered = $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan', ['provinsi' => '35']))
        ->assertOk();

    expect($filtered->viewData('cities'))->toBe([
        '35.15' => 'Kabupaten Sidoarjo',
        '35.73' => 'Kota Malang',
        '35.78' => 'Kota Surabaya',
    ]);
});

test('lokasi api proxies provinces and cascading regencies from wilayah.id', function () {
    $this->actingAs($this->jobseeker)
        ->getJson(route('mabu.api.lokasi.provinsi'))
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonFragment(['code' => '35', 'value' => '35', 'label' => 'Jawa Timur']);

    $this->actingAs($this->jobseeker)
        ->getJson(route('mabu.api.lokasi.kota', ['provinsi' => '32']))
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonFragment(['code' => '32.73', 'value' => '32.73', 'label' => 'Kota Bandung', 'provinsi' => '32'])
        ->assertJsonFragment(['code' => '32.17', 'value' => '32.17', 'label' => 'Kabupaten Bandung Barat', 'provinsi' => '32']);
});

test('lokasi api falls back gracefully to local config when wilayah.id is unavailable', function () {
    Cache::flush();
    Http::swap(new \Illuminate\Http\Client\Factory());
    Http::fake([
        'https://wilayah.id/api/*' => Http::response([], 500),
    ]);

    $this->actingAs($this->jobseeker)
        ->getJson(route('mabu.api.lokasi.provinsi'))
        ->assertOk()
        ->assertJsonFragment(['label' => 'Jawa Timur']);
});

test('lowongan api returns only jobs in the selected wilayah.id location', function () {
    $response = $this->actingAs($this->jobseeker)
        ->getJson(route('mabu.api.lowongan', ['provinsi' => '35', 'kota' => '35.15']))
        ->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.title', 'Kasir Waru');

    expect($response->json('data.*.title'))->not->toContain('Barista Keputih');
});

test('map pin without radius uses the default radius', function () {
    regionJob($this->employer, 'Kafe Dekat Pin', 'Keputih, Surabaya', ['latitude' => -7.291000, 'longitude' => 112.800000]);
    regionJob($this->employer, 'Toko Jauh Pin', 'Dayeuhkolot, Bandung', ['latitude' => -6.975000, 'longitude' => 107.632000]);

    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['lat' => '-7.282356', 'lng' => '112.794925']))
        ->assertOk()
        ->assertSee('Kafe Dekat Pin')
        ->assertDontSee('Toko Jauh Pin')
        ->assertDontSee('Tutor Dayeuhkolot');
});

test('guests and non-jobseekers cannot access the lokasi api', function () {
    $this->getJson(route('mabu.api.lokasi.provinsi'))->assertUnauthorized();

    $this->actingAs($this->employer)
        ->getJson(route('mabu.api.lokasi.kota'))
        ->assertForbidden();
});

test('lowongan page connects cascading location dropdowns to lokasi api', function () {
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan'))
        ->assertOk()
        ->assertSee('citiesApiUrl', false)
        ->assertSee('districtsApiUrl', false)
        ->assertSee('villagesApiUrl', false)
        ->assertSee('lokasi\/kota', false)
        ->assertSee('lokasi\/kecamatan', false)
        ->assertSee('lokasi\/desa', false);
});

test('lokasi api proxies cascading districts and villages from wilayah.id', function () {
    $this->getJson(route('mabu.api.lokasi.kecamatan', ['kota' => '35.78']))->assertUnauthorized();
    $this->getJson(route('mabu.api.lokasi.desa', ['kecamatan' => '35.78.09']))->assertUnauthorized();

    $this->actingAs($this->jobseeker)
        ->getJson(route('mabu.api.lokasi.kecamatan', ['kota' => '35.78']))
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonFragment(['code' => '35.78.09', 'value' => '35.78.09', 'label' => 'Sukolilo', 'kota' => '35.78']);

    $this->actingAs($this->jobseeker)
        ->getJson(route('mabu.api.lokasi.desa', ['kecamatan' => '35.78.09']))
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonFragment(['code' => '35.78.09.1001', 'value' => '35.78.09.1001', 'label' => 'Keputih', 'kecamatan' => '35.78.09']);

    $this->actingAs($this->employer)
        ->getJson(route('mabu.api.lokasi.desa', ['kecamatan' => '35.78.09']))
        ->assertForbidden();
});

test('filter kecamatan and desa using wilayah.id codes narrows down jobs accurately', function () {
    regionJob($this->employer, 'Kasir Gebang Putih', 'Gebang Putih, Sukolilo, Surabaya');
    regionJob($this->employer, 'Admin Airlangga', 'Airlangga, Gubeng, Surabaya');

    // Kecamatan Sukolilo (35.78.09) menampilkan Keputih & Gebang Putih, tidak menampilkan Gubeng/Sidoarjo
    $kecResponse = $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', [
            'provinsi'  => '35',
            'kota'      => '35.78',
            'kecamatan' => '35.78.09',
        ]))
        ->assertOk()
        ->assertSee('Barista Keputih')
        ->assertSee('Kasir Gebang Putih')
        ->assertDontSee('Admin Airlangga')
        ->assertDontSee('Kasir Waru');

    expect($kecResponse->viewData('districts'))->toBe([
        '35.78.08' => 'Gubeng',
        '35.78.09' => 'Sukolilo',
    ]);
    expect($kecResponse->viewData('villages'))->toBe([
        '35.78.09.1002' => 'Gebang Putih',
        '35.78.09.1001' => 'Keputih',
    ]);

    // Desa Keputih (35.78.09.1001) hanya menampilkan Barista Keputih
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', [
            'provinsi'  => '35',
            'kota'      => '35.78',
            'kecamatan' => '35.78.09',
            'desa'      => '35.78.09.1001',
        ]))
        ->assertOk()
        ->assertSee('Barista Keputih')
        ->assertDontSee('Kasir Gebang Putih')
        ->assertDontSee('Admin Airlangga');

    // Kecamatan atau desa yang tidak cocok dengan kota/kecamatan induk mengembalikan 0 lowongan
    $mismatch = $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', [
            'provinsi'  => '35',
            'kota'      => '35.78',
            'kecamatan' => '35.78.08',
            'desa'      => '35.78.09.1001',
        ]))
        ->assertOk();

    expect($mismatch->viewData('jobs')->total())->toBe(0);
});

test('employer can create job posting with map coordinates and jobseeker can find it via map pin', function () {
    $this->actingAs($this->employer)
        ->get(route('perusahaan.lowongan.create'))
        ->assertOk()
        ->assertSee('job-location-map', false);

    $this->actingAs($this->employer)
        ->post(route('perusahaan.lowongan.store'), [
            'title'         => 'Barista Pin Peta',
            'category'      => 'f-b',
            'contract_type' => 'part-time',
            'time_slot'     => 'sore',
            'wage'          => 110000,
            'location'      => 'Sukolilo, Surabaya',
            'latitude'      => '-7.2890000',
            'longitude'     => '112.7970000',
            'description'   => 'Meracik kopi dan melayani pelanggan.',
            'status'        => 'published',
        ])
        ->assertRedirect(route('perusahaan.lowongan.index'));

    $job = JobPosting::where('title', 'Barista Pin Peta')->first();
    expect($job)->not->toBeNull()
        ->and($job->latitude)->toBe(-7.289)
        ->and($job->longitude)->toBe(112.797);

    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['lat' => '-7.282356', 'lng' => '112.794925']))
        ->assertOk()
        ->assertSee('Barista Pin Peta')
        ->assertDontSee('Tutor Dayeuhkolot');
});

test('employer job creation validates coordinate pairs and bounds', function () {
    $basePayload = [
        'title'         => 'Kasir Uji Validasi',
        'category'      => 'kasir-retail',
        'contract_type' => 'part-time',
        'time_slot'     => 'pagi',
        'wage'          => 90000,
        'location'      => 'Bandung',
        'description'   => 'Menjaga kasir.',
        'status'        => 'published',
    ];

    $this->actingAs($this->employer)
        ->post(route('perusahaan.lowongan.store'), array_merge($basePayload, [
            'latitude' => '-6.9175',
        ]))
        ->assertSessionHasErrors('longitude');

    $this->actingAs($this->employer)
        ->post(route('perusahaan.lowongan.store'), array_merge($basePayload, [
            'latitude'  => '95.0',
            'longitude' => '107.6',
        ]))
        ->assertSessionHasErrors('latitude');
});

test('employer can update map coordinates on existing job posting', function () {
    $job = regionJob($this->employer, 'Admin Update Pin', 'Bandung');

    $this->actingAs($this->employer)
        ->patch(route('perusahaan.lowongan.update', $job), [
            'latitude'  => '-6.9147440',
            'longitude' => '107.6098100',
        ])
        ->assertRedirect();

    $job->refresh();
    expect($job->latitude)->toBe(-6.914744)
        ->and($job->longitude)->toBe(107.60981);
});

test('employer api lokasi endpoints return wilayah.id provinces and regencies', function () {
    $this->getJson(route('perusahaan.api.lokasi.provinsi'))->assertUnauthorized();

    $this->actingAs($this->jobseeker)
        ->getJson(route('perusahaan.api.lokasi.provinsi'))
        ->assertForbidden();

    $this->actingAs($this->employer)
        ->getJson(route('perusahaan.api.lokasi.provinsi'))
        ->assertOk()
        ->assertJsonFragment(['code' => '35', 'label' => 'Jawa Timur']);

    $this->actingAs($this->employer)
        ->getJson(route('perusahaan.api.lokasi.kota', ['provinsi' => '35']))
        ->assertOk()
        ->assertJsonFragment(['code' => '35.78', 'label' => 'Kota Surabaya', 'provinsi' => '35']);
});

test('employer wilayah.id address makes Sepanjang job appear in Surabaya filter and search', function () {
    $sepanjangEmployer = User::factory()->employer()->create(['name' => 'Kopi Sepanjang']);

    // Perusahaan menyimpan alamat usaha memakai kode wilayah.id (35 = Jawa Timur, 35.78 = Kota Surabaya)
    $this->actingAs($sepanjangEmployer)
        ->put(route('perusahaan.informasi-perusahaan.update'), [
            'nama_usaha'    => 'Kopi Sepanjang',
            'jenis_usaha'   => 'kuliner',
            'alamat'        => 'Jl. Raya Sepanjang No. 10',
            'province_code' => '35',
            'regency_code'  => '35.78',
        ])
        ->assertRedirect(route('perusahaan.informasi-perusahaan'));

    $usaha = $sepanjangEmployer->fresh()->usaha;
    expect($usaha->province_code)->toBe('35')
        ->and($usaha->province_name)->toBe('Jawa Timur')
        ->and($usaha->regency_code)->toBe('35.78')
        ->and($usaha->regency_name)->toBe('Kota Surabaya');

    // Perusahaan membuat lowongan dengan lokasi "Sepanjang" (mewarisi wilayah usaha secara otomatis)
    $this->actingAs($sepanjangEmployer)
        ->post(route('perusahaan.lowongan.store'), [
            'title'         => 'Barista Sepanjang',
            'category'      => 'f-b',
            'contract_type' => 'part-time',
            'time_slot'     => 'sore',
            'wage'          => 100000,
            'location'      => 'Sepanjang',
            'description'   => 'Meracik kopi di cabang Sepanjang.',
            'status'        => 'published',
        ])
        ->assertRedirect(route('perusahaan.lowongan.index'));

    $job = JobPosting::where('title', 'Barista Sepanjang')->first();
    expect($job->province_code)->toBe('35')
        ->and($job->regency_code)->toBe('35.78')
        ->and($job->regency_name)->toBe('Kota Surabaya');

    // POV Pekerja: filter lokasi Kota Surabaya (35.78) menampilkan Barista Sepanjang
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['provinsi' => '35', 'kota' => '35.78']))
        ->assertOk()
        ->assertSee('Barista Sepanjang')
        ->assertDontSee('Tutor Dayeuhkolot');

    // POV Pekerja: search kata kunci "Surabaya" juga menampilkan Barista Sepanjang
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['q' => 'Surabaya']))
        ->assertOk()
        ->assertSee('Barista Sepanjang')
        ->assertDontSee('Tutor Dayeuhkolot');

    // POV Pekerja: filter Kabupaten Sidoarjo (35.15) tidak menampilkan Barista Sepanjang
    $this->actingAs($this->jobseeker)
        ->get(route('mabu.lowongan.search', ['provinsi' => '35', 'kota' => '35.15']))
        ->assertOk()
        ->assertDontSee('Barista Sepanjang');
});

test('employer rejects invalid or mismatched wilayah.id province and regency codes', function () {
    $this->actingAs($this->employer)
        ->put(route('perusahaan.informasi-perusahaan.update'), [
            'nama_usaha'    => 'Usaha Uji',
            'jenis_usaha'   => 'umkm',
            'alamat'        => 'Jl. Uji No. 1',
            'province_code' => '99',
        ])
        ->assertSessionHasErrors('province_code');

    // Provinsi Jawa Barat (32) tapi kota Kota Surabaya (35.78) harus ditolak
    $this->actingAs($this->employer)
        ->post(route('perusahaan.lowongan.store'), [
            'title'         => 'Kasir Mismatch',
            'category'      => 'kasir-retail',
            'contract_type' => 'part-time',
            'time_slot'     => 'pagi',
            'wage'          => 90000,
            'location'      => 'Sepanjang',
            'province_code' => '32',
            'regency_code'  => '35.78',
            'description'   => 'Menjaga kasir.',
            'status'        => 'published',
        ])
        ->assertSessionHasErrors('regency_code');
});
