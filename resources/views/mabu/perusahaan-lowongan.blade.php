@extends('layouts.perusahaan.mabu')

@section('title', 'Lowongan Saya - ' . (auth()->user()->usaha?->nama_usaha ?: auth()->user()->name))

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
    }
    .bg-secondary-fixed { background-color: #d8e2ff; }
    .hover\:bg-error-container:hover { background-color: #ffdad6; }
    .hover\:text-on-error-container:hover { color: #93000a; }
</style>
@endpush

@section('content')
@php
    $companyUser = auth()->user();
    $companyName = $companyUser->usaha?->nama_usaha ?: $companyUser->name;
    $companyInitials = collect(preg_split('/\s+/', trim($companyName), -1, PREG_SPLIT_NO_EMPTY))
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('') ?: 'PR';

    $totalCount = $jobs->count();
    $publishedCount = $jobs->where('status', 'published')->count();
    $completedCount = $jobs->where('status', 'completed')->count();
    $draftCount = $jobs->where('status', 'draft')->count();
    $closedCount = $jobs->where('status', 'closed')->count();
@endphp

<div class="flex flex-col gap-space-xl w-full">

    @if (session('success'))
        <div class="p-space-md rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-body-sm text-body-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-space-md rounded-xl bg-rose-50 border border-rose-200 text-rose-800 font-body-sm text-body-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Page Title & Primary CTA --}}
    <section class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
        <div class="flex flex-col gap-space-xxs">
            <div class="flex items-center gap-space-xs">
                <span class="px-space-xs py-0.5 rounded-full bg-brand-50 text-brand-700 font-label-sm text-label-sm inline-flex items-center gap-1 font-semibold">
                    <span class="material-symbols-outlined text-[15px] text-success" style="font-variation-settings: 'FILL' 1;">verified</span>
                    {{ $companyName }}
                </span>
                <span class="font-body-xs text-body-xs text-on-surface-variant">•</span>
                <span class="font-body-xs text-body-xs text-on-surface-variant">{{ $companyUser->email }}</span>
            </div>
            <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight text-balance">Lowongan Saya</h1>
            <p class="font-body-md text-body-md text-on-surface-variant text-pretty">
                Kelola status penayangan lowongan dan tindak lanjuti pelamar yang masuk.
            </p>
        </div>
        <div class="flex items-center gap-space-sm flex-shrink-0">
            <a href="{{ route('perusahaan.lowongan.create') }}" class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-colors">
                <span class="material-symbols-outlined text-[20px]">post_add</span>
                <span>Buat Lowongan Baru</span>
            </a>
        </div>
    </section>

    {{-- Filter Tabs & Search --}}
    <section class="p-space-sm rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
        <div class="flex items-center gap-space-xs overflow-x-auto" id="filter-tabs" role="tablist">
            <button type="button" onclick="setStatusFilter('all', this)" class="status-tab px-space-md py-space-xs rounded-lg bg-primary-container text-on-primary font-label-md text-label-md inline-flex items-center gap-space-xs whitespace-nowrap transition-colors">
                <span>Semua</span>
                <span class="px-1.5 py-0.5 rounded-full bg-white text-brand-700 font-label-sm text-label-sm tabular-nums">{{ $totalCount }}</span>
            </button>
            <button type="button" onclick="setStatusFilter('published', this)" class="status-tab px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label-md text-label-md inline-flex items-center gap-space-xs whitespace-nowrap transition-colors">
                <span>Tayang Aktif</span>
                <span class="px-1.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm tabular-nums">{{ $publishedCount }}</span>
            </button>
            <button type="button" onclick="setStatusFilter('completed', this)" class="status-tab px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label-md text-label-md inline-flex items-center gap-space-xs whitespace-nowrap transition-colors">
                <span>Selesai</span>
                <span class="px-1.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm tabular-nums">{{ $completedCount }}</span>
            </button>
            <button type="button" onclick="setStatusFilter('draft', this)" class="status-tab px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label-md text-label-md inline-flex items-center gap-space-xs whitespace-nowrap transition-colors">
                <span>Draf</span>
                <span class="px-1.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm tabular-nums">{{ $draftCount }}</span>
            </button>
            <button type="button" onclick="setStatusFilter('closed', this)" class="status-tab px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label-md text-label-md inline-flex items-center gap-space-xs whitespace-nowrap transition-colors">
                <span>Ditutup</span>
                <span class="px-1.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm tabular-nums">{{ $closedCount }}</span>
            </button>
        </div>

        <div class="relative w-full md:w-64">
            <span class="material-symbols-outlined absolute left-space-sm top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input id="local-search" oninput="filterJobs()" type="text" placeholder="Cari posisi atau lokasi..." class="w-full pl-9 pr-space-sm py-2 rounded-lg bg-surface-container-low border-0 text-on-surface placeholder:text-on-surface-variant font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
    </section>

    {{-- Job Postings List --}}
    <section class="flex flex-col gap-space-md" id="job-list">
        @forelse ($jobs as $job)
            @php
                $statusLabel = match ($job->status) {
                    'published' => 'Tayang Aktif',
                    'completed' => 'Selesai (Complete)',
                    'closed'    => 'Ditutup',
                    default     => 'Draf',
                };
                $statusBadge = match ($job->status) {
                    'published' => ['bg' => 'bg-success/15 text-on-surface', 'dot' => 'bg-success'],
                    'completed' => ['bg' => 'bg-emerald-100 text-emerald-800', 'dot' => 'bg-emerald-600'],
                    'closed'    => ['bg' => 'bg-rose-100 text-rose-800', 'dot' => 'bg-rose-600'],
                    default     => ['bg' => 'bg-surface-container text-on-surface-variant', 'dot' => 'bg-outline'],
                };
                $applicantsPayload = $job->applications->map(fn ($app) => [
                    'name'   => $app->user?->name ?? 'Pelamar',
                    'campus' => $app->user?->dataDiri?->campus ?: 'Pelamar MABU',
                    'status' => $app->statusLabel(),
                    'initials' => collect(preg_split('/\s+/', trim($app->user?->name ?? 'U'), -1, PREG_SPLIT_NO_EMPTY))
                        ->take(2)
                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                        ->implode('') ?: 'U',
                ])->values();
            @endphp
            <article class="job-card p-space-lg rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col gap-space-md hover:shadow-md transition-shadow"
                     data-status="{{ $job->status }}"
                     data-title="{{ mb_strtolower($job->title . ' ' . ($job->location ?? '')) }}">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
                    <div class="flex items-start gap-space-md min-w-0">
                        <div class="w-14 h-14 rounded-xl bg-surface-container-lowest border border-brand-100 flex items-center justify-center p-1.5 flex-shrink-0 shadow-sm">
                            <span class="font-bold text-sm text-brand-700">{{ $companyInitials }}</span>
                        </div>
                        <div class="flex flex-col min-w-0 gap-1">
                            <div class="flex flex-wrap items-center gap-space-xs">
                                <h2 class="font-headline-md text-headline-md font-bold text-on-surface">{{ $job->title }}</h2>
                                <span class="px-space-xs py-0.5 rounded-full {{ $statusBadge['bg'] }} font-label-sm text-label-sm inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusBadge['dot'] }}"></span>
                                    {{ $statusLabel }}
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center gap-space-xs font-body-xs text-body-xs text-on-surface-variant">
                                <span class="font-semibold text-brand-700">{{ $companyName }}</span>
                                @if ($job->location)
                                    <span>•</span>
                                    <span class="inline-flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-[15px] text-brand-600">location_on</span>
                                        {{ $job->location }}
                                    </span>
                                @endif
                                <span>•</span>
                                <span class="text-on-surface-variant">Dibuat {{ $job->created_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex sm:flex-col items-baseline sm:items-end justify-between sm:justify-start gap-1 flex-shrink-0">
                        <div class="flex items-baseline gap-1">
                            <span class="font-headline-lg text-headline-lg font-bold text-brand-700 tabular-nums">{{ $job->wage_label }}</span>
                            @if ($job->wage_unit)
                                <span class="font-body-xs text-body-xs text-on-surface-variant">{{ $job->wage_unit }}</span>
                            @endif
                        </div>
                        <span class="px-2 py-0.5 rounded bg-brand-50 text-brand-900 font-label-sm text-label-sm font-semibold">
                            {{ \App\Models\JobPosting::CONTRACTS[$job->contract_type] ?? $job->contract_type }}
                        </span>
                    </div>
                </div>

                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed text-pretty">
                    {{ $job->description }}
                </p>

                <div class="flex flex-wrap items-center gap-space-xs">
                    <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                        <span class="material-symbols-outlined text-[16px] text-brand-600">schedule</span>
                        <span>{{ \App\Models\JobPosting::TIME_SLOTS[$job->time_slot] ?? $job->time_slot }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                        <span class="material-symbols-outlined text-[16px] text-success">category</span>
                        <span>{{ \App\Models\JobPosting::CATEGORIES[$job->category] ?? $job->category }}</span>
                    </span>
                </div>

                <div class="pt-space-sm border-t border-brand-100/50 flex flex-wrap items-center justify-between gap-space-md">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">
                            <strong class="text-on-surface font-bold tabular-nums">{{ $job->applications_count }}</strong> pelamar masuk
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center gap-space-xs">
                        @if ($job->status !== \App\Models\JobPosting::STATUS_COMPLETED)
                            <form method="POST" action="{{ route('perusahaan.lowongan.update', $job) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $job->status === 'published' ? 'closed' : 'published' }}">
                                <button type="submit" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface-variant font-label-md text-label-md hover:bg-surface-container transition-colors">
                                    <span>{{ $job->status === 'published' ? 'Tutup' : 'Tayangkan' }}</span>
                                </button>
                            </form>

                            <button type="button"
                                onclick="openEditModal(@js(route('perusahaan.lowongan.update', $job)), @js($job->title), @js($job->wage), @js($job->wage_unit ?? ''), @js($job->location ?? ''), @js($job->description))"
                                class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors">
                                <span>Edit Lowongan</span>
                            </button>
                        @endif

                        <form method="POST" action="{{ route('perusahaan.lowongan.destroy', $job) }}" onsubmit="return confirm('Hapus lowongan {{ addslashes($job->title) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-space-md py-2 rounded-lg bg-surface-container-low text-danger font-label-md text-label-md hover:bg-error-container hover:text-on-error-container transition-colors">
                                <span>Hapus</span>
                            </button>
                        </form>

                        <button type="button" onclick="openApplicantsModal(@js($job->title), @js($applicantsPayload))"
                            class="inline-flex items-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[18px]">group</span>
                            <span>Lihat Pelamar ({{ $job->applications_count }})</span>
                        </button>
                    </div>
                </div>
            </article>
        @empty
            <div class="p-space-2xl rounded-xl bg-surface-container-lowest border border-dashed border-brand-100 text-center flex flex-col items-center gap-space-sm">
                <div class="w-12 h-12 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">work_outline</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Belum ada lowongan dibuat</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant max-w-md">Buat lowongan pertama Anda agar pelamar dapat melihat dan melamar pekerjaan yang Anda tawarkan.</p>
                <a href="{{ route('perusahaan.lowongan.create') }}" class="mt-2 inline-flex items-center gap-1 px-space-lg py-2 rounded-xl bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Buat Lowongan Baru</span>
                </a>
            </div>
        @endforelse
    </section>

    {{-- Empty Search State (hidden by default) --}}
    <div id="empty-state" class="hidden p-space-2xl rounded-xl bg-surface-container-lowest border border-brand-100/60 text-center flex flex-col items-center gap-space-sm">
        <div class="w-12 h-12 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]">work_off</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Tidak ada lowongan yang cocok</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant max-w-md">Coba ubah filter status atau kata kunci pencarian Anda.</p>
    </div>

</div>

{{-- MODAL: Edit Lowongan --}}
<div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-space-md hidden" id="modal-edit-lowongan">
    <div class="bg-surface-container-lowest rounded-xl max-w-lg w-full flex flex-col shadow-xl overflow-hidden">
        <div class="p-space-md flex items-center justify-between bg-surface-container-low">
            <div class="flex items-center gap-space-xs">
                <span class="material-symbols-outlined text-brand-600">edit_note</span>
                <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Edit Lowongan</span>
            </div>
            <button class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container" onclick="closeModal('modal-edit-lowongan')" type="button">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>
        <form id="form-edit-lowongan" method="POST" action="#" class="p-space-lg flex flex-col gap-space-md">
            @csrf
            @method('PATCH')
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Judul Pekerjaan</label>
                <input id="edit-title" name="title" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" required type="text">
            </div>
            <div class="grid grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Nominal Upah (Rp)</label>
                    <input id="edit-wage" name="wage" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" min="0" required type="number">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Satuan Upah</label>
                    <input id="edit-wage-unit" name="wage_unit" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" type="text">
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Lokasi</label>
                <input id="edit-location" name="location" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" type="text">
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Deskripsi</label>
                <textarea id="edit-description" name="description" rows="3" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" required></textarea>
            </div>
            <div class="flex items-center justify-end gap-space-xs pt-space-xs">
                <button class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md" onclick="closeModal('modal-edit-lowongan')" type="button">Batal</button>
                <button class="px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL: Ringkasan Pelamar per Lowongan --}}
<div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-space-md hidden" id="modal-pelamar">
    <div class="bg-surface-container-lowest rounded-xl max-w-lg w-full flex flex-col shadow-xl overflow-hidden">
        <div class="p-space-md flex items-center justify-between bg-brand-50">
            <div class="flex flex-col">
                <span class="font-label-sm text-label-sm text-brand-700 font-bold">Pelamar Masuk</span>
                <span class="font-headline-sm text-headline-sm font-bold text-brand-900" id="applicants-job-title">Posisi</span>
            </div>
            <button class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container" onclick="closeModal('modal-pelamar')" type="button">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>
        <div class="p-space-lg flex flex-col gap-space-sm">
            <div id="applicants-modal-list" class="flex flex-col gap-space-sm max-h-80 overflow-y-auto"></div>
            <div class="flex justify-end pt-space-xs gap-space-xs">
                <a href="{{ route('perusahaan.dashboard') }}#daftar-pelamar" class="px-space-md py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md">Kelola di Dashboard</a>
                <button type="button" onclick="closeModal('modal-pelamar')" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentStatus = 'all';

    function setStatusFilter(status, btn) {
        currentStatus = status;
        document.querySelectorAll('#filter-tabs .status-tab').forEach(el => {
            el.classList.remove('bg-primary-container', 'text-on-primary');
            el.classList.add('text-on-surface-variant', 'hover:bg-surface-container-low');
            const badge = el.querySelector('span:last-child');
            if (badge) {
                badge.classList.remove('bg-white', 'text-brand-700');
                badge.classList.add('bg-surface-container', 'text-on-surface');
            }
        });
        btn.classList.add('bg-primary-container', 'text-on-primary');
        btn.classList.remove('text-on-surface-variant', 'hover:bg-surface-container-low');
        const activeBadge = btn.querySelector('span:last-child');
        if (activeBadge) {
            activeBadge.classList.add('bg-white', 'text-brand-700');
            activeBadge.classList.remove('bg-surface-container', 'text-on-surface');
        }
        filterJobs();
    }

    function filterJobs() {
        const q = (document.getElementById('local-search')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.job-card');
        if (cards.length === 0) return;

        let visibleCount = 0;
        cards.forEach(card => {
            const title = card.dataset.title || '';
            const status = card.dataset.status || '';
            const matchStatus = currentStatus === 'all' || status === currentStatus;
            const matchSearch = !q || title.includes(q);
            if (matchStatus && matchSearch) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        const emptyState = document.getElementById('empty-state');
        if (visibleCount === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }

    function openEditModal(updateUrl, title, wage, wageUnit, location, description) {
        document.getElementById('form-edit-lowongan').action = updateUrl;
        document.getElementById('edit-title').value = title;
        document.getElementById('edit-wage').value = wage;
        document.getElementById('edit-wage-unit').value = wageUnit;
        document.getElementById('edit-location').value = location;
        document.getElementById('edit-description').value = description;
        document.getElementById('modal-edit-lowongan').classList.remove('hidden');
    }

    function openApplicantsModal(title, applicants) {
        document.getElementById('applicants-job-title').textContent = title + ' (' + applicants.length + ' Pelamar)';
        const list = document.getElementById('applicants-modal-list');
        list.innerHTML = '';

        if (!applicants.length) {
            list.innerHTML = '<p class="text-sm text-on-surface-variant text-center py-4">Belum ada pelamar untuk lowongan ini.</p>';
        } else {
            applicants.forEach(app => {
                const row = document.createElement('div');
                row.className = 'p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between gap-space-sm';
                row.innerHTML = `
                    <div class="flex items-center gap-space-sm min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-secondary-fixed text-brand-900 font-headline-sm font-bold flex items-center justify-center flex-shrink-0"></div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-md text-label-md text-on-surface font-bold truncate"></span>
                            <span class="font-body-xs text-body-xs text-on-surface-variant truncate"></span>
                        </div>
                    </div>
                    <span class="px-space-sm py-1 rounded-full bg-brand-50 text-brand-700 font-label-sm text-label-sm font-semibold"></span>
                `;
                row.querySelector('.w-10').textContent = app.initials;
                row.querySelector('.font-bold.truncate').textContent = app.name;
                row.querySelector('.text-on-surface-variant.truncate').textContent = app.campus;
                row.querySelector('.rounded-full').textContent = app.status;
                list.appendChild(row);
            });
        }

        document.getElementById('modal-pelamar').classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
</script>
@endpush
