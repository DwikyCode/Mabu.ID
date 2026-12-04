@extends('layouts.user.mabu')

@section('title', 'Barista Akhir Pekan - MABU')

@section('content')
<div class="flex flex-col w-full max-w-6xl mx-auto space-y-6">

    <!-- Tombol Kembali -->
    <div class="flex items-center py-2">
        <a class="inline-flex items-center gap-2 text-primary font-semibold text-sm hover:underline group" href="{{ route('mabu.lowongan') }}">
            <span class="material-symbols-outlined text-[20px] transition-transform group-hover:-translate-x-1">arrow_back</span>
            <span>Kembali ke Cari Lowongan</span>
        </a>
    </div>

    <!-- Banner & Header Detail -->
    <div class="relative w-full rounded-2xl bg-white border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="relative h-48 md:h-52 w-full overflow-hidden">
            <img class="w-full h-full object-cover" alt="Kopi Kenangan Interior" src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1400&q=80">
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
            <div class="absolute top-4 right-4 flex items-center gap-2">
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-white/90 backdrop-blur-md text-ink text-xs font-semibold shadow-sm">
                    <span class="material-symbols-outlined text-[15px] text-tertiary-container">check_circle</span>Mitra Terverifikasi
                </span>
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-primary-container text-white text-xs font-semibold shadow-sm">
                    <span class="material-symbols-outlined text-[15px]">schedule</span>Fast Response (&lt; 24 Jam)
                </span>
            </div>
        </div>

        <div class="p-6 relative">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-1.5">
                        <span class="font-heading text-lg font-bold text-ink">Kopi Kenangan</span>
                        <span class="text-slate-300">•</span>
                        <span class="text-sm text-muted flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>Cabang Sukolilo, Surabaya Timur
                        </span>
                    </div>
                    <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight leading-snug">
                        Barista Akhir Pekan (Weekend Shift)
                    </h1>
                </div>

                <div class="flex items-center gap-3 shrink-0 self-start lg:self-center">
                    <button class="w-11 h-11 rounded-full bg-surface-container-high hover:bg-slate-200 text-outline flex items-center justify-center transition-all" title="Simpan Lowongan" type="button">
                        <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                    </button>
                    <button class="w-11 h-11 rounded-full bg-surface-container-high hover:bg-slate-200 text-outline flex items-center justify-center transition-all" title="Bagikan ke Teman" type="button">
                        <span class="material-symbols-outlined text-[20px]">share</span>
                    </button>
                    <a class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-primary-container text-white text-sm font-semibold hover:bg-primary shadow-sm transition-all transform active:scale-95" href="#quick-apply">
                        <span>Lamar Pekerjaan Sekarang</span>
                        <span class="material-symbols-outlined text-[18px]">send</span>
                    </a>
                </div>
            </div>

            <!-- Tags -->
            <div class="flex flex-wrap items-center gap-2.5 pb-5 border-b border-slate-100">
                <span class="px-3.5 py-1.5 rounded-full bg-primary-light text-primary text-xs font-semibold flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">coffee</span> Part-Time Weekend
                </span>
                <span class="px-3.5 py-1.5 rounded-full bg-emerald-50 text-tertiary-container text-xs font-bold flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">event_available</span> 0% Bentrok SIAKAD ITS
                </span>
                <span class="px-3.5 py-1.5 rounded-full bg-surface-container-high text-ink text-xs font-medium flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-primary">directions_bike</span> 0.8 km dari Kampus ITS
                </span>
                <span class="px-3.5 py-1.5 rounded-full bg-surface-container-high text-muted text-xs flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">group</span> Dibutuhkan 2 Orang Mahasiswa
                </span>
            </div>

            <!-- Quick Cards: Gaji, Jadwal, Durasi -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-5">
                <div class="p-4 rounded-xl bg-surface-container-low flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-tertiary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">payments</span>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold text-outline uppercase tracking-wider">Upah / Honor Shift</div>
                        <div class="font-heading text-lg font-bold text-tertiary-container">Rp 120.000 <span class="text-xs font-normal text-muted">/ shift (6 jam)</span></div>
                        <div class="text-xs text-muted mt-0.5">Cair Mingguan via Transfer / E-Wallet</div>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-surface-container-low flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">calendar_month</span>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold text-outline uppercase tracking-wider">Hari &amp; Jam Kerja</div>
                        <div class="font-heading text-lg font-bold text-ink">Sabtu &amp; Minggu</div>
                        <div class="text-xs text-muted mt-0.5">Pukul 13:00 - 19:00 WIB (Shift Sore)</div>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-surface-container-low flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 text-ink flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">work_history</span>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold text-outline uppercase tracking-wider">Durasi Kontrak</div>
                        <div class="font-heading text-lg font-bold text-ink">3 Bulan Kontrak</div>
                        <div class="text-xs text-muted mt-0.5">Bisa diperpanjang per semester kuliah</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2 Kolom Konten -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <!-- MABU Guarantee -->
            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm relative overflow-hidden">
                <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-tertiary-container"></div>
                <div class="flex items-start gap-4">
                    <div class="flex flex-col gap-2 min-w-0">
                        <h3 class="font-heading text-base font-bold text-ink">MABU Student Guarantee™</h3>
                        <p class="text-xs text-muted leading-relaxed">Lowongan ini terikat dengan Perjanjian Perlindungan Akademik Mitra MABU. Hak-hak mahasiswa dijamin secara legal:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-1.5">
                            <div class="flex items-start gap-2.5 p-3 rounded-xl bg-surface-container-low">
                                <span class="material-symbols-outlined text-tertiary-container text-[18px] shrink-0 mt-0.5">event_busy</span>
                                <span class="text-xs text-ink leading-snug"><strong>Jaminan Izin Ujian/Praktikum:</strong> Dispensasi penuh jika bertepatan dengan UTS/UAS tanpa denda.</span>
                            </div>
                            <div class="flex items-start gap-2.5 p-3 rounded-xl bg-surface-container-low">
                                <span class="material-symbols-outlined text-tertiary-container text-[18px] shrink-0 mt-0.5">verified_user</span>
                                <span class="text-xs text-ink leading-snug"><strong>Paklaring Resmi:</strong> Surat Keterangan Pengalaman Kerja resmi untuk portofolio Anda.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tentang Perusahaan -->
            <div class="p-6 md:p-8 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-primary text-[24px]">storefront</span>
                    <h2 class="font-heading text-lg font-bold text-ink">Tentang Perusahaan</h2>
                </div>
                <p class="text-sm text-ink leading-relaxed">Kopi Kenangan adalah salah satu jaringan ritel minuman kopi grab-and-go terbesar di Indonesia. Khusus untuk gerai <strong>Cabang Sukolilo Surabaya</strong>, operasional dikembangkan dengan kultur ramah mahasiswa di perimeter kampus ITS, UNAIR Kampus C, dan PENS.</p>
                <p class="text-sm text-muted leading-relaxed">Kami memprioritaskan jam kerja terstruktur tanpa lembur mendadak (overtime) sehingga mahasiswa tetap fokus mempertahankan performa akademik.</p>
                <div class="flex flex-wrap gap-4 pt-2">
                    <div class="flex items-center gap-2 text-xs text-muted">
                        <span class="material-symbols-outlined text-outline text-[18px]">access_time</span>
                        <span>07:00 - 22:00 WIB</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-muted">
                        <span class="material-symbols-outlined text-outline text-[18px]">groups</span>
                        <span>12 Karyawan (60% Mahasiswa)</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-muted">
                        <span class="material-symbols-outlined text-outline text-[18px]">pin_drop</span>
                        <span>Area Kertajaya Indah, Surabaya</span>
                    </div>
                </div>
            </div>

            <!-- Deskripsi Tugas -->
            <div class="p-6 md:p-8 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-primary text-[24px]">checklist</span>
                    <h2 class="font-heading text-lg font-bold text-ink">Deskripsi Pekerjaan &amp; Tanggung Jawab</h2>
                </div>
                <p class="text-sm text-muted">Sebagai Barista Akhir Pekan (Weekend Shift), Anda akan mengemban tugas operasional bar:</p>
                <div class="flex flex-col gap-3 mt-1">
                    @php
                        $tasks = [
                            ['num' => '01', 'title' => 'Preparasi & Eksekusi Minuman', 'desc' => 'Menyiapkan minuman berbasis espresso, susu, dan teh sesuai SOP gerai.'],
                            ['num' => '02', 'title' => 'Pelayanan Kasir Ramah', 'desc' => 'Melayani pesanan pelanggan (POS/QRIS/Cash) dan aplikasi online (GoFood/GrabFood/ShopeeFood).'],
                            ['num' => '03', 'title' => 'Kebersihan & Sanitasi Bar', 'desc' => 'Menjaga higienitas bar kopi dan backwash mesin espresso secara berkala.'],
                            ['num' => '04', 'title' => 'Inventaris Harian', 'desc' => 'Mengecek ketersediaan cup, sedotan, beans, dan susu di awal dan akhir shift.'],
                        ];
                    @endphp
                    @foreach($tasks as $t)
                        <div class="flex items-start gap-3.5 p-3.5 rounded-xl bg-surface-container-low">
                            <div class="w-7 h-7 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shrink-0 text-xs font-bold">{{ $t['num'] }}</div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-sm font-semibold text-ink">{{ $t['title'] }}</span>
                                <span class="text-xs text-muted mt-0.5">{{ $t['desc'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Kualifikasi -->
            <div class="p-6 md:p-8 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-primary text-[24px]">assignment_turned_in</span>
                    <h2 class="font-heading text-lg font-bold text-ink">Kualifikasi &amp; Persyaratan</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div class="p-4 rounded-xl bg-surface-container-low flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">school</span>
                        <div>
                            <div class="text-sm font-semibold text-ink">Status Mahasiswa Aktif</div>
                            <p class="text-xs text-muted mt-1">Terbuka untuk mahasiswa D3/D4/S1 aktif (diutamakan ITS, UNAIR, PENS, PPNS).</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl bg-surface-container-low flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">event</span>
                        <div>
                            <div class="text-sm font-semibold text-ink">Komitmen Weekend</div>
                            <p class="text-xs text-muted mt-1">Konsisten hadir setiap Sabtu &amp; Minggu shift sore (13:00 - 19:00 WIB).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <!-- Kecocokan Jadwal -->
            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-tertiary-container text-[22px]">calendar_today</span>
                    <h3 class="font-heading text-base font-bold text-ink">Kecocokan Jadwal</h3>
                </div>
                <p class="text-xs text-muted">Sinkronisasi otomatis dengan jadwal Anda:</p>
                <div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-2.5 text-xs">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-muted">Senin - Jumat</span>
                        <span class="font-medium text-ink">Jadwal Kuliah Penuh</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-ink">Sabtu</span>
                        <span class="text-tertiary-container font-bold">13:00 - 19:00</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-ink">Minggu</span>
                        <span class="text-tertiary-container font-bold">13:00 - 19:00</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-tertiary-container text-xs bg-emerald-50 p-2.5 rounded-lg">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    <span>Bebas dari bentrok jam kuliah!</span>
                </div>
            </div>

            <!-- Tombol Lamar -->
            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-3" id="quick-apply">
                <button class="w-full py-3.5 px-4 rounded-full bg-primary-container hover:bg-primary text-white text-sm font-semibold flex items-center justify-center gap-2 shadow-sm transition-all transform active:scale-95" type="button">
                    <span class="material-symbols-outlined text-[20px]">send</span>
                    <span>Kirim Lamaran Sekarang</span>
                </button>
                <div class="text-center text-xs text-outline">
                    Resume: <span class="font-semibold text-ink">CV_{{ Auth::user()->name ?? 'Mahasiswa' }}.pdf</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
