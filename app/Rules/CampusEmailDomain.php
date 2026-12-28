<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validasi ketat bahwa email pekerja (mahasiswa) hanya boleh menggunakan domain .ac.id atau .edu.
 */
class CampusEmailDomain implements ValidationRule
{
    public const ALLOWED_DOMAIN_REGEX = '/^[a-z0-9-]+(\.[a-z0-9-]+)*\.(ac\.id|edu)$/i';

    public static function matches(string $email): bool
    {
        $normalized = mb_strtolower(trim($email));
        if (! filter_var($normalized, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $atPos = strrpos($normalized, '@');
        if ($atPos === false) {
            return false;
        }

        $domain = substr($normalized, $atPos + 1);

        return preg_match(self::ALLOWED_DOMAIN_REGEX, $domain) === 1;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! self::matches($value)) {
            $fail('Email pekerja (mahasiswa) wajib menggunakan domain kampus .ac.id atau .edu.');
        }
    }
}
