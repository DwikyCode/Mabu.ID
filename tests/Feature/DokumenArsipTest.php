<?php

use App\Models\User;
use App\Models\UserDocument;
use App\Notifications\WorkerDocumentSentNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;

test('worker can create letters on dokumen saya and they are collected in histori dokumen saya with 1 year retention', function () {
    Carbon::setTestNow(Carbon::parse('2026-12-28 10:00:00'));

    try {
        $worker = User::factory()->create(['name' => 'Alya Putri']);

        $this->actingAs($worker)
            ->post(route('mabu.dokumen.store'), [
                'title'         => 'Surat Lamaran Barista',
                'category'      => 'surat_lamaran',
                'recipient'     => 'Kopi Nusantara',
                'document_date' => '2026-12-28',
                'content'       => 'Dengan hormat, saya bermaksud melamar sebagai Barista part-time.',
            ])
            ->assertRedirect(route('mabu.dokumen'))
            ->assertSessionHas('success');

        $this->actingAs($worker)
            ->post(route('mabu.dokumen.store'), [
                'title'    => 'Surat Izin Tidak Masuk Shift',
                'category' => 'surat_izin',
                'content'  => 'Mohon izin tidak dapat hadir karena ujian semester.',
            ])
            ->assertRedirect(route('mabu.dokumen'));

        $documents = $worker->documents()->orderBy('id')->get();
        expect($documents)->toHaveCount(2);

        $first = $documents->first();
        expect($first->title)->toBe('Surat Lamaran Barista')
            ->and($first->category)->toBe('surat_lamaran')
            ->and($first->recipient)->toBe('Kopi Nusantara')
            ->and($first->expires_at->toDateTimeString())->toBe('2027-12-28 10:00:00')
            ->and($first->isExpired())->toBeFalse()
            ->and($first->remainingDays())->toBe(365);

        $this->actingAs($worker)
            ->get(route('mabu.dokumen'))
            ->assertOk()
            ->assertSee('Histori Dokumen Saya')
            ->assertSee('Surat Lamaran Barista')
            ->assertSee('Surat Izin Tidak Masuk Shift')
            ->assertSee('2 Surat');

        $this->actingAs($worker)
            ->getJson(route('mabu.api.dokumen'))
            ->assertOk()
            ->assertJsonPath('retention_years', 1)
            ->assertJsonPath('total', 2);
    } finally {
        Carbon::setTestNow();
    }
});

test('letters aged 1 year or older are automatically deleted when worker opens dokumen saya', function () {
    Carbon::setTestNow(Carbon::parse('2026-12-28 10:00:00'));

    try {
        $worker = User::factory()->create();

        // Buat surat lama pada 2025-12-28 (tepat berusia 1 tahun pada 2026-12-28)
        Carbon::setTestNow(Carbon::parse('2025-12-28 10:00:00'));
        $expiredDoc = $worker->documents()->create([
            'title'         => 'Surat Lamaran Tahun Lalu',
            'category'      => 'surat_lamaran',
            'document_date' => '2025-12-28',
            'content'       => 'Isi surat tahun lalu.',
        ]);

        // Buat surat yang masih aktif (baru berusia 6 bulan)
        Carbon::setTestNow(Carbon::parse('2026-06-28 10:00:00'));
        $activeDoc = $worker->documents()->create([
            'title'         => 'Surat Keterangan Aktif',
            'category'      => 'surat_keterangan',
            'document_date' => '2026-06-28',
            'content'       => 'Isi surat masih aktif.',
        ]);

        // Kembali ke waktu sekarang: surat pertama sudah berusia 1 tahun, surat kedua baru 6 bulan
        Carbon::setTestNow(Carbon::parse('2026-12-28 10:00:00'));

        expect(UserDocument::count())->toBe(2);

        $this->actingAs($worker)
            ->get(route('mabu.dokumen'))
            ->assertOk()
            ->assertSee('Surat Keterangan Aktif')
            ->assertDontSee('Surat Lamaran Tahun Lalu');

        expect(UserDocument::find($expiredDoc->id))->toBeNull()
            ->and(UserDocument::find($activeDoc->id))->not->toBeNull();
    } finally {
        Carbon::setTestNow();
    }
});

