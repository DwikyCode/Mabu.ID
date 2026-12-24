<?php

namespace App\Services;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

class JobLocationFilterService
{
    /**
     * Preset coordinates for supported campuses (latitude, longitude).
     *
     * @var array<string, array{lat: float, lng: float, keywords: array<int, string>}>
     */
    public const CAMPUS_PRESETS = [
        'its' => [
            'lat'      => -7.282356,
            'lng'      => 112.794925,
            'keywords' => ['its', 'institut teknologi sepuluh nopember', 'sukolilo', 'keputih'],
        ],
        'unair' => [
            'lat'      => -7.265467,
            'lng'      => 112.758665,
            'keywords' => ['unair', 'airlangga', 'mulyorejo', 'gubeng'],
        ],
        'telkom' => [
            'lat'      => -6.973007,
            'lng'      => 107.630495,
            'keywords' => ['telkom', 'telkom university', 'tel-u', 'bojongsoang', 'dayeuhkolot'],
        ],
        'itb' => [
            'lat'      => -6.891480,
            'lng'      => 107.610659,
            'keywords' => ['itb', 'institut teknologi bandung', 'dago', 'coblong'],
        ],
        'ugm' => [
            'lat'      => -7.771385,
            'lng'      => 110.377499,
            'keywords' => ['ugm', 'gadjah mada', 'bulaksumur', 'sleman'],
        ],
        'ui' => [
            'lat'      => -6.360532,
            'lng'      => 106.827161,
            'keywords' => ['ui', 'universitas indonesia', 'depok', 'kukusan'],
        ],
        'ub' => [
            'lat'      => -7.952486,
            'lng'      => 112.613786,
            'keywords' => ['ub', 'brawijaya', 'ketawanggede', 'lowokwaru'],
        ],
    ];

    private const DEFAULT_CAMPUS_KEY = 'its';
    private const EARTH_RADIUS_KM = 6371.0;

    /** Radius bawaan (km) saat pekerja menandai titik peta tanpa memilih radius. */
    public const DEFAULT_PIN_RADIUS_KM = 10.0;

    public function __construct(private readonly JobRegionService $regions)
    {
    }

    public function regions(): JobRegionService
    {
        return $this->regions;
    }

    /**
     * Apply location-based filters (keyword, remote, worker area) to the job query.
     */
    public function applyFilters(Builder $query, Request $request, ?User $worker = null): void
    {
        $this->applyRemoteFilter($query, $request->query('remote'));

        // Provinsi, kota, kecamatan & desa dari popup "Pilih Lokasi Pekerjaan" (API wilayah.id)
        $this->regions->applyRegionFilter(
            $query,
            $this->stringQuery($request, 'provinsi'),
            $this->stringQuery($request, 'kota'),
            $this->stringQuery($request, 'kecamatan'),
            $this->stringQuery($request, 'desa'),
        );

        $lokasi = trim((string) $request->query('lokasi', ''));
        if ($lokasi !== '') {
            if (mb_strtolower($lokasi) === 'remote') {
                $query->where('is_remote', true);
            } elseif (mb_strtolower($lokasi) === 'sekitar-saya') {
                $this->applyWorkerAreaFilter($query, $worker);
            } else {
                $this->applyLocationKeywordFilter($query, [$lokasi]);
            }
        }

        if ($request->boolean('sekitar_saya')) {
            $this->applyWorkerAreaFilter($query, $worker);
        }
    }

