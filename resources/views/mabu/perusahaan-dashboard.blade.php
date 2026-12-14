@extends('layouts.perusahaan.mabu')

@section('title', 'Beranda Mitra — ' . auth()->user()->name . ' | MABU')

@section('content')
@php
    $companyUser = auth()->user();
    $companyInitials = collect(preg_split('/\s+/', trim($companyUser->name), -1, PREG_SPLIT_NO_EMPTY))
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('') ?: 'PR';
@endphp

<div class="flex flex-col w-full">

    @if (session('success'))
        <div class="mb-space-lg p-space-md rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-body-sm text-body-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-space-lg p-space-md rounded-xl bg-rose-50 border border-rose-200 text-rose-800 font-body-sm text-body-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px] text-rose-600">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-space-lg p-space-md rounded-xl bg-rose-50 border border-rose-200 text-rose-800 font-body-sm text-body-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- =====================================================================
         TOP GREETING & BUSINESS OPERATIONAL SUMMARY
    ====================================================================== --}}
    <section class="mb-space-lg sm:mb-space-xl">
        <div class="p-4 sm:p-space-xl rounded-xl bg-surface-container-lowest shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-space-md sm:gap-space-lg">
            <div class="flex flex-col gap-space-xs max-w-2xl min-w-0">
                <div class="flex flex-wrap items-center gap-x-space-xs gap-y-1.5">
                    <span class="px-space-xs py-0.5 rounded-full bg-brand-50 text-brand-700 font-label-sm text-label-sm flex items-center gap-1 font-semibold">
                        <span class="material-symbols-outlined text-[15px] text-success" style="font-variation-settings:'FILL' 1;">verified</span>
                        Akun Mitra Usaha
                    </span>
                    <span class="hidden sm:inline font-body-xs text-body-xs text-text-faint-light">•</span>
                    <span class="font-body-xs text-body-xs text-on-surface-variant flex flex-wrap items-center gap-1 min-w-0">
                        <span class="w-6 h-6 rounded-md overflow-hidden bg-surface-container-lowest border border-brand-100/60 flex items-center justify-center p-0.5 flex-shrink-0 shadow-sm">
                            <span class="font-bold text-[10px] text-brand-700">{{ $companyInitials }}</span>
                        </span>
                        <span class="font-semibold text-on-surface">{{ $companyUser->name }}</span>
                        <span class="text-text-faint-light hidden sm:inline">—</span>
                        <span class="text-on-surface-variant break-all sm:break-normal">{{ $companyUser->email }}</span>
                    </span>
                </div>

                <h1 class="font-headline-xl text-2xl font-bold sm:text-headline-xl text-on-surface tracking-tight">
                    Selamat datang, {{ $companyUser->name }}! 👋
                </h1>
                <p class="font-body-md text-sm sm:text-body-md text-on-surface-variant leading-relaxed">
                    Kelola lowongan pekerjaan Anda, tinjau pelamar yang masuk, dan perbarui status seleksi secara langsung.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-space-sm flex-shrink-0 w-full sm:w-auto">
                <button type="button"
                    onclick="document.getElementById('modal-buat-lowongan').classList.remove('hidden')"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-2.5 rounded-xl bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-colors">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Buat Lowongan Baru</span>
                </button>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         QUICK STATUS CARDS
    ====================================================================== --}}
    <section class="grid grid-cols-1 gap-space-md sm:gap-space-lg mb-space-xl sm:mb-space-2xl md:grid-cols-2">

        {{-- Card: Pelamar Butuh Respon --}}
        <div class="p-4 sm:p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
            <div>
                <div class="flex items-center justify-between mb-space-sm">
                    <span class="font-label-md text-label-md text-on-surface-variant font-semibold">Pelamar Butuh Respon</span>
                    <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">pending_actions</span>
                    </div>
                </div>
                <div class="flex items-baseline gap-space-xs mb-space-xs">
                    <span class="font-stat-metric text-3xl sm:text-stat-metric text-brand-600 font-bold">{{ $pendingCount }}</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">Menunggu keputusan</span>
                </div>
                <div class="inline-flex items-center gap-1.5 px-2 py-1 rounded bg-brand-50 text-brand-900 font-body-xs text-body-xs font-medium max-w-full">
                    <span class="material-symbols-outlined text-brand-600 text-[16px] shrink-0">event_available</span>
                    <span class="leading-snug">Total {{ $applications->count() }} lamaran masuk ke lowongan Anda</span>
                </div>
            </div>
            <div class="mt-space-md pt-space-sm bg-surface-container-low rounded-lg p-space-sm flex flex-wrap items-center justify-between gap-2">
                <span class="font-body-xs text-body-xs text-on-surface-variant">Tinjau kandidat masuk</span>
                <a href="#daftar-pelamar" class="font-label-sm text-label-sm text-brand-700 font-semibold hover:underline flex items-center shrink-0">
                    Lihat Pelamar <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            </div>
        </div>

        {{-- Card: Pelamar Diterima --}}
        <div class="p-4 sm:p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
            <div>
                <div class="flex items-center justify-between mb-space-sm">
                    <span class="font-label-md text-label-md text-on-surface-variant font-semibold">Pelamar Diterima</span>
                    <div class="w-9 h-9 rounded-lg bg-surface-container text-brand-700 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">history_edu</span>
                    </div>
                </div>
                <div class="flex items-baseline gap-space-xs mb-space-xs">
                    <span class="font-stat-metric text-3xl sm:text-stat-metric text-on-surface font-bold">{{ $acceptedCount }}</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">Kandidat diterima</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    {{ $jobs->where('status', 'published')->count() }} lowongan sedang tayang aktif dari total {{ $jobs->count() }} lowongan.
                </p>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         TWO COLUMN LAYOUT: MAIN DECISION CENTER & ACTIVITY FEED
    ====================================================================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg lg:gap-space-xl items-start">

        {{-- LEFT COLUMN (8 cols): Pelamar Masuk & Lowongan Aktif --}}
        <div class="lg:col-span-8 flex flex-col gap-space-xl lg:gap-space-2xl min-w-0">

            {{-- Section: Pelamar Siap Divalidasi --}}
            <section class="flex flex-col gap-space-md" id="daftar-pelamar">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm sm:gap-space-xs pb-space-xs">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-space-xs">
                            <h2 class="font-headline-lg text-xl sm:text-headline-lg text-on-surface font-bold">Pelamar Masuk</h2>
                            <span class="px-2 py-0.5 rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm font-semibold">{{ $pendingCount }} Menunggu</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Tinjau pelamar yang melamar ke lowongan usaha Anda dan perbarui statusnya
                        </p>
                    </div>
                    @if ($jobs->isNotEmpty())
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <span class="font-body-xs text-body-xs text-on-surface-variant shrink-0">Filter posisi:</span>
                            <select onchange="filterApplicantsByJob(this.value)" class="flex-1 sm:flex-initial min-w-0 max-w-full px-space-sm py-1.5 rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm focus:outline-none">
                                <option value="all">Semua Posisi</option>
                                @foreach ($jobs as $jobFilter)
                                    <option value="{{ $jobFilter->id }}">{{ $jobFilter->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>

                {{-- Candidate Cards --}}
                <div class="flex flex-col gap-space-md">
                    @forelse ($applications as $app)
                        @php
                            $applicant = $app->user;
                            $job = $app->jobPosting;
                            $dd = $applicant?->dataDiri;
                            $appInitials = collect(preg_split('/\s+/', trim($applicant?->name ?? 'U'), -1, PREG_SPLIT_NO_EMPTY))
                                ->take(2)
                                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                ->implode('') ?: 'U';
                            $badge = $app->statusBadge();
                        @endphp
                        <div class="candidate-card p-4 sm:p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-md hover:shadow-md transition-all" data-job-id="{{ $job?->id }}">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-sm sm:gap-space-md">
                                <div class="flex items-start gap-space-sm sm:gap-space-md min-w-0">
                                    <div class="w-11 h-11 sm:w-14 sm:h-14 rounded-xl bg-secondary-fixed flex items-center justify-center font-headline-md text-sm sm:text-headline-md text-brand-900 font-bold flex-shrink-0">{{ $appInitials }}</div>
                                    <div class="flex flex-col min-w-0 gap-1 sm:gap-1.5">
                                        <div class="flex flex-wrap items-center gap-space-xs mb-0.5">
                                            <span class="font-headline-sm text-headline-sm font-bold text-on-surface">{{ $applicant?->name ?? 'Pelamar' }}</span>
                                            @if ($dd?->campus)
                                                <span class="px-space-xs py-0.5 rounded-full bg-brand-50 text-brand-700 font-label-sm text-label-sm font-semibold">{{ $dd->campus }}</span>
                                            @endif
                                        </div>
                                        <p class="font-body-sm text-body-sm text-brand-700 font-semibold mb-0.5 sm:mb-1">
                                            Melamar: {{ $job?->title ?? 'Lowongan' }}
                                        </p>
                                        <div class="flex flex-wrap items-center gap-x-space-sm sm:gap-x-space-md gap-y-1 font-body-xs text-body-xs text-on-surface-variant">
                                            <span class="break-all sm:break-normal">{{ $applicant?->email }}</span>
                                            @if ($applicant?->phone)
                                                <span>• {{ $applicant?->phone }}</span>
                                            @endif
                                            <span>• Melamar {{ $app->applied_at?->diffForHumans() ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="self-start sm:self-center px-space-sm py-1 rounded-full {{ $badge['bg'] }} font-label-sm text-label-sm font-bold flex items-center gap-1.5 flex-shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                    {{ $app->statusLabel() }}
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-space-xs sm:gap-space-sm pt-space-xs border-t border-brand-100/40">
                                <div class="flex items-center gap-space-xs w-full sm:w-auto">
                                    <button type="button" class="w-full sm:w-auto px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-all text-center"
                                        onclick="showApplicantModal(@js($applicant?->name ?? 'Pelamar'), @js($job?->title ?? '-'), @js($dd?->campus ?: 'Belum diisi'), @js($dd?->major ?: '-'), @js($applicant?->phone ?: '-'), @js($dd?->bio ?: 'Belum ada bio singkat.'))">
                                        Lihat Profil
                                    </button>
                                </div>

                                @if ($app->status !== \App\Models\JobApplication::STATUS_ACCEPTED && $app->status !== \App\Models\JobApplication::STATUS_REJECTED)
                                    <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-space-xs w-full sm:w-auto">
                                        <form method="POST" action="{{ route('perusahaan.pelamar.status', $app) }}" onsubmit="return confirm('Yakin ingin menolak lamaran dari {{ addslashes($applicant?->name ?? 'pelamar ini') }}?')" class="w-full sm:w-auto">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ \App\Models\JobApplication::STATUS_REJECTED }}">
                                            <button type="submit" class="w-full sm:w-auto px-space-md py-2 rounded-lg bg-surface-container-low text-danger font-label-md text-label-md hover:bg-error-container hover:text-on-error-container transition-all text-center">
                                                Tolak
                                            </button>
                                        </form>

                                        <button type="button"
                                            onclick="openInterviewModal(@js(route('perusahaan.pelamar.status', $app)), @js($applicant?->name ?? 'Pelamar'), @js($job?->title ?? 'Lowongan'))"
                                            class="w-full sm:w-auto px-space-sm sm:px-space-md py-2 rounded-lg bg-brand-50 text-brand-700 font-label-md text-xs sm:text-label-md font-semibold hover:bg-brand-100 transition-all text-center">
                                            Jadwalkan Wawancara
                                        </button>

                                        <form method="POST" action="{{ route('perusahaan.pelamar.status', $app) }}" class="col-span-2 sm:col-span-1 w-full sm:w-auto">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ \App\Models\JobApplication::STATUS_ACCEPTED }}">
                                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-all">
                                                <span class="material-symbols-outlined text-[18px]">verified_user</span>
                                                <span>Terima Pelamar</span>
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($app->status === \App\Models\JobApplication::STATUS_ACCEPTED)
                                    <a href="{{ route('perusahaan.kontrak.index', ['application' => $app->id]) }}"
                                       class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-all">
                                        <span class="material-symbols-outlined text-[18px]">history_edu</span>
                                        <span>Buat Kontrak Kerja</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-6 sm:p-space-xl rounded-xl bg-surface-container-lowest border border-dashed border-brand-100 text-center flex flex-col items-center gap-2">
                            <span class="material-symbols-outlined text-[32px] text-on-surface-variant/50">inbox</span>
                            <p class="font-label-md text-label-md text-on-surface font-semibold">Belum ada pelamar yang masuk</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Pelamar yang mendaftar ke lowongan Anda akan muncul di sini secara otomatis.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- Section: Lowongan Aktif Toko Anda --}}
            <section class="flex flex-col gap-space-md pt-space-xs sm:pt-space-md mt-space-lg sm:mt-space-2xl" id="lowongan-aktif">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
                    <div>
                        <h2 class="font-headline-lg text-xl sm:text-headline-lg text-on-surface font-bold">Lowongan Toko Anda</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Daftar lowongan yang tersimpan di database untuk akun perusahaan Anda.
                        </p>
                    </div>
                    <a href="{{ route('perusahaan.lowongan.index') }}"
                        class="inline-flex items-center gap-1 font-label-md text-label-md text-brand-700 font-semibold hover:underline self-start sm:self-auto">
                        <span>Kelola Semua Lowongan</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>

                <div class="flex flex-col gap-space-md sm:gap-space-lg">
                    @forelse ($jobs as $job)
                        <div class="p-4 sm:p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-md hover:shadow-md transition-all border border-brand-100/60">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-sm sm:gap-space-md">
                                <div class="flex items-start gap-space-sm sm:gap-space-md min-w-0">
                                    <div class="w-11 h-11 sm:w-14 sm:h-14 rounded-xl bg-surface-container-lowest border border-brand-100 flex items-center justify-center p-1.5 flex-shrink-0 shadow-sm">
                                        <span class="font-bold text-xs sm:text-sm text-brand-700">{{ $job->initials ?: $companyInitials }}</span>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <div class="flex flex-wrap items-center gap-space-xs mb-0.5">
                                            <h3 class="font-headline-md text-base sm:text-headline-md font-bold text-on-surface">{{ $job->title }}</h3>
                                            @php
                                                $dashJobBadge = match ($job->status) {
                                                    'published' => ['bg' => 'bg-success/10 text-success', 'dot' => 'bg-success', 'label' => 'Tayang Aktif'],
                                                    'completed' => ['bg' => 'bg-emerald-100 text-emerald-800', 'dot' => 'bg-emerald-600', 'label' => 'Selesai (Complete)'],
                                                    'closed'    => ['bg' => 'bg-rose-100 text-rose-800', 'dot' => 'bg-rose-600', 'label' => 'Ditutup'],
                                                    default     => ['bg' => 'bg-surface-container text-on-surface-variant', 'dot' => 'bg-outline', 'label' => 'Draf'],
                                                };
                                            @endphp
                                            <span class="px-space-xs py-0.5 rounded-full {{ $dashJobBadge['bg'] }} font-label-sm text-label-sm font-bold flex items-center gap-1">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $dashJobBadge['dot'] }}"></span>
                                                {{ $dashJobBadge['label'] }}
                                            </span>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-space-xs font-body-xs text-body-xs text-on-surface-variant">
                                            <span class="font-semibold text-brand-700">{{ $job->company_label }}</span>
                                            @if ($job->location)
                                                <span>•</span>
                                                <span class="flex items-center gap-0.5">
                                                    <span class="material-symbols-outlined text-[15px] text-brand-600">location_on</span> {{ $job->location }}
                                                </span>
                                            @endif
                                            <span>•</span>
                                            <span class="text-text-faint-light">Dibuat {{ $job->created_at?->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex flex-wrap sm:flex-col items-baseline sm:items-end justify-between sm:justify-start gap-1.5 sm:gap-1 flex-shrink-0">
                                    <div class="flex items-baseline gap-1">
                                        <span class="font-headline-lg text-lg sm:text-headline-lg font-bold text-brand-700">{{ $job->wage_label }}</span>
                                        @if ($job->wage_unit)
                                            <span class="font-body-xs text-body-xs text-on-surface-variant">{{ $job->wage_unit }}</span>
                                        @endif
                                    </div>
                                    <span class="px-2 py-0.5 rounded bg-brand-50 text-brand-900 font-label-sm text-label-sm font-semibold">
                                        {{ \App\Models\JobPosting::CONTRACTS[$job->contract_type] ?? $job->contract_type }}
                                    </span>
                                </div>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">{{ $job->description }}</p>
                            <div class="mt-space-xs pt-space-sm border-t border-brand-100/50 flex flex-wrap items-center justify-between gap-space-sm sm:gap-space-md">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-2 h-2 rounded-full bg-brand-600 shrink-0"></div>
                                    <span class="font-body-sm text-body-sm text-on-surface-variant">
                                        <strong class="text-on-surface font-bold">{{ $job->applications_count }}</strong> pelamar ({{ $job->pending_applications_count }} menunggu)
                                    </span>
                                </div>
                                <div class="flex items-center gap-space-xs">
                                    <a href="{{ route('perusahaan.lowongan.index') }}" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-all">
                                        Kelola
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 sm:p-space-xl rounded-xl bg-surface-container-lowest border border-dashed border-brand-100 text-center flex flex-col items-center gap-2">
                            <span class="material-symbols-outlined text-[32px] text-on-surface-variant/50">work_outline</span>
                            <p class="font-label-md text-label-md text-on-surface font-semibold">Belum ada lowongan dibuat</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Klik tombol Buat Lowongan Baru untuk mulai menayangkan lowongan Anda.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- RIGHT COLUMN (4 cols): Tips --}}
        <div class="lg:col-span-4 flex flex-col gap-space-lg">
            <div class="p-4 sm:p-space-lg rounded-xl bg-brand-50 flex flex-col gap-space-xs">
                <div class="flex items-center gap-2 text-brand-700 font-label-md text-label-md font-bold">
                    <span class="material-symbols-outlined text-[20px]">lightbulb</span>
                    Tips Menjaring Mahasiswa
                </div>
                <p class="font-body-xs text-body-xs text-brand-900 leading-relaxed">
                    Cantumkan fleksibilitas jam shift di lowongan Anda. Mahasiswa lebih cepat melamar lowongan yang mencantumkan perkiraan jam mulai shift secara spesifik.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Jadwalkan Wawancara --}}
