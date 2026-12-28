<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

/**
 * Memverifikasi keabsahan domain email kampus dengan langsung melakukan
 * HTTP probe ke endpoint SSO / domain resmi kampus masing-masing.
 */
class CampusDomainVerifierService
{
    /**
     * Pemetaan domain kampus ke URL SSO / verifikasi resmi masing-masing kampus.
     *
     * @var array<string, string>
     */
    private const CAMPUS_SSO_ENDPOINTS = [
        'telkomuniversity.ac.id' => 'https://sso.telkomuniversity.ac.id',
        'ui.ac.id'               => 'https://sso.ui.ac.id',
        'itb.ac.id'              => 'https://sso.itb.ac.id',
        'ugm.ac.id'              => 'https://sso.ugm.ac.id',
        'its.ac.id'              => 'https://my.its.ac.id',
        'unpad.ac.id'            => 'https://paus.unpad.ac.id',
        'undip.ac.id'            => 'https://sso.undip.ac.id',
        'ub.ac.id'               => 'https://iam.ub.ac.id',
        'unair.ac.id'            => 'https://cybercampus.unair.ac.id',
        'ipb.ac.id'              => 'https://sso.ipb.ac.id',
        'upi.ac.id'              => 'https://sso.upi.ac.id',
        'binus.ac.id'            => 'https://binus.ac.id',
        'uny.ac.id'              => 'https://sso.uny.ac.id',
        'uns.ac.id'              => 'https://sso.uns.ac.id',
        'unhas.ac.id'            => 'https://sso.unhas.ac.id',
        'usu.ac.id'              => 'https://sso.usu.ac.id',
    ];

    /**
     * Ekstrak root domain kampus dari alamat email mahasiswa.
     * Contoh: nama@student.telkomuniversity.ac.id -> telkomuniversity.ac.id
     */
    public function extractRootDomain(string $email): string
    {
        $normalized = mb_strtolower(trim($email));
        $domain = str_contains($normalized, '@')
            ? substr($normalized, strrpos($normalized, '@') + 1)
            : $normalized;

        return preg_replace('/^(student|students|mhs|mahasiswa|mail|apps|webmail|alumni)\./i', '', $domain) ?: $domain;
    }

    /**
     * Daftar kandidat URL verifikasi untuk domain kampus terkait (urutan prioritas).
     *
     * @return array<int, string>
     */
    public function candidateEndpoints(string $email): array
    {
        $rootDomain = $this->extractRootDomain($email);
        $candidates = [];

        if (isset(self::CAMPUS_SSO_ENDPOINTS[$rootDomain])) {
            $candidates[] = self::CAMPUS_SSO_ENDPOINTS[$rootDomain];
        } else {
            $candidates[] = 'https://sso.' . $rootDomain;
        }

        $rootUrl = 'https://' . $rootDomain;
        if (! in_array($rootUrl, $candidates, true)) {
            $candidates[] = $rootUrl;
        }

        return $candidates;
    }

    /**
     * Hit langsung domain verifikasi kampus masing-masing untuk memastikan domain kampus aktif & valid.
     *
     * @return array{
     *     email_domain: string,
     *     root_domain: string,
     *     verified_url: string,
     *     http_status: int,
     *     verified_at: string
     * }
     *
     * @throws ValidationException
     */
    public function verify(string $email): array
    {
        $normalized = mb_strtolower(trim($email));
        $emailDomain = str_contains($normalized, '@')
            ? substr($normalized, strrpos($normalized, '@') + 1)
            : '';
        $rootDomain = $this->extractRootDomain($normalized);

        if ($emailDomain === '' || $rootDomain === '') {
            throw ValidationException::withMessages([
                'campus_email' => 'Domain email kampus tidak valid.',
            ]);
        }

        $candidates = $this->candidateEndpoints($normalized);
        $timeout = (int) config('services.campus_sso.verify_timeout', 5);

        foreach ($candidates as $url) {
            $status = $this->probeEndpoint($url, $timeout);

            if ($status !== null && $status >= 200 && $status < 500) {
                return [
                    'email_domain' => $emailDomain,
                    'root_domain'  => $rootDomain,
                    'verified_url' => $url,
                    'http_status'  => $status,
                    'verified_at'  => now()->toIso8601String(),
                ];
            }
        }

        throw ValidationException::withMessages([
            'campus_email' => "Domain verifikasi kampus ({$rootDomain}) tidak dapat dijangkau atau tidak merespons. Pastikan Anda menggunakan email kampus resmi yang aktif.",
        ]);
    }

    /**
     * Lakukan HTTP probe ringan ke endpoint verifikasi kampus (tanpa mengikuti redirect berulang).
     */
    private function probeEndpoint(string $url, int $timeout): ?int
    {
        try {
            $response = Http::timeout($timeout)
                ->withOptions([
                    'allow_redirects' => false,
                    'verify'          => (bool) config('services.campus_sso.verify_ssl', true),
                ])
                ->withHeaders([
                    'User-Agent' => 'MABU-Campus-SSO-Verifier/1.0',
                    'Accept'     => 'text/html,application/json,*/*',
                ])
                ->head($url);

            // Sebagian server SSO kampus menolak HEAD (405/501) -> coba GET ringan
            if (in_array($response->status(), [405, 501], true)) {
                $response = Http::timeout($timeout)
                    ->withOptions([
                        'allow_redirects' => false,
                        'verify'          => (bool) config('services.campus_sso.verify_ssl', true),
                    ])
                    ->withHeaders([
                        'User-Agent' => 'MABU-Campus-SSO-Verifier/1.0',
                        'Accept'     => 'text/html,application/json,*/*',
                    ])
                    ->get($url);
            }

            return $response->status();
        } catch (ConnectionException) {
            return null;
        } catch (\Throwable) {
            return null;
        }
    }
}
