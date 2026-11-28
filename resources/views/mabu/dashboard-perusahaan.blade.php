@extends('layouts.user.perusahaan.mabu')

@section('title', 'Beranda Mitra — Sego Njamoer | MABU')

@section('content')
<div class="flex flex-col w-full">

    {{-- =====================================================================
         TOP GREETING & BUSINESS OPERATIONAL SUMMARY
    ====================================================================== --}}
    <section class="mb-space-xl">
        <div class="p-space-xl rounded-xl bg-surface-container-lowest shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg">
            <div class="flex flex-col gap-space-xs max-w-2xl">
                <div class="flex flex-wrap items-center gap-space-xs">
                    <span class="px-space-xs py-0.5 rounded-full bg-brand-50 text-brand-700 font-label-sm text-label-sm flex items-center gap-1 font-semibold">
                        <span class="material-symbols-outlined text-[15px] text-success" style="font-variation-settings:'FILL' 1;">verified</span>
                        Akun Mitra Terverifikasi
                    </span>
                    <span class="font-body-xs text-body-xs text-text-faint-light">•</span>
                    <span class="font-body-xs text-body-xs text-on-surface-variant flex items-center gap-1">
                        <span class="w-6 h-6 rounded-md overflow-hidden bg-surface-container-lowest border border-brand-100/60 flex items-center justify-center p-0.5 flex-shrink-0 shadow-sm">
                            <span class="font-bold text-[10px] text-brand-700">SN</span>
                        </span>
                        <span class="font-semibold text-on-surface">Sego Njamoer</span>
                        <span class="text-text-faint-light">—</span>
                        <span class="flex items-center gap-0.5 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[15px] text-brand-600">location_on</span>
                            Royal Plaza, Surabaya
                        </span>
                    </span>
                </div>

                <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">
                    Selamat datang! 👋
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    Tinjau pelamar yang jam kuliahnya pas dengan shift Anda, buat kesepakatan kontrak kerja digital langsung tanpa ribet.
                </p>
            </div>

            {{-- Quick Action Buttons --}}
            <div class="flex flex-wrap items-center gap-space-sm flex-shrink-0">
                {{-- Slot untuk tombol aksi cepat jika dibutuhkan --}}
            </div>
        </div>
    </section>

    {{-- =====================================================================
         QUICK STATUS CARDS
    ====================================================================== --}}
    <section class="grid grid-cols-1 gap-space-lg mb-space-2xl md:grid-cols-2">

        {{-- Card: Pelamar Butuh Respon --}}
        <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
            <div>
                <div class="flex items-center justify-between mb-space-sm">
                    <span class="font-label-md text-label-md text-on-surface-variant font-semibold">Pelamar Butuh Respon</span>
                    <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">pending_actions</span>
                    </div>
                </div>
                <div class="flex items-baseline gap-space-xs mb-space-xs">
                    <span class="font-stat-metric text-stat-metric text-brand-600 font-bold">7</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">Menunggu keputusan</span>
                </div>
                <div class="inline-flex items-center gap-1.5 px-2 py-1 rounded bg-brand-50 text-brand-900 font-body-xs text-body-xs font-medium">
                    <span class="material-symbols-outlined text-brand-600 text-[16px]">event_available</span>
                    <span>4 pelamar jadwalnya sesuai 100% dengan jam toko</span>
                </div>
            </div>
            <div class="mt-space-md pt-space-sm bg-surface-container-low rounded-lg p-space-sm flex items-center justify-between">
                <span class="font-body-xs text-body-xs text-on-surface-variant">Prioritas review hari ini</span>
                <a href="#daftar-pelamar" class="font-label-sm text-label-sm text-brand-700 font-semibold hover:underline flex items-center">
                    Tinjau CV <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            </div>
        </div>

        {{-- Card: Kontrak & Shift Aktif --}}
        <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
            <div>
                <div class="flex items-center justify-between mb-space-sm">
                    <span class="font-label-md text-label-md text-on-surface-variant font-semibold">Kontrak &amp; Shift Aktif</span>
                    <div class="w-9 h-9 rounded-lg bg-surface-container text-brand-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">history_edu</span>
                    </div>
                </div>
                <div class="flex items-baseline gap-space-xs mb-space-xs">
                    <span class="font-stat-metric text-stat-metric text-on-surface font-bold">3</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">Mahasiswa bertugas</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Semua draf kontrak resmi bertanda tangan digital. Jadwal shift aman terkendali.
                </p>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         TWO COLUMN LAYOUT: MAIN DECISION CENTER & ACTIVITY FEED
    ====================================================================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">

        {{-- ----------------------------------------------------------------
             LEFT COLUMN (8 cols): Pelamar Masuk & Lowongan Aktif
        ----------------------------------------------------------------- --}}
        <div class="lg:col-span-8 flex flex-col gap-space-2xl min-w-0">

            {{-- Section: Pelamar Siap Divalidasi --}}
            <section class="flex flex-col gap-space-md" id="daftar-pelamar">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs pb-space-xs">
                    <div>
                        <div class="flex items-center gap-space-xs">
                            <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Pelamar Siap Divalidasi</h2>
                            <span class="px-2 py-0.5 rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm font-semibold">3 Baru</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Pilih kandidat yang jadwalnya sesuai dengan kebutuhan shift outlet Anda
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-body-xs text-body-xs text-on-surface-variant">Filter posisi:</span>
                        <select class="px-space-sm py-1.5 rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm focus:outline-none">
                            <option>Semua Posisi</option>
                            <option>Barista Shift Sore</option>
                            <option>Penjaga Booth Bazar</option>
                            <option>Admin Olshop &amp; Packing</option>
                        </select>
                    </div>
                </div>

                {{-- Candidate Cards --}}
                <div class="flex flex-col gap-space-md">

                    {{-- Candidate 1: Andika Candra --}}
                    <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-md hover:shadow-md transition-all">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
                            <div class="flex items-start gap-space-md min-w-0">
                                <div class="w-14 h-14 rounded-xl bg-secondary-fixed flex items-center justify-center font-headline-md text-brand-900 font-bold flex-shrink-0">AC</div>
                                <div class="flex flex-col min-w-0 gap-1.5">
                                    <div class="flex flex-wrap items-center gap-space-xs mb-0.5">
                                        <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Andika Candra</span>
                                        <span class="px-space-xs py-0.5 rounded-full bg-brand-50 text-brand-700 font-label-sm text-label-sm font-semibold">Mahasiswa ITS</span>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-brand-700 font-semibold mb-1">Melamar: Kitchen - Time Shift Sore (Royal Plaza)</p>
                                    <div class="flex flex-wrap items-center gap-x-space-md gap-y-1 font-body-xs text-body-xs text-on-surface-variant">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px] text-success">event_available</span>
                                            Jadwal sesuai: <strong>Senin - Rabu Sore (Bebas Kuliah)</strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="self-start sm:self-center px-space-sm py-1 rounded-full bg-success/10 text-success font-label-sm text-label-sm font-bold flex items-center gap-1 flex-shrink-0">
                                <span class="material-symbols-outlined text-[16px]">verified</span>
                                Kesesuaian 98%
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
                            <div class="flex items-center gap-space-xs">
                                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-all"
                                    onclick="showScheduleModal('Andika Candra', 'Barista Shift Sore', 'Senin s/d Rabu (15.00 - 22.00)')">
                                    Lihat Profil Lengkap
                                </button>
                                <button type="button" class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all"
                                    title="Kirim Pesan Cepat" onclick="openChat('Andika Candra')">
                                    <span class="material-symbols-outlined text-[20px]">chat</span>
                                </button>
                            </div>
                            <div class="flex items-center gap-space-xs">
                                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-danger font-label-md text-label-md hover:bg-error-container hover:text-on-error-container transition-all"
                                    onclick="rejectCandidate('Andika Candra')">
                                    Tolak
                                </button>
                                <button type="button" class="inline-flex items-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-all"
                                    onclick="openContractModal('Andika Candra', 'Barista Shift Sore', 'Rp 175.000 / shift', 'Senin - Rabu')">
                                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                                    <span>Terima &amp; Buat Kontrak</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Candidate 2: Rian Pratama --}}
                    <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-md hover:shadow-md transition-all">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
                            <div class="flex items-start gap-space-md min-w-0">
                                <div class="w-14 h-14 rounded-xl bg-secondary-fixed flex items-center justify-center font-headline-md text-brand-900 font-bold flex-shrink-0">RP</div>
                                <div class="flex flex-col min-w-0 gap-1.5">
                                    <div class="flex flex-wrap items-center gap-space-xs mb-0.5">
                                        <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Rian Pratama</span>
                                        <span class="px-space-xs py-0.5 rounded-full bg-brand-50 text-brand-700 font-label-sm text-label-sm font-semibold">Mahasiswa UNAIR</span>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-brand-700 font-semibold mb-1">Melamar: Kasir - Akhir Pekan</p>
                                    <div class="flex flex-wrap items-center gap-x-space-md gap-y-1 font-body-xs text-body-xs text-on-surface-variant">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px] text-success">event_available</span>
                                            Jadwal sesuai: <strong>Sabtu &amp; Minggu Full Day</strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="self-start sm:self-center px-space-sm py-1 rounded-full bg-success/10 text-success font-label-sm text-label-sm font-bold flex items-center gap-1 flex-shrink-0">
                                <span class="material-symbols-outlined text-[16px]">verified</span>
                                Kesesuaian 95%
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
                            <div class="flex items-center gap-space-xs">
                                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-all"
                                    onclick="showScheduleModal('Rian Pratama', 'Crew Event &amp; Booth', 'Sabtu &amp; Minggu')">
                                    Lihat Profil Lengkap
                                </button>
                                <button type="button" class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all"
                                    title="Kirim Pesan Cepat" onclick="openChat('Rian Pratama')">
                                    <span class="material-symbols-outlined text-[20px]">chat</span>
                                </button>
                            </div>
                            <div class="flex items-center gap-space-xs">
                                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-danger font-label-md text-label-md hover:bg-error-container hover:text-on-error-container transition-all"
                                    onclick="rejectCandidate('Rian Pratama')">
                                    Tolak
                                </button>
                                <button type="button" class="inline-flex items-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-all"
                                    onclick="openContractModal('Rian Pratama', 'Crew Event &amp; Booth Bazar', 'Rp 200.000 / hari', 'Sabtu - Minggu')">
                                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                                    <span>Terima &amp; Buat Kontrak</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Candidate 3: Nadia Imro'atun --}}
                    <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-md hover:shadow-md transition-all">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
                            <div class="flex items-start gap-space-md min-w-0">
                                <div class="w-14 h-14 rounded-xl bg-secondary-fixed flex items-center justify-center font-headline-md text-brand-900 font-bold flex-shrink-0">NI</div>
                                <div class="flex flex-col min-w-0 gap-1.5">
                                    <div class="flex flex-wrap items-center gap-space-xs mb-0.5">
                                        <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Nadia Imro'atun</span>
                                        <span class="px-space-xs py-0.5 rounded-full bg-brand-50 text-brand-700 font-label-sm text-label-sm font-semibold">Mahasiswa UIN Sunan Ampel</span>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-brand-700 font-semibold mb-1">Melamar: Kitchen - Time Shift Sore (Royal Plaza)</p>
                                    <div class="flex flex-wrap items-center gap-x-space-md gap-y-1 font-body-xs text-body-xs text-on-surface-variant">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px] text-success">event_available</span>
                                            Jadwal sesuai: <strong>Kamis &amp; Jumat Siang-Sore</strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="self-start sm:self-center px-space-sm py-1 rounded-full bg-brand-50 text-brand-700 font-label-sm text-label-sm font-bold flex items-center gap-1 flex-shrink-0">
                                <span class="material-symbols-outlined text-[16px]">task_alt</span>
                                Kesesuaian 91%
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
                            <div class="flex items-center gap-space-xs">
                                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-all"
                                    onclick="showScheduleModal('Nadia Imro\'atun', 'Kasir &amp; Admin Stok', 'Kamis &amp; Jumat')">
                                    Lihat Profil Lengkap
                                </button>
                                <button type="button" class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all"
                                    title="Kirim Pesan Cepat" onclick="openChat('Nadia Imro\'atun')">
                                    <span class="material-symbols-outlined text-[20px]">chat</span>
                                </button>
                            </div>
                            <div class="flex items-center gap-space-xs">
                                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-danger font-label-md text-label-md hover:bg-error-container hover:text-on-error-container transition-all"
                                    onclick="rejectCandidate('Nadia Imro\'atun')">
                                    Tolak
                                </button>
                                <button type="button" class="inline-flex items-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-all"
                                    onclick="openContractModal('Nadia Imro\'atun', 'Kasir &amp; Admin Stok Toko', 'Rp 160.000 / shift', 'Kamis - Jumat')">
                                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                                    <span>Terima &amp; Buat Kontrak</span>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>{{-- /Candidate Cards --}}
            </section>{{-- /Pelamar Siap Divalidasi --}}

            {{-- ============================================================
                 Section: Lowongan Aktif Toko Anda
            ============================================================= --}}
            <section class="flex flex-col gap-space-md pt-space-md mt-space-2xl" id="lowongan-aktif">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
                    <div>
                        <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Lowongan Aktif Toko Anda</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Kelola batas kuota, jadwal shift, dan pantau pelamar per lowongan yang dibuka.
                        </p>
                    </div>
                    <button type="button"
                        class="inline-flex items-center gap-1 font-label-md text-label-md text-brand-700 font-semibold hover:underline self-start sm:self-auto"
                        onclick="document.getElementById('modal-buat-lowongan').classList.remove('hidden')">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Buat Lowongan Baru
                    </button>
                </div>

                <div class="flex flex-col gap-space-lg">

                    {{-- Lowongan 1: Kitchen - Time Shift Sore --}}
                    <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-md hover:shadow-md transition-all border border-brand-100/60">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
                            <div class="flex items-start gap-space-md min-w-0">
                                <div class="w-14 h-14 rounded-xl bg-surface-container-lowest border border-brand-100 flex items-center justify-center p-1.5 flex-shrink-0 shadow-sm">
                                    <span class="font-bold text-sm text-brand-700">SN</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <div class="flex flex-wrap items-center gap-space-xs mb-0.5">
                                        <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Kitchen - Time Shift Sore</h3>
                                        <span class="px-space-xs py-0.5 rounded-full bg-success/10 text-success font-label-sm text-label-sm font-bold flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-success"></span> Tayang Aktif
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-space-xs font-body-xs text-body-xs text-on-surface-variant">
                                        <span class="font-semibold text-brand-700">Sego Njamoer</span>
                                        <span>•</span>
                                        <span class="flex items-center gap-0.5">
                                            <span class="material-symbols-outlined text-[15px] text-brand-600">location_on</span> Royal Plaza, Surabaya
                                        </span>
                                        <span>•</span>
                                        <span class="text-text-faint-light">Dibuat 3 hari lalu</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex sm:flex-col items-baseline sm:items-end justify-between sm:justify-start gap-1 flex-shrink-0">
                                <div class="flex items-baseline gap-1">
                                    <span class="font-headline-lg text-headline-lg font-bold text-brand-700">Rp 120.000</span>
                                    <span class="font-body-xs text-body-xs text-on-surface-variant">/ shift (7 jam)</span>
                                </div>
                                <span class="px-2 py-0.5 rounded bg-brand-50 text-brand-900 font-label-sm text-label-sm font-semibold">Gaji Harian Fleksibel</span>
                            </div>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Menyiapkan bahan makanan, memasak menu jamur crispy, serta menjaga standar higienitas dan kebersihan area kitchen kedai selama shift sore.
                        </p>
                        <div class="flex flex-wrap items-center gap-space-xs">
                            <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                                <span class="material-symbols-outlined text-[16px] text-brand-600">schedule</span>Senin - Kamis (15.00 - 22.00)
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                                <span class="material-symbols-outlined text-[16px] text-outline">group</span>Butuh <strong>1 orang lagi</strong> (1 dari 2 terisi)
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                                <span class="material-symbols-outlined text-[16px] text-success">verified</span>Bebas Kuliah Diutamakan
                            </span>
                        </div>
                        <div class="mt-space-xs pt-space-sm border-t border-brand-100/50 flex flex-wrap items-center justify-between gap-space-md">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-brand-600"></div>
                                <span class="font-body-sm text-body-sm text-on-surface-variant"><strong class="text-on-surface font-bold">3</strong> pelamar baru siap direview</span>
                            </div>
                            <div class="flex items-center gap-space-xs">
                                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-all"
                                    onclick="editJob('Kitchen - Time Shift Sore')">Edit Lowongan</button>
                                <a href="#daftar-pelamar" class="inline-flex items-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-all">
                                    <span class="material-symbols-outlined text-[18px]">filter_list</span>
                                    <span>Lihat Pelamar (3)</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Lowongan 2: Kasir - Akhir Pekan --}}
                    <div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-space-md hover:shadow-md transition-all border border-brand-100/60">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
                            <div class="flex items-start gap-space-md min-w-0">
                                <div class="w-14 h-14 rounded-xl bg-surface-container-lowest border border-brand-100 flex items-center justify-center p-1.5 flex-shrink-0 shadow-sm">
                                    <span class="font-bold text-sm text-brand-700">SN</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <div class="flex flex-wrap items-center gap-space-xs mb-0.5">
                                        <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Kasir - Akhir Pekan</h3>
                                        <span class="px-space-xs py-0.5 rounded-full bg-success/10 text-success font-label-sm text-label-sm font-bold flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-success"></span> Tayang Aktif
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-space-xs font-body-xs text-body-xs text-on-surface-variant">
                                        <span class="font-semibold text-brand-700">Sego Njamoer</span>
                                        <span>•</span>
                                        <span class="flex items-center gap-0.5">
                                            <span class="material-symbols-outlined text-[15px] text-brand-600">location_on</span>Royal Plaza, Surabaya
                                        </span>
                                        <span>•</span>
                                        <span class="text-text-faint-light">Dibuat kemarin</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex sm:flex-col items-baseline sm:items-end justify-between sm:justify-start gap-1 flex-shrink-0">
                                <div class="flex items-baseline gap-1">
                                    <span class="font-headline-lg text-headline-lg font-bold text-brand-700">Rp 105.000</span>
                                    <span class="font-body-xs text-body-xs text-on-surface-variant">/ hari + uang makan</span>
                                </div>
                                <span class="px-2 py-0.5 rounded bg-brand-50 text-brand-900 font-label-sm text-label-sm font-semibold">Shift Weekend</span>
                            </div>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Melayani transaksi kasir POS, menyajikan pesanan menu ke pengunjung, dan rekapitulasi penjualan harian.
                        </p>
                        <div class="flex flex-wrap items-center gap-space-xs">
                            <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                                <span class="material-symbols-outlined text-[16px] text-brand-600">schedule</span>Sabtu &amp; Minggu (10.00 - 19.00)
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                                <span class="material-symbols-outlined text-[16px] text-outline">group</span>Butuh <strong>2 orang</strong> (Belum terisi)
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                                <span class="material-symbols-outlined text-[16px] text-success">verified</span>Insentif Uang Makan
                            </span>
                        </div>
                        <div class="mt-space-xs pt-space-sm border-t border-brand-100/50 flex flex-wrap items-center justify-between gap-space-md">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-brand-600"></div>
                                <span class="font-body-sm text-body-sm text-on-surface-variant"><strong class="text-on-surface font-bold">4</strong> pelamar baru siap direview</span>
                            </div>
                            <div class="flex items-center gap-space-xs">
                                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-all"
                                    onclick="editJob('Kasir - Akhir Pekan')">Edit Lowongan</button>
                                <a href="#daftar-pelamar" class="inline-flex items-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-all">
                                    <span class="material-symbols-outlined text-[18px]">filter_list</span>
                                    <span>Lihat Pelamar (4)</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>{{-- /Lowongan Cards --}}
            </section>{{-- /Lowongan Aktif --}}

        </div>{{-- /LEFT COLUMN --}}

        {{-- ----------------------------------------------------------------
             RIGHT COLUMN (4 cols): Tips & Widgets
        ----------------------------------------------------------------- --}}
        <div class="lg:col-span-4 flex flex-col gap-space-lg">
            {{-- Tips Mitra UMKM MABU --}}
            <div class="p-space-lg rounded-xl bg-brand-50 flex flex-col gap-space-xs">
                <div class="flex items-center gap-2 text-brand-700 font-label-md text-label-md font-bold">
                    <span class="material-symbols-outlined text-[20px]">lightbulb</span>
                    Tips Menjaring Mahasiswa
                </div>
                <p class="font-body-xs text-body-xs text-brand-900 leading-relaxed">
                    Cantumkan fleksibilitas jam shift di lowongan Anda. Mahasiswa lebih cepat melamar lowongan yang mencantumkan perkiraan jam mulai shift secara spesifik.
                </p>
            </div>
            {{-- Slot untuk Notifikasi / Ringkasan Kontrak --}}
        </div>{{-- /RIGHT COLUMN --}}

    </div>{{-- /Two Column Layout --}}

