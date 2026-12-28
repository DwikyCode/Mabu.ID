<?php

namespace App\Services;

use App\Mail\CampusVerificationOtpMail;
use App\Models\CampusEmailOtp;
use App\Models\User;
use App\Rules\CampusEmailDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Mengelola verifikasi mahasiswa menggunakan kode OTP 6 digit yang dikirim langsung
 * ke email akun kampus resmi (.ac.id / .edu). Email biasa (non-kampus) ditolak
 * dan tidak akan pernah dikirimi OTP.
 */
class CampusOtpService
{
    public const SESSION_PENDING_KEY = 'campus_otp.pending_email';
    public const SESSION_VERIFIED_KEY = 'campus_otp.verified_campus';
    public const RESEND_COOLDOWN_SECONDS = 60;

    private const BLOCKED_PUBLIC_DOMAINS = [
        'gmail.com',
        'googlemail.com',
        'yahoo.com',
        'yahoo.co.id',
        'ymail.com',
        'outlook.com',
        'hotmail.com',
        'live.com',
        'msn.com',
        'icloud.com',
        'me.com',
        'proton.me',
        'protonmail.com',
        'aol.com',
        'zoho.com',
        'mail.com',
        'gmx.com',
        'example.com',
        'test.com',
    ];

    private const KNOWN_CAMPUSES = [
        'telkomuniversity.ac.id' => 'Telkom University',
        'ui.ac.id'               => 'Universitas Indonesia',
        'itb.ac.id'              => 'Institut Teknologi Bandung',
        'ugm.ac.id'              => 'Universitas Gadjah Mada',
        'its.ac.id'              => 'Institut Teknologi Sepuluh Nopember',
        'unpad.ac.id'            => 'Universitas Padjadjaran',
        'undip.ac.id'            => 'Universitas Diponegoro',
        'ub.ac.id'               => 'Universitas Brawijaya',
        'unair.ac.id'            => 'Universitas Airlangga',
        'ipb.ac.id'              => 'Institut Pertanian Bogor',
        'upi.ac.id'              => 'Universitas Pendidikan Indonesia',
        'binus.ac.id'            => 'Universitas Bina Nusantara',
        'uny.ac.id'              => 'Universitas Negeri Yogyakarta',
        'uns.ac.id'              => 'Universitas Sebelas Maret',
        'unhas.ac.id'            => 'Universitas Hasanuddin',
        'usu.ac.id'              => 'Universitas Sumatera Utara',
    ];

    /**
     * @return array<int, string>
     */
    public function allowedDomains(): array
    {
        return ['.ac.id', '.edu'];
    }

    /**
     * Pastikan email pekerja (mahasiswa) HANYA menggunakan domain .ac.id atau .edu.
     */
    public function isAllowedCampusEmail(string $email): bool
    {
        return CampusEmailDomain::matches($email);
    }

    /**
     * Deteksi nama perguruan tinggi dari domain email kampus.
     */
    public function detectCampusFromEmail(string $email): string
    {
        $normalized = mb_strtolower(trim($email));
        $domain = str_contains($normalized, '@')
            ? substr($normalized, strrpos($normalized, '@') + 1)
            : $normalized;

        $rootDomain = preg_replace('/^(student|students|mhs|mahasiswa|mail|apps|webmail|alumni)\./i', '', $domain) ?: $domain;

        if (isset(self::KNOWN_CAMPUSES[$rootDomain])) {
            return self::KNOWN_CAMPUSES[$rootDomain];
        }

        $clean = preg_replace('/\.(ac\.id|edu|edu\.id)$/i', '', $rootDomain) ?: $rootDomain;
        $label = str_replace(['-', '_', '.'], ' ', $clean);

        return Str::title(trim($label)) ?: 'Perguruan Tinggi Terverifikasi';
    }

    /**
     * Kirim kode OTP 6 digit langsung ke email akun kampus resmi.
     * Jika bukan akun kampus, langsung ditolak dan OTP tidak akan pernah dikirim.
     *
     * @return array{email: string, campus_name: string, expires_at: string}
     *
     * @throws ValidationException
     */
    public function sendOtp(string $rawEmail): array
    {
        $email = mb_strtolower(trim($rawEmail));

        if (! $this->isAllowedCampusEmail($email)) {
            throw ValidationException::withMessages([
                'campus_email' => 'OTP tidak dapat dikirim. Gunakan email akun kampus resmi (domain .ac.id atau .edu), bukan email pribadi/biasa.',
            ]);
        }

        if (User::where('email', $email)->exists()) {
            throw ValidationException::withMessages([
                'campus_email' => 'Email kampus ini sudah terdaftar di MABU. Silakan langsung masuk di halaman Login.',
            ]);
        }

        $latest = CampusEmailOtp::query()
            ->where('email', $email)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if ($latest !== null && $latest->created_at !== null) {
            $elapsed = (int) $latest->created_at->diffInSeconds(now());
            if ($elapsed < self::RESEND_COOLDOWN_SECONDS) {
                $remaining = self::RESEND_COOLDOWN_SECONDS - $elapsed;

                throw ValidationException::withMessages([
                    'campus_email' => "Kode OTP baru saja dikirim. Silakan tunggu {$remaining} detik sebelum mengirim ulang.",
                ]);
            }
        }

        $campusName = $this->detectCampusFromEmail($email);
        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(CampusEmailOtp::EXPIRY_MINUTES);

        // Hapus OTP lama yang belum terverifikasi untuk email ini
        CampusEmailOtp::query()
            ->where('email', $email)
            ->whereNull('verified_at')
            ->delete();

        CampusEmailOtp::create([
            'email'       => $email,
            'campus_name' => $campusName,
            'code_hash'   => Hash::make($otpCode),
            'attempts'    => 0,
            'expires_at'  => $expiresAt,
        ]);

        Mail::to($email)->send(new CampusVerificationOtpMail(
            otpCode: $otpCode,
            campusName: $campusName,
            expiresInMinutes: CampusEmailOtp::EXPIRY_MINUTES,
        ));

        return [
            'email'       => $email,
            'campus_name' => $campusName,
            'expires_at'  => $expiresAt->toIso8601String(),
        ];
    }

