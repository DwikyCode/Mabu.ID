<?php

namespace App\Services;

use App\Models\JobPosting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Menyaring lowongan berdasarkan provinsi/kota dari API wilayah.id.
 * Prioritas pencocokan:
 * 1. Kolom terstruktur `province_code` / `regency_code` pada `job_postings`
 * 2. Fallback ke `province_code` / `regency_code` pada `usaha` perusahaan
 * 3. Fallback pencocokan teks bebas `location` / `usaha.alamat` untuk data lama
 */
class JobRegionService
{
    /** @var array<int, array{kota: string, kota_label: string, provinsi: string, pattern: string}>|null */
    private ?array $cityIndex = null;

    /** @var array<int, array{provinsi: string, pattern: string}>|null */
    private ?array $provinceIndex = null;

    public function __construct(private readonly WilayahIdService $wilayah)
    {
    }

    public function wilayah(): WilayahIdService
    {
        return $this->wilayah;
    }

    /**
     * Daftar seluruh provinsi dari wilayah.id (code => name).
     *
     * @return array<string, string>
     */
    public function availableProvinces(): array
    {
        return $this->wilayah->provinces();
    }

    /**
     * Daftar kota/kabupaten dari wilayah.id untuk provinsi terpilih (code => name).
     *
     * @return array<string, string>
     */
    public function availableCities(?string $provinsi = null): array
    {
        return $this->wilayah->regencies($provinsi);
    }

    /**
     * Daftar kecamatan dari wilayah.id untuk kota/kabupaten terpilih (code => name).
     *
     * @return array<string, string>
     */
    public function availableDistricts(?string $kota = null, ?string $provinsi = null): array
    {
        return $this->wilayah->districts($kota, $provinsi);
    }

    /**
     * Daftar desa/kelurahan dari wilayah.id untuk kecamatan terpilih (code => name).
     *
     * @return array<string, string>
     */
    public function availableVillages(?string $kecamatan = null, ?string $kota = null, ?string $provinsi = null): array
    {
        return $this->wilayah->villages($kecamatan, $kota, $provinsi);
    }

    /**
     * Opsi provinsi dari wilayah.id untuk endpoint API JSON.
     *
     * @return array<int, array{code: string, value: string, name: string, label: string}>
     */
    public function provinceOptions(): array
    {
        return $this->wilayah->provinceOptions();
    }

    /**
     * Opsi kota/kabupaten dari wilayah.id untuk endpoint API JSON.
     *
     * @return array<int, array{code: string, value: string, name: string, label: string, provinsi: string}>
     */
    public function cityOptions(?string $provinsi = null): array
    {
        return $this->wilayah->regencyOptions($provinsi);
    }

    /**
     * Opsi kecamatan dari wilayah.id untuk endpoint API JSON.
     *
     * @return array<int, array{code: string, value: string, name: string, label: string, kota: string}>
     */
    public function districtOptions(?string $kota = null, ?string $provinsi = null): array
    {
        return $this->wilayah->districtOptions($kota, $provinsi);
    }

    /**
     * Opsi desa/kelurahan dari wilayah.id untuk endpoint API JSON.
     *
     * @return array<int, array{code: string, value: string, name: string, label: string, kecamatan: string}>
     */
    public function villageOptions(?string $kecamatan = null, ?string $kota = null, ?string $provinsi = null): array
    {
        return $this->wilayah->villageOptions($kecamatan, $kota, $provinsi);
    }

    /**
     * Kenali provinsi & kota dari teks lokasi lowongan (untuk metadata API).
     *
     * @return array{provinsi: string, kota: string|null}|null
     */
    public function detect(?string $location): ?array
    {
        $location = trim((string) $location);
        if ($location === '') {
            return null;
        }

        $best = null;
        foreach ($this->cityIndex() as $city) {
            if (! preg_match_all($city['pattern'], $location, $matches, PREG_OFFSET_CAPTURE)) {
                continue;
            }

            foreach ($matches[0] as [$text, $offset]) {
                $end = $offset + strlen($text);
                $length = strlen($text);

                if ($best === null || $end > $best['end'] || ($end === $best['end'] && $length > $best['length'])) {
                    $best = ['end' => $end, 'length' => $length, 'provinsi' => $city['provinsi'], 'kota' => $city['kota']];
                }
            }
        }

        if ($best !== null) {
            return ['provinsi' => $best['provinsi'], 'kota' => $best['kota']];
        }

        foreach ($this->provinceIndex() as $province) {
            if (preg_match($province['pattern'], $location)) {
                return ['provinsi' => $province['provinsi'], 'kota' => null];
            }
        }

        return null;
    }

