<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Notifications\NewJobApplicationNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = $request->user()
            ->jobApplications()
            ->with('jobPosting.user')
            ->latest('applied_at')
            ->latest('id')
            ->get();

        $applicationCounts = [
            'total'      => $applications->count(),
            'active'     => $applications->whereIn('status', [
                JobApplication::STATUS_PENDING,
                JobApplication::STATUS_REVIEWING,
                JobApplication::STATUS_INTERVIEW,
            ])->count(),
            'pending'    => $applications->where('status', JobApplication::STATUS_PENDING)->count(),
            'reviewing'  => $applications->where('status', JobApplication::STATUS_REVIEWING)->count(),
            'interview'  => $applications->where('status', JobApplication::STATUS_INTERVIEW)->count(),
            'accepted'   => $applications->where('status', JobApplication::STATUS_ACCEPTED)->count(),
            'rejected'   => $applications->where('status', JobApplication::STATUS_REJECTED)->count(),
            'this_month' => $applications->filter(
                fn (JobApplication $app) => $app->applied_at && $app->applied_at->isCurrentMonth()
            )->count(),
        ];

        return view('mabu.status-lamaran', [
            'applications'      => $applications,
            'applicationCounts' => $applicationCounts,
        ]);
    }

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

        $jobPosting->loadMissing('user');
        if ($jobPosting->user) {
            $jobPosting->user->notify(new NewJobApplicationNotification($application));
        }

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

        return back()
            ->with('success', 'Lamaran berhasil dibatalkan.');
    }
}
