@extends('layouts.perusahaan.mabu')

@section('title', 'Generate Kontrak Kerja - MABU Mitra UMKM')

@push('styles')
<style>
    @media print {
        body * { visibility: hidden; }
        #contractPreviewCard, #contractPreviewCard * { visibility: visible; }
        #contractPreviewCard {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
        }
        .no-print { display: none !important; }
    }
</style>
@endpush

@section('content')
@php
    $employer = $employer ?? auth()->user()?->load('usaha');
    $applications = $applications ?? \App\Models\JobApplication::query()
        ->whereHas('jobPosting', fn ($q) => $q->where('user_id', $employer?->id))
        ->with(['user.dataDiri', 'jobPosting', 'workContract'])
        ->latest('applied_at')
        ->latest('id')
        ->get();

    $acceptedApplications = $acceptedApplications ?? $applications
        ->where('status', \App\Models\JobApplication::STATUS_ACCEPTED)
        ->values();

    $contracts = $contracts ?? collect();
    $requestedId = (int) request()->query('application');
    $selectedApplication = $selectedApplication
        ?? $acceptedApplications->firstWhere('id', $requestedId)
        ?? $acceptedApplications->first();

    $companyName = $employer?->usaha?->nama_usaha ?: ($employer?->name ?? 'Perusahaan');
    $companyAddress = $employer?->usaha?->alamat ?: 'Alamat perusahaan belum dilengkapi';
    $companyEmail = $employer?->email ?? '-';

    $selectedJob = $selectedApplication?->jobPosting;
    $selectedWorker = $selectedApplication?->user;
    $selectedWorkerData = $selectedWorker?->dataDiri;
    $existingContract = $existingContract ?? $selectedApplication?->workContract;
    $hasContractStoreRoute = \Illuminate\Support\Facades\Route::has('perusahaan.kontrak.store');

    $defaultSchedule = old(
        'schedule_summary',
        $existingContract?->schedule_summary
            ?? ($selectedJob ? (\App\Models\JobPosting::TIME_SLOTS[$selectedJob->time_slot] ?? $selectedJob->time_slot) : '')
    );
    $defaultWage = old('wage_amount', $existingContract?->wage_amount ?? $selectedJob?->wage ?? 0);
    $defaultWageUnit = old('wage_unit', $existingContract?->wage_unit ?? $selectedJob?->wage_unit ?? '');
    $defaultStartDate = old('start_date', $existingContract?->start_date?->toDateString() ?? now()->toDateString());
    $defaultEndDate = old('end_date', $existingContract?->end_date?->toDateString() ?? '');
    $defaultTerms = old('additional_terms', $existingContract?->additional_terms ?? '');
    $previewContractNumber = $existingContract?->contract_number
        ?? ($selectedApplication
            ? ('KTR-' . now()->format('Ymd') . '-' . str_pad((string) $selectedApplication->id, 4, '0', STR_PAD_LEFT))
            : 'KTR-DRAFT');
    $contractTypeLabel = $selectedJob ? (\App\Models\JobPosting::CONTRACTS[$selectedJob->contract_type] ?? $selectedJob->contract_type) : 'Paruh Waktu (Part-Time)';
@endphp

