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

    /** @var array<string, array<string, string>> */
    private array $districtsCache = [];

    /** @var array<string, array<string, string>> */
    private array $villagesCache = [];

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
     * Daftar kecamatan untuk satu kota/kabupaten dari wilayah.id (code => name), urut abjad.
     *
     * @return array<string, string>
     */
    public function districts(?string $regencyInput, ?string $provinceInput = null): array
    {
        $regency = $this->resolveRegency($regencyInput, $provinceInput);
        if ($regency === null) {
            return [];
        }

        $code = $regency['code'];
        if (isset($this->districtsCache[$code])) {
            return $this->districtsCache[$code];
        }

        // Kode kota/kabupaten wilayah.id berupa "XX.YY" (mis. "32.73", "35.78").
        if (preg_match('/^\d{2}\.\d{2}$/', $code) !== 1) {
            return $this->districtsCache[$code] = [];
        }

        $cacheKey = "wilayah_id:districts:{$code}";
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && $cached !== []) {
            return $this->districtsCache[$code] = $cached;
        }

        $fetched = $this->fetchFromApi("/districts/{$code}.json");
        if ($fetched !== []) {
            Cache::put($cacheKey, $fetched, self::CACHE_TTL_SECONDS);
        }

        return $this->districtsCache[$code] = $fetched;
    }

    /**
     * Daftar desa/kelurahan untuk satu kecamatan dari wilayah.id (code => name), urut abjad.
     *
     * @return array<string, string>
     */
    public function villages(?string $districtInput, ?string $regencyInput = null, ?string $provinceInput = null): array
    {
        $district = $this->resolveDistrict($districtInput, $regencyInput, $provinceInput);
        if ($district === null) {
            return [];
        }

        $code = $district['code'];
        if (isset($this->villagesCache[$code])) {
            return $this->villagesCache[$code];
        }

        // Kode kecamatan wilayah.id berupa "XX.YY.ZZ" (mis. "35.78.09").
        if (preg_match('/^\d{2}\.\d{2}\.\d{2}$/', $code) !== 1) {
            return $this->villagesCache[$code] = [];
        }

        $cacheKey = "wilayah_id:villages:{$code}";
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && $cached !== []) {
            return $this->villagesCache[$code] = $cached;
        }

        $fetched = $this->fetchFromApi("/villages/{$code}.json");
        if ($fetched !== []) {
            Cache::put($cacheKey, $fetched, self::CACHE_TTL_SECONDS);
        }

        return $this->villagesCache[$code] = $fetched;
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
     * Format opsi kecamatan untuk response API JSON.
     *
     * @return array<int, array{code: string, value: string, name: string, label: string, kota: string}>
     */
    public function districtOptions(?string $regencyInput, ?string $provinceInput = null): array
    {
        $regency = $this->resolveRegency($regencyInput, $provinceInput);
        if ($regency === null) {
            return [];
        }

        return collect($this->districts($regency['code'], $regency['province_code']))
            ->map(fn (string $name, string $code) => [
                'code'  => (string) $code,
                'value' => (string) $code,
                'name'  => $name,
                'label' => $name,
                'kota'  => $regency['code'],
            ])
            ->values()
            ->all();
    }

    /**
     * Format opsi desa/kelurahan untuk response API JSON.
     *
     * @return array<int, array{code: string, value: string, name: string, label: string, kecamatan: string}>
     */
    public function villageOptions(?string $districtInput, ?string $regencyInput = null, ?string $provinceInput = null): array
    {
        $district = $this->resolveDistrict($districtInput, $regencyInput, $provinceInput);
        if ($district === null) {
            return [];
        }

        return collect($this->villages($district['code'], $district['regency_code'], $district['province_code']))
            ->map(fn (string $name, string $code) => [
                'code'      => (string) $code,
                'value'     => (string) $code,
                'name'      => $name,
                'label'     => $name,
                'kecamatan' => $district['code'],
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
     * Cari data kecamatan dari kode wilayah.id ("35.78.09"), nama ("Sukolilo"), atau slug.
     *
     * @return array{code: string, name: string, regency_code: string, province_code: string}|null
     */
    public function resolveDistrict(?string $districtInput, ?string $regencyInput = null, ?string $provinceInput = null): ?array
    {
        $raw = trim((string) $districtInput);
        if ($raw === '') {
            return null;
        }

        $regency = $this->resolveRegency($regencyInput, $provinceInput);
        if ($regency === null && preg_match('/^(\d{2}\.\d{2})\.\d{2}$/', $raw, $m) === 1) {
            $regency = $this->resolveRegency($m[1], $provinceInput);
        }

        if ($regency === null) {
            return null;
        }

        $districts = $this->districts($regency['code'], $regency['province_code']);
        if (array_key_exists($raw, $districts)) {
            return [
                'code'          => $raw,
                'name'          => $districts[$raw],
                'regency_code'  => $regency['code'],
                'province_code' => $regency['province_code'],
            ];
        }

        $inputSlug = Str::slug($raw);
        foreach ($districts as $code => $name) {
            if (Str::slug($name) === $inputSlug) {
                return [
                    'code'          => (string) $code,
                    'name'          => $name,
                    'regency_code'  => $regency['code'],
                    'province_code' => $regency['province_code'],
                ];
            }
        }

        return null;
    }

    /**
     * Cari data desa/kelurahan dari kode wilayah.id ("35.78.09.1001"), nama ("Keputih"), atau slug.
     *
     * @return array{code: string, name: string, district_code: string, regency_code: string, province_code: string}|null
     */
    public function resolveVillage(?string $villageInput, ?string $districtInput = null, ?string $regencyInput = null, ?string $provinceInput = null): ?array
    {
        $raw = trim((string) $villageInput);
        if ($raw === '') {
            return null;
        }

        $district = $this->resolveDistrict($districtInput, $regencyInput, $provinceInput);
        if ($district === null && preg_match('/^(\d{2}\.\d{2}\.\d{2})\.\d{4}$/', $raw, $m) === 1) {
            $district = $this->resolveDistrict($m[1], $regencyInput, $provinceInput);
        }

        if ($district === null) {
            return null;
        }

        $villages = $this->villages($district['code'], $district['regency_code'], $district['province_code']);
        if (array_key_exists($raw, $villages)) {
            return [
                'code'          => $raw,
                'name'          => $villages[$raw],
                'district_code' => $district['code'],
                'regency_code'  => $district['regency_code'],
                'province_code' => $district['province_code'],
            ];
        }

        $inputSlug = Str::slug($raw);
        foreach ($villages as $code => $name) {
            if (Str::slug($name) === $inputSlug) {
                return [
                    'code'          => (string) $code,
                    'name'          => $name,
                    'district_code' => $district['code'],
                    'regency_code'  => $district['regency_code'],
                    'province_code' => $district['province_code'],
                ];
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