<div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-space-md" id="modal-wawancara">
    <div class="bg-surface-container-lowest rounded-xl max-w-md w-full max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
        <div class="p-space-md flex items-center justify-between bg-brand-50">
            <span class="font-headline-sm text-headline-sm font-bold text-brand-900">Jadwalkan Wawancara</span>
            <button type="button" class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container" onclick="document.getElementById('modal-wawancara').classList.add('hidden')">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>
        <form id="form-wawancara" method="POST" action="#" class="p-4 sm:p-space-lg flex flex-col gap-space-md overflow-y-auto">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="{{ \App\Models\JobApplication::STATUS_INTERVIEW }}">
            <div>
                <p class="font-label-md text-label-md font-bold text-on-surface" id="interview-candidate-name">Pelamar</p>
                <p class="font-body-xs text-body-xs text-brand-700" id="interview-job-title">Posisi</p>
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Catatan / Jadwal Wawancara</label>
                <textarea name="interview_notes" rows="3" required placeholder="Contoh: Wawancara via WhatsApp / datang ke outlet hari Kamis pukul 10:00 WIB."
                    class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none"></textarea>
            </div>
            <div class="flex justify-end gap-space-xs">
                <button type="button" onclick="document.getElementById('modal-wawancara').classList.add('hidden')" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md">Batal</button>
                <button type="submit" class="px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700">Kirim Jadwal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Buat Lowongan Baru --}}