</div>{{-- /main wrapper --}}


{{-- =========================================================================
     MODALS
========================================================================== --}}

{{-- Modal 1: Flowchart Alur --}}
<div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-space-md" id="modal-flowchart">
    <div class="bg-surface-container-lowest rounded-xl max-w-4xl w-full max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
        <div class="p-space-md flex items-center justify-between bg-surface-container-low">
            <div class="flex items-center gap-space-xs">
                <span class="material-symbols-outlined text-brand-600">account_tree</span>
                <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Flowchart Alur Perusahaan / Mitra Usaha MABU</span>
            </div>
            <button type="button" class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container"
                onclick="document.getElementById('modal-flowchart').classList.add('hidden')">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>
        <div class="p-space-lg overflow-y-auto flex flex-col items-center">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md text-center max-w-xl">
                Halaman ini merepresentasikan alur dashboard Mitra:
                <strong>Beranda → Lowongan (Buat / Edit) → Pelamar (Profil &amp; Jadwal) → ACC / Tolak → Pembuatan Kontrak Kerja Digital</strong>.
            </p>
        </div>
        <div class="p-space-md bg-surface-container-low flex justify-end">
            <button type="button" class="px-space-md py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md"
                onclick="document.getElementById('modal-flowchart').classList.add('hidden')">
                Tutup Diagram
            </button>
        </div>
    </div>