    /**
     * Paginate the query, applying Haversine radius filtering and/or nearest sorting when requested.
     *
     * @return LengthAwarePaginator<int, JobPosting>
     */
    public function paginateWithDistance(Builder $query, Request $request, int $perPage, ?User $worker = null): LengthAwarePaginator
    {
        $radius = $this->resolveRadius($request);
        $sortByNearest = $request->query('sort') === 'nearest';

        if ($radius === null && ! $sortByNearest) {
            return $query->paginate($perPage)->withQueryString();
        }

        $origin = $this->resolveOriginCoordinates($request, $worker);
        $includeRemote = $request->boolean('include_remote', false);

        if ($radius !== null) {
            $this->applyBoundingBoxPreFilter($query, $origin['lat'], $origin['lng'], $radius, $includeRemote);
        }

        /** @var Collection<int, JobPosting> $jobs */
        $jobs = $query->get();

        $jobs = $jobs->map(function (JobPosting $job) use ($origin) {
            if ($job->latitude !== null && $job->longitude !== null) {
                $distance = $this->haversineDistanceKm(
                    $origin['lat'],
                    $origin['lng'],
                    (float) $job->latitude,
                    (float) $job->longitude
                );
                $job->setAttribute('distance_km', round($distance, 2));
            } else {
                $job->setAttribute('distance_km', null);
            }

            return $job;
        });

        if ($radius !== null) {
            $jobs = $jobs->filter(function (JobPosting $job) use ($radius, $includeRemote) {
                if ($includeRemote && $job->is_remote) {
                    return true;
                }

                $distance = $job->getAttribute('distance_km');

                return $distance !== null && $distance <= $radius;
            });
        }

        if ($sortByNearest) {
            $jobs = $jobs->sort(function (JobPosting $a, JobPosting $b) {
                $distA = $a->getAttribute('distance_km');
                $distB = $b->getAttribute('distance_km');

                if ($distA !== null && $distB !== null) {
                    return $distA <=> $distB;
                }
                if ($distA !== null) {
                    return -1;
                }
                if ($distB !== null) {
                    return 1;
                }

                return [$b->published_at?->timestamp ?? 0, $b->id] <=> [$a->published_at?->timestamp ?? 0, $a->id];
            });
        }

        $jobs = $jobs->values();

        return $this->paginateCollection($jobs, $perPage, $request);
    }

    /**
     * Resolve origin coordinates from request (lat/lng, kampus preset) or worker's campus, falling back to default.
     *
     * @return array{lat: float, lng: float}
     */
    public function resolveOriginCoordinates(Request $request, ?User $worker = null): array
    {
        $lat = $this->parseCoordinate($request->query('lat'), -90.0, 90.0);
        $lng = $this->parseCoordinate($request->query('lng'), -180.0, 180.0);

        if ($lat !== null && $lng !== null) {
            return ['lat' => $lat, 'lng' => $lng];
        }

        $campusParam = trim((string) $request->query('kampus', ''));
        if ($campusParam !== '') {
            $preset = $this->matchCampusPreset($campusParam);
            if ($preset !== null) {
                return ['lat' => $preset['lat'], 'lng' => $preset['lng']];
            }
        }

        $workerCampus = $worker?->dataDiri?->campus;
        if (is_string($workerCampus) && trim($workerCampus) !== '') {
            $preset = $this->matchCampusPreset($workerCampus);
            if ($preset !== null) {
                return ['lat' => $preset['lat'], 'lng' => $preset['lng']];
            }
        }

        $default = self::CAMPUS_PRESETS[self::DEFAULT_CAMPUS_KEY];

        return ['lat' => $default['lat'], 'lng' => $default['lng']];
    }

    /**
     * Calculate great-circle distance between two points in kilometers using the Haversine formula.
     */
    public function haversineDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $latFrom = deg2rad($lat1);
        $lngFrom = deg2rad($lng1);
        $latTo = deg2rad($lat2);
        $lngTo = deg2rad($lng2);

        $latDelta = $latTo - $latFrom;
        $lngDelta = $lngTo - $lngFrom;

        $angle = 2 * asin(sqrt(
            sin($latDelta / 2) ** 2 +
            cos($latFrom) * cos($latTo) * sin($lngDelta / 2) ** 2
        ));

