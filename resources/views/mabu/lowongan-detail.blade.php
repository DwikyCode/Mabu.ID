@extends('layouts.user.mabu')

@section('title', $job->title . ' - MABU')

@section('content')
@php
    $categoryLabel = \App\Models\JobPosting::CATEGORIES[$job->category] ?? $job->category;
    $contractLabel = \App\Models\JobPosting::CONTRACTS[$job->contract_type] ?? $job->contract_type;
    $timeSlotLabel = \App\Models\JobPosting::TIME_SLOTS[$job->time_slot] ?? $job->time_slot;
    $locationText = $job->location ?: ($job->is_remote ? 'Remote / Jarak Jauh' : 'Lokasi menyusul');
@endphp

<div class="flex flex-col w-full max-w-6xl mx-auto space-y-6">

    <!-- Tombol Kembali -->
    <div class="flex items-center py-2">
        <a class="inline-flex items-center gap-2 text-primary font-semibold text-sm hover:underline group" href="{{ route('mabu.lowongan') }}">
            <span class="material-symbols-outlined text-[20px] transition-transform group-hover:-translate-x-1">arrow_back</span>
            <span>Kembali ke Cari Lowongan</span>
        </a>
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

    <!-- Banner & Header Detail -->
    <div class="relative w-full rounded-2xl bg-white border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="relative h-48 md:h-52 w-full overflow-hidden">
            @if ($job->cover_image)
                <img class="w-full h-full object-cover" alt="{{ $job->title }}" src="{{ asset('storage/' . $job->cover_image) }}">
            @else
                <div class="w-full h-full bg-gradient-to-r from-primary via-primary-container to-blue-400"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
            <div class="absolute top-4 right-4 flex items-center gap-2">
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-white/90 backdrop-blur-md text-ink text-xs font-semibold shadow-sm">
                    <span class="material-symbols-outlined text-[15px] text-tertiary-container">check_circle</span>{{ $categoryLabel }}
                </span>
                @if ($job->is_remote)
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-primary-container text-white text-xs font-semibold shadow-sm">
                        <span class="material-symbols-outlined text-[15px]">laptop_mac</span>Remote
                    </span>
                @endif
            </div>
        </div>

        <div class="p-6 relative">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-1.5">
                        <span class="font-heading text-lg font-bold text-ink">{{ $job->company_label }}</span>
                        <span class="text-slate-300">•</span>
                        <span class="text-sm text-muted flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>{{ $locationText }}
                        </span>
                    </div>
                    <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight leading-snug">
                        {{ $job->title }}
                    </h1>
                </div>

                <div class="flex items-center gap-3 shrink-0 self-start lg:self-center">
                    @if ($application)
                        <span class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-semibold">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            <span>Sudah Dilamar ({{ $application->statusLabel() }})</span>
                        </span>
                    @elseif ($job->status === \App\Models\JobPosting::STATUS_PUBLISHED)
                        <a class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-primary-container text-white text-sm font-semibold hover:bg-primary shadow-sm transition-all transform active:scale-95" href="#quick-apply">
                            <span>Lamar Pekerjaan Sekarang</span>
                            <span class="material-symbols-outlined text-[18px]">send</span>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-slate-100 text-slate-600 text-sm font-semibold">
                            Lowongan Ditutup
                        </span>
                    @endif
                </div>
            </div>

            <!-- Tags -->
            <div class="flex flex-wrap items-center gap-2.5 pb-5 border-b border-slate-100">
                @foreach ($job->tags as $tag)
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold flex items-center gap-1.5 {{ $tag['class'] }}">
                        @if (!empty($tag['icon']))
                            <span class="material-symbols-outlined text-[16px]">{{ $tag['icon'] }}</span>
                        @endif
                        {{ $tag['label'] }}
                    </span>
                @endforeach
                @if ($job->published_at)
                    <span class="px-3.5 py-1.5 rounded-full bg-surface-container-high text-muted text-xs flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">schedule</span> Dipublikasikan {{ $job->published_at->diffForHumans() }}
                    </span>
                @endif
            </div>

            <!-- Quick Cards: Gaji, Jadwal, Kontrak -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-5">
                <div class="p-4 rounded-xl bg-surface-container-low flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-tertiary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">payments</span>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold text-outline uppercase tracking-wider">Upah / Honor</div>
                        <div class="font-heading text-lg font-bold text-tertiary-container">
                            {{ $job->wage_label }}
                            @if ($job->wage_unit)
                                <span class="text-xs font-normal text-muted">{{ $job->wage_unit }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-surface-container-low flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">calendar_month</span>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold text-outline uppercase tracking-wider">Slot Waktu</div>
                        <div class="font-heading text-base font-bold text-ink">{{ $timeSlotLabel }}</div>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-surface-container-low flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 text-ink flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">work_history</span>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold text-outline uppercase tracking-wider">Jenis Kontrak</div>
                        <div class="font-heading text-base font-bold text-ink">{{ $contractLabel }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2 Kolom Konten -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <!-- Tentang Perusahaan -->
            <div class="p-6 md:p-8 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-primary text-[24px]">storefront</span>
                    <h2 class="font-heading text-lg font-bold text-ink">Tentang Perusahaan</h2>
                </div>
                <p class="text-sm text-ink leading-relaxed">
                    Lowongan ini dibuka oleh <strong>{{ $job->company_label }}</strong>.
                </p>
                <div class="flex flex-wrap gap-4 pt-2">
                    <div class="flex items-center gap-2 text-xs text-muted">
                        <span class="material-symbols-outlined text-outline text-[18px]">pin_drop</span>
                        <span>{{ $locationText }}</span>
                    </div>
                    @if ($job->user?->email)
                        <div class="flex items-center gap-2 text-xs text-muted">
                            <span class="material-symbols-outlined text-outline text-[18px]">mail</span>
                            <span>{{ $job->user->email }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Deskripsi Tugas -->
            <div class="p-6 md:p-8 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-primary text-[24px]">checklist</span>
                    <h2 class="font-heading text-lg font-bold text-ink">Deskripsi Pekerjaan &amp; Persyaratan</h2>
                </div>
                <div class="text-sm text-ink leading-relaxed whitespace-pre-line">{{ $job->description }}</div>
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <!-- Ringkasan Lowongan -->
            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-tertiary-container text-[22px]">info</span>
                    <h3 class="font-heading text-base font-bold text-ink">Ringkasan Lowongan</h3>
                </div>
                <div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-2.5 text-xs">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-muted">Bidang</span>
                        <span class="font-semibold text-ink">{{ $categoryLabel }}</span>
                    </div>
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-muted">Kontrak</span>
                        <span class="font-semibold text-ink">{{ $contractLabel }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-muted">Slot Waktu</span>
                        <span class="text-tertiary-container font-bold">{{ $timeSlotLabel }}</span>
                    </div>
                </div>
            </div>

            <!-- Tombol Lamar -->
            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-3" id="quick-apply">
                @if ($application)
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs space-y-1">
                        <p class="font-bold">Lamaran Sudah Dikirim</p>
                        <p>Status saat ini: <strong>{{ $application->statusLabel() }}</strong></p>
                        @if ($application->interview_notes)
                            <p class="pt-1 text-emerald-700">Catatan: {{ $application->interview_notes }}</p>
                        @endif
                    </div>
                    <a href="{{ route('mabu.dashboard') }}#statusLamaran" class="w-full py-3 px-4 rounded-full bg-surface-container-high hover:bg-slate-200 text-ink text-xs font-semibold text-center transition-all">
                        Pantau Status Lamaran
                    </a>
                @elseif ($job->status === \App\Models\JobPosting::STATUS_PUBLISHED)
                    <form method="POST" action="{{ route('mabu.lowongan.lamar', $job) }}" class="space-y-3"
                          onsubmit="return confirm('Kirim lamaran untuk posisi {{ addslashes($job->title) }}?')">
                        @csrf
                        <div>
                            <label for="cover_note" class="block text-xs font-semibold text-ink mb-1">Catatan Singkat (Opsional)</label>
                            <textarea id="cover_note" name="cover_note" rows="3" placeholder="Ceritakan singkat kesiapan shift atau pengalaman Anda..."
                                class="w-full rounded-xl border border-slate-200 bg-surface-container-low px-3 py-2 text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                        </div>
                        <button class="w-full py-3.5 px-4 rounded-full bg-primary-container hover:bg-primary text-white text-sm font-semibold flex items-center justify-center gap-2 shadow-sm transition-all transform active:scale-95" type="submit">
                            <span class="material-symbols-outlined text-[20px]">send</span>
                            <span>Kirim Lamaran Sekarang</span>
                        </button>
                    </form>
                @endif
                <div class="text-center text-xs text-outline">
                    Pelamar: <span class="font-semibold text-ink">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