</div>

{{-- Modal 2: Generate Kontrak --}}
<div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-space-md" id="modal-kontrak">
    <div class="bg-surface-container-lowest rounded-xl max-w-xl w-full max-h-[90vh] flex flex-col shadow-xl overflow-hidden">
        <div class="p-space-md flex items-center justify-between bg-brand-50">
            <div class="flex items-center gap-space-xs">
                <span class="material-symbols-outlined text-brand-700">history_edu</span>
                <span class="font-headline-sm text-headline-sm font-bold text-brand-900">Buat Kontrak Kerja Fleksibel</span>
            </div>
            <button type="button" class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container" onclick="closeContractModal()">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>
        <form class="p-space-lg flex flex-col gap-space-md overflow-y-auto" id="form-kontrak" onsubmit="handleContractSubmit(event)">
            <div class="p-space-sm rounded-lg bg-surface-container-low flex items-center justify-between">
                <div>
                    <span class="font-body-xs text-body-xs text-on-surface-variant">Calon Pekerja:</span>
                    <p class="font-label-md text-label-md font-bold text-on-surface" id="modal-pelamar-nama">Nama Pelamar</p>
                </div>
                <div>
                    <span class="font-body-xs text-body-xs text-on-surface-variant">Posisi Pekerjaan:</span>
                    <p class="font-label-md text-label-md font-bold text-brand-700" id="modal-pelamar-posisi">Posisi</p>
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Upah / Honor Kerja yang Disepakati</label>
                <input type="text" id="modal-kontrak-upah" required value="Rp 175.000 / shift"
                    class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                <span class="font-body-xs text-[11px] text-on-surface-variant">Honor dibayarkan secara otomatis via platform MABU setelah shift selesai divalidasi.</span>
            </div>
            <div class="grid grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Tanggal Mulai Shift</label>
                    <input type="date" required value="2025-03-01"
                        class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Durasi Kontrak</label>
                    <select class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                        <option>1 Bulan (Uji Coba Fleksibel)</option>
                        <option>3 Bulan (1 Semester Kuliah)</option>
                        <option>Per Event / Mingguan</option>
                    </select>
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Catatan Khusus Shift &amp; Standar Kerja Toko</label>
                <textarea rows="3" placeholder="Contoh: Datang 15 menit sebelum open café, pakaian rapi kaos hitam berkerah, menjaga higienitas area bar."
                    class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none placeholder:text-text-faint-light"></textarea>
            </div>
            <div class="p-space-sm rounded-lg bg-brand-50 flex items-start gap-2">
                <span class="material-symbols-outlined text-[18px] text-brand-600 mt-0.5">check_circle</span>
                <p class="font-body-xs text-body-xs text-brand-900 leading-tight">
                    Setelah Anda klik <strong>Generate Kontrak</strong>, draf elektronik berformat standar Kemnaker akan dikirim ke akun mahasiswa untuk ditandatangani secara digital.
                </p>
            </div>
            <div class="flex items-center justify-end gap-space-xs pt-space-xs">
                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md" onclick="closeContractModal()">Batal</button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    <span>Generate &amp; Kirim Kontrak</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal 3: Buat Lowongan Baru --}}