<div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-space-md hidden" id="modal-buat-lowongan">
    <div class="bg-surface-container-lowest rounded-xl max-w-xl w-full max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
        <div class="p-space-md flex items-center justify-between bg-surface-container-low">
            <div class="flex items-center gap-space-xs">
                <span class="material-symbols-outlined text-brand-600">post_add</span>
                <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Buat Lowongan Pekerjaan Baru</span>
            </div>
            <button type="button" class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container"
                onclick="document.getElementById('modal-buat-lowongan').classList.add('hidden')">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>
        <form method="POST" action="{{ route('perusahaan.lowongan.store') }}" class="p-4 sm:p-space-lg flex flex-col gap-space-md overflow-y-auto">
            @csrf
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Judul Pekerjaan / Peran</label>
                <input name="title" type="text" required placeholder="Contoh: Barista Sore, Kasir Booth, Helper Kitchen"
                    class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Kategori</label>
                    <select name="category" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                        @foreach (\App\Models\JobPosting::CATEGORIES as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Jenis Kontrak</label>
                    <select name="contract_type" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                        @foreach (\App\Models\JobPosting::CONTRACTS as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Slot Waktu</label>
                    <select name="time_slot" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                        @foreach (\App\Models\JobPosting::TIME_SLOTS as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Nominal Upah (Rp)</label>
                    <input name="wage" type="number" min="0" required placeholder="120000"
                        class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Satuan Upah</label>
                    <input name="wage_unit" type="text" placeholder="/ shift (5 jam)"
                        class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Lokasi</label>
                    <input name="location" type="text" placeholder="Contoh: Sukolilo, Surabaya"
                        class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Deskripsi &amp; Kualifikasi</label>
                <textarea name="description" rows="3" required placeholder="Jelaskan tugas harian dan syarat yang mudah dipahami pelamar."
                    class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none"></textarea>
            </div>
            <div class="flex items-center justify-end gap-space-xs pt-space-xs">
                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md"
                    onclick="document.getElementById('modal-buat-lowongan').classList.add('hidden')">Batal</button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">publish</span>
                    <span>Tayangkan Lowongan</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Detail Profil Pelamar --}}
<div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-space-md" id="modal-jadwal-pelamar">
    <div class="bg-surface-container-lowest rounded-xl max-w-lg w-full max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
        <div class="p-space-md flex items-center justify-between bg-surface-container-low">
            <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Profil Singkat Pelamar</span>
            <button type="button" class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container"
                onclick="document.getElementById('modal-jadwal-pelamar').classList.add('hidden')">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>
        <div class="p-4 sm:p-space-lg flex flex-col gap-space-md overflow-y-auto">
            <div>
                <h4 class="font-headline-md text-headline-md font-bold text-on-surface" id="detail-nama-pelamar">Nama</h4>
                <p class="font-body-sm text-body-sm text-brand-700 font-semibold" id="detail-posisi-pelamar">Posisi</p>
            </div>
            <div class="p-space-sm rounded-lg bg-brand-50 flex flex-col gap-1">
                <span class="font-label-sm text-label-sm font-bold text-brand-900">Pendidikan &amp; Kontak:</span>
                <p class="font-body-sm text-body-sm text-brand-900 font-medium" id="detail-kampus-pelamar">-</p>
                <p class="font-body-xs text-body-xs text-brand-700" id="detail-kontak-pelamar">-</p>
            </div>
            <div>
                <span class="font-label-sm text-label-sm font-semibold text-on-surface">Bio Pelamar:</span>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1" id="detail-bio-pelamar">-</p>
            </div>
            <div class="flex justify-end pt-space-sm">
                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md"
                    onclick="document.getElementById('modal-jadwal-pelamar').classList.add('hidden')">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function showApplicantModal(nama, posisi, kampus, jurusan, phone, bio) {
        document.getElementById('detail-nama-pelamar').textContent = nama;
        document.getElementById('detail-posisi-pelamar').textContent = 'Melamar: ' + posisi;
        document.getElementById('detail-kampus-pelamar').textContent = kampus + (jurusan && jurusan !== '-' ? ' • ' + jurusan : '');
        document.getElementById('detail-kontak-pelamar').textContent = 'No. HP/WA: ' + phone;
        document.getElementById('detail-bio-pelamar').textContent = bio;
        document.getElementById('modal-jadwal-pelamar').classList.remove('hidden');
    }

    function openInterviewModal(actionUrl, nama, posisi) {
        document.getElementById('form-wawancara').action = actionUrl;
        document.getElementById('interview-candidate-name').textContent = nama;
        document.getElementById('interview-job-title').textContent = 'Posisi: ' + posisi;
        document.getElementById('modal-wawancara').classList.remove('hidden');
    }

    function filterApplicantsByJob(jobId) {
        document.querySelectorAll('.candidate-card').forEach(card => {
            card.style.display = (jobId === 'all' || card.dataset.jobId === jobId) ? '' : 'none';
        });
    }
</script>
@endpush
