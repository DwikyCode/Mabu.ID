
@extends($layout ?? 'layouts.user.mabu')

@section('title', 'Notifikasi & Inbox — MABU')

@section('content')

@php
    $notifikasi = collect($notifikasi ?? []);

    $jumlahBelumDibaca = $notifikasi->filter(function ($item) {
        return empty($item['read_at']);
    })->count();

    $filters = [
        'all' => 'Semua',
        'unread' => 'Belum Dibaca (' . $jumlahBelumDibaca . ')',
        'lowongan' => 'Lowongan',
        'kontrak' => 'Kontrak',
        'shift' => 'Pengingat Shift',
    ];
@endphp

<div id="notification-page"
    class="w-full min-w-0 max-w-5xl mx-auto px-0 sm:px-2 lg:px-4 py-4 sm:py-8">

    <!-- ==========================================
         1. PAGE HEADER
    =========================================== -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5 sm:mb-6">

        <div class="min-w-0">

            <h1 class="font-headline-lg text-xl font-bold sm:text-headline-lg text-on-surface">
                Notifikasi &amp; Inbox
            </h1>

            <p class="font-body-sm text-sm sm:text-body-sm text-text-muted-light mt-1">
                Pantau pembaruan lamaran, informasi kontrak kerja, dan pengingat shift Anda.
            </p>

        </div>

    </div>


    <!-- ==========================================
         2. FILTER TABS
    =========================================== -->
    <div
        id="filter-tabs"
        class="flex items-center gap-2 overflow-x-auto pb-2 mb-4 sm:mb-6"
        role="group"
        aria-label="Filter notifikasi">

        @foreach ($filters as $key => $label)

            <button
                type="button"
                data-filter="{{ $key }}"
                aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}"
                @if ($key === 'unread')
                    id="unread-tab-btn"
                @endif
                class="filter-pill shrink-0 px-3 sm:px-4 py-2 sm:py-1.5 rounded-full font-label-md text-xs sm:text-label-md transition-all duration-200 whitespace-nowrap
                    {{ $key === 'all'
                        ? 'bg-brand-600 text-on-primary shadow-sm'
                        : 'bg-surface-container-lowest border border-border-light text-on-surface-variant hover:bg-bg-subtle-light' }}">

                {{ $label }}

            </button>

        @endforeach

    </div>


    <!-- ==========================================
         3. DAFTAR NOTIFIKASI
    =========================================== -->
    <div id="notification-list" class="space-y-3">

        @foreach ($notifikasi as $item)

            @php
                $kategori = $item['kategori'] ?? 'lainnya';
                $belumDibaca = empty($item['read_at']);

                $ikon = match ($kategori) {
                    'lowongan' => 'work_outline',
                    'kontrak' => 'description',
                    'shift' => 'schedule',
                    'surat' => 'mail',
                    default => 'notifications',
                };

                $warnaIkon = match ($kategori) {
                    'lowongan' => 'bg-brand-100 text-brand-600',
                    'kontrak' => 'bg-emerald-100 text-emerald-600',
                    'shift' => 'bg-amber-100 text-amber-600',
                    'surat' => 'bg-indigo-100 text-indigo-600',
                    default => 'bg-slate-100 text-slate-600',
                };
            @endphp

            <!-- NOTIFICATION CARD -->
            <article
                data-category="{{ $kategori }}"
                data-unread="{{ $belumDibaca ? 'true' : 'false' }}"
                class="notification-card rounded-xl border p-4 sm:p-5 shadow-sm transition-all duration-200
                    {{ $belumDibaca
                        ? 'bg-brand-50 border-brand-100'
                        : 'bg-surface-container-lowest border-border-light' }}">

                <div class="flex items-start gap-3 sm:gap-4">

                    <!-- ICON NOTIFIKASI -->
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center shrink-0 {{ $warnaIkon }}">

                        <span class="material-symbols-outlined text-[22px] sm:text-[24px]">
                            {{ $ikon }}
                        </span>

                    </div>


                    <!-- ISI NOTIFIKASI -->
                    <div class="flex-1 min-w-0">

                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1 sm:gap-3">

                            <div class="flex items-center gap-2 min-w-0">

                                <h2 class="font-headline-sm text-sm font-bold sm:text-headline-sm text-on-surface break-words">

                                    {{ $item['judul'] ?? 'Notifikasi' }}

                                </h2>

                                @if ($belumDibaca)

                                    <span class="unread-dot w-2 h-2 rounded-full bg-brand-600 shrink-0"></span>

                                @endif

                            </div>

                            <!-- WAKTU NOTIFIKASI -->
                            <span class="font-body-xs text-body-xs text-text-faint-light sm:whitespace-nowrap shrink-0">

                                {{ $item['waktu'] ?? '' }}

                            </span>

                        </div>


                        <!-- DESKRIPSI -->
                        <p class="font-body-sm text-body-sm text-text-muted-light mt-1.5 break-words whitespace-pre-line">

                            {{ $item['pesan'] ?? '' }}

                        </p>


                        <!-- KATEGORI -->
                        <div class="flex flex-wrap items-center gap-2 mt-3">

                            @if ($kategori === 'lowongan')

                                <span class="inline-flex px-2.5 py-1 rounded-full bg-brand-100 text-brand-700 font-label-sm text-label-sm">
                                    Lowongan
                                </span>

                            @elseif ($kategori === 'kontrak')

                                <span class="inline-flex px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 font-label-sm text-label-sm">
                                    Kontrak
                                </span>

                            @elseif ($kategori === 'shift')

                                <span class="inline-flex px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 font-label-sm text-label-sm">
                                    Pengingat Shift
                                </span>

                            @elseif ($kategori === 'surat')

                                <span class="inline-flex px-2.5 py-1 rounded-full bg-indigo-100 text-indigo-700 font-label-sm text-label-sm">
                                    Surat Masuk
                                </span>

                            @else

                                <span class="inline-flex px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 font-label-sm text-label-sm">
                                    Informasi
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </article>

        @endforeach


        <!-- ======================================
             4. EMPTY STATE
        ======================================= -->
        <div
            id="notification-empty-state"
            class="{{ $notifikasi->isNotEmpty() ? 'hidden' : '' }} p-6 sm:p-10 rounded-xl bg-surface-container-lowest border border-border-light shadow-sm flex flex-col items-center justify-center text-center">

            <!-- EMPTY STATE ICON -->
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-bg-subtle-light border border-border-light text-text-faint-light flex items-center justify-center mb-4">

                <span class="material-symbols-outlined text-[26px] sm:text-[28px]">
                    notifications_none
                </span>

            </div>


            <!-- EMPTY STATE TITLE -->
            <h2
                id="empty-state-title"
                class="font-headline-md text-base font-bold sm:text-headline-md text-on-surface">

                Belum ada notifikasi saat ini

            </h2>


            <!-- EMPTY STATE DESCRIPTION -->
            <p
                id="empty-state-description"
                class="font-body-sm text-body-sm text-text-muted-light mt-1.5 max-w-md">

                Pembaruan lamaran, informasi kontrak kerja, dan pengingat shift Anda akan muncul di sini.

            </p>


            <!-- TOMBOL CARI LOWONGAN -->
            @if (!empty($cariLowonganUrl))

                <a
                    href="{{ $cariLowonganUrl }}"
                    class="mt-5 inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-surface-container-lowest border border-border-light font-label-md text-label-md text-on-surface hover:bg-bg-subtle-light transition-all duration-200 active:scale-95 shadow-sm">

                    <span class="material-symbols-outlined text-[18px] text-brand-600">
                        search
                    </span>

                    <span>Cari Lowongan</span>

                </a>

            @else

                <button
                    type="button"
                    disabled
                    title="Menunggu integrasi halaman lowongan"
                    class="mt-5 inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-surface-container-lowest border border-border-light font-label-md text-label-md text-on-surface shadow-sm disabled:cursor-not-allowed">

                    <span class="material-symbols-outlined text-[18px] text-brand-600">
                        search
                    </span>

                    <span>Cari Lowongan</span>

                </button>

            @endif

        </div>

    </div>