<div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-space-md hidden" id="modal-buat-lowongan">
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
        <form class="p-space-lg flex flex-col gap-space-md overflow-y-auto" onsubmit="handleCreateJob(event)">
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Judul Pekerjaan / Peran</label>
                <input type="text" required placeholder="Contoh: Barista Sore, Kasir Booth, Helper Kitchen"
                    class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Kategori Kerja</label>
                    <select class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                        <option>F&amp;B / Café / Warkop</option>
                        <option>Retail &amp; Toko Booth</option>
                        <option>Admin &amp; Operasional</option>
                        <option>Kreatif &amp; Konten Toko</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Kuota Orang yang Dibutuhkan</label>
                    <input type="number" required min="1" max="10" value="1"
                        class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Honorarium / Upah</label>
                    <input type="text" required placeholder="Contoh: Rp 150.000 / shift"
                        class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Jadwal Shift</label>
                    <input type="text" required placeholder="Contoh: 15.00 - 22.00 (Fleksibel)"
                        class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none">
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Kualifikasi Singkat (Bahasa Santai)</label>
                <textarea rows="3" placeholder="Sebutkan syarat mudah dipahami mahasiswa (contoh: jujur, ramah, tidak butuh pengalaman barista pro)."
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

{{-- Modal 4: Detail Jadwal Pelamar --}}
<div class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-space-md" id="modal-jadwal-pelamar">
    <div class="bg-surface-container-lowest rounded-xl max-w-lg w-full flex flex-col shadow-xl overflow-hidden">
        <div class="p-space-md flex items-center justify-between bg-surface-container-low">
            <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Jadwal Kuliah &amp; Kesiapan Shift</span>
            <button type="button" class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container"
                onclick="document.getElementById('modal-jadwal-pelamar').classList.add('hidden')">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>
        <div class="p-space-lg flex flex-col gap-space-md">
            <div>
                <h4 class="font-headline-md text-headline-md font-bold text-on-surface" id="detail-nama-pelamar">Nama</h4>
                <p class="font-body-sm text-body-sm text-brand-700 font-semibold" id="detail-posisi-pelamar">Posisi</p>
            </div>
            <div class="p-space-sm rounded-lg bg-brand-50 flex flex-col gap-1">
                <span class="font-label-sm text-label-sm font-bold text-brand-900">Jadwal Tersedia untuk Toko:</span>
                <p class="font-body-sm text-body-sm text-brand-900 font-medium" id="detail-waktu-pelamar">Waktu</p>
            </div>
            <div class="flex flex-col gap-space-xs font-body-sm text-body-sm text-on-surface-variant">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-success text-[18px]">check_circle</span>
                    <span>Kartu Tanda Mahasiswa (KTM) Asli &amp; Aktif</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-success text-[18px]">check_circle</span>
                    <span>Jarak tempuh ke kedai di bawah 15 menit</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-success text-[18px]">check_circle</span>
                    <span>Tidak ada kelas bentrok di rentang shift toko</span>
                </div>
            </div>
            <div class="flex justify-end pt-space-sm">
                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md"
                    onclick="document.getElementById('modal-jadwal-pelamar').classList.add('hidden')">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Toast Notification --}}
