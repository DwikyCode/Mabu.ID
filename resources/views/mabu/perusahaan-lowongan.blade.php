@extends('layouts.perusahaan.mabu')

@section('title', 'Lowongan Saya - MABU Mitra UMKM')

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
<div class="flex flex-col gap-space-xl w-full max-w-[1120px] mx-auto">

    {{-- Page Title & Primary CTA --}}
    <section class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
        <div class="flex flex-col gap-space-xxs">
            <div class="flex items-center gap-space-xs">
                <span class="px-space-xs py-0.5 rounded-full bg-brand-50 text-brand-700 font-label-sm text-label-sm inline-flex items-center gap-1 font-semibold">
                    <span class="material-symbols-outlined text-[15px] text-success" style="font-variation-settings: 'FILL' 1;">verified</span>
                    Sego Njamoer
                </span>
                <span class="font-body-xs text-body-xs text-on-surface-variant">•</span>
                <span class="font-body-xs text-body-xs text-on-surface-variant inline-flex items-center gap-0.5">
                    <span class="material-symbols-outlined text-[15px] text-brand-600">location_on</span>
                    Royal Plaza &amp; Tunjungan Plaza, Surabaya
                </span>
            </div>
            <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight text-balance">Lowongan Saya</h1>
            <p class="font-body-md text-body-md text-on-surface-variant text-pretty">
                Kelola status penayangan, kuota shift mahasiswa, dan tindak lanjuti pelamar yang masuk.
            </p>
        </div>
        <div class="flex items-center gap-space-sm flex-shrink-0">
            <a href="{{ Route::has('perusahaan.lowongan.create') ? route('perusahaan.lowongan.create') : '#' }}" class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-colors">
                <span class="material-symbols-outlined text-[20px]">post_add</span>
                <span>Buat Lowongan Baru</span>
            </a>
        </div>
    </section>

    {{-- Filter Tabs & Search --}}
    <section class="p-space-sm rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
        <div class="flex items-center gap-space-xs overflow-x-auto" id="filter-tabs" role="tablist">
            <button type="button" onclick="setPositionFilter('all', this)" class="status-tab px-space-md py-space-xs rounded-lg bg-primary-container text-on-primary font-label-md text-label-md inline-flex items-center gap-space-xs whitespace-nowrap transition-colors">
                <span>Semua</span>
                <span class="px-1.5 py-0.5 rounded-full bg-white text-brand-700 font-label-sm text-label-sm tabular-nums">3</span>
            </button>
            <button type="button" onclick="setPositionFilter('kitchen', this)" class="status-tab px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label-md text-label-md inline-flex items-center gap-space-xs whitespace-nowrap transition-colors">
                <span>Kitchen</span>
                <span class="px-1.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm tabular-nums">1</span>
            </button>
            <button type="button" onclick="setPositionFilter('kasir', this)" class="status-tab px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label-md text-label-md inline-flex items-center gap-space-xs whitespace-nowrap transition-colors">
                <span>Kasir</span>
                <span class="px-1.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm tabular-nums">1</span>
            </button>
            <button type="button" onclick="setPositionFilter('crew', this)" class="status-tab px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-low font-label-md text-label-md inline-flex items-center gap-space-xs whitespace-nowrap transition-colors">
                <span>Crew Booth</span>
                <span class="px-1.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm tabular-nums">1</span>
            </button>
        </div>

        <div class="relative w-full md:w-64">
            <span class="material-symbols-outlined absolute left-space-sm top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input id="local-search" oninput="filterJobs()" type="text" placeholder="Cari posisi atau shift..." class="w-full pl-9 pr-space-sm py-2 rounded-lg bg-surface-container-low text-on-surface placeholder:text-on-surface-variant font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
    </section>

    {{-- Job Postings List --}}
    <section class="flex flex-col gap-space-md" id="job-list">

        {{-- Job Card 1: Kitchen - Time Shift Sore (Tayang Aktif) --}}
        <article class="job-card p-space-lg rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col gap-space-md hover:shadow-md transition-shadow" data-status="aktif" data-branch="Royal Plaza" data-title="kitchen time shift sore royal plaza">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
                <div class="flex items-start gap-space-md min-w-0">
                    <div class="w-14 h-14 rounded-xl bg-surface-container-lowest border border-brand-100 flex items-center justify-center p-1.5 flex-shrink-0 shadow-sm">
                        <img src="{{ asset('images/sego-njamoer-logo.png') }}" alt="Sego Njamoer" class="w-full h-full object-contain">
                    </div>
                    <div class="flex flex-col min-w-0 gap-1">
                        <div class="flex flex-wrap items-center gap-space-xs">
                            <h2 class="font-headline-md text-headline-md font-bold text-on-surface">Kitchen - Time Shift Sore</h2>
                            <span class="px-space-xs py-0.5 rounded-full bg-success/15 text-on-surface font-label-sm text-label-sm inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                                Tayang Aktif
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-space-xs font-body-xs text-body-xs text-on-surface-variant">
                            <span class="font-semibold text-brand-700">Sego Njamoer</span>
                            <span>•</span>
                            <span class="inline-flex items-center gap-0.5">
                                <span class="material-symbols-outlined text-[15px] text-brand-600">location_on</span>
                                Royal Plaza, Surabaya
                            </span>
                            <span>•</span>
                            <span class="text-on-surface-variant">Dibuat 3 hari lalu</span>
                        </div>
                    </div>
                </div>

                <div class="flex sm:flex-col items-baseline sm:items-end justify-between sm:justify-start gap-1 flex-shrink-0">
                    <div class="flex items-baseline gap-1">
                        <span class="font-headline-lg text-headline-lg font-bold text-brand-700 tabular-nums">Rp 120.000</span>
                        <span class="font-body-xs text-body-xs text-on-surface-variant">/ shift (7 jam)</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-50 text-brand-900 font-label-sm text-label-sm font-semibold">Gaji Harian Fleksibel</span>
                </div>
            </div>

            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed text-pretty">
                Menyiapkan bahan makanan, memasak menu jamur crispy, serta menjaga standar higienitas dan kebersihan area kitchen kedai selama shift sore.
            </p>

            <div class="flex flex-wrap items-center gap-space-xs">
                <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                    <span class="material-symbols-outlined text-[16px] text-brand-600">schedule</span>
                    <span>Senin - Kamis (15.00 - 22.00)</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium tabular-nums">
                    <span class="material-symbols-outlined text-[16px] text-outline">group</span>
                    <span>Kuota: <strong>1 / 2 terisi</strong> (butuh 1 lagi)</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                    <span class="material-symbols-outlined text-[16px] text-success">verified</span>
                    <span>Bebas Kuliah Diutamakan</span>
                </span>
            </div>

            <div class="pt-space-sm border-t border-brand-100/50 flex flex-wrap items-center justify-between gap-space-md">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">
                        <strong class="text-on-surface font-bold tabular-nums">3</strong> pelamar baru siap direview
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-space-xs">
                    <button type="button" onclick="toggleJobStatus(this, 'Kitchen - Time Shift Sore')" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface-variant font-label-md text-label-md hover:bg-error-container hover:text-on-error-container transition-colors">
                        <span>Tutup</span>
                    </button>
                    <button type="button" onclick="openEditModal('Kitchen - Time Shift Sore', 'Rp 120.000 / shift', 'Senin - Kamis (15.00 - 22.00)', 2)" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors">
                        <span>Edit Lowongan</span>
                    </button>
                    <button type="button" onclick="openApplicantsModal('Kitchen - Time Shift Sore', 3)" class="inline-flex items-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-[18px]">group</span>
                        <span>Lihat Pelamar (3)</span>
                    </button>
                </div>
            </div>
        </article>

        {{-- Job Card 2: Kasir - Akhir Pekan (Tayang Aktif) --}}
        <article class="job-card p-space-lg rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col gap-space-md hover:shadow-md transition-shadow" data-status="aktif" data-branch="Royal Plaza" data-title="kasir akhir pekan royal plaza">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
                <div class="flex items-start gap-space-md min-w-0">
                    <div class="w-14 h-14 rounded-xl bg-surface-container-lowest border border-brand-100 flex items-center justify-center p-1.5 flex-shrink-0 shadow-sm">
                        <img src="{{ asset('images/sego-njamoer-logo.png') }}" alt="Sego Njamoer" class="w-full h-full object-contain">
                    </div>
                    <div class="flex flex-col min-w-0 gap-1">
                        <div class="flex flex-wrap items-center gap-space-xs">
                            <h2 class="font-headline-md text-headline-md font-bold text-on-surface">Kasir - Akhir Pekan</h2>
                            <span class="px-space-xs py-0.5 rounded-full bg-success/15 text-on-surface font-label-sm text-label-sm inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                                Tayang Aktif
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-space-xs font-body-xs text-body-xs text-on-surface-variant">
                            <span class="font-semibold text-brand-700">Sego Njamoer</span>
                            <span>•</span>
                            <span class="inline-flex items-center gap-0.5">
                                <span class="material-symbols-outlined text-[15px] text-brand-600">location_on</span>
                                Royal Plaza, Surabaya
                            </span>
                            <span>•</span>
                            <span class="text-on-surface-variant">Dibuat kemarin</span>
                        </div>
                    </div>
                </div>

                <div class="flex sm:flex-col items-baseline sm:items-end justify-between sm:justify-start gap-1 flex-shrink-0">
                    <div class="flex items-baseline gap-1">
                        <span class="font-headline-lg text-headline-lg font-bold text-brand-700 tabular-nums">Rp 105.000</span>
                        <span class="font-body-xs text-body-xs text-on-surface-variant">/ hari + uang makan</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-50 text-brand-900 font-label-sm text-label-sm font-semibold">Shift Weekend</span>
                </div>
            </div>

            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed text-pretty">
                Melayani transaksi kasir POS, menyajikan pesanan menu ke pengunjung, dan rekapitulasi penjualan harian bersama tim shift akhir pekan.
            </p>

            <div class="flex flex-wrap items-center gap-space-xs">
                <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                    <span class="material-symbols-outlined text-[16px] text-brand-600">schedule</span>
                    <span>Sabtu &amp; Minggu (10.00 - 19.00)</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium tabular-nums">
                    <span class="material-symbols-outlined text-[16px] text-outline">group</span>
                    <span>Kuota: <strong>0 / 2 terisi</strong> (belum terisi)</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                    <span class="material-symbols-outlined text-[16px] text-success">verified</span>
                    <span>Insentif Uang Makan</span>
                </span>
            </div>

            <div class="pt-space-sm border-t border-brand-100/50 flex flex-wrap items-center justify-between gap-space-md">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">
                        <strong class="text-on-surface font-bold tabular-nums">4</strong> pelamar baru siap direview
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-space-xs">
                    <button type="button" onclick="toggleJobStatus(this, 'Kasir - Akhir Pekan')" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface-variant font-label-md text-label-md hover:bg-error-container hover:text-on-error-container transition-colors">
                        <span>Tutup</span>
                    </button>
                    <button type="button" onclick="openEditModal('Kasir - Akhir Pekan', 'Rp 105.000 / hari', 'Sabtu & Minggu (10.00 - 19.00)', 2)" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors">
                        <span>Edit Lowongan</span>
                    </button>
                    <button type="button" onclick="openApplicantsModal('Kasir - Akhir Pekan', 4)" class="inline-flex items-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-[18px]">group</span>
                        <span>Lihat Pelamar (4)</span>
                    </button>
                </div>
            </div>
        </article>

        {{-- Job Card 3: Crew Booth & Packing (Tayang Aktif) --}}
        <article class="job-card p-space-lg rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col gap-space-md hover:shadow-md transition-shadow" data-status="aktif" data-branch="Tunjungan Plaza" data-title="crew booth packing tunjungan plaza">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
                <div class="flex items-start gap-space-md min-w-0">
                    <div class="w-14 h-14 rounded-xl bg-surface-container-lowest border border-brand-100 flex items-center justify-center p-1.5 flex-shrink-0 shadow-sm">
                        <img src="{{ asset('images/sego-njamoer-logo.png') }}" alt="Sego Njamoer" class="w-full h-full object-contain">
                    </div>
                    <div class="flex flex-col min-w-0 gap-1">
                        <div class="flex flex-wrap items-center gap-space-xs">
                            <h2 class="font-headline-md text-headline-md font-bold text-on-surface">Crew Booth &amp; Packing</h2>
                            <span class="px-space-xs py-0.5 rounded-full bg-success/15 text-on-surface font-label-sm text-label-sm inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                                Tayang Aktif
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-space-xs font-body-xs text-body-xs text-on-surface-variant">
                            <span class="font-semibold text-brand-700">Sego Njamoer</span>
                            <span>•</span>
                            <span class="inline-flex items-center gap-0.5">
                                <span class="material-symbols-outlined text-[15px] text-brand-600">location_on</span>
                                Tunjungan Plaza, Surabaya
                            </span>
                            <span>•</span>
                            <span class="text-on-surface-variant">Dibuat 5 hari lalu</span>
                        </div>
                    </div>
                </div>

                <div class="flex sm:flex-col items-baseline sm:items-end justify-between sm:justify-start gap-1 flex-shrink-0">
                    <div class="flex items-baseline gap-1">
                        <span class="font-headline-lg text-headline-lg font-bold text-brand-700 tabular-nums">Rp 115.000</span>
                        <span class="font-body-xs text-body-xs text-on-surface-variant">/ shift (6 jam)</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-50 text-brand-900 font-label-sm text-label-sm font-semibold">Part-Time Fleksibel</span>
                </div>
            </div>

            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed text-pretty">
                Menangani pengemasan pesanan ojek online, menjaga kerapian etalase booth, dan membantu persiapan bahan ringan sebelum jam ramai.
            </p>

            <div class="flex flex-wrap items-center gap-space-xs">
                <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                    <span class="material-symbols-outlined text-[16px] text-brand-600">schedule</span>
                    <span>Selasa, Rabu, Jumat (14.00 - 20.00)</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium tabular-nums">
                    <span class="material-symbols-outlined text-[16px] text-outline">group</span>
                    <span>Kuota: <strong>2 / 3 terisi</strong> (butuh 1 lagi)</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-low text-on-surface font-body-xs text-body-xs font-medium">
                    <span class="material-symbols-outlined text-[16px] text-success">verified</span>
                    <span>Tanpa Pengalaman</span>
                </span>
            </div>

            <div class="pt-space-sm border-t border-brand-100/50 flex flex-wrap items-center justify-between gap-space-md">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-success"></span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">
                        <strong class="text-on-surface font-bold tabular-nums">7</strong> total pelamar (2 sudah dikontrak)
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-space-xs">
                    <button type="button" onclick="toggleJobStatus(this, 'Crew Booth & Packing')" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface-variant font-label-md text-label-md hover:bg-error-container hover:text-on-error-container transition-colors">
                        <span>Tutup</span>
                    </button>
                    <button type="button" onclick="openEditModal('Crew Booth & Packing', 'Rp 115.000 / shift', 'Selasa, Rabu, Jumat (14.00 - 20.00)', 3)" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors">
                        <span>Edit Lowongan</span>
                    </button>
                    <button type="button" onclick="openApplicantsModal('Crew Booth & Packing', 7)" class="inline-flex items-center gap-space-xs px-space-lg py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-[18px]">group</span>
                        <span>Lihat Pelamar (7)</span>
                    </button>
                </div>
            </div>
        </article>

    </section>

    {{-- Empty Search State (hidden by default) --}}
    <div id="empty-state" class="hidden p-space-2xl rounded-xl bg-surface-container-lowest border border-brand-100/60 text-center flex flex-col items-center gap-space-sm">
        <div class="w-12 h-12 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]">work_off</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Tidak ada lowongan yang cocok</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant max-w-md">Coba ubah filter status, pilih cabang lain, atau buat lowongan baru untuk menjaring mahasiswa.</p>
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
        <form class="p-space-lg flex flex-col gap-space-md" onsubmit="handleEditJob(event)">
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Judul Pekerjaan</label>
                <input id="edit-title" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" required type="text">
            </div>
            <div class="grid grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Upah / Shift</label>
                    <input id="edit-wage" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" required type="text">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Kuota Dibutuhkan</label>
                    <input id="edit-quota" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" min="1" max="10" required type="number">
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Jadwal Shift</label>
                <input id="edit-shift" class="w-full px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" required type="text">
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
            <div class="p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between gap-space-sm">
                <div class="flex items-center gap-space-sm min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-secondary-fixed text-brand-900 font-headline-sm font-bold flex items-center justify-center flex-shrink-0">NI</div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-md text-label-md text-on-surface font-bold">Nadia Imro'atun</span>
                        <span class="font-body-xs text-body-xs text-on-surface-variant">UIN Sunan Ampel • Kesesuaian 91%</span>
                    </div>
                </div>
                <button type="button" onclick="closeModal('modal-pelamar'); showToast('Membuka detail pelamar Nadia Imro\'atun.')" class="px-space-sm py-1.5 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm">Review</button>
            </div>
            <div class="p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between gap-space-sm">
                <div class="flex items-center gap-space-sm min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-secondary-fixed text-brand-900 font-headline-sm font-bold flex items-center justify-center flex-shrink-0">RP</div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-md text-label-md text-on-surface font-bold">Rian Pratama</span>
                        <span class="font-body-xs text-body-xs text-on-surface-variant">ITS Surabaya • Kesesuaian 88%</span>
                    </div>
                </div>
                <button type="button" onclick="closeModal('modal-pelamar'); showToast('Membuka detail pelamar Rian Pratama.')" class="px-space-sm py-1.5 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm">Review</button>
            </div>
            <div class="flex justify-end pt-space-xs">
                <button type="button" onclick="closeModal('modal-pelamar')" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Toast Notification --}}
