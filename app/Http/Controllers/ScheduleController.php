<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    // Jendela waktu aktif per hari (menit sejak 00:00), dipakai untuk hitung waktu luang: 08:00 - 22:00
    private const ACTIVE_START = 8 * 60;
    private const ACTIVE_END = 22 * 60;

    public function index(Request $request)
    {
        $all = Schedule::where('user_id', $request->user()->id)
            ->orderBy('start_time')
            ->get();

        return view('mabu.jadwal', [
            'days' => Schedule::DAYS,
            'schedules' => $all->groupBy('day'),
            'stats' => $this->stats($all),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(Schedule::CATEGORIES)],
            'title' => ['required', 'string', 'max:100'],
            'day' => ['required', Rule::in(Schedule::DAYS)],
            'location' => ['nullable', 'string', 'max:100'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'sks' => ['nullable', 'integer', 'between:1,6'],
        ]);

        $userId = $request->user()->id;

        if ($data['category'] !== 'reminder') {
            $bentrok = Schedule::findConflict(
                $userId, $data['category'], $data['day'], $data['start_time'], $data['end_time']
            );

            if ($bentrok) {
                return response()->json([
                    'message' => sprintf(
                        'Bentrok dengan "%s" (%s - %s). Kerja butuh jeda transit %d menit.',
                        $bentrok->title,
                        substr($bentrok->start_time, 0, 5),
                        substr($bentrok->end_time, 0, 5),
                        Schedule::TRANSIT_BUFFER
                    ),
                ], 422);
            }
        }

        $data['sks'] = $data['category'] === 'kuliah' ? ($data['sks'] ?? null) : null;

        $schedule = Schedule::create($data + ['user_id' => $userId]);

        return response()->json(['message' => 'Jadwal berhasil disimpan.', 'id' => $schedule->id], 201);
    }

    public function update(Request $request, Schedule $schedule): JsonResponse
    {
        abort_unless($schedule->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'category' => ['required', Rule::in(Schedule::CATEGORIES)],
            'title' => ['required', 'string', 'max:100'],
            'day' => ['required', Rule::in(Schedule::DAYS)],
            'location' => ['nullable', 'string', 'max:100'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'sks' => ['nullable', 'integer', 'between:1,6'],
        ]);

        $userId = $request->user()->id;

        if ($data['category'] !== 'reminder') {
            $newStart = Schedule::minutes($data['start_time']);
            $newEnd = Schedule::minutes($data['end_time']);

            $bentrok = Schedule::where('user_id', $userId)
                ->where('id', '!=', $schedule->id)
                ->where('day', $data['day'])
                ->where('category', '!=', 'reminder')
                ->get()
                ->first(function (Schedule $s) use ($data, $newStart, $newEnd) {
                    $buffer = ($data['category'] === 'kerja' || $s->category === 'kerja') ? Schedule::TRANSIT_BUFFER : 0;
                    return Schedule::minutes($s->start_time) < $newEnd + $buffer
                        && Schedule::minutes($s->end_time) + $buffer > $newStart;
                });

            if ($bentrok) {
                return response()->json([
                    'message' => sprintf(
                        'Bentrok dengan "%s" (%s - %s). Kerja butuh jeda transit %d menit.',
                        $bentrok->title,
                        substr($bentrok->start_time, 0, 5),
                        substr($bentrok->end_time, 0, 5),
                        Schedule::TRANSIT_BUFFER
                    ),
                ], 422);
            }
        }

        $data['sks'] = $data['category'] === 'kuliah' ? ($data['sks'] ?? null) : null;

        $schedule->update($data);

        return response()->json(['message' => 'Jadwal berhasil diperbarui.', 'id' => $schedule->id]);
    }

    public function destroy(Request $request, Schedule $schedule): JsonResponse
    {
        abort_unless($schedule->user_id === $request->user()->id, 403);

        $schedule->delete();

        return response()->json(['message' => 'Jadwal dihapus.']);
    }

    private function stats(Collection $all): array
    {
        $sks = (int) $all->where('category', 'kuliah')->sum('sks');

        // Kurangi waktu luang dari SEMUA kategori kegiatan (kuliah, kerja, reminder/aktivitas tetap)
        $busy = $all->sum(fn (Schedule $s) => Schedule::minutes($s->end_time) - Schedule::minutes($s->start_time));

        $window = count(Schedule::DAYS) * (self::ACTIVE_END - self::ACTIVE_START);

        return [
            'sks' => $sks,
            'free_hours' => (int) round(max(0, $window - $busy) / 60),
        ];
    }
}