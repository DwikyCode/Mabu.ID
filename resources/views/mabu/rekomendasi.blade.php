@extends('layouts.user.mabu')
@section('title', 'Rekomendasi Part-Time - MABU')
@section('content')
    @php
        $recommendationCount = isset($recommendations) ? $recommendations->count() : 0;
        $hasSyncedSchedule = !empty($activeSemester);
    @endphp

    <div class="space-y-6">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-slate-600 text-xs font-medium">
            <a class="hover:text-primary transition-colors rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                href="{{ route('mabu.dashboard') }}">Main Page</a>
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
            <span class="text-ink font-semibold" aria-current="page">Rekomendasi</span>
        </nav>

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-semibold text-primary">Pencocokan Jadwal KRS</p>
                <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Rekomendasi</h1>
                <p class="text-sm text-slate-600">Pekerjaan sampingan yang dicocokkan dengan jadwal kuliah (KRS) dan
                    waktu luangmu.</p>
            </div>
        </div>

        @if (session('success'))
            <div role="status"
                class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-emerald-600" aria-hidden="true">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div role="alert"
                class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-rose-600" aria-hidden="true">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- KRS Sync Card Banner -->
        <div
            class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5 min-w-0">
                <div
                    class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">sync_saved_locally</span>
                </div>
                <div class="flex flex-col gap-1 min-w-0">
                    @if ($hasSyncedSchedule)
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0" aria-hidden="true"></span>
                                <span>{{ $activeSemester }}</span>
                            </span>
                        </div>
                    @endif
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        <strong class="font-semibold text-ink">Waktu Luang Utama:</strong>
                        @if (!empty($mainFreeTime))
                            <span>{{ $mainFreeTime }}</span>
                        @else
                            <span class="text-slate-600">Belum diatur. Atur jadwal kuliah (KRS) untuk mencocokkan
                                rekomendasi.</span>
                        @endif
                    </p>
                </div>
            </div>
            <a href="{{ route('mabu.jadwal') }}"
                class="w-full md:w-auto min-h-[44px] shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 hover:border-primary hover:text-primary bg-white text-ink text-xs sm:text-sm font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">tune</span>
                <span>Atur Jadwal / KRS</span>
            </a>
        </div>

        <!-- Ringkasan Jumlah Rekomendasi -->
        <div class="flex items-center justify-between gap-3 px-1">
            <h2 class="font-heading text-sm font-bold text-ink">
                Semua Rekomendasi
                <span
                    class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-md bg-primary-light text-primary text-xs font-bold">
                    {{ $recommendationCount }}
                </span>
            </h2>
        </div>

        <!-- Grid: Hasil + Sidebar -->
        <div
            class="grid grid-cols-1 lg:grid-cols-12 gap-6 {{ $recommendationCount === 0 ? 'items-stretch' : 'items-start' }}">
            <!-- Kolom Kiri: Daftar Rekomendasi (8 Cols) -->
            <div class="lg:col-span-8 flex flex-col gap-4 min-w-0">
                @forelse ($recommendations ?? [] as $job)
                    <article
                        class="group bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:border-primary/40 transition-colors duration-200 flex flex-col gap-4">
                        <!-- Header Kartu -->
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 sm:gap-4">
                            <div class="flex items-start gap-3.5 min-w-0">
                                <div
                                    class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-primary shrink-0">
                                    <span class="material-symbols-outlined text-[24px] sm:text-[26px]"
                                        aria-hidden="true">{{ $job->icon ?? 'work' }}</span>
                                </div>
                                <div class="flex flex-col gap-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3
                                            class="font-heading text-base sm:text-lg text-ink group-hover:text-primary transition-colors leading-snug font-bold">
                                            {{ $job->title }}
                                        </h3>
                                        @if (!empty($job->is_verified))
                                            <span
                                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">
                                                <span class="material-symbols-outlined text-[13px]"
                                                    aria-hidden="true">verified</span>
                                                Mitra Terverifikasi
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-slate-600 text-xs sm:text-sm truncate">
                                        {{ $job->company_label }}@if (!empty($job->location)) &bull; {{ $job->location }}@endif
                                    </span>
                                </div>
                            </div>

                            <!-- Right Side: Match badge & Salary -->
                            <div
                                class="flex flex-wrap items-center justify-between sm:flex-col sm:items-end shrink-0 gap-1.5 pt-2.5 sm:pt-0 border-t border-slate-100 sm:border-t-0">
                                @if (isset($job->match_percentage))
                                    <span
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">check_circle</span>
                                        {{ $job->match_percentage }}% Cocok Jadwalmu
                                    </span>
                                @endif
                                <span class="font-heading text-ink sm:mt-0.5 text-base sm:text-lg font-extrabold">
                                    {{ $job->wage_label }}
                                    @if (!empty($job->wage_unit))
                                        <span class="text-xs font-normal text-slate-600">{{ $job->wage_unit }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        @if (!empty($job->match_reason))
                            <div class="bg-blue-50/70 border border-blue-200/80 rounded-xl p-3 sm:p-3.5 flex items-start gap-2.5">
                                <span class="material-symbols-outlined text-[18px] text-primary shrink-0 mt-0.5"
                                    aria-hidden="true">event_available</span>
                                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                                    <strong class="font-semibold text-ink">Kecocokan:</strong>
                                    {{ $job->match_reason }}
                                </p>
                            </div>
                        @endif

                        <hr class="border-slate-100 my-0.5">

                        <!-- Footer Kartu -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                @foreach ($job->tags ?? [] as $tag)
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-xs">
                                        {{ is_array($tag) ? $tag['label'] : $tag }}
                                    </span>
                                @endforeach
                            </div>
                            <div class="flex items-center gap-2.5 w-full sm:w-auto sm:ml-auto">
                                <a href="{{ route('mabu.lowongan.detail', $job) }}"
                                    class="flex-1 sm:flex-initial min-h-[44px] inline-flex items-center justify-center text-center px-4 py-2 rounded-xl border border-slate-200 hover:border-slate-300 text-ink font-semibold text-xs hover:bg-slate-50 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                    Lihat Detail
                                </a>
                                <form method="POST" action="{{ route('mabu.lowongan.lamar', $job) }}"
                                    class="flex-1 sm:flex-initial" data-apply-form data-job-title="{{ $job->title }}">
                                    @csrf
                                    <button
                                        class="w-full sm:w-auto min-h-[44px] justify-center inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-primary-container hover:bg-primary active:bg-primary text-white font-semibold text-xs shadow-xs transition-colors cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                        type="submit">
                                        <span>Lamar Cepat</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <!-- Empty State Rekomendasi Lowongan (Tinggi & gaya box disamakan dengan Ketersediaan Waktu Luang) -->
                    <div
                        class="flex-1 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col items-center justify-center text-center gap-3">
                        <div
                            class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">work_outline</span>
                        </div>
                        <div class="space-y-1 max-w-md">
                            <h3 class="font-heading text-base font-bold text-ink">Belum ada rekomendasi lowongan</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                @if ($hasSyncedSchedule)
                                    Saat ini belum ada lowongan terbit yang cocok dengan slot waktu luangmu.
                                @else
                                    Jadwal kuliah (KRS) belum diisi, sehingga kecocokan waktu luangmu belum bisa dihitung.
                                @endif
                            </p>
                        </div>
                        @if ($hasSyncedSchedule)
                            <a href="{{ route('mabu.lowongan') }}"
                                class="mt-1 min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-primary-container hover:bg-primary text-white text-xs sm:text-sm font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                Lihat Semua Lowongan
                            </a>
                        @else
                            <a href="{{ route('mabu.jadwal') }}"
                                class="mt-1 min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-primary-container hover:bg-primary text-white text-xs sm:text-sm font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                Atur Jadwal / KRS
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            <!-- Kolom Kanan: Panel Ketersediaan Waktu Luang (4 Cols) -->
            <aside
                class="lg:col-span-4 flex flex-col gap-5 min-w-0 {{ $recommendationCount === 0 ? '' : 'lg:sticky lg:top-20' }}">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div
                                class="w-8 h-8 rounded-lg bg-blue-50 text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">calendar_month</span>
                            </div>
                            <h2 class="font-heading font-bold text-ink text-sm truncate">Ketersediaan Waktu Luang</h2>
                        </div>
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200 shrink-0">
                            {{ $totalFreeHours ?? 0 }} Jam / Minggu
                        </span>
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed">
                        Estimasi blok waktu yang terbebas dari jadwal kuliah (KRS):
                    </p>

                    <!-- Clean Schedule List / Empty State -->
                    <div class="flex flex-col gap-2">
                        @forelse ($freeSchedules ?? [] as $slot)
                            <div
                                class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-12 font-bold text-ink uppercase shrink-0">{{ data_get($slot, 'day') }}</span>
                                    <span class="text-slate-600 truncate">{{ data_get($slot, 'time') }}</span>
                                </div>
                                @if (!empty(data_get($slot, 'label')))
                                    <span
                                        class="px-2 py-0.5 rounded-md bg-blue-100/70 text-blue-700 font-semibold text-[11px] shrink-0">
                                        {{ data_get($slot, 'label') }}
                                    </span>
                                @endif
                            </div>
                        @empty
                            <div
                                class="py-8 px-4 rounded-xl bg-slate-50/70 border border-dashed border-slate-200 flex flex-col items-center justify-center text-center gap-2.5">
                                <div
                                    class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">event_busy</span>
                                </div>
                                <p class="text-xs font-bold text-ink">Belum ada waktu luang</p>
                                <p class="text-[11px] text-slate-600 leading-relaxed">
                                    Atur jadwal kuliah (KRS) untuk melihat estimasi waktu luangmu.
                                </p>
                                <a href="{{ route('mabu.jadwal') }}"
                                    class="mt-0.5 min-h-[44px] inline-flex items-center justify-center px-3.5 py-2 rounded-xl border border-slate-200 hover:border-primary hover:text-primary bg-white text-ink text-xs font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                    Isi Jadwal KRS
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            document.querySelectorAll('[data-apply-form]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    const title = form.dataset.jobTitle || 'posisi ini';
                    if (!window.confirm(`Kirim lamaran untuk posisi ${title}?`)) {
                        event.preventDefault();
                        return;
                    }

                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Mengirim...';
                    }
                });
            });
        </script>
    @endpush
@endsection