    /**
     * Batasi query hanya ke lowongan yang lokasinya berada di provinsi/kota/kecamatan/desa terpilih.
     * Mendukung kode wilayah.id ("35", "35.78", "35.78.09", "35.78.09.1001"), nama,
     * maupun slug ("jawa-timur", "surabaya").
     *
     * Nilai yang tidak dikenali menghasilkan daftar kosong supaya lokasi lain tidak bocor.
     */
    public function applyRegionFilter(
        Builder $query,
        ?string $provinsi,
        ?string $kota,
        ?string $kecamatan = null,
        ?string $desa = null,
    ): void {
        $hasProvinsi = filled($provinsi);
        $hasKota = filled($kota);
        $hasKecamatan = filled($kecamatan);
        $hasDesa = filled($desa);

        if (! $hasProvinsi && ! $hasKota && ! $hasKecamatan && ! $hasDesa) {
            return;
        }

        $provinceCode = $hasProvinsi ? $this->wilayah->resolveProvinceCode($provinsi) : null;
        $regency = $hasKota ? $this->wilayah->resolveRegency($kota, $provinceCode) : null;
        $district = $hasKecamatan
            ? $this->wilayah->resolveDistrict($kecamatan, $regency['code'] ?? $kota, $provinceCode)
            : null;
        $village = $hasDesa
            ? $this->wilayah->resolveVillage($desa, $district['code'] ?? $kecamatan, $regency['code'] ?? $kota, $provinceCode)
            : null;

        if (
            ($hasProvinsi && $provinceCode === null) ||
            ($hasKota && $regency === null) ||
            ($hasKecamatan && $district === null) ||
            ($hasDesa && $village === null)
        ) {
            $query->whereRaw('1 = 0');

            return;
        }

        if ($provinceCode !== null && $regency !== null && $regency['province_code'] !== $provinceCode) {
            $query->whereRaw('1 = 0');

            return;
        }

        if ($district !== null) {
            if ($provinceCode !== null && $district['province_code'] !== $provinceCode) {
                $query->whereRaw('1 = 0');

                return;
            }
            if ($regency !== null && $district['regency_code'] !== $regency['code']) {
                $query->whereRaw('1 = 0');

                return;
            }
        }

        if ($village !== null) {
            if ($provinceCode !== null && $village['province_code'] !== $provinceCode) {
                $query->whereRaw('1 = 0');

                return;
            }
            if ($regency !== null && $village['regency_code'] !== $regency['code']) {
                $query->whereRaw('1 = 0');

                return;
            }
            if ($district !== null && $village['district_code'] !== $district['code']) {
                $query->whereRaw('1 = 0');

                return;
            }
        }

        $targetProvinceCode = $provinceCode
            ?? $regency['province_code']
            ?? $district['province_code']
            ?? $village['province_code'];
        $provinceName = $this->wilayah->provinceName($targetProvinceCode) ?? '';
        $provinceRegencies = $this->wilayah->regencies($targetProvinceCode);

        $candidates = $this->publishedJobRegionRecords();

        if ($village !== null) {
            $targetRegency = $regency ?? $this->wilayah->resolveRegency($village['regency_code'], $targetProvinceCode);
            $siblingBaseNames = $targetRegency !== null
                ? $this->buildSiblingBaseNames($provinceRegencies, $targetRegency['base_name'])
                : [];
            $villagePattern = $this->wordPattern($village['name']);

            $ids = $candidates
                ->filter(function (array $record) use ($village, $targetRegency, $siblingBaseNames, $villagePattern) {
                    if ($record['regency_code'] !== null && $record['regency_code'] !== $village['regency_code']) {
                        return false;
                    }
                    if ($record['province_code'] !== null && $record['province_code'] !== $village['province_code']) {
                        return false;
                    }
                    if ($record['text'] === '' || preg_match($villagePattern, $record['text']) !== 1) {
                        return false;
                    }
                    if ($record['regency_code'] === null && $targetRegency !== null) {
                        // Jika teks menyebut kota lain dalam provinsi, hindari kecocokan nama desa yang sama di kota lain.
                        $mentionsAnotherRegency = $this->mentionsDifferentRegency($record['text'], $targetRegency, $siblingBaseNames);
                        if ($mentionsAnotherRegency) {
                            return false;
                        }
                    }

                    return true;
                })
                ->keys()
                ->all();

            $query->whereKey($ids);

            return;
        }

        if ($district !== null) {
            $targetRegency = $regency ?? $this->wilayah->resolveRegency($district['regency_code'], $targetProvinceCode);
            $siblingBaseNames = $targetRegency !== null
                ? $this->buildSiblingBaseNames($provinceRegencies, $targetRegency['base_name'])
                : [];

            $patterns = [$this->wordPattern($district['name'])];
            foreach ($this->wilayah->villages($district['code'], $district['regency_code'], $targetProvinceCode) as $villageName) {
                $patterns[] = $this->wordPattern($villageName);
            }
            $patterns = array_values(array_unique($patterns));

            $ids = $candidates
                ->filter(function (array $record) use ($district, $targetRegency, $siblingBaseNames, $patterns) {
                    if ($record['regency_code'] !== null && $record['regency_code'] !== $district['regency_code']) {
                        return false;
                    }
                    if ($record['province_code'] !== null && $record['province_code'] !== $district['province_code']) {
                        return false;
                    }
                    if ($record['text'] === '') {
                        return false;
                    }
                    if ($record['regency_code'] === null && $targetRegency !== null) {
                        if ($this->mentionsDifferentRegency($record['text'], $targetRegency, $siblingBaseNames)) {
                            return false;
                        }
                    }

                    foreach ($patterns as $pattern) {
                        if (preg_match($pattern, $record['text']) === 1) {
                            return true;
                        }
                    }

                    return false;
                })
                ->keys()
                ->all();

            $query->whereKey($ids);

            return;
        }

        if ($regency !== null) {
            $siblingBaseNames = $this->buildSiblingBaseNames($provinceRegencies, $regency['base_name']);

            $ids = $candidates
                ->filter(function (array $record) use ($regency, $siblingBaseNames) {
                    // 1 & 2. Jika kode kota/kabupaten sudah tersimpan di lowongan atau usaha, cocokan langsung.
                    if ($record['regency_code'] !== null) {
                        return $record['regency_code'] === $regency['code'];
                    }

                    // Jika provinsi sudah tersimpan tetapi berbeda dari provinsi kota yang dicari, langsung tolak.
                    if ($record['province_code'] !== null && $record['province_code'] !== $regency['province_code']) {
                        return false;
                    }

                    // 3. Fallback teks bebas untuk data lama yang belum punya kode wilayah.id.
                    return $record['text'] !== '' && $this->matchesRegency($record['text'], $regency, $siblingBaseNames);
                })
                ->keys()
                ->all();

            $query->whereKey($ids);

            return;
        }

        $patterns = [];
        if ($provinceName !== '') {
            $patterns[] = $this->wordPattern($provinceName);
        }
        foreach ($provinceRegencies as $regencyName) {
            $base = $this->wilayah->stripAdminPrefix($regencyName);
            $patterns[] = $this->wordPattern($base);
        }
        $patterns = array_values(array_unique($patterns));

        $ids = $candidates
            ->filter(function (array $record) use ($targetProvinceCode, $patterns) {
                // 1 & 2. Jika kode provinsi sudah tersimpan di lowongan atau usaha, cocokan langsung.
                if ($record['province_code'] !== null) {
                    return $record['province_code'] === $targetProvinceCode;
                }

                // 3. Fallback teks bebas untuk data lama yang belum punya kode wilayah.id.
                if ($record['text'] === '') {
                    return false;
                }

                foreach ($patterns as $pattern) {
                    if (preg_match($pattern, $record['text']) === 1) {
                        return true;
                    }
                }

                return false;
            })
            ->keys()
            ->all();

        $query->whereKey($ids);
    }