<div class="fixed bottom-space-lg right-space-lg z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none p-space-md rounded-xl bg-on-surface text-surface flex items-center gap-space-sm shadow-xl"
     id="toast-notif">
    <span class="material-symbols-outlined text-success text-[22px]">check_circle</span>
    <span class="font-body-sm text-body-sm font-medium" id="toast-message">Aksi berhasil dilakukan</span>
</div>
@endsection

@push('scripts')
<script>
    function showToast(msg) {
        const toast = document.getElementById('toast-notif');
        document.getElementById('toast-message').textContent = msg;
        toast.classList.remove('translate-y-24', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-24', 'opacity-0');
        }, 3500);
    }

    function openContractModal(nama, posisi, upah, jadwal) {
        document.getElementById('modal-pelamar-nama').textContent = nama;
        document.getElementById('modal-pelamar-posisi').textContent = posisi;
        document.getElementById('modal-kontrak-upah').value = upah;
        document.getElementById('modal-kontrak').classList.remove('hidden');
    }

    function closeContractModal() {
        document.getElementById('modal-kontrak').classList.add('hidden');
    }

    function handleContractSubmit(e) {
        e.preventDefault();
        const nama = document.getElementById('modal-pelamar-nama').textContent;
        closeContractModal();
        showToast('Kontrak digital berhasil diterbitkan untuk ' + nama + '. Menunggu tanda tangan pelamar.');
    }

    function showScheduleModal(nama, posisi, waktu) {
        document.getElementById('detail-nama-pelamar').textContent = nama;
        document.getElementById('detail-posisi-pelamar').textContent = posisi;
        document.getElementById('detail-waktu-pelamar').textContent = waktu;
        document.getElementById('modal-jadwal-pelamar').classList.remove('hidden');
    }

    function rejectCandidate(nama) {
        if (confirm('Yakin ingin menolak lamaran dari ' + nama + '? Sistem akan mengirimkan notifikasi santun secara otomatis.')) {
            showToast('Lamaran ' + nama + ' telah diarsipkan.');
        }
    }

    function openChat(nama) {
        showToast('Membuka ruang obrolan langsung dengan ' + nama);
    }

    function editJob(judul) {
        showToast('Membuka editor untuk posisi: ' + judul);
    }

    function handleCreateJob(e) {
        e.preventDefault();
        document.getElementById('modal-buat-lowongan').classList.add('hidden');
        showToast('Lowongan baru berhasil dibuat dan langsung tayang di portal mahasiswa!');
    }
