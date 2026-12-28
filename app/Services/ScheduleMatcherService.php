<?php

namespace App\Services;

use App\Models\JobPosting;
use App\Models\Schedule;
use Illuminate\Support\Collection;

class ScheduleMatcherService
{
    private const GRID_START = 7 * 60;  // 07:00
    private const GRID_END   = 22 * 60; // 22:00

    private const WEEKDAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    private const WEEKEND  = ['Sabtu', 'Minggu'];

    /**
     * Compute free schedule summary and matching published jobs for a user's schedules.
     *
     * @param  Collection<int, Schedule>  $schedules
     * @param  array<int, int>  $excludeJobIds
     * @return array{
     *     freeSchedules: array<int, array{day: string, time: string, label: string}>,
     *     totalFreeHours: int,
     *     mainFreeTime: ?string,
     *     recommendations: Collection<int, JobPosting>
     * }
     */
    public function match(Collection $schedules, array $excludeJobIds = []): array
    {
        if ($schedules->isEmpty()) {
            return [
                'freeSchedules'   => [],
                'totalFreeHours'  => 0,
                'mainFreeTime'    => null,
                'recommendations' => collect(),
            ];
        }

        $byDay = $schedules->groupBy('day');
        $freeBlocksByDay = [];
        $freeSchedules = [];
        $totalFreeMinutes = 0;

        foreach (Schedule::DAYS as $day) {
            $blocks = $this->freeBlocksForDay($byDay->get($day, collect()));
            $freeBlocksByDay[$day] = $blocks;

            foreach ($blocks as $block) {
                $duration = $block['end'] - $block['start'];
                $totalFreeMinutes += $duration;
                $freeSchedules[] = [
                    'day'   => mb_substr($day, 0, 3),
                    'time'  => $this->formatTime($block['start']) . ' - ' . $this->formatTime($block['end']),
                    'label' => round($duration / 60, 1) . ' jam',
                ];
            }
        }

        $totalFreeHours = (int) round($totalFreeMinutes / 60);
        $slotMatches = $this->evaluateTimeSlots($byDay, $totalFreeHours);

        $matchingSlots = array_keys($slotMatches);

        $recommendations = $matchingSlots === []
            ? collect()
            : JobPosting::query()
                ->published()
                ->with('user')
                ->whereIn('time_slot', $matchingSlots)
                ->when($excludeJobIds, fn ($q) => $q->whereNotIn('id', $excludeJobIds))
                ->latest('published_at')
                ->get()
                ->map(function (JobPosting $job) use ($slotMatches) {
                    $meta = $slotMatches[$job->time_slot];
                    $job->setAttribute('match_percentage', $meta['percentage']);
                    $job->setAttribute('match_reason', $meta['reason']);

                    return $job;
                })
                ->sortByDesc('match_percentage')
                ->values();

        $mainFreeTime = $this->summarizeMainFreeTime($slotMatches);

        return [
            'freeSchedules'   => $freeSchedules,
            'totalFreeHours'  => $totalFreeHours,
            'mainFreeTime'    => $mainFreeTime,
            'recommendations' => $recommendations,
        ];
    }

