@extends('layouts.user.mabu')
@section('title', 'Rekomendasi Part-Time - MABU')
@section('content')
    <div class="space-y-6">
        <!-- Breadcrumb -->
            <div class="flex items-center gap-2 text-muted text-xs font-medium">
                <a class="hover:text-primary transition-colors" href="{{ route('mabu.dashboard') }}">Main Page</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-ink font-semibold">Rekomendasi</span>
            </div>

            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-0.5">
                    <span class="text-[11px] uppercase tracking-wider text-primary font-bold">Pencocokan Jadwal KRS</span>
                    <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Rekomendasi Part-Time</h1>
                    <p class="text-sm text-muted">Pekerjaan sampingan yang otomatis dicocokkan dengan jadwal kuliah (KRS) &amp;
                        waktu luangmu.</p>
                </div>
            </div>

            @if (session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-emerald-600">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-rose-600">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- KRS Sync Card Banner -->
            <div
                class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
                <div class="flex items-start sm:items-center gap-3.5 min-w-0">
                    <div
                        class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">sync_saved_locally</span>
                    </div>
                    <div class="flex flex-col gap-1 min-w-0">
                        @if (!empty($activeSemester))
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                                    <span>{{ $activeSemester }}</span>
                                </span>
                            </div>
                        @endif
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                            <strong class="font-semibold text-ink">Waktu Luang Utama:</strong>
                            @if (!empty($mainFreeTime))
                                <span>{{ $mainFreeTime }}</span>
                            @else
                                <span class="text-muted">Belum diatur — Atur jadwal kuliah (KRS) untuk mencocokkan
                                    rekomendasi.</span>
                            @endif
                        </p>
                    </div>
                </div>
                <a href="{{ route('mabu.jadwal') }}"
                    class="w-full md:w-auto shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 sm:py-2 rounded-xl border border-slate-200 hover:border-primary hover:text-primary bg-white text-ink text-xs sm:text-sm font-semibold transition-all shadow-2xs">
                    <span class="material-symbols-outlined text-[18px]">tune</span>
                    <span>Atur Jadwal / KRS</span>
                </a>
            </div>

            <!-- Chips Filter Waktu -->
            <div
                class="flex items-center gap-2.5 overflow-x-auto sm:flex-wrap pb-0.5 select-none [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <button
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-container hover:bg-primary text-white font-semibold text-xs sm:text-sm shadow-xs transition-all active:scale-95 shrink-0 whitespace-nowrap"
                    type="button">
                    <span class="material-symbols-outlined text-[17px]">bolt</span>
                    <span>Semua Rekomendasi ({{ isset($recommendations) ? $recommendations->count() : 0 }})</span>
                </button>
            </div>

            <!-- Grid: Hasil + Sidebar -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Kolom Kiri: Daftar Rekomendasi (8 Cols) -->
                <div class="lg:col-span-8 flex flex-col gap-4 min-w-0">
                    @forelse ($recommendations ?? [] as $job)
                        <article
                            class="group bg-white rounded-2xl p-4 sm:p-6 border border-slate-200/80 shadow-xs hover:shadow-lg hover:shadow-blue-600/10 transition-all duration-200 flex flex-col gap-4">
                            <!-- Header Kartu -->
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 sm:gap-4">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <div
                                        class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-primary shrink-0">
                                        <span
                                            class="material-symbols-outlined text-[24px] sm:text-[26px]">{{ $job->icon ?? 'work' }}</span>
                                    </div>
                                    <div class="flex flex-col gap-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h2
                                                class="font-heading text-base sm:text-lg text-ink group-hover:text-primary transition-colors leading-snug font-bold">
                                                {{ $job->title }}
                                            </h2>
                                            @if ($job->is_verified ?? true)
                                                <span
                                                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200">
                                                    <span class="material-symbols-outlined text-[13px]">verified</span>
                                                    Mitra Terverifikasi
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-muted text-xs sm:text-sm truncate">
                                            {{ $job->company_label }}@if (!empty($job->location)) • {{ $job->location }}@endif
                                        </span>
                                    </div>
                                </div>

                                <!-- Right Side: Match badge & Salary -->
                                <div
                                    class="flex flex-wrap items-center justify-between sm:flex-col sm:items-end shrink-0 gap-1.5 pt-2.5 sm:pt-0 border-t border-slate-100 sm:border-t-0">
                                    <span
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                        <span class="material-symbols-outlined text-[15px]">check_circle</span>
                                        {{ $job->match_percentage ?? 95 }}% Cocok Jadwalmu
                                    </span>
                                    <span class="font-heading text-ink sm:mt-0.5 text-base sm:text-lg font-extrabold">
                                        {{ $job->wage_label }}
                                        @if (!empty($job->wage_unit))
                                            <span class="text-xs font-normal text-outline">{{ $job->wage_unit }}</span>
                                        @endif
                                    </span>
                                </div>
                            </div>

                            @if (!empty($job->match_reason))
                                <div
                                    class="bg-blue-50/70 border border-blue-200/80 rounded-xl p-3 sm:p-3.5 flex items-start gap-2.5">
                                    <span class="text-base select-none shrink-0">💡</span>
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
                                        <span
                                            class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-semibold text-xs">
                                            {{ is_array($tag) ? $tag['label'] : $tag }}
                                        </span>
                                    @endforeach
                                </div>
                                <div class="flex items-center gap-2.5 w-full sm:w-auto sm:ml-auto">
                                    <a href="{{ route('mabu.lowongan.detail', $job) }}"
                                        class="flex-1 sm:flex-initial text-center px-4 py-2 rounded-full border border-slate-200 hover:border-slate-300 text-ink font-semibold text-xs hover:bg-slate-50 transition-colors">
                                        Lihat Detail
                                    </a>
                                    <form method="POST" action="{{ route('mabu.lowongan.lamar', $job) }}" class="flex-1 sm:flex-initial"
                                          onsubmit="return confirm('Kirim lamaran untuk posisi {{ addslashes($job->title) }}?')">
                                        @csrf
                                        <button
                                            class="w-full sm:w-auto justify-center inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-primary-container hover:bg-primary text-white font-semibold text-xs shadow-xs transition-all active:scale-95"
                                            type="submit">
                                            <span>Lamar Cepat</span>
                                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <!-- Empty State Rekomendasi Lowongan -->
                        <div
                            class="bg-white rounded-2xl py-16 px-6 border border-slate-200/80 shadow-xs flex flex-col items-center justify-center text-center gap-2.5">
                            <div
                                class="w-14 h-14 rounded-full bg-blue-50 border border-blue-100 flex items-center justify-center text-primary mb-1">
                                <span class="material-symbols-outlined text-[28px]">work_outline</span>
                            </div>
                            <h3 class="font-heading text-base font-bold text-ink">Belum ada rekomendasi lowongan</h3>
                            <p class="text-xs sm:text-sm text-muted max-w-md leading-relaxed">
                                Rekomendasi pekerjaan part-time yang sesuai dengan jadwal kuliahmu akan muncul di sini.
                            </p>
                        </div>
                    @endforelse
                </div>

                <!-- Kolom Kanan: Panel Ketersediaan Waktu Luang (4 Cols) -->
                <aside class="lg:col-span-4 flex flex-col gap-5 lg:sticky lg:top-20 min-w-0">
                    <!-- Kartu 1: Ketersediaan Waktu Luang -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 flex flex-col gap-4">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div
                                    class="w-8 h-8 rounded-lg bg-blue-50 text-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                                </div>
                                <h3 class="font-heading font-bold text-ink text-sm truncate">Ketersediaan Waktu Luang</h3>
                            </div>
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200 shrink-0">
                                {{ $totalFreeHours ?? 0 }} Jam / Minggu
                            </span>
                        </div>

                        <p class="text-xs text-muted leading-relaxed">
                            Estimasi blok waktu yang terbebas dari jadwal kuliah SIAKAD ITS:
                        </p>

                        <!-- Clean Schedule List / Empty State -->
                        <div class="flex flex-col gap-2">
                            @forelse ($freeSchedules ?? [] as $slot)
                                <div
                                    class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span
                                            class="w-12 font-bold text-ink uppercase shrink-0">{{ $slot['day'] }}</span>
                                        <span class="text-muted truncate">{{ $slot['time'] }}</span>
                                    </div>
                                    <span
                                        class="px-2 py-0.5 rounded-md bg-blue-100/70 text-blue-700 font-semibold text-[11px] shrink-0">
                                        {{ $slot['label'] }}
                                    </span>
                                </div>
                            @empty
                                <div
                                    class="py-8 px-4 rounded-xl bg-slate-50/70 border border-dashed border-slate-200 flex flex-col items-center justify-center text-center gap-2">
                                    <div
                                        class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[20px]">event_busy</span>
                                    </div>
                                    <p class="text-xs font-bold text-ink">Belum ada waktu luang</p>
                                    <p class="text-[11px] text-muted leading-relaxed">
                                        Atur jadwal kuliah (KRS) untuk melihat estimasi waktu luangmu.
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Kartu Info Fleksibilitas Kuliah -->
                    <div
                        class="p-4 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100 flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[22px] shrink-0 mt-0.5">verified_user</span>
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-bold text-ink">Garansi Mahasiswa MABU</span>
                            <p class="text-[11px] text-muted leading-relaxed">
                                Semua mitra terikat perjanjian resmi untuk membebaskan mahasiswa dari shift lembur dan
                                dispensasi jadwal saat masa UTS/UAS.
                            </p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
@endsection