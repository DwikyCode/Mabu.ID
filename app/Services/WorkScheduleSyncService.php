<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Schedule;
use App\Models\WorkContract;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class WorkScheduleSyncService
{
    private const WEEKDAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    private const WEEKEND  = ['Sabtu', 'Minggu'];

    /** @var array<string, string> */
    private const DAY_ALIASES = [
        'senin'  => 'Senin',
        'sen'    => 'Senin',
        'selasa' => 'Selasa',
        'sel'    => 'Selasa',
        'rabu'   => 'Rabu',
        'rab'    => 'Rabu',
        'kamis'  => 'Kamis',
        'kam'    => 'Kamis',
        'jumat'  => 'Jumat',
        "jum'at" => 'Jumat',
        'jum'    => 'Jumat',
        'sabtu'  => 'Sabtu',
        'sab'    => 'Sabtu',
        'minggu' => 'Minggu',
        'min'    => 'Minggu',
        'ahad'   => 'Minggu',
    ];

    /**
     * Pastikan semua lamaran diterima / kontrak kerja milik pekerja sudah tersinkron ke tabel schedules.
     */
    public function syncMissingForWorker(int $workerId): void
    {
        $acceptedApplications = JobApplication::query()
            ->where('user_id', $workerId)
            ->where('status', JobApplication::STATUS_ACCEPTED)
            ->with(['jobPosting.user.usaha', 'workContract'])
            ->get();

        foreach ($acceptedApplications as $application) {
            $contract = $application->workContract;

            $alreadySynced = Schedule::query()
                ->where('user_id', $workerId)
                ->where(function ($query) use ($application, $contract) {
                    $query->where('job_application_id', $application->id);
                    if ($contract) {
                        $query->orWhere('work_contract_id', $contract->id);
                    }
                })
                ->exists();

            if ($alreadySynced) {
                continue;
            }

            if ($contract) {
                $this->syncFromContract($contract);
            } else {
                $this->syncFromApplication($application);
            }
        }
    }

    /**
     * Sinkronkan jadwal kerja awal ke Manajemen Jadwal pekerja saat lamaran diterima.
     *
     * @return Collection<int, Schedule>
     */
    public function syncFromApplication(JobApplication $application): Collection
    {
        $application->loadMissing(['jobPosting.user.usaha', 'workContract']);

        $job = $application->jobPosting;
        if (! $job) {
            return collect();
        }

        if ($application->workContract) {
            return $this->syncFromContract($application->workContract);
        }

        $companyName = $job->user?->usaha?->nama_usaha ?: $job->company_label;
        $location = $job->location ?: $job->user?->usaha?->alamat;
        $summary = JobPosting::TIME_SLOTS[$job->time_slot] ?? (string) $job->time_slot;

        $days = $this->parseDays($summary, $job->time_slot);
        $timeRange = $this->parseTimeRange($summary, $job->time_slot);

        return $this->replaceSchedules(
            workerId: $application->user_id,
            jobApplicationId: $application->id,
            workContractId: null,
            title: "{$job->title} - {$companyName}",
            location: $location,
            days: $days,
            startTime: $timeRange['start'],
            endTime: $timeRange['end'],
        );
    }

    /**
     * Sinkronkan jadwal kerja dari kontrak yang dibuat/diperbarui perusahaan ke Manajemen Jadwal pekerja.
     *
     * @return Collection<int, Schedule>
     */
    public function syncFromContract(WorkContract $contract): Collection
    {
        $contract->loadMissing(['jobPosting']);

        $timeSlot = $contract->jobPosting?->time_slot;
        $days = $this->parseDays((string) $contract->schedule_summary, $timeSlot);
        $timeRange = $this->parseTimeRange((string) $contract->schedule_summary, $timeSlot);
        $location = $contract->jobPosting?->location ?: $contract->company_address;

        return $this->replaceSchedules(
            workerId: $contract->worker_id,
            jobApplicationId: $contract->job_application_id,
            workContractId: $contract->id,
            title: "{$contract->position_title} - {$contract->company_name}",
            location: $location,
            days: $days,
            startTime: $timeRange['start'],
            endTime: $timeRange['end'],
        );
    }

    /**
     * Parse daftar hari dari teks jadwal kerja (mis. "Senin - Jumat", "Senin, Rabu, Jumat", "Akhir Pekan").
     *
     * @return array<int, string>
     */
    public function parseDays(string $summary, ?string $timeSlot = null): array
    {
        $text = mb_strtolower($summary);
        $dayPattern = implode('|', array_map(
            static fn (string $alias) => preg_quote($alias, '/'),
            array_keys(self::DAY_ALIASES)
        ));

        $days = [];

        // 1. Cek rentang hari: mis. "Senin - Jumat", "Sabtu s/d Minggu", "Senin sampai Kamis"
        if (preg_match_all(
            "/\b({$dayPattern})\s*(?:-|–|—|s\/d|sd|sampai|hingga)\s*({$dayPattern})\b/iu",
            $text,
            $rangeMatches,
            PREG_SET_ORDER
        )) {
            foreach ($rangeMatches as $match) {
                $from = self::DAY_ALIASES[mb_strtolower($match[1])] ?? null;
                $to = self::DAY_ALIASES[mb_strtolower($match[2])] ?? null;

                if ($from && $to) {
                    $days = array_merge($days, $this->expandDayRange($from, $to));
                }
            }
        }

        // 2. Cek nama hari individual: mis. "Senin, Rabu, Jumat"
        if (preg_match_all("/\b({$dayPattern})\b/iu", $text, $singleMatches)) {
            foreach ($singleMatches[1] as $raw) {
                $canonical = self::DAY_ALIASES[mb_strtolower($raw)] ?? null;
                if ($canonical) {
                    $days[] = $canonical;
                }
            }
        }

        if ($days !== []) {
            return $this->orderDays(array_values(array_unique($days)));
        }

        // 3. Cek kata kunci umum
        if (str_contains($text, 'setiap hari') || str_contains($text, 'tiap hari') || str_contains($text, '7 hari')) {
            return Schedule::DAYS;
        }

        if (str_contains($text, 'akhir pekan') || str_contains($text, 'weekend')) {
            return self::WEEKEND;
        }

        if (str_contains($text, 'hari kerja') || str_contains($text, 'weekday')) {
            return self::WEEKDAYS;
        }

        // 4. Fallback sesuai time_slot lowongan
        return match ($timeSlot) {
            'akhir-pekan' => self::WEEKEND,
            default       => self::WEEKDAYS,
        };
    }

    /**
     * Parse rentang jam mulai & selesai dari teks jadwal kerja (mis. "17:00 - 21:00" atau "17:00+").
     *
     * @return array{start: string, end: string}
     */
    public function parseTimeRange(string $summary, ?string $timeSlot = null): array
    {
        // 1. Rentang jam eksplisit: "17:00 - 21:00", "08.30 s/d 12.30"
        if (preg_match(
            '/\b([01]?\d|2[0-3])[:.]([0-5]\d)\s*(?:-|–|—|s\/d|sd|sampai|hingga)\s*([01]?\d|2[0-3])[:.]([0-5]\d)\b/i',
            $summary,
            $m
        )) {
            $startMinutes = ((int) $m[1]) * 60 + (int) $m[2];
            $endMinutes = ((int) $m[3]) * 60 + (int) $m[4];

            if ($endMinutes > $startMinutes) {
                return [
                    'start' => $this->formatSeconds($startMinutes),
                    'end'   => $this->formatSeconds($endMinutes),
                ];
            }
        }

        // 2. Format jam mulai terbuka: "17:00+" -> durasi default 4 jam (maks 22:00)
        if (preg_match('/\b([01]?\d|2[0-3])[:.]([0-5]\d)\s*\+/', $summary, $m)) {
            $startMinutes = ((int) $m[1]) * 60 + (int) $m[2];
            $endMinutes = min($startMinutes + (4 * 60), 22 * 60);

            if ($endMinutes > $startMinutes) {
                return [
                    'start' => $this->formatSeconds($startMinutes),
                    'end'   => $this->formatSeconds($endMinutes),
                ];
            }
        }

        // 3. Cek kata kunci waktu pada ringkasan jadwal
        $lower = mb_strtolower($summary);
        if (str_contains($lower, 'pagi')) {
            return ['start' => '08:00:00', 'end' => '12:00:00'];
        }
        if (str_contains($lower, 'siang')) {
            return ['start' => '12:00:00', 'end' => '16:00:00'];
        }
        if (str_contains($lower, 'sore')) {
            return ['start' => '17:00:00', 'end' => '21:00:00'];
        }
        if (str_contains($lower, 'malam')) {
            return ['start' => '18:00:00', 'end' => '22:00:00'];
        }
        if (str_contains($lower, 'akhir pekan') || str_contains($lower, 'weekend')) {
            return ['start' => '09:00:00', 'end' => '15:00:00'];
        }

        // 4. Fallback berdasarkan time_slot lowongan
        return match ($timeSlot) {
            'pagi'        => ['start' => '08:00:00', 'end' => '12:00:00'],
            'sore'        => ['start' => '17:00:00', 'end' => '21:00:00'],
            'akhir-pekan' => ['start' => '09:00:00', 'end' => '15:00:00'],
            default       => ['start' => '13:00:00', 'end' => '17:00:00'],
        };
    }

    /**
     * Ganti jadwal kerja yang terkait dengan lamaran/kontrak ini agar tidak ada duplikat saat diperbarui.
     *
     * @param  array<int, string>  $days
     * @return Collection<int, Schedule>
     */
    private function replaceSchedules(
        int $workerId,
        int $jobApplicationId,
        ?int $workContractId,
        string $title,
        ?string $location,
        array $days,
        string $startTime,
        string $endTime,
    ): Collection {
        Schedule::query()
            ->where('user_id', $workerId)
            ->where(function ($query) use ($jobApplicationId, $workContractId) {
                $query->where('job_application_id', $jobApplicationId);
                if ($workContractId !== null) {
                    $query->orWhere('work_contract_id', $workContractId);
                }
            })
            ->delete();

        $cleanTitle = Str::limit(trim($title), 150, '');
        $cleanLocation = filled($location) ? Str::limit(trim((string) $location), 150, '') : null;

        $created = collect();

        foreach ($days as $day) {
            $created->push(Schedule::create([
                'user_id'            => $workerId,
                'job_application_id' => $jobApplicationId,
                'work_contract_id'   => $workContractId,
                'category'           => 'kerja',
                'title'              => $cleanTitle,
                'day'                => $day,
                'location'           => $cleanLocation,
                'start_time'         => $startTime,
                'end_time'           => $endTime,
                'sks'                => null,
            ]));
        }

        return $created;
    }

    /**
     * @return array<int, string>
     */
    private function expandDayRange(string $from, string $to): array
    {
        $all = Schedule::DAYS;
        $startIdx = array_search($from, $all, true);
        $endIdx = array_search($to, $all, true);

        if ($startIdx === false || $endIdx === false) {
            return [];
        }

        if ($startIdx <= $endIdx) {
            return array_slice($all, $startIdx, $endIdx - $startIdx + 1);
        }

        return array_merge(
            array_slice($all, $startIdx),
            array_slice($all, 0, $endIdx + 1)
        );
    }

    /**
     * @param  array<int, string>  $days
     * @return array<int, string>
     */
    private function orderDays(array $days): array
    {
        return array_values(array_filter(
            Schedule::DAYS,
            static fn (string $day) => in_array($day, $days, true)
        ));
    }

    private function formatSeconds(int $minutes): string
    {
        return sprintf('%02d:%02d:00', intdiv($minutes, 60), $minutes % 60);
    }
}
