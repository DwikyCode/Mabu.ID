<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Services\WorkScheduleSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    // Grid kalender di view: 07:00 - 22:00 (dalam menit sejak 00:00)
    private const GRID_START = 7 * 60;
    private const GRID_END = 22 * 60;

    public function index(Request $request, WorkScheduleSyncService $scheduleSync): View
    {
        $scheduleSync->syncMissingForWorker($request->user()->id);

        $all = $request->user()->schedules()->orderBy('start_time')->get();

        return view('mabu.jadwal', [
            'days'      => Schedule::DAYS,
            'schedules' => $all->groupBy('day'),
            'stats'     => ['free_hours' => $this->freeHours($all)],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $schedule = $request->user()->schedules()->create(
            $this->validated($request, $request->user()->id)
        );

        return response()->json(['message' => 'Jadwal ditambahkan.', 'id' => $schedule->id], 201);
    }

    public function update(Request $request, Schedule $schedule): JsonResponse
    {
        $this->ensureOwner($request, $schedule);

        $schedule->update($this->validated($request, $request->user()->id, $schedule->id));

        return response()->json(['message' => 'Jadwal diperbarui.', 'id' => $schedule->id]);
    }

    public function destroy(Request $request, Schedule $schedule): JsonResponse
    {
        $this->ensureOwner($request, $schedule);

        $schedule->delete();

        return response()->json(['message' => 'Jadwal dihapus.']);
    }

    /** Validasi untuk tambah & edit (payload JSON dari modal). */
    private function validated(Request $request, int $userId, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'category'   => ['required', Rule::in(Schedule::CATEGORIES)],
            'title'      => ['required', 'string', 'max:150'],
            'day'        => ['required', Rule::in(Schedule::DAYS)],
            'location'   => ['nullable', 'string', 'max:150'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i'],
            'sks'        => ['nullable', 'integer', 'between:1,6'],
        ], [
            'title.required'       => 'Isi nama mata kuliah / aktivitas terlebih dahulu.',
            'start_time.required'  => 'Lengkapi jam mulai dan selesai.',
            'end_time.required'    => 'Lengkapi jam mulai dan selesai.',
            'start_time.date_format' => 'Format jam mulai tidak valid.',
            'end_time.date_format'   => 'Format jam selesai tidak valid.',
            'sks.between'          => 'SKS harus antara 1 sampai 6.',
        ]);

        $start = $this->minutes($data['start_time']);
        $end = $this->minutes($data['end_time']);

        if ($end <= $start) {
            throw ValidationException::withMessages(['end_time' => 'Jam selesai harus setelah jam mulai.']);
        }

        // Cek bentrok dengan jadwal lain di hari yang sama
        $bentrok = Schedule::findConflict($userId, $data['day'], $data['start_time'], $data['end_time'], $ignoreId);
        if ($bentrok) {
            throw ValidationException::withMessages([
                'start_time' => sprintf(
                    'Bentrok dengan "%s" (%s, %s - %s).',
                    $bentrok->title,
                    $bentrok->day,
                    substr($bentrok->start_time, 0, 5),
                    substr($bentrok->end_time, 0, 5)
                ),
            ]);
        }

        // SKS hanya berlaku untuk kategori kuliah
        if ($data['category'] !== 'kuliah') {
            $data['sks'] = null;
        }

        return $data;
    }

    private function ensureOwner(Request $request, Schedule $schedule): void
    {
        abort_unless($schedule->user_id === $request->user()->id, 403, 'Jadwal ini bukan milikmu.');
    }

    /**
     * Waktu luang per minggu (jam) = (7 hari x jendela 07:00-22:00) dikurangi waktu terpakai.
     * Jadwal yang saling tumpang tindih dihitung sekali saja.
     */
    private function freeHours(Collection $all): float
    {
        $window = self::GRID_END - self::GRID_START;
        $free = 0;

        foreach (Schedule::DAYS as $day) {
            $intervals = $all->where('day', $day)
                ->map(fn ($s) => [
                    max($this->minutes($s->start_time), self::GRID_START),
                    min($this->minutes($s->end_time), self::GRID_END),
                ])
                ->filter(fn ($i) => $i[1] > $i[0])
                ->sortBy(0)
                ->values();

            $busy = 0;
            $curStart = null;
            $curEnd = null;

            foreach ($intervals as [$a, $b]) {
                if ($curEnd === null || $a > $curEnd) {
                    if ($curEnd !== null) {
                        $busy += $curEnd - $curStart;
                    }
                    $curStart = $a;
                    $curEnd = $b;
                } else {
                    $curEnd = max($curEnd, $b);
                }
            }
            if ($curEnd !== null) {
                $busy += $curEnd - $curStart;
            }

            $free += $window - $busy;
        }

        return round($free / 60, 1);
    }

    private function minutes(string $time): int
    {
        [$h, $m] = array_map('intval', explode(':', $time));

        return $h * 60 + $m;
    }
}