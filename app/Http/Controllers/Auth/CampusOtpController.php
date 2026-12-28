<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Rules\CampusEmailDomain;
use App\Services\CampusOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CampusOtpController extends Controller
{
    public function __construct(
        private readonly CampusOtpService $campusOtp,
    ) {}

    /**
     * Kirim kode OTP 6 digit langsung ke email akun kampus resmi.
     * Jika bukan email akun kampus, validasi gagal dan OTP tidak dikirim.
     */
    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'campus_email' => ['required', 'string', 'lowercase', 'email', 'max:255', new CampusEmailDomain()],
        ], [
            'campus_email.required' => 'Email akun kampus wajib diisi.',
            'campus_email.email'    => 'Format email tidak valid.',
        ]);

        $result = $this->campusOtp->sendOtp($validated['campus_email']);

        $this->campusOtp->storePendingEmail(
            $request,
            $result['email'],
            $result['campus_name'],
            $result['expires_at'],
        );

        return redirect()
            ->route('register')
            ->with('success', "Kode OTP 6 digit telah dikirim ke email kampus {$result['email']} ({$result['campus_name']}). Silakan cek inbox email kampus Anda.");
    }

    /**
     * Verifikasi kode OTP 6 digit yang diterima di email akun kampus.
     */
    public function verify(Request $request): RedirectResponse
    {
        $pending = $this->campusOtp->getPendingEmail($request);
        $email = (string) ($request->input('campus_email') ?: ($pending['email'] ?? ''));

        $validated = $request->validate([
            'otp_code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ], [
            'otp_code.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp_code.regex'    => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        if ($email === '') {
            return redirect()
                ->route('register')
                ->withErrors(['campus_email' => 'Sesi OTP sudah berakhir. Silakan kirim ulang kode OTP ke email kampus Anda.']);
        }

        $verified = $this->campusOtp->verifyOtp($email, $validated['otp_code']);

        $this->campusOtp->storeVerifiedCampus($request, $verified);

        return redirect()
            ->route('register')
            ->with('success', "Email kampus {$verified['email']} ({$verified['campus']}) berhasil diverifikasi! Silakan lengkapi pendaftaran akun MABU Anda.");
    }

    /**
     * Reset sesi OTP agar pendaftar dapat mengganti email akun kampus.
     */
    public function reset(Request $request): RedirectResponse
    {
        $this->campusOtp->clearVerificationSession($request);

        return redirect()
            ->route('register')
            ->with('success', 'Email kampus telah direset. Silakan masukkan email akun kampus resmi Anda.');
    }
}
