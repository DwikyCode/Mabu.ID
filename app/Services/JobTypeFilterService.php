<?php

namespace App\Services;

use App\Models\JobPosting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Menyaring lowongan berdasarkan jenis pekerjaan (contract_type / kontrak)
 * dan bidang pekerjaan (category / bidang) yang tersimpan di database.
 */
class JobTypeFilterService
{
    /**
     * Terapkan filter jenis pekerjaan & bidang pekerjaan pada query lowongan.
     * Jika parameter dikirim tetapi nilainya tidak valid, hasil dikosongkan
     * agar lowongan dengan jenis lain tidak bocor.
     */
    public function applyFilters(Builder $query, Request $request): void
    {
        $this->applyAllowedFilter(
            $query,
            'contract_type',
            $this->extractRawValues($request, ['kontrak', 'jenis_pekerjaan', 'tipe_pekerjaan', 'contract_type']),
            array_keys(JobPosting::CONTRACTS),
        );

        $this->applyAllowedFilter(
            $query,
            'category',
            $this->extractRawValues($request, ['bidang', 'category']),
            array_keys(JobPosting::CATEGORIES),
        );
    }

    /**
     * Daftar jenis pekerjaan (kontrak) yang valid terpilih pada request.
     *
     * @return array<int, string>
     */
    public function selectedContractTypes(Request $request): array
    {
        $raw = $this->extractRawValues($request, ['kontrak', 'jenis_pekerjaan', 'tipe_pekerjaan', 'contract_type']);

        return array_values(array_intersect($raw, array_keys(JobPosting::CONTRACTS)));
    }

    /**
     * Daftar bidang pekerjaan yang valid terpilih pada request.
     *
     * @return array<int, string>
     */
    public function selectedCategories(Request $request): array
    {
        $raw = $this->extractRawValues($request, ['bidang', 'category']);

        return array_values(array_intersect($raw, array_keys(JobPosting::CATEGORIES)));
    }

    /**
     * Jumlah lowongan aktif per jenis pekerjaan (contract_type) dari database.
     *
     * @return array<string, int>
     */
    public function contractTypeCounts(): array
    {
        return JobPosting::published()
            ->selectRaw('contract_type, count(*) as total')
            ->groupBy('contract_type')
            ->pluck('total', 'contract_type')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * Jumlah lowongan aktif per bidang pekerjaan (category) dari database.
     *
     * @return array<string, int>
     */
    public function categoryCounts(): array
    {
        return JobPosting::published()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * Opsi jenis pekerjaan (kontrak) beserta jumlah lowongan aktif untuk API JSON.
     *
     * @return array<int, array{value: string, label: string, total: int}>
     */
    public function contractTypeOptions(): array
    {
        $counts = $this->contractTypeCounts();

        return collect(JobPosting::CONTRACTS)
            ->map(fn (string $label, string $value) => [
                'value' => $value,
                'label' => $label,
                'total' => $counts[$value] ?? 0,
            ])
            ->values()
            ->all();
    }

    /**
     * Opsi bidang pekerjaan beserta jumlah lowongan aktif untuk API JSON.
     *
     * @return array<int, array{value: string, label: string, total: int}>
     */
    public function categoryOptions(): array
    {
        $counts = $this->categoryCounts();

        return collect(JobPosting::CATEGORIES)
            ->map(fn (string $label, string $value) => [
                'value' => $value,
                'label' => $label,
                'total' => $counts[$value] ?? 0,
            ])
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string>  $rawValues
     * @param  array<int, string>  $allowed
     */
    private function applyAllowedFilter(Builder $query, string $column, array $rawValues, array $allowed): void
    {
        if ($rawValues === []) {
            return;
        }

        $valid = array_values(array_intersect($rawValues, $allowed));
        if ($valid === []) {
            $query->whereRaw('1 = 0');

            return;
        }

        $query->whereIn($column, $valid);
    }

    /**
     * Gabungkan nilai dari beberapa nama query param (mendukung array maupun string dipisah koma).
     *
     * @param  array<int, string>  $keys
     * @return array<int, string>
     */
    private function extractRawValues(Request $request, array $keys): array
    {
        $values = [];

        foreach ($keys as $key) {
            $input = $request->query($key);
            if ($input === null || $input === '' || $input === []) {
                continue;
            }

            foreach ((array) $input as $item) {
                if (! is_scalar($item)) {
                    continue;
                }

                foreach (explode(',', (string) $item) as $part) {
                    $normalized = mb_strtolower(trim($part));
                    if ($normalized !== '') {
                        $values[] = $normalized;
                    }
                }
            }
        }

        return array_values(array_unique($values));
    }
}