    /**
     * Metadata wilayah & teks lokasi untuk semua lowongan aktif.
     *
     * @return Collection<int, array{province_code: string|null, regency_code: string|null, text: string}>
     */
    private function publishedJobRegionRecords(): Collection
    {
        return JobPosting::query()
            ->published()
            ->with('user.usaha:id,user_id,alamat,province_code,regency_code')
            ->get(['id', 'user_id', 'location', 'province_code', 'regency_code'])
            ->mapWithKeys(function (JobPosting $job) {
                $usaha = $job->user?->usaha;
                $provinceCode = filled($job->province_code)
                    ? (string) $job->province_code
                    : (filled($usaha?->province_code) ? (string) $usaha->province_code : null);

                $regencyCode = filled($job->regency_code)
                    ? (string) $job->regency_code
                    : (filled($usaha?->regency_code) ? (string) $usaha->regency_code : null);

                $text = trim(implode(', ', array_filter([
                    $job->location,
                    $usaha?->alamat,
                ], fn ($v) => filled($v))));

                return [
                    $job->id => [
                        'province_code' => $provinceCode,
                        'regency_code'  => $regencyCode,
                        'text'          => $text,
                    ],
                ];
            });
    }

    /**
     * Cek apakah teks lokasi lowongan benar-benar cocok dengan kota/kabupaten terpilih.
     *
     * @param  array{code: string, name: string, base_name: string, province_code: string}  $target
     * @param  array<int, string>  $siblingBaseNames
     */
    private function matchesRegency(string $text, array $target, array $siblingBaseNames): bool
    {
        $targetBaseSlug = Str::slug($target['base_name']);

        // Cari kecocokan nama kota paling spesifik di dalam teks (mencegah "Bandung" cocok ke "Bandung Barat").
        $best = null;
        foreach ($siblingBaseNames as $baseName) {
            $pattern = $this->wordPattern($baseName);
            if (! preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE)) {
                continue;
            }

            foreach ($matches[0] as [$matchedText, $offset]) {
                $end = $offset + strlen($matchedText);
                $length = strlen($matchedText);

                if ($best === null || $end > $best['end'] || ($end === $best['end'] && $length > $best['length'])) {
                    $best = ['end' => $end, 'length' => $length, 'slug' => Str::slug($baseName)];
                }
            }
        }