    /**
     * Determine which JobPosting::TIME_SLOTS fit the user's schedule.
     *
     * @param  Collection<string, Collection<int, Schedule>>  $byDay
     * @return array<string, array{percentage: int, reason: string}>
     */
    private function evaluateTimeSlots(Collection $byDay, int $totalFreeHours): array
    {
        $matches = [];

        // 1. Shift Sore (17:00 - 22:00 on weekdays)
        $freeEveningDays = collect(self::WEEKDAYS)
            ->filter(fn (string $day) => ! $this->hasConflictInWindow($byDay->get($day, collect()), 17 * 60, 22 * 60))
            ->values();

        if ($freeEveningDays->count() >= 3) {
            $pct = (int) round(($freeEveningDays->count() / count(self::WEEKDAYS)) * 100);
            $matches['sore'] = [
                'percentage' => $pct,
                'reason'     => $freeEveningDays->count() === count(self::WEEKDAYS)
                    ? 'Tidak ada jadwal kuliah mulai pukul 17:00 setiap hari kerja (Senin - Jumat).'
                    : 'Jadwalmu kosong mulai pukul 17:00 pada hari ' . $freeEveningDays->implode(', ') . '.',
            ];
        }

        // 2. Akhir Pekan (Sabtu & Minggu)
        $freeWeekendDays = collect(self::WEEKEND)
            ->filter(fn (string $day) => ! $this->hasConflictInWindow($byDay->get($day, collect()), 7 * 60, 22 * 60))
            ->values();

        if ($freeWeekendDays->isNotEmpty()) {
            $pct = $freeWeekendDays->count() === 2 ? 100 : 85;
            $matches['akhir-pekan'] = [
                'percentage' => $pct,
                'reason'     => $freeWeekendDays->count() === 2
                    ? 'Tidak ada jadwal kuliah di hari Sabtu dan Minggu.'
                    : 'Jadwalmu kosong penuh di hari ' . $freeWeekendDays->first() . '.',
            ];
        }

        // 3. Pagi (07:00 - 12:00 on weekdays)
        $freeMorningDays = collect(self::WEEKDAYS)
            ->filter(fn (string $day) => ! $this->hasConflictInWindow($byDay->get($day, collect()), 7 * 60, 12 * 60))
            ->values();

        if ($freeMorningDays->count() >= 3) {
            $pct = (int) round(($freeMorningDays->count() / count(self::WEEKDAYS)) * 100);
            $matches['pagi'] = [
                'percentage' => $pct,
                'reason'     => $freeMorningDays->count() === count(self::WEEKDAYS)
                    ? 'Tidak ada jadwal kuliah pagi (07:00 - 12:00) pada Senin - Jumat.'
                    : 'Jadwal pagimu (07:00 - 12:00) kosong pada hari ' . $freeMorningDays->implode(', ') . '.',
            ];
        }

        // 4. Fleksibel
        if ($totalFreeHours >= 4) {
            $matches['fleksibel'] = [
                'percentage' => 90,
                'reason'     => "Jam kerja fleksibel cocok dengan total {$totalFreeHours} jam waktu luangmu per minggu.",
            ];
        }

        return $matches;
    }

    /**
     * @param  Collection<int, Schedule>  $daySchedules
     */
    private function hasConflictInWindow(Collection $daySchedules, int $windowStart, int $windowEnd): bool
    {
        foreach ($daySchedules as $schedule) {
            $start = Schedule::minutes($schedule->start_time);
            $end = Schedule::minutes($schedule->end_time);

            if ($start < $windowEnd && $end > $windowStart) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  Collection<int, Schedule>  $daySchedules
     * @return array<int, array{start: int, end: int}>
     */
    private function freeBlocksForDay(Collection $daySchedules): array
    {
        $sorted = $daySchedules
            ->map(fn (Schedule $s) => [
                'start' => max(self::GRID_START, Schedule::minutes($s->start_time)),
                'end'   => min(self::GRID_END, Schedule::minutes($s->end_time)),
            ])
            ->filter(fn (array $b) => $b['end'] > $b['start'])
            ->sortBy('start')
            ->values();

        $cursor = self::GRID_START;
        $free = [];

        foreach ($sorted as $busy) {
            if ($busy['start'] > $cursor) {
                $free[] = ['start' => $cursor, 'end' => $busy['start']];
            }
            $cursor = max($cursor, $busy['end']);
        }

        if ($cursor < self::GRID_END) {
            $free[] = ['start' => $cursor, 'end' => self::GRID_END];
        }

        return $free;
    }

    private function formatTime(int $minutes): string
    {
        return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    }

    /**
     * @param  array<string, array{percentage: int, reason: string}>  $slotMatches
     */
    private function summarizeMainFreeTime(array $slotMatches): ?string
    {
        $labels = [];
        if (isset($slotMatches['pagi'])) {
            $labels[] = 'Pagi (07:00 - 12:00)';
        }
        if (isset($slotMatches['sore'])) {
            $labels[] = 'Sore (17:00 - 22:00)';
        }
        if (isset($slotMatches['akhir-pekan'])) {
            $labels[] = 'Akhir Pekan (Sabtu - Minggu)';
        }

        return $labels ? implode(' • ', $labels) : 'Fleksibel sesuai jadwal luang';
    }
}
