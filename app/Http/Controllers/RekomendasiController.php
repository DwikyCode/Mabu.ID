<?php

namespace App\Http\Controllers;

use App\Services\ScheduleMatcherService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekomendasiController extends Controller
{
    public function __invoke(Request $request, ScheduleMatcherService $matcher): View
    {
        $user = $request->user()->load('schedules');

        $appliedJobIds = $user->jobApplications()
            ->pluck('job_posting_id')
            ->all();

        $result = $matcher->match($user->schedules, $appliedJobIds);

        return view('mabu.rekomendasi', [
            'activeSemester'  => $user->schedules->isNotEmpty() ? 'KRS Aktif Tersinkron' : null,
            'mainFreeTime'    => $result['mainFreeTime'],
            'recommendations' => $result['recommendations'],
            'freeSchedules'   => $result['freeSchedules'],
            'totalFreeHours'  => $result['totalFreeHours'],
        ]);
    }
}
