<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Mengelola integrasi resmi SSO Kampus (OAuth2 / OIDC) dengan mengarahkan
 * mahasiswa langsung ke website SSO resmi kampus masing-masing.
 */
class CampusSsoService
{
    public const SESSION_STATE_KEY = 'campus_sso.oauth_state';
    public const SESSION_INTENT_KEY = 'campus_sso.oauth_intent';
    public const SESSION_CAMPUS_DOMAIN_KEY = 'campus_sso.oauth_campus_domain';
    public const SESSION_VERIFIED_KEY = 'campus_sso.verified_identity';

    public function providerName(): string
    {
        return (string) config('services.campus_sso.provider_name', 'SSO Kampus Resmi');
    }

    /**
     * @return array<int, string>
     */
    public function allowedDomains(): array
    {
        $domains = config('services.campus_sso.allowed_domains', ['.ac.id', '.edu']);

        return array_values(array_filter(array_map(
            fn ($d) => mb_strtolower(trim((string) $d)),
            is_array($domains) ? $domains : []
        )));
    }

    /**
     * Daftar kampus yang terdaftar untuk pilihan cepat di form verifikasi.
     *
     * @return array<string, array<string, mixed>>
     */
    public function configuredCampuses(): array
    {
        $campuses = config('services.campus_sso.campuses', []);

        return is_array($campuses) ? $campuses : [];
    }

    /**
     * Ekstrak root domain kampus dari alamat email mahasiswa.
     */
    public function extractRootDomain(string $emailOrDomain): string
    {
        $normalized = mb_strtolower(trim($emailOrDomain));
        $domain = str_contains($normalized, '@')
            ? substr($normalized, strrpos($normalized, '@') + 1)
            : $normalized;

        return preg_replace('/^(student|students|mhs|mahasiswa|mail|apps|webmail|alumni)\./i', '', $domain) ?: $domain;
    }

    /**
     * Validasi apakah email termasuk domain akademik kampus yang diizinkan.
     */
    public function isAllowedCampusEmail(string $email): bool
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
        if ($domain === '' || ! str_contains($domain, '.')) {
            return false;
        }