test('artisan command documents:prune-expired deletes all letters aged 1 year or more across all users', function () {
    $workerA = User::factory()->create();
    $workerB = User::factory()->create();

    Carbon::setTestNow(Carbon::parse('2025-10-01 08:00:00'));
    $oldDocA = $workerA->documents()->create([
        'title'         => 'Surat Lama A',
        'category'      => 'surat_lamaran',
        'document_date' => '2025-10-01',
        'content'       => 'Sudah lebih dari 1 tahun.',
    ]);

    Carbon::setTestNow(Carbon::parse('2025-12-28 08:00:00'));
    $oldDocB = $workerB->documents()->create([
        'title'         => 'Surat Lama B',
        'category'      => 'surat_izin',
        'document_date' => '2025-12-28',
        'content'       => 'Tepat 1 tahun.',
    ]);

    Carbon::setTestNow(Carbon::parse('2025-12-29 08:00:00'));
    $almostExpiredDoc = $workerB->documents()->create([
        'title'         => 'Surat Belum 1 Tahun',
        'category'      => 'lainnya',
        'document_date' => '2025-12-29',
        'content'       => 'Kurang 1 hari dari 1 tahun.',
    ]);

    try {
        Carbon::setTestNow(Carbon::parse('2026-12-28 08:00:00'));

        $this->artisan('documents:prune-expired')
            ->expectsOutputToContain('Berhasil menghapus 2 arsip surat')
            ->assertSuccessful();

        expect(UserDocument::find($oldDocA->id))->toBeNull()
            ->and(UserDocument::find($oldDocB->id))->toBeNull()
            ->and(UserDocument::find($almostExpiredDoc->id))->not->toBeNull();
    } finally {
        Carbon::setTestNow();
    }
});

test('laravel model:prune also prunes expired user documents', function () {
    $worker = User::factory()->create();

    Carbon::setTestNow(Carbon::parse('2025-01-01 00:00:00'));
    $expired = $worker->documents()->create([
        'title'   => 'Surat Kedaluwarsa',
        'category' => 'lainnya',
        'content' => 'Konten lama.',
    ]);

    Carbon::setTestNow(Carbon::parse('2026-12-01 00:00:00'));
    $fresh = $worker->documents()->create([
        'title'   => 'Surat Baru',
        'category' => 'lainnya',
        'content' => 'Konten baru.',
    ]);

    try {
        Carbon::setTestNow(Carbon::parse('2026-12-28 00:00:00'));

        Artisan::call('model:prune', ['--model' => [UserDocument::class]]);

        expect(UserDocument::find($expired->id))->toBeNull()
            ->and(UserDocument::find($fresh->id))->not->toBeNull();
    } finally {
        Carbon::setTestNow();
    }
});

test('worker can only view and delete their own archived letters', function () {
    $owner = User::factory()->create();
    $otherWorker = User::factory()->create();

    $doc = $owner->documents()->create([
        'title'   => 'Surat Pribadi Owner',
        'category' => 'surat_lamaran',
        'content' => 'Rahasia.',
    ]);

    $this->actingAs($otherWorker)
        ->get(route('mabu.dokumen'))
        ->assertOk()
        ->assertDontSee('Surat Pribadi Owner');

    $this->actingAs($otherWorker)
        ->delete(route('mabu.dokumen.destroy', $doc))
        ->assertForbidden();

    expect(UserDocument::find($doc->id))->not->toBeNull();

    $this->actingAs($owner)
        ->delete(route('mabu.dokumen.destroy', $doc))
        ->assertRedirect(route('mabu.dokumen'));

    expect(UserDocument::find($doc->id))->toBeNull();
});