        if ($best === null || $best['slug'] !== $targetBaseSlug) {
            return false;
        }

        // Jika teks secara eksplisit menyebut "Kota X" atau "Kabupaten/Kab. X", pastikan tidak berlawanan.
        $targetIsKota = preg_match('/^kota\b/i', $target['name']) === 1;
        $targetIsKab = preg_match('/^(kabupaten|kab\.?)\b/i', $target['name']) === 1;
        $basePattern = $this->wordBody($target['base_name']);

        if ($targetIsKota && preg_match('/\b(kabupaten|kab\.?)\s+' . $basePattern . '(?![\p{L}\p{N}])/iu', $text) === 1) {
            return false;
        }

        if ($targetIsKab && preg_match('/\bkota\s+' . $basePattern . '(?![\p{L}\p{N}])/iu', $text) === 1) {
            return false;
        }

        return true;
    }

    /**
     * Cek apakah teks lokasi secara eksplisit menyebut kota/kabupaten lain selain target.
     *
     * @param  array{code: string, name: string, base_name: string, province_code: string}  $target
     * @param  array<int, string>  $siblingBaseNames
     */
    private function mentionsDifferentRegency(string $text, array $target, array $siblingBaseNames): bool
    {
        $targetBaseSlug = Str::slug($target['base_name']);

        foreach ($siblingBaseNames as $baseName) {
            if (Str::slug($baseName) === $targetBaseSlug) {
                continue;
            }
            if (preg_match($this->wordPattern($baseName), $text) === 1) {
                return ! $this->matchesRegency($text, $target, $siblingBaseNames);
            }
        }

        return false;
    }

    /**
     * Kumpulan nama dasar semua kota/kabupaten dalam provinsi (untuk disambiguasi nama yang mirip).
     *
     * @param  array<string, string>  $provinceRegencies
     * @return array<int, string>
     */
    private function buildSiblingBaseNames(array $provinceRegencies, string $targetBaseName): array
    {
        $names = [$targetBaseName];
        foreach ($provinceRegencies as $regencyName) {
            $names[] = $this->wilayah->stripAdminPrefix($regencyName);
        }

        return array_values(array_unique($names));
    }

    /**
     * @return array<int, array{kota: string, kota_label: string, provinsi: string, pattern: string}>
     */
    private function cityIndex(): array
    {
        if ($this->cityIndex !== null) {
            return $this->cityIndex;
        }

        $index = [];
        foreach (config('lokasi.provinsi', []) as $provinsiSlug => $provinsi) {
            foreach ($provinsi['kota'] ?? [] as $kota) {
                $index[] = [
                    'kota'       => Str::slug($kota),
                    'kota_label' => $kota,
                    'provinsi'   => $provinsiSlug,
                    'pattern'    => $this->wordPattern($kota),
                ];
            }
        }

        return $this->cityIndex = $index;
    }

    /**
     * @return array<int, array{provinsi: string, pattern: string}>
     */
    private function provinceIndex(): array
    {
        if ($this->provinceIndex !== null) {
            return $this->provinceIndex;
        }

        $index = [];
        foreach (config('lokasi.provinsi', []) as $slug => $provinsi) {
            $index[] = ['provinsi' => $slug, 'pattern' => $this->wordPattern($provinsi['label'])];
        }

        usort($index, fn (array $a, array $b) => strlen($b['pattern']) <=> strlen($a['pattern']));

        return $this->provinceIndex = $index;
    }

    private function wordBody(string $name): string
    {
        $words = preg_split('/[\s\-]+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return implode('[\s\-]+', array_map(fn (string $w) => preg_quote($w, '/'), $words));
    }

    private function wordPattern(string $name): string
    {
        return '/(?<![\p{L}\p{N}])' . $this->wordBody($name) . '(?![\p{L}\p{N}])/iu';
    }
}