<div class="fixed bottom-space-lg right-space-lg z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none p-space-md rounded-xl bg-on-surface text-surface flex items-center gap-space-sm shadow-xl" id="toast-notif">
    <span class="material-symbols-outlined text-success text-[22px]">check_circle</span>
    <span class="font-body-sm text-body-sm font-medium" id="toast-message">Aksi berhasil dilakukan</span>
</div>
@endsection

@push('scripts')
<script>
    let currentPosition = 'all';

    function showToast(msg) {
        const toast = document.getElementById('toast-notif');
        const toastMsg = document.getElementById('toast-message');
        toastMsg.textContent = msg;
        toast.classList.remove('translate-y-24', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-24', 'opacity-0');
        }, 3200);
    }

    function setPositionFilter(pos, btn) {
        currentPosition = pos;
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
        const localQ = (document.getElementById('local-search')?.value || '').toLowerCase().trim();
        const globalQ = (document.getElementById('global-search')?.value || '').toLowerCase().trim();
        const q = localQ || globalQ;
        const cards = document.querySelectorAll('.job-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const title = card.dataset.title || '';
            const matchPosition = currentPosition === 'all' || title.includes(currentPosition);
            const matchSearch = !q || title.includes(q);
            if (matchPosition && matchSearch) {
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

    function openEditModal(title, wage, shift, quota) {
        document.getElementById('edit-title').value = title;
        document.getElementById('edit-wage').value = wage;
        document.getElementById('edit-shift').value = shift;
        document.getElementById('edit-quota').value = quota;
        document.getElementById('modal-edit-lowongan').classList.remove('hidden');
    }

    function openApplicantsModal(title, count) {
        document.getElementById('applicants-job-title').textContent = title + ' (' + count + ' Pelamar)';
        document.getElementById('modal-pelamar').classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function handleEditJob(e) {
        e.preventDefault();
        const title = document.getElementById('edit-title').value;
        closeModal('modal-edit-lowongan');
        showToast('Perubahan pada lowongan "' + title + '" berhasil disimpan.');
    }

    function toggleJobStatus(btn, title) {
        const card = btn.closest('.job-card');
        card.dataset.status = 'ditutup';
        showToast('Lowongan "' + title + '" telah ditutup.');
        filterJobs();
    }

    function publishDraft(btn, title) {
        const card = btn.closest('.job-card');
        card.dataset.status = 'aktif';
        showToast('Draf "' + title + '" kini tayang aktif di portal mahasiswa!');
        filterJobs();
    }
</script>
@endpush
