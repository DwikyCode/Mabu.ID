<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Integrasi public API wilayah Indonesia (https://wilayah.id/) untuk
 * daftar Provinsi dan Kota/Kabupaten, dengan cache dan fallback lokal.
 */
class WilayahIdService
{
    public const BASE_URL = 'https://wilayah.id/api';

    private const CACHE_TTL_SECONDS = 86400; // 24 jam
    private const HTTP_TIMEOUT_SECONDS = 5;

    /** @var array<string, string>|null */
    private ?array $provincesCache = null;

    /** @var array<string, array<string, string>> */
    private array $regenciesCache = [];

    /**
     * Daftar seluruh provinsi dari wilayah.id (code => name), urut abjad.
     *
     * @return array<string, string>
     */
    public function provinces(): array
    {
        if ($this->provincesCache !== null) {
            return $this->provincesCache;
        }

        $cached = Cache::get('wilayah_id:provinces');
        if (is_array($cached) && $cached !== []) {
            return $this->provincesCache = $cached;
        }

        $fetched = $this->fetchFromApi('/provinces.json');
        if ($fetched !== []) {
            Cache::put('wilayah_id:provinces', $fetched, self::CACHE_TTL_SECONDS);

            return $this->provincesCache = $fetched;
        }

        return $this->provincesCache = $this->fallbackProvinces();
    }

    /**
     * Daftar kota/kabupaten untuk satu provinsi dari wilayah.id (code => name), urut abjad.
     *
     * @return array<string, string>
     */
    public function regencies(?string $provinceInput): array
    {
        $code = $this->resolveProvinceCode($provinceInput);
        if ($code === null) {
            return [];
        }

        if (isset($this->regenciesCache[$code])) {
            return $this->regenciesCache[$code];
        }

        // Kode provinsi wilayah.id berupa 2 digit (mis. "32", "35").
        if (preg_match('/^\d{2}$/', $code) === 1) {
            $cacheKey = "wilayah_id:regencies:{$code}";
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && $cached !== []) {
                return $this->regenciesCache[$code] = $cached;
            }

            $fetched = $this->fetchFromApi("/regencies/{$code}.json");
            if ($fetched !== []) {
                Cache::put($cacheKey, $fetched, self::CACHE_TTL_SECONDS);

                return $this->regenciesCache[$code] = $fetched;
            }
        }

        return $this->regenciesCache[$code] = $this->fallbackRegencies($code);
    }

    /**
     * Format opsi provinsi untuk response API JSON.
     *
     * @return array<int, array{code: string, value: string, name: string, label: string}>
     */
    public function provinceOptions(): array
    {
        return collect($this->provinces())
            ->map(fn (string $name, string $code) => [
                'code'  => (string) $code,
                'value' => (string) $code,
                'name'  => $name,
                'label' => $name,
            ])
            ->values()
            ->all();
    }

    /**
     * Format opsi kota/kabupaten untuk response API JSON.
     *
     * @return array<int, array{code: string, value: string, name: string, label: string, provinsi: string}>
     */
    public function regencyOptions(?string $provinceInput): array
    {
        $provinceCode = $this->resolveProvinceCode($provinceInput);
        if ($provinceCode === null) {
            return [];
        }

        return collect($this->regencies($provinceCode))
            ->map(fn (string $name, string $code) => [
                'code'     => (string) $code,
                'value'    => (string) $code,
                'name'     => $name,
                'label'    => $name,
                'provinsi' => $provinceCode,
            ])
            ->values()
            ->all();
    }

    /**
     * Terima kode wilayah.id ("35"), nama ("Jawa Timur"), atau slug ("jawa-timur"),
     * kembalikan kode provinsi yang valid.
     */
    public function resolveProvinceCode(?string $input): ?string
    {
        $raw = trim((string) $input);
        if ($raw === '') {
            return null;
        }

        $provinces = $this->provinces();
        if (array_key_exists($raw, $provinces)) {
            return $raw;
        }

        $slug = Str::slug($raw);
        foreach ($provinces as $code => $name) {
            if (Str::slug($name) === $slug) {
                return (string) $code;
            }
        }

        return null;
    }

    /**
     * Kembalikan nama provinsi berdasarkan kode/slug/nama.
     */
    public function provinceName(?string $input): ?string
    {
        $code = $this->resolveProvinceCode($input);
        if ($code === null) {
            return null;
        }

        return $this->provinces()[$code] ?? null;
    }

    /**
     * Cari data kota/kabupaten dari kode wilayah.id ("35.78"), nama ("Kota Surabaya"),
     * atau slug ("surabaya").
     *
     * @return array{code: string, name: string, base_name: string, province_code: string}|null
     */
    public function resolveRegency(?string $cityInput, ?string $provinceInput = null): ?array
    {
        $raw = trim((string) $cityInput);
        if ($raw === '') {
            return null;
        }

        // Jika kode wilayah.id (contoh: "35.78"), provinsi bisa langsung diambil dari 2 digit pertama.
        $provinceCode = $this->resolveProvinceCode($provinceInput);
        if ($provinceCode === null && preg_match('/^(\d{2})\.\d{2}$/', $raw, $m) === 1) {
            $provinceCode = $this->resolveProvinceCode($m[1]);
        }

        if ($provinceCode !== null) {
            $match = $this->findRegencyInProvince($raw, $provinceCode);
            if ($match !== null) {
                return $match;
            }
        }

        // Fallback: cari di daftar lokal config/lokasi.php (berguna saat input slug seperti "surabaya" tanpa provinsi).
        $slug = Str::slug($this->stripAdminPrefix($raw));
        foreach (config('lokasi.provinsi', []) as $provSlug => $prov) {
            foreach ($prov['kota'] ?? [] as $kotaName) {
                if (Str::slug($kotaName) === $slug) {
                    $resolvedProvCode = $this->resolveProvinceCode($prov['label']) ?? $provSlug;

                    return [
                        'code'          => Str::slug($kotaName),
                        'name'          => $kotaName,
                        'base_name'     => $this->stripAdminPrefix($kotaName),
                        'province_code' => $resolvedProvCode,
                    ];
                }
            }
        }

        return null;
    }

    /**
     * Hapus awalan administratif ("Kota ", "Kabupaten ", "Kota Administrasi ", dll.)
     * agar nama kota cocok dengan teks bebas di kolom `location` lowongan.
     */
    public function stripAdminPrefix(string $name): string
    {
        $cleaned = preg_replace(
            '/^(kota\s+administrasi|kabupaten\s+administrasi|kota|kabupaten|kab\.?)\s+/iu',
            '',
            trim($name)
        );

        return trim($cleaned ?: $name);
    }

    /**
     * @return array{code: string, name: string, base_name: string, province_code: string}|null
     */
    private function findRegencyInProvince(string $raw, string $provinceCode): ?array
    {
        $regencies = $this->regencies($provinceCode);
        if (array_key_exists($raw, $regencies)) {
            $name = $regencies[$raw];

            return [
                'code'          => $raw,
                'name'          => $name,
                'base_name'     => $this->stripAdminPrefix($name),
                'province_code' => $provinceCode,
            ];
        }

        $inputSlug = Str::slug($raw);
        $inputBaseSlug = Str::slug($this->stripAdminPrefix($raw));

        // Utamakan kecocokan nama lengkap, lalu kecocokan nama dasar tanpa awalan.
        foreach ($regencies as $code => $name) {
            if (Str::slug($name) === $inputSlug) {
                return [
                    'code'          => (string) $code,
                    'name'          => $name,
                    'base_name'     => $this->stripAdminPrefix($name),
                    'province_code' => $provinceCode,
                ];
            }
        }

        foreach ($regencies as $code => $name) {
            if (Str::slug($this->stripAdminPrefix($name)) === $inputBaseSlug) {
                return [
                    'code'          => (string) $code,
                    'name'          => $name,
                    'base_name'     => $this->stripAdminPrefix($name),
                    'province_code' => $provinceCode,
                ];
            }
        }

        return null;
    }

    /**
     * Panggil endpoint JSON wilayah.id dan ubah menjadi pasangan [code => name] urut abjad.
     *
     * @return array<string, string>
     */
    private function fetchFromApi(string $path): array
    {
        try {
            $response = Http::baseUrl(self::BASE_URL)
                ->acceptJson()
                ->timeout(self::HTTP_TIMEOUT_SECONDS)
                ->get($path);

            if (! $response->successful()) {
                return [];
            }

            $rows = $response->json('data');
            if (! is_array($rows)) {
                return [];
            }

            $map = [];
            foreach ($rows as $row) {
                if (isset($row['code'], $row['name']) && is_string($row['name']) && trim($row['name']) !== '') {
                    $map[(string) $row['code']] = trim($row['name']);
                }
            }

            asort($map, SORT_NATURAL | SORT_FLAG_CASE);

            return $map;
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * @return array<string, string>
     */
    private function fallbackProvinces(): array
    {
        $map = collect(config('lokasi.provinsi', []))
            ->map(fn (array $prov) => $prov['label'])
            ->all();

        asort($map, SORT_NATURAL | SORT_FLAG_CASE);

        return $map;
    }

    /**
     * @return array<string, string>
     */
    private function fallbackRegencies(string $provinceCode): array
    {
        $provinceName = $this->provinces()[$provinceCode] ?? $provinceCode;
        $targetSlug = Str::slug($provinceName);

        foreach (config('lokasi.provinsi', []) as $slug => $prov) {
            if ($slug === $provinceCode || Str::slug($prov['label']) === $targetSlug) {
                $map = [];
                foreach ($prov['kota'] ?? [] as $kota) {
                    $map[Str::slug($kota)] = $kota;
                }
                asort($map, SORT_NATURAL | SORT_FLAG_CASE);

                return $map;
            }
        }

        return [];
    }
}