        return self::EARTH_RADIUS_KM * $angle;
    }

    private function applyRemoteFilter(Builder $query, mixed $remote): void
    {
        if ($remote === null || $remote === '') {
            return;
        }

        $parsed = filter_var($remote, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($parsed !== null) {
            $query->where('is_remote', $parsed);
        }
    }

    /**
     * Match jobs against worker's profile address/campus keywords when "sekitar saya" is requested.
     */
    private function applyWorkerAreaFilter(Builder $query, ?User $worker): void
    {
        if (! $worker) {
            return;
        }

        $worker->loadMissing('dataDiri');
        $address = trim((string) ($worker->dataDiri?->address ?? ''));
        $campus = trim((string) ($worker->dataDiri?->campus ?? ''));

        $tokens = $this->extractLocationTokens($address . ' ' . $campus);

        if ($tokens === []) {
            return;
        }

        $this->applyLocationKeywordFilter($query, $tokens);
    }

    /**
     * Filter jobs where location or employer's usaha address matches any of the given keywords.
     *
     * @param  array<int, string>  $keywords
     */
    private function applyLocationKeywordFilter(Builder $query, array $keywords): void
    {
        $query->where(function (Builder $outer) use ($keywords) {
            foreach ($keywords as $keyword) {
                $like = '%' . addcslashes($keyword, '%_\\') . '%';
                $outer->orWhere('location', 'like', $like)
                    ->orWhereHas('user.usaha', fn (Builder $u) => $u->where('alamat', 'like', $like));
            }
        });
    }

    /**
     * Apply a fast SQL bounding-box filter before exact Haversine distance check.
     */
    private function applyBoundingBoxPreFilter(Builder $query, float $lat, float $lng, float $radiusKm, bool $includeRemote): void
    {
        $latDelta = $radiusKm / 111.045;
        $cosLat = max(abs(cos(deg2rad($lat))), 0.0001);
        $lngDelta = $radiusKm / (111.045 * $cosLat);

        $query->where(function (Builder $w) use ($lat, $lng, $latDelta, $lngDelta, $includeRemote) {
            $w->where(function (Builder $coord) use ($lat, $lng, $latDelta, $lngDelta) {
                $coord->whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->whereBetween('latitude', [$lat - $latDelta, $lat + $latDelta])
                    ->whereBetween('longitude', [$lng - $lngDelta, $lng + $lngDelta]);
            });

            if ($includeRemote) {
                $w->orWhere('is_remote', true);
            }
        });
    }

    /**
     * @return array<int, string>
     */
    private function extractLocationTokens(string $raw): array
    {
        $stopWords = ['jl', 'jalan', 'no', 'nomor', 'rt', 'rw', 'kec', 'kecamatan', 'kel', 'kelurahan', 'kota', 'kab', 'kabupaten', 'provinsi', 'universitas', 'institut', 'kampus'];

        $parts = preg_split('/[\s,.\-\/]+/u', mb_strtolower($raw), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_unique(array_filter(
            $parts,
            fn (string $token) => mb_strlen($token) >= 3 && ! in_array($token, $stopWords, true) && ! ctype_digit($token)
        )));
    }

    /**
     * @return array{lat: float, lng: float, keywords: array<int, string>}|null
     */
    private function matchCampusPreset(string $text): ?array
    {
        $normalized = mb_strtolower(trim($text));

        if (isset(self::CAMPUS_PRESETS[$normalized])) {
            return self::CAMPUS_PRESETS[$normalized];
        }

        foreach (self::CAMPUS_PRESETS as $preset) {
            foreach ($preset['keywords'] as $keyword) {
                if (str_contains($normalized, $keyword)) {
                    return $preset;
                }
            }
        }

        return null;
    }

    /**
     * Radius dari request; jika pekerja menandai titik peta (lat & lng) tanpa radius,
     * pakai radius bawaan supaya hanya lowongan di sekitar titik itu yang muncul.
     */
    private function resolveRadius(Request $request): ?float
    {
        $radius = $this->parsePositiveFloat($request->query('radius'));
        if ($radius !== null) {
            return $radius;
        }

        $radiusParam = $request->query('radius');
        $explicitlyAll = is_string($radiusParam) && mb_strtolower($radiusParam) === 'semua';

        $hasPin = $this->parseCoordinate($request->query('lat'), -90.0, 90.0) !== null
            && $this->parseCoordinate($request->query('lng'), -180.0, 180.0) !== null;

        return ($hasPin && ! $explicitlyAll) ? self::DEFAULT_PIN_RADIUS_KM : null;
    }

    private function stringQuery(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }

    private function parsePositiveFloat(mixed $value): ?float
    {
        if (! is_numeric($value)) {
            return null;
        }

        $num = (float) $value;

        return $num > 0 ? $num : null;
    }

    private function parseCoordinate(mixed $value, float $min, float $max): ?float
    {
        if (! is_numeric($value)) {
            return null;
        }

        $num = (float) $value;

        return ($num >= $min && $num <= $max) ? $num : null;
    }

    /**
     * @param  Collection<int, JobPosting>  $items
     * @return LengthAwarePaginator<int, JobPosting>
     */
    private function paginateCollection(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $currentPage = Paginator::resolveCurrentPage();
        $slice = $items->slice(($currentPage - 1) * $perPage, $perPage)->values();

        return (new LengthAwarePaginator(
            $slice,
            $items->count(),
            $perPage,
            $currentPage,
            ['path' => Paginator::resolveCurrentPath()]
        ))->withQueryString();
    }
}