</div>

@endsection


<!-- ==========================================
     5. CUSTOM STYLE
=========================================== -->
@push('styles')

<style>

    #notification-page {
        min-width: 0;
    }

    #notification-page #filter-tabs {
        scrollbar-width: thin;
        scrollbar-color: #CBD5E1 transparent;
        -webkit-overflow-scrolling: touch;
    }

    #notification-page #filter-tabs::-webkit-scrollbar {
        height: 4px;
    }

    #notification-page #filter-tabs::-webkit-scrollbar-thumb {
        background-color: #CBD5E1;
        border-radius: 999px;
    }

    #notification-page #filter-tabs::-webkit-scrollbar-track {
        background-color: transparent;
    }

    #notification-page .filter-pill {
        flex-shrink: 0;
    }

    #notification-page .hidden {
        display: none !important;
    }

    @media (max-width: 639px) {

        #notification-page .filter-pill {
            min-height: 36px;
        }

        #notification-page .notification-card {
            overflow-wrap: anywhere;
        }

    }

</style>

@endpush


<!-- ==========================================
     6. JAVASCRIPT FILTER NOTIFIKASI
=========================================== -->
@push('scripts')

<script>

    (function () {

        function initNotificationPage() {

            const page = document.getElementById('notification-page');

            if (!page) return;

            const filterPills = page.querySelectorAll('.filter-pill');

            const cards = page.querySelectorAll('.notification-card');

            const emptyState = page.querySelector('#notification-empty-state');

            const emptyTitle = page.querySelector('#empty-state-title');

            const emptyDescription = page.querySelector('#empty-state-description');

            const unreadTabBtn = page.querySelector('#unread-tab-btn');


            // FILTER YANG SEDANG AKTIF
            let activeFilter = 'all';


            // PESAN EMPTY STATE SETIAP FILTER
            const emptyMessages = {

                all: {
                    title: 'Belum ada notifikasi saat ini',
                    description: 'Pembaruan lamaran, informasi kontrak kerja, dan pengingat shift Anda akan muncul di sini.'
                },

                unread: {
                    title: 'Tidak ada notifikasi belum dibaca',
                    description: 'Semua notifikasi Anda sudah dibaca atau belum ada notifikasi baru.'
                },

                lowongan: {
                    title: 'Belum ada notifikasi lowongan',
                    description: 'Pembaruan mengenai lowongan dan status lamaran Anda akan muncul di sini.'
                },

                kontrak: {
                    title: 'Belum ada notifikasi kontrak',
                    description: 'Informasi mengenai kontrak kerja Anda akan muncul di sini.'
                },

                shift: {
                    title: 'Belum ada pengingat shift',
                    description: 'Pengingat jadwal dan shift kerja Anda akan muncul di sini.'
                }

            };


            // =====================================
            // FUNGSI FILTER NOTIFIKASI
            // =====================================
            function applyFilter(filter) {

                activeFilter = filter;

                let visibleCount = 0;

                cards.forEach((card) => {

                    const category = card.dataset.category;

                    const isUnread = card.dataset.unread === 'true';

                    let show = false;

                    if (filter === 'all') {

                        show = true;

                    } else if (filter === 'unread') {

                        show = isUnread;

                    } else {

                        show = category === filter;

                    }

                    card.classList.toggle('hidden', !show);

                    if (show) {

                        visibleCount++;

                    }

                });


                // TAMPILKAN EMPTY STATE JIKA KOSONG
                if (visibleCount === 0) {

                    emptyState.classList.remove('hidden');

                    const message = emptyMessages[filter] || emptyMessages.all;

                    emptyTitle.textContent = message.title;

                    emptyDescription.textContent = message.description;

                } else {

                    emptyState.classList.add('hidden');

                }

            }


            // =====================================
            // FUNGSI MENGHITUNG BELUM DIBACA
            // =====================================
            function updateUnreadCount() {

                let unreadCount = 0;

                cards.forEach((card) => {

                    if (card.dataset.unread === 'true') {

                        unreadCount++;

                    }

                });

                if (unreadTabBtn) {

                    unreadTabBtn.textContent = `Belum Dibaca (${unreadCount})`;

                }

            }


            // =====================================
            // EVENT FILTER TABS
            // =====================================
            filterPills.forEach((pill) => {

                pill.addEventListener('click', () => {

                    filterPills.forEach((item) => {

                        item.classList.remove(
                            'bg-brand-600',
                            'text-on-primary',
                            'shadow-sm'
                        );

                        item.classList.add(
                            'bg-surface-container-lowest',
                            'border',
                            'border-border-light',
                            'text-on-surface-variant',
                            'hover:bg-bg-subtle-light'
                        );

                        item.setAttribute('aria-pressed', 'false');

                    });


                    // AKTIFKAN FILTER YANG DIPILIH
                    pill.classList.remove(
                        'bg-surface-container-lowest',
                        'border',
                        'border-border-light',
                        'text-on-surface-variant',
                        'hover:bg-bg-subtle-light'
                    );

                    pill.classList.add(
                        'bg-brand-600',
                        'text-on-primary',
                        'shadow-sm'
                    );

                    pill.setAttribute('aria-pressed', 'true');


                    // JALANKAN FILTER
                    applyFilter(pill.dataset.filter);

                });

            });


            // INITIAL LOAD
            updateUnreadCount();

            applyFilter(activeFilter);

        }


        if (document.readyState === 'loading') {

            document.addEventListener(
                'DOMContentLoaded',
                initNotificationPage
            );

        } else {

            initNotificationPage();

        }

    })();

</script>

@endpush