        return $this->isAllowedCampusDomain($domain);
    }

    /**
     * Validasi apakah domain termasuk domain akademik resmi (.ac.id / .edu / terdaftar).
     */
    public function isAllowedCampusDomain(string $domain): bool
    {
        $normalized = mb_strtolower(trim($domain));
        if ($normalized === '' || ! str_contains($normalized, '.')) {
            return false;
        }

        foreach ($this->allowedDomains() as $allowed) {
            if ($allowed === '') {
                continue;
            }

            if (str_starts_with($allowed, '.')) {
                if (str_ends_with($normalized, $allowed) && strlen($normalized) > strlen($allowed)) {
                    return true;
                }
            } elseif ($normalized === $allowed || str_ends_with($normalized, '.' . $allowed)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Deteksi nama kampus dari domain/email mahasiswa.
     */
    public function detectCampusFromEmail(string $emailOrDomain): string
    {
        $rootDomain = $this->extractRootDomain($emailOrDomain);
        $campuses = $this->configuredCampuses();

        if (isset($campuses[$rootDomain]['name'])) {
            return (string) $campuses[$rootDomain]['name'];
        }

        $clean = preg_replace('/\.(ac\.id|edu|edu\.id)$/i', '', $rootDomain) ?: $rootDomain;
        $label = str_replace(['-', '_', '.'], ' ', $clean);

        return Str::title(trim($label)) ?: 'Perguruan Tinggi Terverifikasi';
    }

    /**
     * Resolusi konfigurasi endpoint SSO resmi milik kampus tertentu berdasarkan domain.
     *
     * @return array{
     *     domain: string,
     *     name: string,
     *     authorize_url: string,
     *     token_url: string,
     *     userinfo_url: string,
     *     client_id: string,
     *     client_secret: string
     * }
     */
    public function resolveCampusConfig(?string $emailOrDomain = null): array
    {
        $campuses = $this->configuredCampuses();
        $rootDomain = filled($emailOrDomain) ? $this->extractRootDomain((string) $emailOrDomain) : '';

        if ($rootDomain !== '' && isset($campuses[$rootDomain])) {
            $cfg = $campuses[$rootDomain];

            return [
                'domain'        => $rootDomain,
                'name'          => (string) ($cfg['name'] ?? $this->detectCampusFromEmail($rootDomain)),
                'authorize_url' => (string) ($cfg['authorize_url'] ?? 'https://sso.' . $rootDomain),
                'token_url'     => (string) ($cfg['token_url'] ?? 'https://sso.' . $rootDomain . '/oauth/token'),
                'userinfo_url'  => (string) ($cfg['userinfo_url'] ?? 'https://sso.' . $rootDomain . '/oauth/userinfo'),
                'client_id'     => (string) ($cfg['client_id'] ?? config('services.campus_sso.client_id', '')),
                'client_secret' => (string) ($cfg['client_secret'] ?? config('services.campus_sso.client_secret', '')),
            ];
        }

        // Jika kampus belum ada di pemetaan tapi domain valid (.ac.id / .edu), arahkan ke https://sso.{rootDomain}
        if ($rootDomain !== '') {
            return [
                'domain'        => $rootDomain,
                'name'          => $this->detectCampusFromEmail($rootDomain),
                'authorize_url' => 'https://sso.' . $rootDomain,
                'token_url'     => 'https://sso.' . $rootDomain . '/oauth/token',
                'userinfo_url'  => 'https://sso.' . $rootDomain . '/oauth/userinfo',
                'client_id'     => (string) config('services.campus_sso.client_id', ''),
                'client_secret' => (string) config('services.campus_sso.client_secret', ''),
            ];
        }

        // Fallback ke konfigurasi global CAMPUS_SSO_AUTHORIZE_URL jika diset di .env
        $globalAuthorize = (string) config('services.campus_sso.authorize_url', '');

        return [
            'domain'        => '',
            'name'          => $this->providerName(),
            'authorize_url' => $globalAuthorize,
            'token_url'     => (string) config('services.campus_sso.token_url', ''),
            'userinfo_url'  => (string) config('services.campus_sso.userinfo_url', ''),
            'client_id'     => (string) config('services.campus_sso.client_id', ''),
            'client_secret' => (string) config('services.campus_sso.client_secret', ''),
        ];
    }

    /**
     * Bangun URL redirect langsung ke website SSO resmi kampus masing-masing.
     * Parameter OAuth2/OIDC hanya dikirim jika client_id resmi sudah dikonfigurasi,
     * agar portal SSO kampus tidak menolak permintaan dengan error invalid_client.
     */
    public function buildOfficialCampusRedirectUrl(string $state, string $emailOrDomain, ?string $emailHint = null): string
    {
        $campusConfig = $this->resolveCampusConfig($emailOrDomain);
        $baseUrl = rtrim($campusConfig['authorize_url'], '?');

        if (blank($campusConfig['client_id'])) {
            return $baseUrl;
        }

        $query = array_filter([
            'client_id'     => $campusConfig['client_id'],
            'redirect_uri'  => route('sso.campus.callback'),
            'response_type' => 'code',
            'scope'         => config('services.campus_sso.scopes', 'openid profile email'),
            'state'         => $state,
            'login_hint'    => $emailHint,
        ], fn ($v) => $v !== null && $v !== '');

        $separator = str_contains($baseUrl, '?') ? '&' : '?';

        return $baseUrl . $separator . http_build_query($query);
    }

    /**
     * Tukarkan authorization code dari callback website SSO resmi kampus menjadi identitas mahasiswa.
     *
     * @return array<string, mixed>
     *
     * @throws ValidationException
     */
    public function exchangeCodeForIdentity(string $code, ?string $campusDomain = null): array
    {
        $campusConfig = $this->resolveCampusConfig($campusDomain);

        if (blank($campusConfig['token_url']) || blank($campusConfig['userinfo_url'])) {
            throw ValidationException::withMessages([
                'sso' => 'Endpoint token/userinfo SSO kampus belum dikonfigurasi.',
            ]);
        }

        $tokenResponse = Http::asForm()
            ->timeout(15)
            ->post($campusConfig['token_url'], [
                'grant_type'    => 'authorization_code',
                'code'          => $code,
                'redirect_uri'  => route('sso.campus.callback'),
                'client_id'     => $campusConfig['client_id'],
                'client_secret' => $campusConfig['client_secret'],
            ]);

        if (! $tokenResponse->successful() || blank($tokenResponse->json('access_token'))) {
            throw ValidationException::withMessages([
                'sso' => "Gagal menukar token otorisasi dengan server SSO resmi {$campusConfig['name']}.",
            ]);
        }

        $userInfoResponse = Http::withToken((string) $tokenResponse->json('access_token'))
            ->timeout(15)
            ->get($campusConfig['userinfo_url']);

        if (! $userInfoResponse->successful()) {
            throw ValidationException::withMessages([
                'sso' => "Gagal mengambil data profil mahasiswa dari server SSO resmi {$campusConfig['name']}.",
            ]);
        }

        $claims = $userInfoResponse->json();
        $email = mb_strtolower(trim((string) ($claims['email'] ?? '')));
        $subject = (string) ($claims['sub'] ?? $claims['id'] ?? '');

        $identity = [
            'provider'       => 'campus_sso_official',
            'provider_name'  => $campusConfig['name'],
            'sso_id'         => $subject !== '' ? 'oidc:' . $subject : 'oidc:' . hash('sha256', $email),
            'email'          => $email,
            'name'           => trim((string) ($claims['name'] ?? $claims['given_name'] ?? 'Mahasiswa')),
            'nim'            => trim((string) ($claims['nim'] ?? $claims['student_id'] ?? $claims['preferred_username'] ?? '')),
            'campus'         => trim((string) ($claims['campus'] ?? $claims['organization'] ?? '')) ?: $this->detectCampusFromEmail($email),
            'major'          => filled($claims['major'] ?? $claims['department'] ?? null) ? trim((string) ($claims['major'] ?? $claims['department'])) : null,
            'root_domain'    => $this->extractRootDomain($email),
            'verified_url'   => $campusConfig['authorize_url'],
            'student_status' => mb_strtolower((string) ($claims['student_status'] ?? 'active')),
            'verified_at'    => now()->toIso8601String(),
        ];

        return $this->validateIdentityPayload($identity);
    }

    /**
     * Simpan identitas SSO yang sudah terverifikasi ke session (berlaku 30 menit).
     *
     * @param  array<string, mixed>  $identity
     */
    public function storeVerifiedIdentity(Request $request, array $identity): void
    {
        $identity['expires_at'] = now()->addMinutes(30)->toIso8601String();
        $request->session()->put(self::SESSION_VERIFIED_KEY, $identity);
    }

    /**
     * Ambil identitas SSO terverifikasi dari session jika masih berlaku.
     *
     * @return array<string, mixed>|null
     */
    public function getVerifiedIdentity(Request $request): ?array
    {
        $identity = $request->session()->get(self::SESSION_VERIFIED_KEY);
        if (! is_array($identity) || empty($identity['email'])) {
            return null;
        }

        if (! empty($identity['expires_at']) && now()->greaterThan($identity['expires_at'])) {
            $this->clearVerifiedIdentity($request);

            return null;
        }

        return $identity;
    }

    public function clearVerifiedIdentity(Request $request): void
    {
        $request->session()->forget([
            self::SESSION_VERIFIED_KEY,
            self::SESSION_STATE_KEY,
            self::SESSION_INTENT_KEY,
            self::SESSION_CAMPUS_DOMAIN_KEY,
        ]);
    }

    /**
     * @param  array<string, mixed>  $identity
     * @return array<string, mixed>
     *
     * @throws ValidationException
     */
    private function validateIdentityPayload(array $identity): array
    {
        $email = mb_strtolower(trim((string) ($identity['email'] ?? '')));

        if (! $this->isAllowedCampusEmail($email)) {
            throw ValidationException::withMessages([
                'sso' => 'Email yang dikembalikan oleh SSO bukan email kampus resmi (contoh: @student.telkomuniversity.ac.id atau domain .ac.id/.edu).',
            ]);
        }

        if (($identity['student_status'] ?? 'active') !== 'active') {
            throw ValidationException::withMessages([
                'sso' => 'Status kemahasiswaan Anda tidak aktif pada SSO Kampus. Hanya mahasiswa aktif yang dapat mendaftar.',
            ]);
        }

        $identity['email'] = $email;

        return $identity;
    }
}
