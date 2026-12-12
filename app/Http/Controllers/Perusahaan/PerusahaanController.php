<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PerusahaanController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        $jobs = $user->jobPostings()
            ->withCount([
                'applications',
                'applications as pending_applications_count' => fn ($q) => $q->whereIn('status', [
                    JobApplication::STATUS_PENDING,
                    JobApplication::STATUS_REVIEWING,
                    JobApplication::STATUS_INTERVIEW,
                ]),
            ])
            ->latest()
            ->get();

        $applications = JobApplication::query()
            ->whereHas('jobPosting', fn ($q) => $q->where('user_id', $user->id))
            ->with(['user.dataDiri', 'user.schedules', 'jobPosting'])
            ->latest('applied_at')
            ->latest('id')
            ->get();

        return view('mabu.perusahaan-dashboard', [
            'jobs'          => $jobs,
            'applications'  => $applications,
            'pendingCount'  => $applications->whereIn('status', [
                JobApplication::STATUS_PENDING,
                JobApplication::STATUS_REVIEWING,
                JobApplication::STATUS_INTERVIEW,
            ])->count(),
            'acceptedCount' => $applications->where('status', JobApplication::STATUS_ACCEPTED)->count(),
        ]);
    }

    public function profil(): View
    {
        return view('mabu.profil-perusahaan');
    }

    public function lowonganIndex(Request $request): View
    {
        $jobs = $request->user()
            ->jobPostings()
            ->with(['applications.user.dataDiri'])
            ->withCount('applications')
            ->latest()
            ->get();

        return view('mabu.perusahaan-lowongan', [
            'jobs' => $jobs,
        ]);
    }

    public function lowonganCreate(): View
    {
        return view('mabu.perusahaan-create-lowongan');
    }

    public function lowonganStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'         => ['required', 'string', 'max:150'],
            'company_name'  => ['nullable', 'string', 'max:150'],
            'description'   => ['required', 'string'],
            'category'      => ['required', Rule::in(array_keys(JobPosting::CATEGORIES))],
            'contract_type' => ['required', Rule::in(array_keys(JobPosting::CONTRACTS))],
            'time_slot'     => ['required', Rule::in(array_keys(JobPosting::TIME_SLOTS))],
            'wage'          => ['required', 'integer', 'min:0'],
            'wage_unit'     => ['nullable', 'string', 'max:40'],
            'location'      => ['nullable', 'string', 'max:150'],
            'is_remote'     => ['nullable', 'boolean'],
            'status'        => ['nullable', Rule::in(['draft', 'published'])],
        ]);

        $status = $data['status'] ?? 'published';

        $request->user()->jobPostings()->create([
            'title'         => $data['title'],
            'company_name'  => $data['company_name'] ?? $request->user()->name,
            'description'   => $data['description'],
            'category'      => $data['category'],
            'contract_type' => $data['contract_type'],
            'time_slot'     => $data['time_slot'],
            'wage'          => $data['wage'],
            'wage_unit'     => $data['wage_unit'] ?? null,
            'location'      => $data['location'] ?? null,
            'is_remote'     => (bool) ($data['is_remote'] ?? false),
            'status'        => $status,
            'published_at'  => $status === 'published' ? now() : null,
        ]);

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan berhasil dibuat.');
    }

    public function lowonganUpdate(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        abort_unless($jobPosting->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'title'         => ['sometimes', 'required', 'string', 'max:150'],
            'description'   => ['sometimes', 'required', 'string'],
            'category'      => ['sometimes', 'required', Rule::in(array_keys(JobPosting::CATEGORIES))],
            'contract_type' => ['sometimes', 'required', Rule::in(array_keys(JobPosting::CONTRACTS))],
            'time_slot'     => ['sometimes', 'required', Rule::in(array_keys(JobPosting::TIME_SLOTS))],
            'wage'          => ['sometimes', 'required', 'integer', 'min:0'],
            'wage_unit'     => ['nullable', 'string', 'max:40'],
            'location'      => ['nullable', 'string', 'max:150'],
            'status'        => ['sometimes', 'required', Rule::in(['draft', 'published', 'closed'])],
        ]);

        if (isset($data['status']) && $data['status'] === 'published' && ! $jobPosting->published_at) {
            $data['published_at'] = now();
        }

        $jobPosting->update($data);

        return back()->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function lowonganDestroy(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        abort_unless($jobPosting->user_id === $request->user()->id, 403);

        $jobPosting->delete();

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }

    public function updateApplicationStatus(Request $request, JobApplication $jobApplication): RedirectResponse
    {
        $jobPosting = $jobApplication->jobPosting;
        abort_unless($jobPosting?->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'status'          => ['required', Rule::in(JobApplication::STATUSES)],
            'interview_notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['status'] === JobApplication::STATUS_ACCEPTED && $jobPosting->status === JobPosting::STATUS_COMPLETED) {
            return back()->with('error', 'Lowongan ini sudah selesai karena pelamar lain telah diterima.');
        }

        DB::transaction(function () use ($jobApplication, $jobPosting, $data) {
            $jobApplication->update([
                'status'          => $data['status'],
                'interview_notes' => $data['interview_notes'] ?? $jobApplication->interview_notes,
            ]);

            if ($data['status'] === JobApplication::STATUS_ACCEPTED) {
                $jobPosting->update([
                    'status' => JobPosting::STATUS_COMPLETED,
                ]);
            }
        });

        $message = $data['status'] === JobApplication::STATUS_ACCEPTED
            ? 'Pelamar diterima dan status lowongan otomatis menjadi Selesai (Complete).'
            : 'Status lamaran pelamar berhasil diperbarui.';

        return back()->with('success', $message);
    }
}