</script>
@endpush


@push('scripts')
<script>
    function showToast(msg) {
        const toast = document.getElementById('toast-notif');
        document.getElementById('toast-message').textContent = msg;
        toast.classList.remove('translate-y-24', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-24', 'opacity-0');
        }, 3500);
    }

    function openContractModal(nama, posisi, upah, jadwal) {
        document.getElementById('modal-pelamar-nama').textContent = nama;
        document.getElementById('modal-pelamar-posisi').textContent = posisi;
        document.getElementById('modal-kontrak-upah').value = upah;
        document.getElementById('modal-kontrak').classList.remove('hidden');
    }

    function closeContractModal() {
        document.getElementById('modal-kontrak').classList.add('hidden');
    }

    function handleContractSubmit(e) {
        e.preventDefault();
        const nama = document.getElementById('modal-pelamar-nama').textContent;
        closeContractModal();
        showToast('Kontrak digital berhasil diterbitkan untuk ' + nama + '. Menunggu tanda tangan pelamar.');
    }

    function showScheduleModal(nama, posisi, waktu) {
        document.getElementById('detail-nama-pelamar').textContent = nama;
        document.getElementById('detail-posisi-pelamar').textContent = posisi;
        document.getElementById('detail-waktu-pelamar').textContent = waktu;
        document.getElementById('modal-jadwal-pelamar').classList.remove('hidden');
    }

    function rejectCandidate(nama) {
        if (confirm('Yakin ingin menolak lamaran dari ' + nama + '? Sistem akan mengirimkan notifikasi santun secara otomatis.')) {
            showToast('Lamaran ' + nama + ' telah diarsipkan.');
        }
    }

    function openChat(nama) {
        showToast('Membuka ruang obrolan langsung dengan ' + nama);
    }

    function editJob(judul) {
        showToast('Membuka editor untuk posisi: ' + judul);
    }

    function handleCreateJob(e) {
        e.preventDefault();
        document.getElementById('modal-buat-lowongan').classList.add('hidden');
        showToast('Lowongan baru berhasil dibuat dan langsung tayang di portal mahasiswa!');
    }
</script>
@endpush