<?php

namespace App\Services;

/**
 * Implementasi RFC 6238 TOTP (Time-based One-Time Password) yang kompatibel penuh
 * dengan aplikasi Google Authenticator (SHA-1, 6 digit, interval 30 detik).
 */
class TotpService
{
    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    private const PERIOD = 30;
    private const DIGITS = 6;

    /**
     * Hasilkan secret key Base32 acak untuk setup Google Authenticator.
     */
    public function generateSecret(int $length = 32): string
    {
        $alphabetLength = strlen(self::BASE32_ALPHABET);
        $secret = '';

        for ($i = 0; $i < $length; $i++) {
            $secret .= self::BASE32_ALPHABET[random_int(0, $alphabetLength - 1)];
        }

        return $secret;
    }

    /**
     * Hitung kode OTP 6 digit untuk secret & timestamp tertentu.
     */
    public function getCode(string $secret, ?int $timestamp = null): string
    {
        $timeSlice = intdiv($timestamp ?? time(), self::PERIOD);
        $secretKey = $this->base32Decode($secret);

        // 64-bit big-endian counter
        $binaryTime = pack('N*', 0) . pack('N*', $timeSlice);
        $hash = hash_hmac('sha1', $binaryTime, $secretKey, true);

        $offset = ord($hash[strlen($hash) - 1]) & 0x0F;
        $truncated = (
            ((ord($hash[$offset]) & 0x7F) << 24)
            | ((ord($hash[$offset + 1]) & 0xFF) << 16)
            | ((ord($hash[$offset + 2]) & 0xFF) << 8)
            | (ord($hash[$offset + 3]) & 0xFF)
        );

        $otp = $truncated % (10 ** self::DIGITS);

        return str_pad((string) $otp, self::DIGITS, '0', STR_PAD_LEFT);
    }

    /**
     * Verifikasi kode 6 digit dari Google Authenticator (toleransi ±window * 30 detik).
     */
    public function verifyCode(string $secret, string $code, int $window = 1, ?int $timestamp = null): bool
    {
        $cleanCode = preg_replace('/\s+/', '', trim($code)) ?? '';
        if (! preg_match('/^\d{6}$/', $cleanCode)) {
            return false;
        }

        $now = $timestamp ?? time();

        for ($i = -$window; $i <= $window; $i++) {
            $expected = $this->getCode($secret, $now + ($i * self::PERIOD));
            if (hash_equals($expected, $cleanCode)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Bangun URI otpauth:// standar untuk di-scan oleh aplikasi Google Authenticator.
     */
    public function buildOtpAuthUri(string $accountEmail, string $secret, string $issuer = 'MABU SSO Kampus'): string
    {
        $label = rawurlencode($issuer . ':' . $accountEmail);
        $query = http_build_query([
            'secret'    => strtoupper(trim($secret)),
            'issuer'    => $issuer,
            'algorithm' => 'SHA1',
            'digits'    => self::DIGITS,
            'period'    => self::PERIOD,
        ]);

        return "otpauth://totp/{$label}?{$query}";
    }

    /**
     * Format secret key agar mudah dibaca / disalin manual ke Google Authenticator.
     */
    public function formatSecretForDisplay(string $secret): string
    {
        return trim(chunk_split(strtoupper(trim($secret)), 4, ' '));
    }

    private function base32Decode(string $secret): string
    {
        $normalized = strtoupper(preg_replace('/[^A-Z2-7]/i', '', $secret) ?? '');
        if ($normalized === '') {
            return '';
        }

        $binaryString = '';
        $length = strlen($normalized);

        for ($i = 0; $i < $length; $i++) {
            $index = strpos(self::BASE32_ALPHABET, $normalized[$i]);
            if ($index === false) {
                continue;
            }
            $binaryString .= str_pad(decbin($index), 5, '0', STR_PAD_LEFT);
        }

        $output = '';
        foreach (str_split($binaryString, 8) as $byte) {
            if (strlen($byte) === 8) {
                $output .= chr((int) bindec($byte));
            }
        }

        return $output;
    }
}
