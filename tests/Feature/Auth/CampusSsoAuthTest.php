<?php

use App\Mail\CampusVerificationOtpMail;
use App\Models\CampusEmailOtp;
use App\Models\User;
use App\Services\CampusOtpService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

test('otp is NOT sent to regular personal emails or non-.ac.id/.edu domains', function (string $regularEmail) {
    Mail::fake();

    $this->post(route('campus.otp.send'), [
        'campus_email' => $regularEmail,
    ])->assertSessionHasErrors('campus_email');

    Mail::assertNothingSent();
    expect(CampusEmailOtp::count())->toBe(0);
})->with([
    'gmail'       => 'mahasiswa@gmail.com',
    'yahoo'       => 'mahasiswa@yahoo.com',
    'outlook'     => 'mahasiswa@outlook.com',
    'example'     => 'mahasiswa@example.com',
    'co_id'       => 'mahasiswa@kampus.co.id',
    'sch_id'      => 'siswa@sma.sch.id',
    'ac_uk'       => 'student@oxford.ac.uk',
    'bare_ac_id'  => 'user@ac.id',
    'bare_edu'    => 'user@edu',
]);

test('otp IS sent to valid .edu domain as well as .ac.id', function () {
    Mail::fake();

    $this->post(route('campus.otp.send'), [
        'campus_email' => 'student@mit.edu',
    ])
        ->assertRedirect(route('register'))
        ->assertSessionHas('success');

    Mail::assertSent(CampusVerificationOtpMail::class, fn ($mail) => $mail->hasTo('student@mit.edu'));
});

test('otp is sent directly to official campus email and student completes verification and registration', function () {
    Mail::fake();

    // 1. Kirim OTP ke email akun kampus resmi
    $this->post(route('campus.otp.send'), [
        'campus_email' => 'nadia@student.telkomuniversity.ac.id',
    ])
        ->assertRedirect(route('register'))
        ->assertSessionHas('success');

    $sentOtp = null;
    Mail::assertSent(CampusVerificationOtpMail::class, function (CampusVerificationOtpMail $mail) use (&$sentOtp) {
        $sentOtp = $mail->otpCode;

        return $mail->hasTo('nadia@student.telkomuniversity.ac.id')
            && $mail->campusName === 'Telkom University'
            && preg_match('/^\d{6}$/', $mail->otpCode) === 1;
    });

    expect($sentOtp)->not->toBeNull()
        ->and(CampusEmailOtp::where('email', 'nadia@student.telkomuniversity.ac.id')->count())->toBe(1);

    // 2. Halaman register menampilkan form input OTP 6 digit
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('OTP dikirim ke Telkom University')
        ->assertSee('Masukkan 6 Digit Kode OTP');

    // 3. Kode OTP salah ditolak
    $wrongCode = $sentOtp === '000000' ? '111111' : '000000';
    $this->post(route('campus.otp.verify'), [
        'otp_code' => $wrongCode,
    ])->assertSessionHasErrors('otp_code');

    expect(CampusEmailOtp::first()->attempts)->toBe(1);

    // 4. Kode OTP benar diverifikasi
    $this->post(route('campus.otp.verify'), [
        'otp_code' => $sentOtp,
    ])
        ->assertRedirect(route('register'))
        ->assertSessionHas('success');

    expect(CampusEmailOtp::first()->isVerified())->toBeTrue();

    // 5. Halaman register menampilkan badge terverifikasi OTP & form pendaftaran mahasiswa
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Email Akun Kampus Terverifikasi OTP')
        ->assertSee('Telkom University')
        ->assertSee('nadia@student.telkomuniversity.ac.id');

    // 6. Selesaikan pendaftaran akun MABU
    $this->post(route('register'), [
        'name'                  => 'Nadia Putri',
        'email'                 => 'nadia@student.telkomuniversity.ac.id',
        'phone'                 => '081234560001',
        'role'                  => User::ROLE_JOBSEEKER,
        'terms'                 => '1',
        'password'              => 'PasswordMabu123!',
        'password_confirmation' => 'PasswordMabu123!',
    ])->assertRedirect(route('mabu.profil', absolute: false));

    $this->assertAuthenticated();
    $user = User::where('email', 'nadia@student.telkomuniversity.ac.id')->firstOrFail();

    expect($user->hasVerifiedCampusSso())->toBeTrue()
        ->and($user->campus_sso_provider)->toBe('campus_email_otp')
        ->and($user->campus_name)->toBe('Telkom University')
        ->and($user->email_verified_at)->not->toBeNull()
        ->and($user->dataDiri?->education_level)->toBe('mahasiswa')
        ->and($user->dataDiri?->campus)->toBe('Telkom University');
});

test('expired campus otp is rejected', function () {
    Mail::fake();
    Carbon::setTestNow(Carbon::parse('2026-12-28 10:00:00'));

    try {
        $this->post(route('campus.otp.send'), [
            'campus_email' => 'rafi@itb.ac.id',
        ])->assertRedirect(route('register'));

        $sentOtp = null;
        Mail::assertSent(CampusVerificationOtpMail::class, function (CampusVerificationOtpMail $mail) use (&$sentOtp) {
            $sentOtp = $mail->otpCode;

            return true;
        });

        // Majukan waktu 11 menit (melewati batas 10 menit)
        Carbon::setTestNow(Carbon::parse('2026-12-28 10:11:00'));

        $this->post(route('campus.otp.verify'), [
            'campus_email' => 'rafi@itb.ac.id',
            'otp_code'     => $sentOtp,
        ])->assertSessionHasErrors('otp_code');
    } finally {
        Carbon::setTestNow();
    }
});

test('resend otp enforces 60 second cooldown and allows resending after cooldown', function () {
    Mail::fake();
    Carbon::setTestNow(Carbon::parse('2026-12-28 12:00:00'));

    try {
        $this->post(route('campus.otp.send'), [
            'campus_email' => 'dina@ui.ac.id',
        ])->assertRedirect(route('register'));

        // Kirim ulang langsung dalam 10 detik -> ditolak cooldown
        Carbon::setTestNow(Carbon::parse('2026-12-28 12:00:10'));
        $this->post(route('campus.otp.send'), [
            'campus_email' => 'dina@ui.ac.id',
        ])->assertSessionHasErrors('campus_email');

        Mail::assertSent(CampusVerificationOtpMail::class, 1);

        // Setelah 61 detik -> kirim ulang berhasil
        Carbon::setTestNow(Carbon::parse('2026-12-28 12:01:01'));
        $this->post(route('campus.otp.send'), [
            'campus_email' => 'dina@ui.ac.id',
        ])->assertRedirect(route('register'))
            ->assertSessionHas('success');

        Mail::assertSent(CampusVerificationOtpMail::class, 2);
    } finally {
        Carbon::setTestNow();
    }
});
