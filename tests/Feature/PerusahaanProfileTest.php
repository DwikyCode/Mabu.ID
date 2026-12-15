<?php

use App\Models\User;

test('employer can view profil usaha and navigate to informasi perusahaan', function () {
    $employer = User::factory()->employer()->create();

    $this->actingAs($employer)
        ->get(route('perusahaan.profil'))
        ->assertOk()
        ->assertSee('Edit Informasi Perusahaan')
        ->assertSee(route('perusahaan.informasi-perusahaan'));

    $this->actingAs($employer)
        ->get(route('perusahaan.informasi-perusahaan'))
        ->assertOk()
        ->assertSee(route('perusahaan.informasi-perusahaan.update'));
});

test('employer can save informasi perusahaan to database and view it on profil', function () {
    $employer = User::factory()->employer()->create();

    $response = $this->actingAs($employer)->put(route('perusahaan.informasi-perusahaan.update'), [
        'nama_usaha'    => 'Kopi Senja Nusantara',
        'jenis_usaha'   => 'kuliner',
        'alamat'        => 'Jl. Dharmawangsa No. 12, Surabaya',
        'deskripsi'     => 'Kedai kopi ramah mahasiswa.',
        'bidang_usaha'  => ['Kuliner', 'Minuman'],
        'instagram_url' => 'https://instagram.com/kopisenja',
        'website_url'   => 'https://kopisenja.id',
        'custom_urls'   => ['https://linktr.ee/kopisenja'],
    ]);

    $response->assertRedirect(route('perusahaan.informasi-perusahaan'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('usaha', [
        'user_id'     => $employer->id,
        'nama_usaha'  => 'Kopi Senja Nusantara',
        'jenis_usaha' => 'kuliner',
        'alamat'      => 'Jl. Dharmawangsa No. 12, Surabaya',
        'deskripsi'   => 'Kedai kopi ramah mahasiswa.',
    ]);

    $this->assertDatabaseHas('profil_usaha', [
        'user_id'       => $employer->id,
        'instagram_url' => 'https://instagram.com/kopisenja',
        'website_url'   => 'https://kopisenja.id',
    ]);

    $this->actingAs($employer)
        ->get(route('perusahaan.profil'))
        ->assertOk()
        ->assertSee('Kopi Senja Nusantara')
        ->assertSee('Jl. Dharmawangsa No. 12, Surabaya')
        ->assertSee('https://instagram.com/kopisenja');
});

test('non-employer cannot access informasi perusahaan', function () {
    $jobseeker = User::factory()->create();

    $this->actingAs($jobseeker)
        ->get(route('perusahaan.informasi-perusahaan'))
        ->assertForbidden();

    $this->actingAs($jobseeker)
        ->put(route('perusahaan.informasi-perusahaan.update'), [
            'nama_usaha'  => 'Test',
            'jenis_usaha' => 'umkm',
            'alamat'      => 'Bandung',
        ])
        ->assertForbidden();
});
