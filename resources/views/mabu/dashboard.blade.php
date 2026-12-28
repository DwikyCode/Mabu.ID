@extends('layouts.user.mabu')

@section('title', 'MABU - Dashboard Pengguna')

@push('styles')
<script src="https://unpkg.com/lucide@latest"></script>
<style>
    .custom-gradient-banner {
        background: linear-gradient(135deg, #1E40AF 0%, #2563EB 50%, #3B82F6 100%);
    }
</style>
@endpush

@section('content')
@php
    $firstName = explode(' ', trim($user->name))[0] ?: $user->name;
    $eduParts = array_filter([
        $dataDiri?->major ? ($dataDiri?->education_level === 'mahasiswa' ? 'Mahasiswa ' : '') . $dataDiri->major : null,
        $dataDiri?->campus,
    ]);
    $eduSummary = $eduParts ? implode(' • ', $eduParts) : 'Lengkapi data pendidikanmu di halaman Profil';
@endphp

<div class="space-y-6">

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- BARIS 1: HERO SAMBUTAN & PROGRESS PROFIL -->
    <section class="custom-gradient-banner rounded-3xl p-6 sm:p-8 text-white shadow-lg shadow-blue-700/20 relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-72 h-72 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
        <div class="absolute right-12 top-6 opacity-15 hidden lg:block pointer-events-none">
            <i data-lucide="sparkles" class="w-32 h-32"></i>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
                <div>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl tracking-tight flex items-center gap-2">
                        Halo, {{ $firstName }}! <span class="animate-bounce">👋</span>
                    </h2>
                    <p class="text-blue-100 text-xs sm:text-sm font-medium">{{ $eduSummary }}</p>
                </div>

                <p class="text-blue-50 text-sm leading-relaxed">
                    Profilmu sudah <span class="font-bold text-white">{{ $completeness }}% lengkap</span>. Lengkapi profil dan jadwalmu agar sistem MABU dapat merekomendasikan lowongan part-time di sekitarmu tanpa bentrok waktu!
                </p>

                <div class="flex flex-wrap items-center gap-1.5 pt-1">
                    <span class="text-xs text-blue-100 font-medium mr-1">Keahlian / Minat:</span>
                    @forelse ($skills as $skill)
                        <span class="bg-white/15 backdrop-blur-xs border border-white/20 text-white text-[11px] font-medium px-2.5 py-0.5 rounded-full">{{ $skill }}</span>
                    @empty
                        <span class="text-xs text-blue-100/80 italic">Belum ada minat dipilih</span>
                    @endforelse
                    <a href="{{ route('mabu.profil') }}" class="text-xs text-white/90 underline font-semibold hover:text-white ml-2 flex items-center gap-1">
                        + Kelola
                    </a>
                </div>
            </div>

            <!-- Profil Completion Widget -->
            <div class="bg-white/15 backdrop-blur-md border border-white/20 rounded-2xl p-5 lg:w-80 shrink-0 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-blue-100 uppercase tracking-wider">Kelengkapan Profil</span>
                    <span class="font-heading font-extrabold text-xl text-white">{{ $completeness }}%</span>
                </div>

                <div class="w-full bg-black/20 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-white h-2.5 rounded-full transition-all duration-700 ease-out" style="width: {{ $completeness }}%"></div>
                </div>

                <div class="space-y-2 text-xs">
                    <a class="flex items-center justify-between {{ $checklist['data_diri'] ? 'text-white/90 hover:text-white' : 'text-amber-200 hover:text-amber-100 font-semibold bg-white/10 px-2 py-1 rounded-lg' }}" href="{{ route('mabu.profil.data-diri') }}">
                        <span class="flex items-center gap-2">
                            <i data-lucide="{{ $checklist['data_diri'] ? 'check-circle' : 'alert-circle' }}" class="w-4 h-4 {{ $checklist['data_diri'] ? 'text-blue-200' : 'text-amber-300' }}"></i>
                            <span>Data Diri Pelamar</span>
                        </span>
                        <span class="text-[10px] font-bold {{ $checklist['data_diri'] ? 'text-blue-200' : 'uppercase underline' }}">{{ $checklist['data_diri'] ? 'Selesai' : 'Lengkapi' }}</span>
                    </a>
                    <a class="flex items-center justify-between {{ $checklist['jadwal'] ? 'text-white/90 hover:text-white' : 'text-amber-200 hover:text-amber-100 font-semibold bg-white/10 px-2 py-1 rounded-lg' }}" href="{{ route('mabu.jadwal') }}">
                        <span class="flex items-center gap-2">
                            <i data-lucide="{{ $checklist['jadwal'] ? 'check-circle' : 'alert-circle' }}" class="w-4 h-4 {{ $checklist['jadwal'] ? 'text-blue-200' : 'text-amber-300' }}"></i>
                            <span>Jadwal Aktivitas / Kuliah</span>
                        </span>
                        <span class="text-[10px] font-bold {{ $checklist['jadwal'] ? 'text-blue-200' : 'uppercase underline' }}">{{ $checklist['jadwal'] ? 'Selesai' : 'Isi Jadwal' }}</span>
                    </a>
                    <a class="flex items-center justify-between {{ $checklist['pengalaman'] ? 'text-white/90 hover:text-white' : 'text-amber-200 hover:text-amber-100 font-semibold bg-white/10 px-2 py-1 rounded-lg' }}" href="{{ route('mabu.profil.pengalaman') }}">
                        <span class="flex items-center gap-2">
                            <i data-lucide="{{ $checklist['pengalaman'] ? 'check-circle' : 'alert-circle' }}" class="w-4 h-4 {{ $checklist['pengalaman'] ? 'text-blue-200' : 'text-amber-300' }}"></i>
                            <span>Pengalaman Kerja</span>
                        </span>
                        <span class="text-[10px] font-bold {{ $checklist['pengalaman'] ? 'text-blue-200' : 'uppercase underline' }}">{{ $checklist['pengalaman'] ? 'Selesai' : 'Tambah' }}</span>
                    </a>
                    <a class="flex items-center justify-between {{ $checklist['portofolio'] ? 'text-white/90 hover:text-white' : 'text-amber-200 hover:text-amber-100 font-semibold bg-white/10 px-2 py-1 rounded-lg' }}" href="{{ route('mabu.profil') }}">
                        <span class="flex items-center gap-2">
                            <i data-lucide="{{ $checklist['portofolio'] ? 'check-circle' : 'alert-circle' }}" class="w-4 h-4 {{ $checklist['portofolio'] ? 'text-blue-200' : 'text-amber-300' }}"></i>
                            <span>Tautan &amp; Portofolio (Opsional)</span>
                        </span>
                        <span class="text-[10px] font-bold {{ $checklist['portofolio'] ? 'text-blue-200' : 'uppercase underline' }}">{{ $checklist['portofolio'] ? 'Selesai' : 'Lengkapi' }}</span>
                    </a>
                </div>

                <a href="{{ route('mabu.profil') }}" class="w-full bg-white text-blue-700 hover:bg-blue-50 font-bold text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all transform active:scale-95">
                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                    <span>Lengkapi Profil Sekarang</span>
                </a>
            </div>
        </div>
    </section>

    <!-- BARIS 2: STATISTIK STATUS PEKERJAAN & JADWAL TERDEKAT -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md transition-all group flex flex-col justify-between w-full">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Lamaran Aktif</span>
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-primary flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i data-lucide="send" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">{{ $applicationCounts['active'] }}</span>
                    <span class="text-xs text-slate-500 font-medium">Lowongan diajukan</span>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-primary font-medium pt-3 border-t border-slate-100">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                <span class="truncate">
                    @if ($applicationCounts['active'] > 0)
                        {{ $applicationCounts['pending'] + $applicationCounts['reviewing'] }} diproses, {{ $applicationCounts['interview'] }} wawancara
                    @else
                        Belum ada lamaran aktif
                    @endif
                </span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md transition-all group flex flex-col justify-between w-full">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Diterima / Berjalan</span>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i data-lucide="briefcase" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">{{ $applicationCounts['accepted'] }}</span>
                    <span class="text-xs text-slate-500 font-medium">Lamaran diterima</span>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs {{ $acceptedApplication ? 'text-emerald-600' : 'text-slate-400' }} font-medium pt-3 border-t border-slate-100">
                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                <span class="truncate">
                    @if ($acceptedApplication && $acceptedApplication->jobPosting)
                        {{ $acceptedApplication->jobPosting->company_label }} ({{ $acceptedApplication->jobPosting->title }})
                    @else
                        Belum ada pekerjaan aktif
                    @endif
                </span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border-2 border-primary shadow-sm relative overflow-hidden flex flex-col justify-between w-full">
            <div class="absolute top-0 right-0 w-2 h-full bg-primary"></div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-blue-700 uppercase tracking-wide flex items-center gap-1.5">
                        <i data-lucide="alarm-clock" class="w-4 h-4"></i>
                        <span>Jadwal Terdekat</span>
                    </span>
                    @if ($nextSchedule)
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">
                            {{ $nextSchedule->day === $todayName ? 'HARI INI' : $nextSchedule->day }}
                        </span>
                    @endif
                </div>
                @if ($nextSchedule)
                    <h4 class="font-heading font-bold text-base text-slate-900 truncate">{{ $nextSchedule->title }}</h4>
                    <p class="text-xs text-slate-500 flex items-center gap-1 mt-0.5 truncate">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                        <span class="truncate">{{ $nextSchedule->location ?: ucfirst($nextSchedule->category) }}</span>
                    </p>
                @else
                    <h4 class="font-heading font-bold text-base text-slate-900 truncate">Belum ada jadwal</h4>
                    <p class="text-xs text-slate-500 mt-0.5 truncate">Tambahkan jadwal kuliah atau aktivitasmu</p>
                @endif
            </div>
            <div class="mt-4 bg-blue-50 text-blue-800 text-xs font-semibold py-2 px-3 rounded-lg flex items-center justify-between gap-1">
                @if ($nextSchedule)
                    <span class="truncate">{{ substr($nextSchedule->start_time, 0, 5) }} - {{ substr($nextSchedule->end_time, 0, 5) }} WIB</span>
                    <span class="text-[11px] text-primary font-medium shrink-0">{{ ucfirst($nextSchedule->category) }}</span>
                @else
                    <a href="{{ route('mabu.jadwal') }}" class="text-primary hover:underline w-full text-center">Atur Jadwal Sekarang →</a>
                @endif
            </div>
        </div>
    </section>

    <!-- BARIS 3: 2-COLUMN LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- KOLOM KIRI (7/12) -->
        <div class="lg:col-span-7 space-y-6">

            <!-- REKOMENDASI UNTUKMU -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-5" id="rekomendasi">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-slate-900">Lowongan Tersedia</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Lowongan terbaru dari mitra usaha terdaftar di MABU</p>
                    </div>
                    <a class="text-xs font-semibold text-primary hover:underline flex items-center gap-1" href="{{ route('mabu.lowongan') }}">
                        <span>Lihat Semua</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

                <div class="space-y-4" id="recommendationList">
                    @forelse ($recommendedJobs as $job)
                        <div class="border border-slate-200 rounded-2xl p-4 sm:p-5 hover:border-primary hover:shadow-md transition-all bg-white relative group">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        @foreach ($job->tags as $tag)
                                            <span class="{{ $tag['class'] }} text-[10px] font-semibold px-2 py-0.5 rounded-md">{{ $tag['label'] }}</span>
                                        @endforeach
                                    </div>
                                    <h4 class="font-heading font-bold text-base text-slate-900 group-hover:text-primary transition-colors">
                                        {{ $job->title }}
                                    </h4>
                                    <p class="text-xs text-slate-600 font-medium mt-0.5">
                                        {{ $job->company_label }}
                                        @if ($job->location)
                                            • <span class="text-slate-400">{{ $job->location }}</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="text-left sm:text-right shrink-0">
                                    <span class="text-xs text-slate-400 block">Upah</span>
                                    <span class="font-heading font-extrabold text-base text-primary">{{ $job->wage_label }}</span>
                                    @if ($job->wage_unit)
                                        <span class="text-[11px] text-slate-500 block">{{ $job->wage_unit }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3.5 pt-3.5 border-t border-slate-100 text-xs text-slate-600 space-y-2">
                                <p class="line-clamp-2 text-slate-600">{{ $job->description }}</p>
                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                    <div class="flex items-center gap-3 text-slate-500 text-[11px]">
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="calendar-check" class="w-3.5 h-3.5 text-primary"></i>
                                            {{ \App\Models\JobPosting::TIME_SLOTS[$job->time_slot] ?? $job->time_slot }}
                                        </span>
                                        <span class="flex items-center gap-1 text-emerald-600 font-medium">
                                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                            {{ \App\Models\JobPosting::CATEGORIES[$job->category] ?? $job->category }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="px-3 py-1.5 text-slate-600 hover:text-slate-900 font-semibold rounded-lg hover:bg-slate-100 transition-colors"
                                                onclick="openJobDetail(@js(route('mabu.lowongan.lamar', $job)), @js($job->title), @js($job->company_label), @js($job->wage_label . ($job->wage_unit ? ' ' . $job->wage_unit : '')), @js(\App\Models\JobPosting::TIME_SLOTS[$job->time_slot] ?? $job->time_slot), @js($job->location ?: ($job->is_remote ? 'Remote' : 'Lokasi menyusul')), @js($job->description))">
                                            Lihat Detail
                                        </button>
                                        <form method="POST" action="{{ route('mabu.lowongan.lamar', $job) }}" onsubmit="return confirm('Kirim lamaran untuk posisi {{ addslashes($job->title) }}?')">
                                            @csrf
                                            <button type="submit" class="px-4 py-1.5 bg-primary hover:bg-blue-700 text-white font-semibold rounded-xl text-xs shadow-xs transition-transform active:scale-95 flex items-center gap-1">
                                                <span>Lamar Cepat</span>
                                                <i data-lucide="send" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="border border-dashed border-slate-200 rounded-2xl p-8 text-center text-xs text-slate-500 space-y-2">
                            <i data-lucide="briefcase" class="w-8 h-8 text-slate-300 mx-auto"></i>
                            <p class="font-semibold text-slate-700">Belum ada lowongan tersedia saat ini.</p>
                            <p>Lowongan baru dari perusahaan mitra akan muncul di sini setelah dipublikasikan.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- STATUS LAMARAN TERBARU -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-4" id="statusLamaran">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-slate-900">Status Lamaran Terbaru</h3>
                        <p class="text-xs text-slate-400">Pantau progres seleksi dari mitra usaha yang telah Anda lamar</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500">Filter status:</span>
                        <select class="text-xs font-semibold bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1 text-slate-700 focus:outline-none focus:ring-1 focus:ring-primary" onchange="filterApplicationStatus(this.value)">
                            <option value="semua">Semua ({{ $applicationCounts['total'] }})</option>
                            <option value="accepted">Diterima ({{ $applicationCounts['accepted'] }})</option>
                            <option value="interview">Wawancara ({{ $applicationCounts['interview'] }})</option>
                            <option value="reviewing">Diproses ({{ $applicationCounts['reviewing'] }})</option>
                            <option value="pending">Dikirim ({{ $applicationCounts['pending'] }})</option>
                            <option value="rejected">Ditolak ({{ $applicationCounts['rejected'] }})</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 uppercase tracking-wider text-[10px]">
                                <th class="py-3 px-2 font-semibold">Posisi &amp; Usaha</th>
                                <th class="py-3 px-2 font-semibold">Tgl Melamar</th>
                                <th class="py-3 px-2 font-semibold">Jadwal Shift</th>
                                <th class="py-3 px-2 font-semibold text-center">Status</th>
                                <th class="py-3 px-2 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="applicationTableBody">
                            @forelse ($applications as $app)
                                @php
                                    $job = $app->jobPosting;
                                    $badge = $app->statusBadge();
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors app-row" data-status="{{ $app->status }}">
                                    <td class="py-3.5 px-2">
                                        <div class="font-bold text-slate-900">{{ $job?->title ?? 'Lowongan' }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $job?->company_label ?? 'Perusahaan' }}</div>
                                    </td>
                                    <td class="py-3.5 px-2 text-slate-600">
                                        {{ $app->applied_at?->translatedFormat('d M Y') ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-2 text-slate-600">
                                        {{ $job ? (\App\Models\JobPosting::TIME_SLOTS[$job->time_slot] ?? $job->time_slot) : '-' }}
                                    </td>
                                    <td class="py-3.5 px-2 text-center">
                                        <span class="{{ $badge['bg'] }} text-[11px] font-bold px-2.5 py-1 rounded-full inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span> {{ $app->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-2 text-right">
                                        @if (in_array($app->status, [\App\Models\JobApplication::STATUS_PENDING, \App\Models\JobApplication::STATUS_REVIEWING], true))
                                            <form method="POST" action="{{ route('mabu.lamaran.destroy', $app) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan lamaran ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-500 hover:text-rose-700 font-semibold">Batalkan</button>
                                            </form>
                                        @elseif ($app->status === \App\Models\JobApplication::STATUS_INTERVIEW && $app->interview_notes)
                                            <button type="button" class="text-primary hover:underline font-semibold" onclick="alert(@js($app->interview_notes))">Cek Jadwal</button>
                                        @else
                                            <span class="text-slate-400">{{ $app->statusLabel() }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400">
                                        Belum ada lamaran yang diajukan. Jelajahi lowongan yang tersedia dan mulai melamar!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <div class="flex items-center gap-2">
                        <i data-lucide="trending-up" class="w-4 h-4 text-primary"></i>
                        <span>Aktivitas Lamaran Bulan Ini: <strong class="text-slate-800">{{ $applicationCounts['this_month'] }} lamaran diajukan</strong></span>
                    </div>
                </div>
            </section>
        </div>

        <!-- KOLOM KANAN (5/12) -->
        <div class="lg:col-span-5 space-y-6">

            <!-- WIDGET: JADWAL MINGGU INI -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-4" id="jadwal">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-slate-900">Jadwal Minggu Ini</h3>
                        <p class="text-xs text-slate-400">Kuliah, Kerja &amp; Aktivitas</p>
                    </div>
                    <button type="button" class="text-xs font-bold text-blue-700 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-xl transition-colors flex items-center gap-1 border border-blue-200/60" onclick="openModal('modalInputJadwal')">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Input Jadwal</span>
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-3 text-[11px] font-medium text-slate-600 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                    <span class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-md bg-slate-500 inline-block"></span> Kuliah
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-md bg-primary inline-block"></span> Kerja Part-Time
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-md bg-blue-50 border border-blue-300 inline-block"></span> Reminder
                    </span>
                </div>

                <div class="space-y-2.5 text-xs">
                    @php $hasAnySchedule = $weeklySchedules->flatten()->isNotEmpty(); @endphp
                    @if ($hasAnySchedule)
                        @foreach (\App\Models\Schedule::DAYS as $day)
                            @php
                                $dayItems = $weeklySchedules->get($day, collect());
                                $isToday = $day === $todayName;
                            @endphp
                            @if ($dayItems->isNotEmpty())
                                <div class="flex items-center gap-3 p-2.5 rounded-xl {{ $isToday ? 'bg-blue-50/70 border border-blue-200 shadow-2xs' : 'hover:bg-slate-50 border border-transparent hover:border-slate-100' }} transition-colors">
                                    <div class="w-16 text-center shrink-0">
                                        <span class="block text-[10px] font-bold {{ $isToday ? 'text-blue-700' : 'text-slate-400' }} uppercase">
                                            {{ mb_strtoupper(mb_substr($day, 0, 3)) }}{{ $isToday ? ' (HARI INI)' : '' }}
                                        </span>
                                    </div>
                                    <div class="flex-1 flex flex-col gap-1.5 min-w-0">
                                        @foreach ($dayItems as $item)
                                            @php
                                                $slotClass = match ($item->category) {
                                                    'kerja'    => 'bg-primary text-white shadow-xs',
                                                    'reminder' => 'bg-blue-50 border border-blue-200 text-blue-700',
                                                    default    => 'bg-slate-100 border border-slate-200 text-slate-700',
                                                };
                                            @endphp
                                            <div class="{{ $slotClass }} px-2.5 py-1 rounded-lg truncate">
                                                <span class="font-bold">{{ substr($item->start_time, 0, 5) }} - {{ substr($item->end_time, 0, 5) }}</span>
                                                {{ $item->title }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @else
                        <div class="py-6 text-center text-slate-400 border border-dashed border-slate-200 rounded-2xl">
                            Belum ada jadwal tersimpan. Klik <strong>Input Jadwal</strong> untuk menambahkan.
                        </div>
                    @endif
                </div>

                <div class="pt-2 flex items-center justify-end border-t border-slate-100">
                    <a href="{{ route('mabu.jadwal') }}" class="text-xs font-semibold text-primary hover:underline">
                        Kelola Kalender Lengkap →
                    </a>
                </div>
            </section>

            <!-- RINGKASAN PROFIL / CV -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-4" id="generateCV">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-primary flex items-center justify-center">
                            <i data-lucide="file-badge" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-base text-slate-900">Profil Pelamar MABU</h3>
                            <p class="text-[11px] text-slate-400">Digunakan otomatis saat melamar ke mitra usaha</p>
                        </div>
                    </div>
                    <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $completeness }}% LENGKAP</span>
                </div>

                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 flex items-center gap-4">
                    <div class="w-16 h-20 bg-white rounded-lg border border-slate-300 shadow-2xs flex flex-col items-center justify-center p-2 text-center shrink-0">
                        <div class="w-6 h-6 rounded-full bg-blue-100 text-primary flex items-center justify-center text-[10px] font-bold mb-1">
                            {{ $initials }}
                        </div>
                        <div class="w-8 h-1 bg-slate-300 rounded mb-1"></div>
                        <div class="w-10 h-1 bg-slate-200 rounded"></div>
                    </div>
                    <div class="space-y-1 text-xs min-w-0">
                        <p class="font-bold text-slate-800 truncate">{{ $user->name }}</p>
                        <p class="text-slate-500 text-[11px] truncate">{{ $user->email }} • {{ $user->phone }}</p>
                        <p class="text-slate-500 text-[11px] truncate">{{ $dataDiri?->campus ?: 'Belum mengisi asal kampus/sekolah' }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 pt-1">
                    <a href="{{ route('mabu.profil.data-diri') }}" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition-colors flex items-center justify-center gap-1.5">
                        <i data-lucide="user" class="w-3.5 h-3.5 text-slate-400"></i>
                        <span>Data Diri</span>
                    </a>
                    <a href="{{ route('mabu.profil.pengalaman') }}" class="w-full py-2 px-3 rounded-xl bg-primary hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition-transform active:scale-95 flex items-center justify-center gap-1.5">
                        <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
                        <span>Pengalaman</span>
                    </a>
                </div>
            </section>
        </div>
    </div>

    <!-- Footer Info -->
    <footer class="pt-6 border-t border-slate-200 text-center text-xs text-slate-400">
        <p>© 2026 MABU (Mahasiswa Butuh Uang). Platform Penghubung Pekerjaan Part-Time Inklusif untuk Mahasiswa, Pelajar SMA/SMK, &amp; Masyarakat Umum.</p>
        <p class="mt-1">Dibuat khusus untuk efisiensi jadwal studi dan kemandirian finansial.</p>
    </footer>
</div>

<!-- MODAL: DETAIL PEKERJAAN -->
<div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 hidden" id="modalJobDetail">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-5 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto">
        <div class="flex items-start justify-between border-b border-slate-100 pb-4">
            <div>
                <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full inline-block mb-1.5">DETAIL LOWONGAN</span>
                <h3 class="font-heading font-extrabold text-xl text-slate-900" id="modalJobTitle">Judul Pekerjaan</h3>
                <p class="text-xs text-slate-500 font-medium" id="modalJobCompany">Nama Usaha / Mitra</p>
            </div>
            <button type="button" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg" onclick="closeModal('modalJobDetail')">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="grid grid-cols-2 gap-3 text-xs bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-semibold">Upah</span>
                <span class="font-bold text-primary text-sm" id="modalJobWage">Rp 0</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-semibold">Jadwal Shift</span>
                <span class="font-bold text-slate-800 text-xs" id="modalJobSchedule">Jadwal Kerja</span>
            </div>
            <div class="col-span-2 pt-1 border-t border-slate-200/60">
                <span class="text-slate-400 block text-[10px] uppercase font-semibold">Lokasi Usaha</span>
                <span class="font-medium text-slate-700 text-xs" id="modalJobLocation">Lokasi</span>
            </div>
        </div>

        <div class="space-y-3 text-xs text-slate-600">
            <div>
                <h4 class="font-bold text-slate-900 mb-1">Deskripsi Pekerjaan &amp; Persyaratan:</h4>
                <p class="leading-relaxed text-slate-600" id="modalJobDesc">Deskripsi lengkap tugas dan lingkungan kerja.</p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
            <button type="button" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50" onclick="closeModal('modalJobDetail')">Tutup</button>
            <form id="modalApplyForm" method="POST" action="#">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary hover:bg-blue-700 text-white font-bold text-xs shadow-md flex items-center gap-1.5">
                    <span>Kirim Lamaran Sekarang</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: KELOLA JADWAL KULIAH -->
<div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 hidden" id="modalInputJadwal">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-slate-100">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center">
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                </div>
                <h3 class="font-heading font-bold text-base text-slate-900">Input Jadwal Kuliah / Aktivitas</h3>
            </div>
            <button type="button" class="text-slate-400 hover:text-slate-600 p-1" onclick="closeModal('modalInputJadwal')">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <p class="text-xs text-slate-500">
            Masukkan slot kuliah atau aktivitas Anda agar jadwal kerja tidak bentrok.
        </p>
        <form id="quickScheduleForm" class="space-y-3 text-xs" onsubmit="handleSaveJadwal(event)">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Kategori</label>
                <select name="category" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-none focus:ring-1 focus:ring-primary">
                    <option value="kuliah">Kuliah / Sekolah</option>
                    <option value="kerja">Kerja Part-Time</option>
                    <option value="reminder">Reminder</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Mata Kuliah / Aktivitas</label>
                <input name="title" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Contoh: Pemrograman Web Lanjut" required type="text">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Hari</label>
                    <select name="day" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-none focus:ring-1 focus:ring-primary">
                        @foreach (\App\Models\Schedule::DAYS as $dayOption)
                            <option value="{{ $dayOption }}">{{ $dayOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Lokasi</label>
                    <input name="location" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-none focus:ring-1 focus:ring-primary" type="text" placeholder="Opsional">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jam Mulai</label>
                    <input name="start_time" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-none focus:ring-1 focus:ring-primary" type="time" value="08:00" required>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jam Selesai</label>
                    <input name="end_time" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-slate-800 focus:outline-none focus:ring-1 focus:ring-primary" type="time" value="11:30" required>
                </div>
            </div>
            <p id="scheduleErrorMsg" class="text-rose-600 text-[11px] hidden"></p>
            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" class="px-4 py-2 border border-slate-200 rounded-xl text-slate-600 font-semibold hover:bg-slate-50" onclick="closeModal('modalInputJadwal')">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary hover:bg-blue-700 text-white rounded-xl font-bold">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });

    function openJobDetail(applyUrl, title, company, wage, schedule, location, desc) {
        document.getElementById('modalApplyForm').action = applyUrl;
        document.getElementById('modalJobTitle').textContent = title;
        document.getElementById('modalJobCompany').textContent = company;
        document.getElementById('modalJobWage').textContent = wage;
        document.getElementById('modalJobSchedule').textContent = schedule;
        document.getElementById('modalJobLocation').textContent = location;
        document.getElementById('modalJobDesc').textContent = desc;
        openModal('modalJobDetail');
    }

    function filterApplicationStatus(status) {
        document.querySelectorAll('.app-row').forEach(row => {
            row.style.display = (status === 'semua' || row.getAttribute('data-status') === status) ? '' : 'none';
        });
    }

    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) modal.classList.add('hidden');
    }

    async function handleSaveJadwal(e) {
        e.preventDefault();
        const form = e.target;
        const errEl = document.getElementById('scheduleErrorMsg');
        errEl.classList.add('hidden');

        const payload = {
            category: form.category.value,
            title: form.title.value,
            day: form.day.value,
            location: form.location.value || null,
            start_time: form.start_time.value,
            end_time: form.end_time.value,
        };

        try {
            const res = await fetch(@json(route('mabu.schedule.store')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                },
                body: JSON.stringify(payload),
            });

            const data = await res.json();
            if (!res.ok) {
                const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal menyimpan jadwal.');
                errEl.textContent = firstError;
                errEl.classList.remove('hidden');
                return;
            }

            window.location.reload();
        } catch (err) {
            errEl.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
            errEl.classList.remove('hidden');
        }
    }
</script>
@endpush
