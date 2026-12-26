<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $notifikasi = $user
            ->notifications()
            ->latest()
            ->get()
            ->map(fn (DatabaseNotification $notification) => $this->formatNotification($notification));

        $user->unreadNotifications()->update(['read_at' => now()]);

        $isEmployer = $user->isEmployer();

        return view('mabu.notifikasi', [
            'layout'          => $isEmployer ? 'layouts.perusahaan.mabu' : 'layouts.user.mabu',
            'notifikasi'      => $notifikasi,
            'cariLowonganUrl' => $isEmployer ? route('perusahaan.lowongan.index') : route('mabu.lowongan'),
        ]);
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->get();

        return response()->json([
            'unread_count' => $notifications->whereNull('read_at')->count(),
            'data'         => $notifications
                ->map(fn (DatabaseNotification $notification) => $this->formatNotification($notification))
                ->values(),
        ]);
    }

    public function markAsRead(Request $request, string $notification): RedirectResponse|JsonResponse
    {
        $record = $request->user()
            ->notifications()
            ->where('id', $notification)
            ->firstOrFail();

        if ($record->read_at === null) {
            $record->markAsRead();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Notifikasi ditandai sudah dibaca.',
                'data'    => $this->formatNotification($record->fresh()),
            ]);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllAsRead(Request $request): RedirectResponse|JsonResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Semua notifikasi ditandai sudah dibaca.',
            ]);
        }

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    /**
     * Format notifikasi database agar sesuai struktur yang diharapkan view mabu.notifikasi.
     *
     * @return array<string, mixed>
     */
    private function formatNotification(DatabaseNotification $notification): array
    {
        $data = is_array($notification->data) ? $notification->data : [];

        return [
            'id'       => $notification->id,
            'kategori' => $data['kategori'] ?? 'lainnya',
            'judul'    => $data['judul'] ?? 'Notifikasi',
            'pesan'    => $data['pesan'] ?? '',
            'waktu'    => $notification->created_at?->diffForHumans() ?? '',
            'read_at'  => $notification->read_at?->toIso8601String(),
            'data'     => $data,
        ];
    }
}
