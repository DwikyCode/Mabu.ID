<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Profile;
use App\Models\Schedule;
use App\Services\WorkScheduleSyncService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MabuDashboardController extends Controller
{
    private const DAY_MAP = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public function __invoke(Request $request, WorkScheduleSyncService $scheduleSync): View
    {
        $scheduleSync->syncMissingForWorker($request->user()->id);

        $user = $request->user()->load(['profile', 'dataDiri', 'pengalaman', 'schedules']);
        $profile = $user->profile ?? new Profile();
        $dataDiri = $user->dataDiri;

        $applications = $user->jobApplications()
            ->with('jobPosting.user')
            ->latest('applied_at')
            ->latest('id')
            ->get();

        $appliedJobIds = $applications->pluck('job_posting_id')->all();

        $recommendedJobs = JobPosting::query()
            ->published()
            ->with('user')
            ->when($appliedJobIds, fn ($q) => $q->whereNotIn('id', $appliedJobIds))
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $schedules = $user->schedules->sortBy('start_time')->values();
        $todayName = self::DAY_MAP[now()->dayOfWeekIso] ?? 'Senin';
        $todaySchedules = $schedules->where('day', $todayName)->values();

        $nowTime = now()->format('H:i:s');
        $nextSchedule = $todaySchedules->first(fn (Schedule $s) => $s->end_time > $nowTime)
            ?? $todaySchedules->first()
            ?? $schedules->first();

        $counts = [
            'total'     => $applications->count(),
            'active'    => $applications->whereIn('status', [
                JobApplication::STATUS_PENDING,
                JobApplication::STATUS_REVIEWING,
                JobApplication::STATUS_INTERVIEW,
            ])->count(),
            'pending'   => $applications->where('status', JobApplication::STATUS_PENDING)->count(),
            'reviewing' => $applications->where('status', JobApplication::STATUS_REVIEWING)->count(),
            'interview' => $applications->where('status', JobApplication::STATUS_INTERVIEW)->count(),
            'accepted'  => $applications->where('status', JobApplication::STATUS_ACCEPTED)->count(),
            'rejected'  => $applications->where('status', JobApplication::STATUS_REJECTED)->count(),
            'this_month' => $applications->filter(
                fn (JobApplication $app) => $app->applied_at && $app->applied_at->isCurrentMonth()
            )->count(),
        ];

        $acceptedApplication = $applications->firstWhere('status', JobApplication::STATUS_ACCEPTED);

        $checklist = [
            'data_diri'  => filled($dataDiri?->campus) && filled($dataDiri?->address),
            'jadwal'     => $schedules->isNotEmpty(),
            'pengalaman' => $user->pengalaman->isNotEmpty(),
            'portofolio' => filled($profile->portfolio_url),
        ];

        $initials = collect(preg_split('/\s+/', trim($user->name), -1, PREG_SPLIT_NO_EMPTY))
            ->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('') ?: 'U';

        return view('mabu.dashboard', [
            'user'                => $user,
            'profile'             => $profile,
            'dataDiri'            => $dataDiri,
            'completeness'        => $profile->completeness($user),
            'checklist'           => $checklist,
            'skills'              => $profile->interests ?? [],
            'initials'            => $initials,
            'applications'        => $applications,
            'applicationCounts'   => $counts,
            'acceptedApplication' => $acceptedApplication,
            'recommendedJobs'     => $recommendedJobs,
            'weeklySchedules'     => $schedules->groupBy('day'),
            'todayName'           => $todayName,
            'nextSchedule'        => $nextSchedule,
        ]);
    }
}