test('worker can send letter directly to target employer when creating on dokumen saya', function () {
    $employer = User::factory()->employer()->create(['name' => 'Pemilik Kopi']);
    $employer->usaha()->create([
        'nama_usaha'  => 'Kedai Kopi Nusantara',
        'jenis_usaha' => 'kuliner',
        'alamat'      => 'Jl. Braga No. 10, Bandung',
    ]);

    $otherEmployer = User::factory()->employer()->create(['name' => 'Perusahaan Lain']);
    $worker = User::factory()->create(['name' => 'Raka Pratama']);

    $this->actingAs($worker)
        ->post(route('mabu.dokumen.store'), [
            'title'                 => 'Surat Lamaran Shift Sore',
            'category'              => 'surat_lamaran',
            'recipient_employer_id' => $employer->id,
            'document_date'         => '2026-12-28',
            'content'               => 'Halo Kedai Kopi Nusantara, saya ingin melamar sebagai barista.',
        ])
        ->assertRedirect(route('mabu.dokumen'))
        ->assertSessionHas('success');

    $doc = $worker->documents()->firstOrFail();
    expect($doc->recipient_employer_id)->toBe($employer->id)
        ->and($doc->recipient)->toBe('Kedai Kopi Nusantara')
        ->and($doc->isSent())->toBeTrue()
        ->and($doc->sent_at)->not->toBeNull();

    // Perusahaan target menerima notifikasi surat masuk
    expect($employer->unreadNotifications()->count())->toBe(1)
        ->and($otherEmployer->unreadNotifications()->count())->toBe(0);

    $notification = $employer->notifications()->firstOrFail();
    expect($notification->type)->toBe(WorkerDocumentSentNotification::class)
        ->and($notification->data['kategori'])->toBe('surat')
        ->and($notification->data['judul'])->toBe('Surat Masuk: Surat Lamaran Shift Sore')
        ->and($notification->data['sender_name'])->toBe('Raka Pratama')
        ->and($notification->data['document_content'])->toContain('barista');

    // Tampil di Kotak Masuk perusahaan & API surat masuk perusahaan
    $this->actingAs($employer)
        ->get(route('perusahaan.notifikasi'))
        ->assertOk()
        ->assertSee('Surat Masuk: Surat Lamaran Shift Sore')
        ->assertSee('Raka Pratama')
        ->assertSee('Surat Masuk');

    $this->actingAs($employer)
        ->getJson(route('perusahaan.api.surat-masuk'))
        ->assertOk()
        ->assertJsonPath('total', 1)
        ->assertJsonPath('data.0.title', 'Surat Lamaran Shift Sore')
        ->assertJsonPath('data.0.sender.name', 'Raka Pratama');
});

test('worker can send an already archived letter directly to a target employer and non-owners are forbidden', function () {
    $employer = User::factory()->employer()->create(['name' => 'Warung Maju']);
    $employer->usaha()->create([
        'nama_usaha'  => 'Warung Maju Jaya',
        'jenis_usaha' => 'umkm',
        'alamat'      => 'Bandung',
    ]);

    $owner = User::factory()->create(['name' => 'Dina Sari']);
    $otherWorker = User::factory()->create(['name' => 'Bima']);

    $doc = $owner->documents()->create([
        'title'    => 'Surat Izin Sakit',
        'category' => 'surat_izin',
        'content'  => 'Mohon izin tidak masuk shift hari ini karena sakit.',
    ]);

    expect($doc->isSent())->toBeFalse();

    // Pekerja lain tidak boleh mengirim surat milik orang lain
    $this->actingAs($otherWorker)
        ->post(route('mabu.dokumen.send', $doc), [
            'recipient_employer_id' => $employer->id,
        ])
        ->assertForbidden();

    // Tidak boleh mengirim ke user yang bukan role employer
    $this->actingAs($owner)
        ->post(route('mabu.dokumen.send', $doc), [
            'recipient_employer_id' => $otherWorker->id,
        ])
        ->assertSessionHasErrors('recipient_employer_id');

    // Pemilik mengirim surat langsung ke perusahaan target
    $this->actingAs($owner)
        ->post(route('mabu.dokumen.send', $doc), [
            'recipient_employer_id' => $employer->id,
        ])
        ->assertRedirect(route('mabu.dokumen'))
        ->assertSessionHas('success');

    $doc->refresh();
    expect($doc->isSent())->toBeTrue()
        ->and($doc->recipient_employer_id)->toBe($employer->id)
        ->and($doc->recipient)->toBe('Warung Maju Jaya')
        ->and($employer->unreadNotifications()->count())->toBe(1);
});

test('typing exact registered company name in recipient also delivers the letter directly to that employer', function () {
    $employer = User::factory()->employer()->create(['name' => 'Admin Toko']);
    $employer->usaha()->create([
        'nama_usaha'  => 'Bakery Hangat',
        'jenis_usaha' => 'kuliner',
        'alamat'      => 'Surabaya',
    ]);

    $worker = User::factory()->create(['name' => 'Salsa']);

    $this->actingAs($worker)
        ->post(route('mabu.dokumen.store'), [
            'title'     => 'Surat Keterangan Mahasiswa Aktif',
            'category'  => 'surat_keterangan',
            'recipient' => 'bakery hangat',
            'content'   => 'Terlampir keterangan jadwal kuliah semester ini.',
        ])
        ->assertRedirect(route('mabu.dokumen'));

    $doc = $worker->documents()->firstOrFail();
    expect($doc->isSent())->toBeTrue()
        ->and($doc->recipient_employer_id)->toBe($employer->id)
        ->and($employer->unreadNotifications()->count())->toBe(1);
});