<div class="space-y-6">

    <!-- Header Halaman -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs no-print">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-1.5 text-muted text-xs font-medium">
                    <a class="hover:text-primary transition-colors" href="{{ route('perusahaan.dashboard') }}">Beranda</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-ink font-semibold">Generate Kontrak Kerja</span>
                </div>
                <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Generate Kontrak Kerja</h1>
                <p class="text-xs sm:text-sm text-muted">
                    Buat dan tinjau kontrak kerja resmi secara otomatis dari daftar lamaran pelamar yang telah diterima.
                </p>
            </div>

            <a href="{{ route('perusahaan.pelamar.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-primary font-heading text-xs font-semibold transition-colors shrink-0">
                <span class="material-symbols-outlined text-[18px]">group</span>
                <span>Lihat Pelamar Masuk</span>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2 no-print">
            <span class="material-symbols-outlined text-[18px] text-emerald-600 shrink-0">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2 no-print">
            <span class="material-symbols-outlined text-[18px] text-rose-600 shrink-0">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1 no-print">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Daftar Pelamar Masuk (Kelola Terima / Tolak & Unduh CV) -->
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden no-print">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">groups</span>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-heading font-bold text-base text-ink">Daftar Pelamar Masuk</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-surface-container-low text-primary font-bold text-[11px]">
                            {{ $applications->count() }} Pelamar
                        </span>
                    </div>
                    <p class="text-[11px] text-muted">
                        Tinjau pelamar yang masuk, unduh CV hasil generate pekerja, lalu terima atau tolak lamaran secara langsung.
                    </p>
                </div>
            </div>
        </div>

        @if ($applications->isEmpty())
            <div class="p-8 text-center text-xs text-muted">
                Belum ada pekerja yang melamar ke lowonganmu. Pelamar yang melamar akan otomatis tampil di sini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-400 uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-5 font-semibold">Pelamar</th>
                            <th class="py-3 px-4 font-semibold">Lowongan Dilamar</th>
                            <th class="py-3 px-4 font-semibold">Tanggal Lamar</th>
                            <th class="py-3 px-4 font-semibold text-center">Status</th>
                            <th class="py-3 px-5 font-semibold text-right">CV &amp; Kelola</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($applications as $app)
                            @php
                                $badge = $app->statusBadge();
                                $applicant = $app->user;
                                $applicantData = $applicant?->dataDiri;
                                $isAccepted = $app->status === \App\Models\JobApplication::STATUS_ACCEPTED;
                                $isRejected = $app->status === \App\Models\JobApplication::STATUS_REJECTED;
                                $jobCompleted = $app->jobPosting?->status === \App\Models\JobPosting::STATUS_COMPLETED;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3.5 px-5">
                                    <div class="font-bold text-ink">{{ $applicant?->name ?? 'Pelamar' }}</div>
                                    <div class="text-[11px] text-muted">
                                        {{ $applicant?->email ?? '-' }}@if ($applicant?->phone) • {{ $applicant->phone }}@endif
                                    </div>
                                    @if ($applicantData?->campus || $applicantData?->major)
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            {{ collect([$applicantData?->campus, $applicantData?->major])->filter()->implode(' — ') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-ink">{{ $app->jobPosting?->title ?? 'Lowongan' }}</div>
                                    <div class="text-[11px] text-muted">
                                        {{ \App\Models\JobPosting::CONTRACTS[$app->jobPosting?->contract_type] ?? $app->jobPosting?->contract_type }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $app->applied_at?->translatedFormat('d M Y') ?? $app->created_at?->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $badge['bg'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                        {{ $app->statusLabel() }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5 flex-wrap">
                                        <a href="{{ route('perusahaan.pelamar.cv', $app) }}"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-slate-200 hover:border-primary hover:text-primary bg-white text-ink font-semibold transition-colors"
                                           title="Unduh CV PDF Pekerja">
                                            <span class="material-symbols-outlined text-[15px]">download</span>
                                            <span>Unduh CV</span>
                                        </a>

                                        @if ($isAccepted)
                                            <a href="{{ route('perusahaan.kontrak.index', ['application' => $app->id]) }}#generateContractForm"
                                               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-primary hover:bg-blue-700 text-white font-semibold transition-colors">
                                                <span class="material-symbols-outlined text-[15px]">history_edu</span>
                                                <span>{{ $app->workContract ? 'Kelola Kontrak' : 'Buat Kontrak' }}</span>
                                            </a>
                                        @else
                                            @if (! $jobCompleted)
                                                <form method="POST" action="{{ route('perusahaan.pelamar.status', $app) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ \App\Models\JobApplication::STATUS_ACCEPTED }}">
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition-colors cursor-pointer">
                                                        <span class="material-symbols-outlined text-[15px]">check</span>
                                                        <span>Terima</span>
                                                    </button>
                                                </form>
                                            @endif

                                            @if (! $isRejected)
                                                <form method="POST" action="{{ route('perusahaan.pelamar.status', $app) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ \App\Models\JobApplication::STATUS_REJECTED }}">
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-semibold transition-colors cursor-pointer">
                                                        <span class="material-symbols-outlined text-[15px]">close</span>
                                                        <span>Tolak</span>
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($acceptedApplications->isEmpty())
        <!-- Empty State Saat Belum Ada Lamaran Diterima -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs px-6 py-16 text-center flex flex-col items-center justify-center">
            <div class="w-16 h-16 rounded-2xl bg-surface-container-low text-primary flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-[34px]">history_edu</span>
            </div>
            <h2 class="font-heading text-lg sm:text-xl font-extrabold text-ink">Belum ada lamaran yang diterima</h2>
            <p class="text-xs sm:text-sm text-muted max-w-md mt-2 leading-relaxed">
                Kontrak kerja hanya dapat dibuat dari pelamar dengan status <strong>Diterima</strong>. Tinjau pelamar yang masuk dan terima kandidat terlebih dahulu.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('perusahaan.pelamar.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold shadow-xs transition-colors">
                    <span class="material-symbols-outlined text-[18px]">group</span>
                    <span>Tinjau Pelamar Masuk</span>
                </a>
                <a href="{{ route('perusahaan.lowongan.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-primary font-heading text-xs font-semibold transition-colors">
                    <span class="material-symbols-outlined text-[18px]">work_outline</span>
                    <span>Kelola Lowongan</span>
                </a>
            </div>
        </section>
    @else
        <!-- Area Utama: Form Konfigurasi (Kiri) + Pratinjau Kontrak (Kanan) -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

            <!-- KOLOM KIRI (5/12): PILIH LAMARAN & PENGATURAN KONTRAK -->
            <section class="xl:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5 no-print">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-surface-container-low text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">tune</span>
                        </div>
                        <div>
                            <h2 class="font-heading font-bold text-base text-ink">Detail Kontrak Kerja</h2>
                            <p class="text-[11px] text-muted">Pilih pelamar diterima &amp; sesuaikan ketentuan</p>
                        </div>
                    </div>
                    @if ($existingContract)
                        <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                            Sudah Dibuat
                        </span>
                    @endif
                </div>

                <!-- Pilihan Lamaran yang Diterima -->
                <div class="space-y-1.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <label for="selectAcceptedApp" class="block font-semibold text-ink">Pilih Lamaran Diterima</label>
                        @if ($selectedApplication)
                            <a href="{{ route('perusahaan.pelamar.cv', $selectedApplication) }}"
                               class="inline-flex items-center gap-1 text-[11px] font-semibold text-primary hover:underline">
                                <span class="material-symbols-outlined text-[14px]">download</span>
                                <span>Unduh CV Pekerja</span>
                            </a>
                        @endif
                    </div>
                    <select id="selectAcceptedApp"
                            onchange="if (this.value) window.location.href = this.value"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink font-medium focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach ($acceptedApplications as $appOption)
                            <option value="{{ route('perusahaan.kontrak.index', ['application' => $appOption->id]) }}"
                                    @selected($selectedApplication && $selectedApplication->id === $appOption->id)>
                                {{ $appOption->user?->name ?? 'Pelamar' }} — {{ $appOption->jobPosting?->title ?? 'Lowongan' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Notifikasi Frontend Saat Kontrak Dibuat -->
                <div id="frontendContractAlert" class="hidden p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-emerald-600 shrink-0">check_circle</span>
                    <span id="frontendContractAlertText">Kontrak kerja berhasil dibuat.</span>
                </div>

                <!-- Form Generate Kontrak -->
                <form id="generateContractForm"
                      method="POST"
                      action="{{ $hasContractStoreRoute ? route('perusahaan.kontrak.store') : '#' }}"
                      data-has-backend="{{ $hasContractStoreRoute ? '1' : '0' }}"
                      onsubmit="return handleGenerateContract(event)"
                      class="space-y-4 text-xs">
                    @csrf
                    <input type="hidden" name="job_application_id" value="{{ $selectedApplication->id }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="inputStartDate" class="block font-semibold text-ink mb-1">Tanggal Mulai Kerja</label>
                            <input id="inputStartDate" name="start_date" type="date" required value="{{ $defaultStartDate }}"
                                   oninput="syncContractPreview()"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink focus:outline-none focus:ring-2 focus:ring-primary/20">
                        </div>
                        <div>
                            <label for="inputEndDate" class="block font-semibold text-ink mb-1">Tanggal Selesai (Opsional)</label>
                            <input id="inputEndDate" name="end_date" type="date" value="{{ $defaultEndDate }}"
                                   oninput="syncContractPreview()"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink focus:outline-none focus:ring-2 focus:ring-primary/20">
                        </div>
                    </div>

                    <div>
                        <label for="inputSchedule" class="block font-semibold text-ink mb-1">Jadwal Kerja / Shift</label>
                        <input id="inputSchedule" name="schedule_summary" type="text" required value="{{ $defaultSchedule }}"
                               oninput="syncContractPreview()"
                               placeholder="Contoh: Shift Sore (17:00 - 21:00), Senin - Jumat"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="inputWage" class="block font-semibold text-ink mb-1">Nominal Gaji (Rp)</label>
                            <input id="inputWage" name="wage_amount" type="number" min="0" required value="{{ $defaultWage }}"
                                   oninput="syncContractPreview()"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink focus:outline-none focus:ring-2 focus:ring-primary/20">
                        </div>
                        <div>
                            <label for="inputWageUnit" class="block font-semibold text-ink mb-1">Satuan Pembayaran</label>
                            <input id="inputWageUnit" name="wage_unit" type="text" value="{{ $defaultWageUnit }}"
                                   oninput="syncContractPreview()"
                                   placeholder="Contoh: / shift atau / bulan"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20">
                        </div>
                    </div>

                    <div>
                        <label for="inputTerms" class="block font-semibold text-ink mb-1">Ketentuan Tambahan (Opsional)</label>
                        <textarea id="inputTerms" name="additional_terms" rows="4"
                                  oninput="syncContractPreview()"
                                  placeholder="Contoh: Pekerja wajib hadir 15 menit sebelum shift dimulai dan mengonfirmasi izin minimal H-1."
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20">{{ $defaultTerms }}</textarea>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <button type="submit"
                                class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-bold shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[18px]">history_edu</span>
                            <span>{{ $existingContract ? 'Perbarui Kontrak Kerja' : 'Buat Kontrak Kerja' }}</span>
                        </button>
                        <button type="button" onclick="window.print()"
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-ink font-heading text-xs font-semibold transition-colors">
                            <span class="material-symbols-outlined text-[18px]">print</span>
                            <span>Cetak</span>
                        </button>
                    </div>
                </form>
            </section>

            <!-- KOLOM KANAN (7/12): PRATINJAU KONTRAK KERJA -->
            <section id="contractPreviewCard" class="xl:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-6">
                <!-- Kop Surat Kontrak -->
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b-2 border-slate-200">
                    <div class="space-y-1">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-50 text-primary text-[10px] font-bold uppercase tracking-wider">
                            Pratinjau Kontrak Kerja
                        </span>
                        <h2 class="font-heading text-xl font-extrabold text-ink tracking-tight uppercase">
                            Surat Perjanjian Kerja
                        </h2>
                        <p class="text-xs text-muted">
                            Nomor: <strong class="text-ink">{{ $previewContractNumber }}</strong>
                        </p>
                    </div>
                    <div class="text-left sm:text-right text-xs text-muted">
                        <p class="font-heading font-bold text-ink">{{ $companyName }}</p>
                        <p>{{ now()->translatedFormat('d F Y') }}</p>
                    </div>
                </div>

                <!-- 1. Data Perusahaan & Data Pekerja -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-surface-container-low/70 border border-slate-200/70 space-y-1.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-primary">Pihak Pertama (Perusahaan)</p>
                        <p class="font-heading font-bold text-sm text-ink">{{ $companyName }}</p>
                        <p class="text-muted">{{ $companyEmail }}</p>
                        <p class="text-slate-600">{{ $companyAddress }}</p>
                    </div>

                    <div class="p-4 rounded-xl bg-surface-container-low/70 border border-slate-200/70 space-y-1.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-primary">Pihak Kedua (Pekerja)</p>
                        <p class="font-heading font-bold text-sm text-ink">{{ $selectedWorker?->name ?? '-' }}</p>
                        <p class="text-muted">{{ $selectedWorker?->email ?? '-' }}{{ $selectedWorker?->phone ? ' • ' . $selectedWorker->phone : '' }}</p>
                        <p class="text-slate-600">{{ $selectedWorkerData?->address ?: ($selectedWorkerData?->campus ?: 'Alamat pelamar belum diisi') }}</p>
                    </div>
                </div>

                <!-- 2. Ringkasan Posisi, Jadwal, dan Gaji -->
                <div class="rounded-xl border border-slate-200/80 divide-y divide-slate-100 text-xs overflow-hidden">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 p-3.5 bg-slate-50/60">
                        <span class="font-semibold text-muted">Posisi / Jabatan</span>
                        <span class="sm:col-span-2 font-heading font-bold text-ink">
                            {{ $selectedJob?->title ?? '-' }}
                            <span class="ml-1.5 px-2 py-0.5 rounded-md bg-blue-50 text-primary text-[10px] font-bold">{{ $contractTypeLabel }}</span>
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 p-3.5">
                        <span class="font-semibold text-muted">Lokasi Penempatan</span>
                        <span class="sm:col-span-2 font-medium text-ink">
                            {{ $selectedJob?->location ?: ($selectedJob?->is_remote ? 'Remote / Jarak Jauh' : $companyAddress) }}
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 p-3.5 bg-slate-50/60">
                        <span class="font-semibold text-muted">Jadwal Kerja</span>
                        <span id="previewSchedule" class="sm:col-span-2 font-semibold text-ink">{{ $defaultSchedule ?: '-' }}</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 p-3.5">
                        <span class="font-semibold text-muted">Periode Kontrak</span>
                        <span id="previewPeriod" class="sm:col-span-2 font-medium text-ink">
                            {{ $defaultStartDate }} {{ $defaultEndDate ? 's/d ' . $defaultEndDate : '(Berlaku hingga disepakati berakhir)' }}
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 p-3.5 bg-blue-50/40">
                        <span class="font-semibold text-muted">Gaji / Honorarium</span>
                        <span id="previewWage" class="sm:col-span-2 font-heading font-extrabold text-sm text-primary">
                            Rp {{ number_format((int) $defaultWage, 0, ',', '.') }}{{ $defaultWageUnit ? ' ' . $defaultWageUnit : '' }}
                        </span>
                    </div>
                </div>

                <!-- 3. Pasal Singkat & Ketentuan Tambahan -->
                <div class="space-y-2.5 text-xs text-slate-600 leading-relaxed">
                    <p>
                        Dengan ini <strong class="text-ink">{{ $companyName }}</strong> (Pihak Pertama) dan
                        <strong class="text-ink">{{ $selectedWorker?->name ?? '-' }}</strong> (Pihak Kedua) sepakat menjalin hubungan kerja untuk posisi
                        <strong class="text-ink">{{ $selectedJob?->title ?? '-' }}</strong> sesuai jadwal kerja dan besaran honorarium yang tercantum di atas.
                    </p>
                    <div id="previewTermsWrapper" class="{{ filled($defaultTerms) ? '' : 'hidden' }} p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                        <p class="font-bold text-ink mb-1">Ketentuan Tambahan:</p>
                        <p id="previewTerms" class="whitespace-pre-line text-slate-600">{{ $defaultTerms }}</p>
                    </div>
                </div>

                <!-- 4. Kolom Tanda Tangan -->
                <div class="grid grid-cols-2 gap-6 pt-6 border-t border-slate-100 text-xs text-center">
                    <div class="space-y-12">
                        <p class="text-muted">Pihak Pertama (Perusahaan)</p>
                        <div>
                            <p class="font-heading font-bold text-ink underline">{{ $companyName }}</p>
                            <p class="text-[11px] text-muted">Mitra UMKM MABU</p>
                        </div>
                    </div>
                    <div class="space-y-12">
                        <p class="text-muted">Pihak Kedua (Pekerja)</p>
                        <div>
                            <p class="font-heading font-bold text-ink underline">{{ $selectedWorker?->name ?? '-' }}</p>
                            <p class="text-[11px] text-muted">{{ $selectedJob?->title ?? 'Pekerja' }}</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    @endif

    <!-- Riwayat Kontrak Kerja yang Telah Dibuat -->
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden no-print">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <h2 class="font-heading font-bold text-base text-ink">Riwayat Kontrak Kerja</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-surface-container-low text-primary font-bold text-[11px]">{{ $contracts->count() }} Kontrak</span>
            </div>
        </div>

        @if ($contracts->isEmpty())
            <div class="p-8 text-center text-xs text-muted">
                Belum ada kontrak kerja yang diterbitkan. Pilih lamaran diterima di atas lalu klik <strong>Buat Kontrak Kerja</strong>.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-400 uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-5 font-semibold">No. Kontrak</th>
                            <th class="py-3 px-4 font-semibold">Pekerja &amp; Posisi</th>
                            <th class="py-3 px-4 font-semibold">Jadwal</th>
                            <th class="py-3 px-4 font-semibold">Gaji</th>
                            <th class="py-3 px-4 font-semibold text-center">Status</th>
                            <th class="py-3 px-5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($contracts as $contract)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3.5 px-5 font-mono font-semibold text-ink whitespace-nowrap">
                                    {{ $contract->contract_number }}
                                    <div class="font-sans text-[11px] text-muted font-normal">{{ $contract->issued_at?->translatedFormat('d M Y') }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-ink">{{ $contract->worker_name }}</div>
                                    <div class="text-[11px] text-muted">{{ $contract->position_title }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">{{ $contract->schedule_summary }}</td>
                                <td class="py-3.5 px-4 font-semibold text-primary whitespace-nowrap">{{ $contract->wageLabel() }}</td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                                        {{ $contract->statusLabel() }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <a href="{{ route('perusahaan.kontrak.index', ['application' => $contract->job_application_id]) }}"
                                       class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-ink font-semibold transition-colors">
                                        Lihat Pratinjau
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
    function formatRupiah(amount) {
        const numeric = parseInt(amount, 10);
        if (isNaN(numeric) || numeric < 0) return 'Rp 0';
        return 'Rp ' + numeric.toLocaleString('id-ID');
    }

    function handleGenerateContract(event) {
        const form = event.target;
        if (form.dataset.hasBackend === '1') {
            return true;
        }
        event.preventDefault();
        syncContractPreview();

        const alertBox = document.getElementById('frontendContractAlert');
        const alertText = document.getElementById('frontendContractAlertText');
        if (alertBox && alertText) {
            alertText.textContent = 'Pratinjau kontrak kerja ({{ $previewContractNumber }}) siap dicetak atau disimpan.';
            alertBox.classList.remove('hidden');
        }

        const previewCard = document.getElementById('contractPreviewCard');
        if (previewCard) {
            previewCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        return false;
    }

    function syncContractPreview() {
        const schedule = document.getElementById('inputSchedule')?.value || '-';
        const wage = document.getElementById('inputWage')?.value || '0';
        const wageUnit = (document.getElementById('inputWageUnit')?.value || '').trim();
        const startDate = document.getElementById('inputStartDate')?.value || '-';
        const endDate = document.getElementById('inputEndDate')?.value || '';
        const terms = (document.getElementById('inputTerms')?.value || '').trim();

        const previewSchedule = document.getElementById('previewSchedule');
        if (previewSchedule) previewSchedule.textContent = schedule;

        const previewWage = document.getElementById('previewWage');
        if (previewWage) {
            previewWage.textContent = formatRupiah(wage) + (wageUnit ? ' ' + wageUnit : '');
        }

        const previewPeriod = document.getElementById('previewPeriod');
        if (previewPeriod) {
            previewPeriod.textContent = endDate
                ? `${startDate} s/d ${endDate}`
                : `${startDate} (Berlaku hingga disepakati berakhir)`;
        }

        const previewTermsWrapper = document.getElementById('previewTermsWrapper');
        const previewTerms = document.getElementById('previewTerms');
        if (previewTermsWrapper && previewTerms) {
            previewTerms.textContent = terms;
            previewTermsWrapper.classList.toggle('hidden', !terms);
        }
    }
</script>
@endpush
