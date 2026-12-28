
@extends('layouts.admin.mabu')

@section('title', 'MABU Admin — Main Page Admin')

@section('content')
@php
    $namaAdmin = auth()->user()?->name ?? 'Admin';

    $metrik = $metrik ?? [
        'user' => 0,
        'perusahaan' => 0,
        'lowongan' => 0,
        'pertumbuhan' => 0,
        'menunggu' => 0
    ];

    $antrean = $antrean ?? [];
    $aktivitas = $aktivitas ?? [];
@endphp

<div class="w-full space-y-5 sm:space-y-8">

    <!-- ==========================================
         1. HEADER SAPAAN
    =========================================== -->
    <section class="cd-sky-panel relative overflow-hidden rounded-[28px] p-5 sm:p-8 text-white">
        <div class="cd-sky-grid absolute inset-0 opacity-60 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-1.5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-xs font-medium text-white">
                    <span class="material-symbols-outlined text-[14px]">admin_panel_settings</span>
                    <span>Admin Portal MABU</span>
                </span>
                <h1 class="font-headline-xl text-xl font-semibold leading-tight sm:text-headline-xl text-white">
                    Selamat datang, {{ $namaAdmin }}
                </h1>
                <p class="font-body-md text-sm sm:text-body-md text-[#EDF4FF]">
                    Pantau aktivitas platform MABU, kelola pengguna, perusahaan mitra, dan lowongan aktif.
                </p>
            </div>
            <div class="hidden sm:block shrink-0"></div>
        </div>
    </section>


    <!-- ==========================================
         2. KARTU METRIK UTAMA
    =========================================== -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5">

        <!-- CARD 1: TOTAL USER -->
        <div class="bg-surface-container-lowest border border-border-light rounded-xl p-4 sm:p-6 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col justify-between space-y-2 sm:space-y-4">

            <div class="flex items-center justify-between gap-2">

                <span class="font-label-sm text-label-sm text-text-muted-light">
                    Total User (Mahasiswa &amp; Pelajar)
                </span>

                <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">

                    <span class="material-symbols-outlined text-[20px]">
                        group
                    </span>

                </div>

            </div>

            <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1 sm:block sm:space-y-1">

                <p class="font-stat-metric text-3xl font-bold sm:text-stat-metric text-on-surface">
                    {{ number_format($metrik['user'], 0, ',', '.') }}
                </p>

                <p class="font-label-sm text-label-sm text-success flex items-center gap-1">

                    <span class="material-symbols-outlined text-[16px]">
                        trending_up
                    </span>

                    <span>
                        +{{ $metrik['pertumbuhan'] }}% bulan ini
                    </span>

                </p>

            </div>

        </div>


        <!-- CARD 2: PERUSAHAAN / MITRA UMKM -->
        <div class="bg-surface-container-lowest border border-border-light rounded-xl p-4 sm:p-6 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col justify-between space-y-2 sm:space-y-4">

            <div class="flex items-center justify-between gap-2">

                <span class="font-label-sm text-label-sm text-text-muted-light">
                    Perusahaan / Mitra UMKM
                </span>

                <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">

                    <span class="material-symbols-outlined text-[20px]">
                        storefront
                    </span>

                </div>

            </div>

            <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1 sm:block sm:space-y-1">

                <p class="font-stat-metric text-3xl font-bold sm:text-stat-metric text-on-surface">
                    {{ number_format($metrik['perusahaan'], 0, ',', '.') }}
                </p>

                <p class="font-label-sm text-label-sm text-warning flex items-center gap-1">

                    <span class="material-symbols-outlined text-[16px]">
                        schedule
                    </span>

                    <span>
                        {{ $metrik['menunggu'] }} menunggu verifikasi
                    </span>

                </p>

            </div>

        </div>


        <!-- CARD 3: LOWONGAN AKTIF -->
        <div class="bg-surface-container-lowest border border-border-light rounded-xl p-4 sm:p-6 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col justify-between space-y-2 sm:space-y-4">

            <div class="flex items-center justify-between gap-2">

                <span class="font-label-sm text-label-sm text-text-muted-light">
                    Lowongan Aktif
                </span>

                <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">

                    <span class="material-symbols-outlined text-[20px]">
                        work
                    </span>

                </div>

            </div>

            <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1 sm:block sm:space-y-1">

                <p class="font-stat-metric text-3xl font-bold sm:text-stat-metric text-on-surface">
                    {{ number_format($metrik['lowongan'], 0, ',', '.') }}
                </p>

                <p class="font-label-sm text-label-sm text-success flex items-center gap-1">

                    <span class="material-symbols-outlined text-[16px]">
                        verified
                    </span>

                    <span>
                        Terverifikasi
                    </span>

                </p>

            </div>

        </div>

    </section>


    <!-- ==========================================
         3. KONTEN UTAMA DASHBOARD
    =========================================== -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 items-start">


        <!-- ======================================
             KOLOM KIRI: ANTREAN VERIFIKASI
        ======================================= -->
        <div class="min-w-0 lg:col-span-8 bg-surface-container-lowest border border-border-light rounded-xl p-4 sm:p-6 shadow-sm space-y-4 sm:space-y-5">


            <!-- HEADER ANTREAN VERIFIKASI -->
            <div class="flex flex-col items-start gap-2 sm:flex-row sm:items-center sm:justify-between sm:gap-0">

                <div class="min-w-0">

                    <h2 class="font-headline-md text-lg font-bold sm:text-headline-md text-on-surface">
                        Antrean Verifikasi Perusahaan
                    </h2>

                    <p class="font-body-sm text-body-sm text-text-muted-light">
                        Tinjau kelengkapan dokumen NIB dan KTP mitra UMKM baru.
                    </p>

                </div>

                <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-600 font-label-sm text-label-sm whitespace-nowrap sm:whitespace-normal shrink-0">
                    {{ count($antrean) }} Menunggu
                </span>

            </div>


            <!-- DAFTAR ANTREAN VERIFIKASI -->
            <div class="divide-y divide-border-light" id="verificationQueue">

                @forelse ($antrean as $mitra)

                    <div class="py-4 first:pt-2 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 verification-item">


                        <!-- INFORMASI PERUSAHAAN -->
                        <div class="flex items-start gap-3 sm:gap-3.5 min-w-0">

                            <div class="w-11 h-11 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">

                                <span class="material-symbols-outlined text-[22px]">
                                    {{ $mitra['ikon'] }}
                                </span>

                            </div>

                            <div class="space-y-1 min-w-0">

                                <h3 class="font-headline-sm text-headline-sm text-on-surface break-words">
                                    {{ $mitra['nama'] }}
                                </h3>

                                <div class="flex flex-wrap items-center gap-2">

                                    <!-- STATUS KELENGKAPAN PROFIL -->
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-bg-subtle-light border border-border-light font-label-sm text-label-sm text-text-muted-light">

                                        <span class="material-symbols-outlined text-[14px] shrink-0 {{ $mitra['lengkap'] ? 'text-success' : 'text-warning' }}">
                                            {{ $mitra['lengkap'] ? 'check_circle' : 'pending' }}
                                        </span>

                                        <span>
                                            {{ $mitra['lengkap'] ? 'Profil Usaha Lengkap' : 'Profil Usaha Belum Lengkap' }}
                                        </span>

                                    </span>


                                    <!-- WAKTU PENDAFTARAN -->
                                    <span class="font-body-xs text-body-xs text-text-faint-light">
                                        Terdaftar {{ $mitra['waktu'] }}
                                    </span>

                                </div>

                            </div>

                        </div>


                        <!-- TOMBOL TOLAK DAN SETUJUI -->
                        <div class="grid grid-cols-2 w-full sm:w-auto sm:flex sm:items-center gap-2.5 shrink-0">

                            <!-- TOMBOL TOLAK -->
                            <button
                                type="button"
                                class="w-full sm:w-auto min-h-[44px] sm:min-h-0 px-4 py-2 rounded-lg border border-border-light text-on-surface font-label-md text-label-md hover:bg-bg-subtle-light transition-colors duration-200"
                                onclick="handleVerification(this, @js($mitra['nama']), 'ditolak')">

                                Tolak

                            </button>


                            <!-- TOMBOL SETUJUI -->
                            <button
                                type="button"
                                class="w-full sm:w-auto min-h-[44px] sm:min-h-0 px-4 py-2 rounded-lg bg-brand-600 text-on-primary font-label-md text-label-md hover:bg-brand-700 transition-colors duration-200 shadow-sm"
                                onclick="handleVerification(this, @js($mitra['nama']), 'disetujui')">

                                Setujui

                            </button>

                        </div>

                    </div>

                @empty

                    <p class="py-4 text-text-muted-light">
                        Tidak ada antrean verifikasi.
                    </p>

                @endforelse

            </div>

        </div>


        <!-- ======================================
             KOLOM KANAN: AKSI CEPAT DAN AKTIVITAS
        ======================================= -->
        <div class="min-w-0 lg:col-span-4 space-y-4 sm:space-y-6">


            <!-- ==================================
                 4. AKSI CEPAT
            =================================== -->
            <div class="bg-surface-container-lowest border border-border-light rounded-xl p-4 sm:p-6 shadow-sm space-y-4">

                <h2 class="font-headline-md text-lg font-bold sm:text-headline-md text-on-surface">
                    Aksi Cepat
                </h2>

                <div class="space-y-2.5">


                    <!-- KELOLA USER -->
                    <a
                        href="{{ route('admin.kelola-user') }}"
                        class="flex items-center justify-between p-3 sm:p-3.5 rounded-lg border border-border-light bg-bg-subtle-light hover:bg-brand-50 hover:border-brand-100 transition-colors duration-200 group">

                        <div class="flex items-center gap-3">

                            <span class="material-symbols-outlined text-[20px] text-brand-600">
                                group
                            </span>

                            <span class="font-label-md text-label-md text-on-surface group-hover:text-brand-600">
                                Kelola User
                            </span>

                        </div>

                        <span class="material-symbols-outlined text-[18px] text-text-faint-light group-hover:text-brand-600">
                            chevron_right
                        </span>

                    </a>


                    <!-- KELOLA PERUSAHAAN -->
                    <a
                        href="{{ route('admin.kelola-perusahaan') }}"
                        class="flex items-center justify-between p-3 sm:p-3.5 rounded-lg border border-border-light bg-bg-subtle-light hover:bg-brand-50 hover:border-brand-100 transition-colors duration-200 group">

                        <div class="flex items-center gap-3">

                            <span class="material-symbols-outlined text-[20px] text-brand-600">
                                storefront
                            </span>

                            <span class="font-label-md text-label-md text-on-surface group-hover:text-brand-600">
                                Kelola Perusahaan
                            </span>

                        </div>

                        <span class="material-symbols-outlined text-[18px] text-text-faint-light group-hover:text-brand-600">
                            chevron_right
                        </span>

                    </a>


                    <!-- PROFIL ADMIN -->
                    <a
                        href="{{ route('admin.profil') }}"
                        class="flex items-center justify-between p-3 sm:p-3.5 rounded-lg border border-border-light bg-bg-subtle-light hover:bg-brand-50 hover:border-brand-100 transition-colors duration-200 group">

                        <div class="flex items-center gap-3">

                            <span class="material-symbols-outlined text-[20px] text-brand-600">
                                admin_panel_settings
                            </span>

                            <span class="font-label-md text-label-md text-on-surface group-hover:text-brand-600">
                                Profil Admin
                            </span>

                        </div>

                        <span class="material-symbols-outlined text-[18px] text-text-faint-light group-hover:text-brand-600">
                            chevron_right
                        </span>

                    </a>

                </div>

            </div>


            <!-- ==================================
                 5. AKTIVITAS TERBARU
            =================================== -->
            <div class="bg-surface-container-lowest border border-border-light rounded-xl p-4 sm:p-6 shadow-sm space-y-4">

                <h2 class="font-headline-md text-lg font-bold sm:text-headline-md text-on-surface">
                    Aktivitas Terbaru
                </h2>

                <div class="space-y-4">

                    @forelse ($aktivitas as $item)

                        <div class="flex items-start gap-3">

                            <div class="w-2 h-2 rounded-full {{ $item['warna'] }} mt-2 shrink-0"></div>

                            <div class="min-w-0">

                                <p class="font-body-sm text-body-sm text-on-surface break-words">
                                    {{ $item['teks'] }}
                                </p>

                                <p class="font-body-xs text-body-xs text-text-faint-light mt-0.5">
                                    {{ $item['waktu'] }}
                                </p>

                            </div>

                        </div>

                    @empty

                        <p class="font-body-sm text-body-sm text-text-muted-light">
                            Belum ada aktivitas terbaru.
                        </p>

                    @endforelse

                </div>

            </div>

        </div>

    </section>

</div>


<!-- ==========================================
     6. TOAST NOTIFICATION
=========================================== -->
<div
    id="toast"
    class="fixed bottom-4 left-4 right-4 sm:bottom-6 sm:left-auto sm:right-6 z-50 items-center gap-3 px-4 py-3 rounded-xl bg-inverse-surface text-inverse-on-surface shadow-lg font-body-sm text-body-sm hidden">

    <span class="material-symbols-outlined text-[20px] text-success shrink-0">
        check_circle
    </span>

    <span id="toastMessage" class="min-w-0 break-words"></span>

</div>

@endsection


<!-- ==========================================
     7. JAVASCRIPT
=========================================== -->
@push('scripts')

<script>

    function showToast(message) {

        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toastMessage');

        toastMessage.textContent = message;

        toast.classList.remove('hidden');
        toast.classList.add('flex');

        setTimeout(() => {

            toast.classList.add('hidden');
            toast.classList.remove('flex');

        }, 3000);

    }


    function handleVerification(button, companyName, status) {

        const row = button.closest('.verification-item');

        row.style.opacity = '0.5';
        row.style.pointerEvents = 'none';

        showToast(`${companyName} telah ${status}.`);

    }

</script>

@endpush
