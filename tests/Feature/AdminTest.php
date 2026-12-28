<?php

use App\Models\JobPosting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('seeded admin can login and access all admin pages', function () {
    $this->seed(DatabaseSeeder::class);

    $response = $this->post('/login', [
        'email' => 'admin@mabu.id',
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('admin.main', absolute: false));

    $this->get(route('admin.main'))
        ->assertOk()
        ->assertSee('Admin MABU')
        ->assertSee(route('admin.kelola-user'))
        ->assertSee(route('admin.kelola-perusahaan'))
        ->assertSee(route('admin.profil'));

    $this->get(route('admin.kelola-user'))
        ->assertOk()
        ->assertSee('Pelamar MABU');

    $this->get(route('admin.kelola-perusahaan'))
        ->assertOk()
        ->assertSee('Sego Njamoer');

    $this->get(route('admin.profil'))
        ->assertOk()
        ->assertSee('admin@mabu.id');
});

test('admin dashboard displays real database counts', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->count(2)->create();
    $employer = User::factory()->employer()->create();

    JobPosting::create([
        'user_id' => $employer->id,
        'title' => 'Kasir Part-Time',
        'description' => 'Melayani kasir.',
        'category' => 'kasir-retail',
        'contract_type' => 'part-time',
        'time_slot' => 'pagi',
        'wage' => 85000,
        'status' => 'published',
        'published_at' => now(),
    ]);

    $this->actingAs($admin)
        ->get(route('admin.main'))
        ->assertOk()
        ->assertViewHas('metrik', fn (array $metrik) => $metrik['user'] === 2
            && $metrik['perusahaan'] === 1
            && $metrik['lowongan'] === 1)
        ->assertSee('Kasir Part-Time')
        ->assertDontSee('Kopi Kenangan - Cabang Gubeng')
        ->assertDontSee('Warung Mbak Tin')
        ->assertDontSee('Janji Jiwa');
});

test('admin can update and delete jobseeker account', function () {
    $admin = User::factory()->admin()->create();
    $jobseeker = User::factory()->create(['name' => 'Budi Lama']);

    $this->actingAs($admin)
        ->put(route('admin.kelola-user.update', $jobseeker), [
            'name' => 'Budi Baru',
            'bio' => 'Mahasiswa aktif siap part-time.',
        ])
        ->assertRedirect(route('admin.kelola-user'));

    $this->assertDatabaseHas('users', [
        'id' => $jobseeker->id,
        'name' => 'Budi Baru',
    ]);
    $this->assertDatabaseHas('data_diri', [
        'user_id' => $jobseeker->id,
        'bio' => 'Mahasiswa aktif siap part-time.',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.kelola-user.destroy', $jobseeker))
        ->assertRedirect(route('admin.kelola-user'));

    $this->assertDatabaseMissing('users', ['id' => $jobseeker->id]);
});

test('admin can update and delete employer account', function () {
    $admin = User::factory()->admin()->create();
    $employer = User::factory()->employer()->create(['name' => 'Toko Lama']);

    $this->actingAs($admin)
        ->put(route('admin.kelola-perusahaan.update', $employer), [
            'name' => 'Toko Baru',
            'deskripsi' => 'UMKM minuman kekinian.',
        ])
        ->assertRedirect(route('admin.kelola-perusahaan'));

    $this->assertDatabaseHas('users', [
        'id' => $employer->id,
        'name' => 'Toko Baru',
    ]);
    $this->assertDatabaseHas('usaha', [
        'user_id' => $employer->id,
        'deskripsi' => 'UMKM minuman kekinian.',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.kelola-perusahaan.destroy', $employer))
        ->assertRedirect(route('admin.kelola-perusahaan'));

    $this->assertDatabaseMissing('users', ['id' => $employer->id]);
});

test('non-admin cannot update or delete accounts via admin endpoints', function () {
    $jobseeker = User::factory()->create();
    $employer = User::factory()->employer()->create();

    $this->actingAs($jobseeker)
        ->delete(route('admin.kelola-user.destroy', $jobseeker))
        ->assertForbidden();

    $this->actingAs($employer)
        ->delete(route('admin.kelola-perusahaan.destroy', $employer))
        ->assertForbidden();
});