    /**
     * Verifikasi kode OTP 6 digit yang dikirim ke email akun kampus.
     *
     * @return array{email: string, campus: string, provider: string, verified_at: string}
     *
     * @throws ValidationException
     */
    public function verifyOtp(string $rawEmail, string $rawCode): array
    {
        $email = mb_strtolower(trim($rawEmail));
        $code = preg_replace('/\s+/', '', trim($rawCode)) ?? '';

        if (! $this->isAllowedCampusEmail($email)) {
            throw ValidationException::withMessages([
                'otp_code' => 'Email bukan merupakan akun kampus resmi.',
            ]);
        }

        $record = CampusEmailOtp::query()
            ->where('email', $email)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if ($record === null) {
            throw ValidationException::withMessages([
                'otp_code' => 'Kode OTP tidak ditemukan. Silakan minta kirim ulang kode OTP ke email kampus Anda.',
            ]);
        }

        if ($record->isExpired()) {
            $record->delete();

            throw ValidationException::withMessages([
                'otp_code' => 'Kode OTP sudah kedaluwarsa (lebih dari 10 menit). Silakan kirim ulang kode OTP baru.',
            ]);
        }

        if ($record->hasExceededAttempts()) {
            $record->delete();

            throw ValidationException::withMessages([
                'otp_code' => 'Terlalu banyak percobaan kode OTP yang salah. Silakan kirim ulang kode OTP baru.',
            ]);
        }

        if (! Hash::check($code, $record->code_hash)) {
            $record->increment('attempts');

            throw ValidationException::withMessages([
                'otp_code' => 'Kode OTP yang Anda masukkan tidak sesuai. Periksa kembali inbox email kampus Anda.',
            ]);
        }

        $record->forceFill(['verified_at' => now()])->save();

        return [
            'email'       => $email,
            'campus'      => $record->campus_name,
            'provider'    => 'campus_email_otp',
            'verified_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Simpan email kampus yang sedang menunggu input kode OTP di session.
     */
    public function storePendingEmail(Request $request, string $email, string $campusName, string $expiresAt): void
    {
        $request->session()->put(self::SESSION_PENDING_KEY, [
            'email'       => $email,
            'campus_name' => $campusName,
            'expires_at'  => $expiresAt,
        ]);
    }

    /**
     * @return array{email: string, campus_name: string, expires_at: string}|null
     */
    public function getPendingEmail(Request $request): ?array
    {
        $pending = $request->session()->get(self::SESSION_PENDING_KEY);
        if (! is_array($pending) || empty($pending['email'])) {
            return null;
        }

        if (! empty($pending['expires_at']) && now()->greaterThan($pending['expires_at'])) {
            $request->session()->forget(self::SESSION_PENDING_KEY);

            return null;
        }

        return $pending;
    }

    /**
     * Simpan status email kampus terverifikasi OTP di session (berlaku 30 menit).
     *
     * @param  array<string, mixed>  $identity
     */
    public function storeVerifiedCampus(Request $request, array $identity): void
    {
        $identity['expires_at'] = now()->addMinutes(30)->toIso8601String();
        $request->session()->forget(self::SESSION_PENDING_KEY);
        $request->session()->put(self::SESSION_VERIFIED_KEY, $identity);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getVerifiedCampus(Request $request): ?array
    {
        $verified = $request->session()->get(self::SESSION_VERIFIED_KEY);
        if (! is_array($verified) || empty($verified['email'])) {
            return null;
        }

        if (! empty($verified['expires_at']) && now()->greaterThan($verified['expires_at'])) {
            $this->clearVerificationSession($request);

            return null;
        }

        return $verified;
    }

    public function clearVerificationSession(Request $request): void
    {
        $request->session()->forget([
            self::SESSION_PENDING_KEY,
            self::SESSION_VERIFIED_KEY,
        ]);
    }
}
