<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPosting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function store(Request $request, JobPosting $jobPosting): RedirectResponse|JsonResponse
    {
        if ($jobPosting->status !== 'published') {
            $message = 'Lowongan ini tidak sedang dibuka.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $user = $request->user();

        $exists = $user->jobApplications()
            ->where('job_posting_id', $jobPosting->id)
            ->exists();

        if ($exists) {
            $message = 'Anda sudah melamar lowongan ini sebelumnya.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $data = $request->validate([
            'cover_note' => ['nullable', 'string', 'max:500'],
        ]);

        $application = $user->jobApplications()->create([
            'job_posting_id' => $jobPosting->id,
            'status'         => JobApplication::STATUS_PENDING,
            'cover_note'     => $data['cover_note'] ?? null,
            'applied_at'     => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Lamaran berhasil dikirim ke perusahaan!',
                'id'      => $application->id,
            ], 201);
        }

        return back()
            ->with('success', 'Lamaran berhasil dikirim ke perusahaan!');
    }

    public function destroy(Request $request, JobApplication $jobApplication): RedirectResponse|JsonResponse
    {
        abort_unless($jobApplication->user_id === $request->user()->id, 403);

        if (! in_array($jobApplication->status, [JobApplication::STATUS_PENDING, JobApplication::STATUS_REVIEWING], true)) {
            $message = 'Lamaran yang sudah diproses lanjut tidak dapat dibatalkan.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $jobApplication->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Lamaran berhasil dibatalkan.']);
        }

        return redirect()
            ->route('mabu.dashboard')
            ->with('success', 'Lamaran berhasil dibatalkan.');
    }
}
