@extends('layouts.user.app')

@section('title', 'MABU - Portal Kerja Fleksibel & Part-Time')

@section('content')

    <!-- BEGIN: Clearday Cobalt Sky Hero with Arched Bottom Edge -->
    <section class="relative overflow-hidden" id="beranda">
        <div class="cd-sky relative pt-28 sm:pt-36 pb-20 sm:pb-28 text-white">
            <!-- Kinetic Square Grid Canvas -->
            <canvas id="cdHeroGrid" class="absolute inset-0 w-full h-full pointer-events-none opacity-80" aria-hidden="true"></canvas>

            <div class="max-w-[1200px] mx-auto px-5 sm:px-8 relative z-10">
                <!-- Centered Hero Copy -->
                <div class="max-w-[760px] mx-auto text-center space-y-5">
                    <p class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/25 backdrop-blur-md text-xs font-medium text-white">
                        <span class="w-5 h-5 rounded-full bg-white/20 inline-flex items-center justify-center">
                            <span class="material-symbols-outlined text-[14px]">school</span>
                        </span>
                        <span>Untuk Mahasiswa, Pelajar SMA/SMK &amp; Umum</span>
                    </p>

                    <h1 class="font-heading font-semibold text-[clamp(2.25rem,5.2vw,3.75rem)] leading-[1.06] tracking-[-0.03em] text-white">
                        Kerja Part-Time Fleksibel.<br>
                        Selaras Jadwal Kuliahmu.
                    </h1>

                    <p class="text-base sm:text-lg text-[#EDF4FF] leading-relaxed max-w-2xl mx-auto">
                        MABU mencocokkan jadwal kuliah dan aktivitasmu dengan lowongan part-time terverifikasi dari UMKM lokal—tanpa bentrok waktu.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                        @guest
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center gap-2.5 pl-6 pr-2.5 py-2.5 rounded-full bg-ink hover:bg-[#1B2740] text-white text-sm font-medium transition-all">
                                <span>Masuk Aplikasi</span>
                                <span class="w-7 h-7 rounded-full bg-white/15 inline-flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </span>
                            </a>
                            <a href="#cara-kerja"
                               class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-white/15 hover:bg-white/25 border border-white/30 backdrop-blur-md text-white text-sm font-medium transition-all">
                                Lihat Cara Kerja
                            </a>
                        @else
                            <a href="{{ auth()->user()->dashboardRoute() }}"
                               class="inline-flex items-center gap-2.5 pl-6 pr-2.5 py-2.5 rounded-full bg-ink hover:bg-[#1B2740] text-white text-sm font-medium transition-all">
                                <span>Buka Dashboard</span>
                                <span class="w-7 h-7 rounded-full bg-white/15 inline-flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </span>
                            </a>
                        @endguest
                    </div>
                </div>

                <!-- 3 Rising Glass-Rimmed Product Preview Cards -->
                <div class="mt-12 sm:mt-16 grid grid-cols-1 lg:grid-cols-12 gap-5 items-end text-ink">
                    <!-- Left Stack: Lowongan Masuk -->
                    <div class="lg:col-span-4 space-y-4">
                        <div class="cd-glass-rim">
                            <div class="cd-glass-face p-4 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-9 h-9 rounded-xl bg-tint text-primary inline-flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]">storefront</span>
                                    </span>
                                    <div>
                                        <p class="font-heading text-xs font-semibold text-ink">450+ Mitra UMKM</p>
                                        <p class="text-[11px] text-muted">Terverifikasi di sekitar kampus</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#DFF5E4] text-success text-[11px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-success"></span> Aktif
                                </span>
                            </div>
                        </div>

                        <div class="cd-glass-rim hidden sm:block">
                            <div class="cd-glass-face p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <p class="font-heading text-xs font-semibold text-ink">Lowongan Baru Masuk</p>
                                    <span class="px-2 py-0.5 rounded-full bg-tray text-[10px] font-medium text-muted">Part-Time</span>
                                </div>
                                <ul class="space-y-2.5 text-xs">
                                    <li class="flex items-start gap-2.5">
                                        <span class="w-7 h-7 rounded-lg bg-tray text-primary inline-flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[15px]">local_cafe</span>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-medium text-ink truncate">Barista Shift Sore</p>
                                            <p class="text-[11px] text-muted">Rp 85.000 / shift · 17:00+</p>
                                        </div>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <span class="w-7 h-7 rounded-lg bg-tray text-primary inline-flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[15px]">point_of_sale</span>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-medium text-ink truncate">Kasir Akhir Pekan</p>
                                            <p class="text-[11px] text-muted">Rp 110.000 / hari · Sabtu–Minggu</p>
                                        </div>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <span class="w-7 h-7 rounded-lg bg-tray text-primary inline-flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[15px]">campaign</span>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-medium text-ink truncate">Admin Sosial Media</p>
                                            <p class="text-[11px] text-muted">Remote · Jam fleksibel</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Center Stack: Main Dashboard Preview Card -->
                    <div class="lg:col-span-4">
                        <div class="cd-glass-rim">
                            <div class="cd-glass-face p-5 space-y-4">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-9 h-9 rounded-xl bg-primary text-white inline-flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[18px]">calendar_month</span>
                                        </span>
                                        <div>
                                            <p class="font-heading text-xs font-semibold text-ink">Sinkronisasi Jadwal</p>
                                            <p class="text-[11px] text-muted">Otomatis cocok dengan KRS</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-tint text-primary text-[10px] font-semibold cd-num">100% Bebas Bentrok</span>
                                </div>

                                <div class="space-y-2.5 pt-1">
                                    <div class="flex items-center justify-between text-[11px] text-muted">
                                        <span>Kecocokan Waktu</span>
                                        <span>Skor</span>
                                    </div>
                                    <div class="space-y-2 text-xs">
                                        <div>
                                            <div class="flex justify-between mb-1"><span class="font-medium text-ink">Shift Sore (17:00+)</span><span class="cd-num font-semibold text-primary">96%</span></div>
                                            <div class="h-1.5 rounded-full bg-tray overflow-hidden"><div class="h-full bg-primary rounded-full" style="width:96%"></div></div>
                                        </div>
                                        <div>
                                            <div class="flex justify-between mb-1"><span class="font-medium text-ink">Akhir Pekan</span><span class="cd-num font-semibold text-primary">88%</span></div>
                                            <div class="h-1.5 rounded-full bg-tray overflow-hidden"><div class="h-full bg-primary rounded-full" style="width:88%"></div></div>
                                        </div>
                                        <div>
                                            <div class="flex justify-between mb-1"><span class="font-medium text-ink">Remote / Fleksibel</span><span class="cd-num font-semibold text-primary">82%</span></div>
                                            <div class="h-1.5 rounded-full bg-tray overflow-hidden"><div class="h-full bg-primary rounded-full" style="width:82%"></div></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-3 rounded-xl bg-tray flex items-center justify-between">
                                    <div>
                                        <p class="font-heading text-xs font-semibold text-ink">12.500+ Pengguna</p>
                                        <p class="text-[11px] text-muted">Mahasiswa &amp; pelajar aktif</p>
                                    </div>
                                    <span class="font-heading text-sm font-semibold text-primary cd-num">Rp 2,4M+</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Stack: Lamaran & Kontrak -->
                    <div class="lg:col-span-4 space-y-4 hidden lg:block">
                        <div class="cd-glass-rim">
                            <div class="cd-glass-face p-4 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-9 h-9 rounded-xl bg-tint text-primary inline-flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]">send</span>
                                    </span>
                                    <div>
                                        <p class="font-heading text-xs font-semibold text-ink">Lamaran Terkirim</p>
                                        <p class="text-[11px] text-muted">CV dibuat otomatis dari profil</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#DFF5E4] text-success text-[11px] font-semibold">
                                    <span class="material-symbols-outlined text-[13px]">check</span> Diterima
                                </span>
                            </div>
                        </div>

                        <div class="cd-glass-rim">
                            <div class="cd-glass-face p-4 space-y-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-full bg-tint text-primary font-heading font-semibold text-xs inline-flex items-center justify-center">SN</span>
                                    <div>
                                        <p class="font-heading text-xs font-semibold text-ink">Sego Njamoer</p>
                                        <p class="text-[11px] text-muted">Kru Booth Part-Time · Sukolilo</p>
                                    </div>
                                </div>
                                <p class="text-xs text-muted leading-relaxed">
                                    “Jadwal kuliahmu sudah cocok dengan shift sore kami. Kontrak kerja paruh waktu sudah siap ditinjau.”
                                </p>
                                <div class="p-2.5 rounded-xl bg-tray text-[11px] font-medium text-ink flex items-center justify-between">
                                    <span>Kontrak Kerja Digital</span>
                                    <span class="text-primary font-semibold">Siap Cetak →</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Arched Bottom Edge (Signature Clearday Arc) -->
            <div class="absolute bottom-0 left-0 right-0 overflow-hidden leading-none pointer-events-none" aria-hidden="true">
                <svg class="w-full h-10 sm:h-16 lg:h-20" viewBox="0 0 1440 80" preserveAspectRatio="none">
                    <path d="M0,80 L0,45 Q720,-25 1440,45 L1440,80 Z" fill="#FCFCFE"></path>
                </svg>
            </div>
        </div>
    </section>
    <!-- END: Hero -->

    <!-- BEGIN: Cara Kerja (Clearday 3-Step Tray) -->
    <section class="py-16 sm:py-24 bg-surface" id="cara-kerja">
        <div class="max-w-[1200px] mx-auto px-5 sm:px-8">
            <div class="max-w-[760px] mx-auto text-center space-y-4 mb-12">
                <p class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-tray text-xs font-medium text-ink">
                    <span class="w-5 h-5 rounded-full bg-tint text-primary inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[13px]">route</span>
                    </span>
                    <span>Cara Kerja</span>
                </p>
                <h2 class="font-heading font-semibold text-[clamp(1.75rem,3.6vw,2.5rem)] leading-[1.12] tracking-[-0.025em] text-ink">
                    Daftar Sekali, Mulai Kerja <em class="not-italic text-primary whitespace-nowrap">Tanpa Bentrok</em>
                </h2>
                <p class="text-sm sm:text-base text-muted leading-relaxed">
                    Tiga langkah sederhana untuk menghubungkan waktu luangmu dengan peluang kerja part-time dari mitra UMKM terpercaya.
                </p>
            </div>

            <div class="cd-tray">
                <ol class="grid grid-cols-1 md:grid-cols-3 gap-2">
                    <li class="cd-face p-6 sm:p-7 flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            <span class="w-8 h-8 rounded-full bg-tint text-primary font-heading font-semibold text-sm inline-flex items-center justify-center cd-num">1</span>
                            <h3 class="font-heading font-semibold text-lg text-ink tracking-tight">Lengkapi Profil &amp; Jadwal</h3>
                            <p class="text-sm text-muted leading-relaxed">
                                Masukkan jadwal kuliah (KRS) atau kesibukan rutinmu, plus keahlian dan pengalaman singkat.
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 self-start px-3 py-1 rounded-full bg-tray text-xs font-medium text-muted">
                            <span class="material-symbols-outlined text-[14px] text-primary">schedule</span>
                            Sekitar 2 menit
                        </span>
                    </li>

                    <li class="cd-face p-6 sm:p-7 flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            <span class="w-8 h-8 rounded-full bg-tint text-primary font-heading font-semibold text-sm inline-flex items-center justify-center cd-num">2</span>
                            <h3 class="font-heading font-semibold text-lg text-ink tracking-tight">Dapatkan Rekomendasi Cocok</h3>
                            <p class="text-sm text-muted leading-relaxed">
                                Sistem MABU menyaring lowongan part-time berdasarkan slot waktu kosong, minat, dan lokasi terdekat.
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 self-start px-3 py-1 rounded-full bg-tray text-xs font-medium text-muted">
                            <span class="material-symbols-outlined text-[14px] text-primary">auto_awesome</span>
                            Otomatis dicocokkan
                        </span>
                    </li>

                    <li class="cd-face p-6 sm:p-7 flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            <span class="w-8 h-8 rounded-full bg-tint text-primary font-heading font-semibold text-sm inline-flex items-center justify-center cd-num">3</span>
                            <h3 class="font-heading font-semibold text-lg text-ink tracking-tight">Lamar &amp; Pantau Status</h3>
                            <p class="text-sm text-muted leading-relaxed">
                                Kirim lamaran dengan CV otomatis, pantau progres seleksi secara real-time, hingga kontrak kerja terbit.
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 self-start px-3 py-1 rounded-full bg-tray text-xs font-medium text-muted">
                            <span class="material-symbols-outlined text-[14px] text-primary">verified</span>
                            Transparan &amp; aman
                        </span>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <!-- BEGIN: Keunggulan (Clearday Bento Grid) -->
    <section class="py-16 sm:py-24 bg-surface" id="tentang">
        <div class="max-w-[1200px] mx-auto px-5 sm:px-8">
            <div class="max-w-[760px] mx-auto text-center space-y-4 mb-12">
                <p class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-tray text-xs font-medium text-ink">
                    <span class="w-5 h-5 rounded-full bg-tint text-primary inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[13px]">grid_view</span>
                    </span>
                    <span>Keunggulan MABU</span>
                </p>
                <h2 class="font-heading font-semibold text-[clamp(1.75rem,3.6vw,2.5rem)] leading-[1.12] tracking-[-0.025em] text-ink">
                    Dirancang Khusus untuk <em class="not-italic text-primary whitespace-nowrap">Ritme Kuliahmu</em>
                </h2>
                <p class="text-sm sm:text-base text-muted leading-relaxed">
                    Semua alat yang dibutuhkan pencari kerja fleksibel dan pemilik UMKM dalam satu platform yang rapi dan mudah dipakai.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <article class="cd-tray">
                    <div class="cd-face p-6 h-full flex flex-col justify-between gap-4">
                        <div class="space-y-2.5">
                            <span class="w-10 h-10 rounded-xl bg-tint text-primary inline-flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                            </span>
                            <h3 class="font-heading font-semibold text-lg text-ink tracking-tight">Manajemen Jadwal Kuliah</h3>
                            <p class="text-sm text-muted leading-relaxed">
                                Catat jam kelas dan aktivitas tetapmu. Sistem langsung menandai lowongan yang aman dari bentrok jadwal.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl bg-tray text-xs text-ink flex items-center justify-between">
                            <span>Senin · 08:00–11:30 Kuliah</span>
                            <span class="px-2 py-0.5 rounded-full bg-[#DFF5E4] text-success font-semibold text-[10px]">Sore Luang</span>
                        </div>
                    </div>
                </article>

                <article class="cd-tray">
                    <div class="cd-face p-6 h-full flex flex-col justify-between gap-4">
                        <div class="space-y-2.5">
                            <span class="w-10 h-10 rounded-xl bg-tint text-primary inline-flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px]">verified_user</span>
                            </span>
                            <h3 class="font-heading font-semibold text-lg text-ink tracking-tight">Mitra UMKM Terverifikasi</h3>
                            <p class="text-sm text-muted leading-relaxed">
                                Lowongan berasal dari kafe, warkop, booth, ritel, dan usaha lokal dengan rincian upah dan jam kerja transparan.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl bg-tray text-xs text-ink flex items-center justify-between">
                            <span>Upah &amp; Jam Kerja Jelas</span>
                            <span class="text-primary font-semibold">100% Transparan</span>
                        </div>
                    </div>
                </article>

                <article class="cd-tray">
                    <div class="cd-face p-6 h-full flex flex-col justify-between gap-4">
                        <div class="space-y-2.5">
                            <span class="w-10 h-10 rounded-xl bg-tint text-primary inline-flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px]">description</span>
                            </span>
                            <h3 class="font-heading font-semibold text-lg text-ink tracking-tight">Generate CV &amp; Persuratan</h3>
                            <p class="text-sm text-muted leading-relaxed">
                                Cetak CV PDF otomatis langsung dari profilmu, simpan arsip surat, dan akses kontrak kerja resmi dari perusahaan.
                            </p>
                        </div>
                        <div class="p-3 rounded-xl bg-tray text-xs text-ink flex items-center justify-between">
                            <span>CV PDF + Arsip Surat</span>
                            <span class="text-primary font-semibold">Siap Unduh</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- BEGIN: FAQ -->
    <section class="py-16 sm:py-24 bg-surface" id="faq">
        <div class="max-w-[820px] mx-auto px-5 sm:px-8">
            <div class="text-center space-y-4 mb-10">
                <p class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-tray text-xs font-medium text-ink">
                    <span class="w-5 h-5 rounded-full bg-tint text-primary inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[13px]">help</span>
                    </span>
                    <span>FAQ</span>
                </p>
                <h2 class="font-heading font-semibold text-[clamp(1.75rem,3.6vw,2.5rem)] leading-[1.12] tracking-[-0.025em] text-ink">
                    Pertanyaan yang <em class="not-italic text-primary">Sering Ditanyakan</em>
                </h2>
            </div>

            <div class="cd-tray space-y-2">
                <details class="cd-face p-5 group" open>
                    <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-heading font-semibold text-sm sm:text-base text-ink">
                        <span>Apakah MABU hanya untuk mahasiswa?</span>
                        <span class="material-symbols-outlined text-[20px] text-muted transition-transform group-open:rotate-45">add</span>
                    </summary>
                    <p class="mt-3 text-sm text-muted leading-relaxed">
                        Tidak. Meskipun dirancang ramah terhadap jadwal kuliah mahasiswa, MABU juga terbuka bagi pelajar SMA/SMK maupun masyarakat umum yang mencari kerja part-time atau fleksibel.
                    </p>
                </details>

                <details class="cd-face p-5 group">
                    <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-heading font-semibold text-sm sm:text-base text-ink">
                        <span>Apakah pendaftaran di MABU gratis?</span>
                        <span class="material-symbols-outlined text-[20px] text-muted transition-transform group-open:rotate-45">add</span>
                    </summary>
                    <p class="mt-3 text-sm text-muted leading-relaxed">
                        Ya, pencari kerja dapat mendaftar, melengkapi profil, mengatur jadwal, mencetak CV otomatis, dan melamar lowongan secara gratis.
                    </p>
                </details>

                <details class="cd-face p-5 group">
                    <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-heading font-semibold text-sm sm:text-base text-ink">
                        <span>Bagaimana cara pemilik UMKM memasang lowongan?</span>
                        <span class="material-symbols-outlined text-[20px] text-muted transition-transform group-open:rotate-45">add</span>
                    </summary>
                    <p class="mt-3 text-sm text-muted leading-relaxed">
                        Daftar menggunakan akun peran Perusahaan / Mitra UMKM, lengkapi profil usaha, lalu buat lowongan dengan rincian shift dan upah untuk langsung tayang di portal pelamar.
                    </p>
                </details>
            </div>
        </div>
    </section>

    <!-- BEGIN: Closing Cobalt Sky CTA Card -->
    <section class="py-10 sm:py-16 bg-surface">
        <div class="max-w-[1200px] mx-auto px-5 sm:px-8">
            <div class="relative rounded-[28px] overflow-hidden bg-gradient-to-br from-[#1552C8] to-[#1B63D6] px-6 sm:px-12 py-14 sm:py-20 text-center text-white">
                <div class="absolute inset-0 opacity-25 pointer-events-none"
                     style="background-image: linear-gradient(to right, rgba(255,255,255,0.22) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.22) 1px, transparent 1px); background-size: 40px 40px;"></div>
                <div class="relative z-10 max-w-2xl mx-auto space-y-5">
                    <p class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/25 text-xs font-medium">
                        <span>Mulai Hari Ini</span>
                    </p>
                    <h2 class="font-heading font-semibold text-[clamp(1.75rem,4vw,2.75rem)] leading-[1.1] tracking-[-0.025em]">
                        Siap Menemukan Kerja Part-Time Tanpa Mengganggu Kuliah?
                    </h2>
                    <p class="text-sm sm:text-base text-[#EDF4FF] leading-relaxed">
                        Gabung bersama ribuan mahasiswa dan mitra UMKM lokal di MABU sekarang juga.
                    </p>
                    <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2.5 pl-6 pr-2.5 py-2.5 rounded-full bg-ink hover:bg-[#1B2740] text-white text-sm font-medium transition-all">
                            <span>Buat Akun Gratis</span>
                            <span class="w-7 h-7 rounded-full bg-white/15 inline-flex items-center justify-center">
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </span>
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-white/15 hover:bg-white/25 border border-white/30 text-white text-sm font-medium transition-all">
                            Masuk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // Subtle Clearday-inspired kinetic square grid on the hero sky
    (function () {
        const canvas = document.getElementById('cdHeroGrid');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let w = 0, h = 0, mx = -999, my = -999;

        function resize() {
            const rect = canvas.getBoundingClientRect();
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            w = rect.width;
            h = rect.height;
            canvas.width = w * dpr;
            canvas.height = h * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            draw();
        }

        function draw() {
            ctx.clearRect(0, 0, w, h);
            const step = 44;
            ctx.lineWidth = 1;
            for (let x = 0; x <= w; x += step) {
                const dx = Math.abs(x - mx);
                const alpha = dx < 180 ? 0.08 + (1 - dx / 180) * 0.14 : 0.08;
                ctx.strokeStyle = `rgba(255,255,255,${alpha.toFixed(3)})`;
                ctx.beginPath();
                ctx.moveTo(x + 0.5, 0);
                ctx.lineTo(x + 0.5, h);
                ctx.stroke();
            }
            for (let y = 0; y <= h; y += step) {
                const dy = Math.abs(y - my);
                const alpha = dy < 180 ? 0.08 + (1 - dy / 180) * 0.14 : 0.08;
                ctx.strokeStyle = `rgba(255,255,255,${alpha.toFixed(3)})`;
                ctx.beginPath();
                ctx.moveTo(0, y + 0.5);
                ctx.lineTo(w, y + 0.5);
                ctx.stroke();
            }
        }

        window.addEventListener('resize', resize);
        if (!reduced) {
            const hero = document.getElementById('beranda');
            hero?.addEventListener('pointermove', (e) => {
                const rect = canvas.getBoundingClientRect();
                mx = e.clientX - rect.left;
                my = e.clientY - rect.top;
                draw();
            });
            hero?.addEventListener('pointerleave', () => {
                mx = -999; my = -999; draw();
            });
        }
        resize();
    })();
</script>
@endpush
