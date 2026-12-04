@extends('layouts.user.mabu')

@section('title', 'Rekomendasi Part-Time - MABU')
@section('breadcrumb', 'Rekomendasi Part-Time')

@section('content')
    <main class="p-8 max-w-7xl w-full mx-auto flex flex-col gap-7">
        <!-- 1. HEADER & TOP BANNER SINKRONISASI JADWAL -->
        <section class="flex flex-col gap-5">
            <!-- Clean Page Header -->
            <div class="flex flex-col gap-1">
                <h1 class="text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight font-sans">
                    Rekomendasi Part-Time
                </h1>
                <p class="text-sm lg:text-base text-slate-600 font-body">
                    Pekerjaan sampingan yang otomatis dicocokkan dengan jadwal kuliah (KRS) & waktu luangmu.
                </p>
            </div>

            <!-- KRS Sync Card Banner -->
            <div
                class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-start sm:items-center gap-3.5">
                    <div
                        class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">sync_saved_locally</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Jadwal Kuliah Aktif: Semester Genap 2024
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 font-body">
                            <strong class="font-semibold text-slate-900">Waktu Luang Utama:</strong> Senin & Rabu sore
                            (15.30+), Sabtu & Minggu seharian penuh.
                        </p>
                    </div>
                </div>
                <a href="{{ route('mabu.jadwal') }}"
                    class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-300 hover:border-blue-600 hover:text-blue-600 bg-white text-slate-700 text-xs sm:text-sm font-semibold transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">tune</span>
                    <span>Atur Jadwal</span>
                </a>
            </div>
        </section>

        <!-- 2. CHIPS FILTER WAKTU (Pill Tabs) -->
        <section class="flex items-center gap-2.5 overflow-x-auto pb-1 select-none">
            <button
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-600 text-white font-semibold text-xs sm:text-sm shadow-sm transition-transform active:scale-95 shrink-0"
                type="button">
                <span class="material-symbols-outlined text-[17px]">bolt</span>
                <span>Semua Rekomendasi (1)</span>
            </button>
            <button
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-900 border border-slate-200 font-semibold text-xs sm:text-sm shadow-sm transition-all shrink-0"
                type="button">
                <span class="material-symbols-outlined text-[17px] text-slate-400">weekend</span>
                <span>Cocok Akhir Pekan (Sabtu-Minggu)</span>
            </button>
            <button
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-900 border border-slate-200 font-semibold text-xs sm:text-sm shadow-sm transition-all shrink-0"
                type="button">
                <span class="material-symbols-outlined text-[17px] text-slate-400">wb_twilight</span>
                <span>Cocok Shift Sore (16.00 - 21.00)</span>
            </button>
            <button
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-900 border border-slate-200 font-semibold text-xs sm:text-sm shadow-sm transition-all shrink-0"
                type="button">
                <span class="material-symbols-outlined text-[17px] text-slate-400">home_work</span>
                <span>Bisa Remote / Dari Kos</span>
            </button>
        </section>

        <!-- 3. 2-COLUMN MAIN CONTENT GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

            <!-- LEFT COLUMN: JOB CARDS (8 Cols) -->
            <section class="lg:col-span-8 flex flex-col gap-5">
                <!-- Job Card 1: Barista Weekend Shift -->
                <article
                    class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col gap-4">
                    <!-- Header Kartu -->
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 shrink-0">
                                <span class="material-symbols-outlined text-[26px]">local_cafe</span>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-bold text-lg text-slate-800 leading-snug">
                                        Barista Weekend Shift
                                    </h2>
                                    <span
                                        class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200">
                                        <span class="material-symbols-outlined text-[13px]">verified</span>
                                        Mitra Terverifikasi
                                    </span>
                                </div>
                                <span class="text-sm text-slate-500 font-body">Kopi Titik Temu • Manyar Kertoarjo</span>
                            </div>
                        </div>
                        <!-- Right Side: Match badge & Salary -->
                        <div class="flex flex-col items-end shrink-0 gap-1">
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                <span class="material-symbols-outlined text-[15px]">check_circle</span>
                                98% Cocok Jadwalmu
                            </span>
                            <span class="font-extrabold text-base text-slate-900 mt-0.5">
                                Rp 95.000 <span class="text-xs font-normal text-slate-500">/ shift</span>
                            </span>
                        </div>
                    </div>

                    <!-- Box "Kenapa Cocok?" -->
                    <div class="bg-blue-50/70 border border-blue-200/80 rounded-xl p-3.5 flex items-start gap-2.5">
                        <span class="text-base select-none">💡</span>
                        <p class="text-xs sm:text-sm text-slate-700 font-body leading-relaxed">
                            <strong class="font-semibold text-slate-900">Kecocokan:</strong> Bebas dari jadwal kuliah ITS.
                            Shift Sabtu & Minggu pukul 09.00 - 15.00 WIB.
                        </p>
                    </div>

                    <!-- Info Detail Ringkas (Row Rapi) -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 py-1 text-slate-600 text-xs sm:text-sm font-body">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-blue-600">location_on</span>
                            <span>850 m dari Asrama ITS</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-blue-600">schedule</span>
                            <span>6 Jam / Shift (Akhir Pekan)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-emerald-600">restaurant</span>
                            <span>Makan & Kopi Disediakan</span>
                        </div>
                    </div>

                    <hr class="border-slate-100 my-0.5">

                    <!-- Footer Kartu -->
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <span
                                class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-semibold text-xs font-body">F&B
                                Service</span>
                            <span
                                class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-semibold text-xs font-body">Weekend
                                Shift</span>
                        </div>
                        <div class="flex items-center gap-2.5 ml-auto">
                            <button
                                class="px-4 py-2 rounded-xl border border-slate-300 hover:border-slate-400 text-slate-700 font-semibold text-xs sm:text-sm hover:bg-slate-50 transition-colors"
                                type="button">
                                Lihat Detail
                            </button>
                            <button
                                class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs sm:text-sm shadow-sm transition-all shadow-blue-500/20 active:scale-95"
                                type="button">
                                <span>Lamar Cepat</span>
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Tempat untuk Job Card lainnya... -->

            </section>

            <!-- RIGHT SIDEBAR: RINGKASAN WAKTU LUANG & PARAMETER PENCARI (4 Cols) -->
            <aside class="lg:col-span-4 flex flex-col gap-5 sticky top-24">
                <!-- Kartu 1: Ketersediaan Waktu Luang -->
                <section class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                            </div>
                            <h3 class="font-bold text-slate-800 text-sm">Ketersediaan Waktu Luang</h3>
                        </div>
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                            Total 28 Jam / Minggu
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 font-body leading-relaxed">
                        Estimasi blok waktu yang terbebas dari jadwal kuliah SIAKAD ITS:
                    </p>

                    <!-- Clean Schedule List -->
                    <div class="flex flex-col gap-2 pt-1 font-body">
                        <div
                            class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="w-12 font-bold text-slate-800 uppercase">Senin</span>
                                <span class="text-slate-600">15.30 - 21.00 WIB</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-blue-100/70 text-blue-700 font-semibold text-[11px]">Sore
                                - Malam</span>
                        </div>
                        <div
                            class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="w-12 font-bold text-slate-800 uppercase">Rabu</span>
                                <span class="text-slate-600">16.00 - 21.00 WIB</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-blue-100/70 text-blue-700 font-semibold text-[11px]">Sore
                                - Malam</span>
                        </div>
                        <div
                            class="flex items-center justify-between p-2.5 rounded-xl bg-emerald-50/60 border border-emerald-100 text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="w-12 font-bold text-emerald-800 uppercase">Sabtu</span>
                                <span class="text-slate-700 font-medium">08.00 - 21.00 WIB</span>
                            </div>
                            <span
                                class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 font-bold text-[11px]">Penuh</span>
                        </div>
                        <div
                            class="flex items-center justify-between p-2.5 rounded-xl bg-emerald-50/60 border border-emerald-100 text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="w-12 font-bold text-emerald-800 uppercase">Minggu</span>
                                <span class="text-slate-700 font-medium">08.00 - 21.00 WIB</span>
                            </div>
                            <span
                                class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 font-bold text-[11px]">Penuh</span>
                        </div>
                    </div>
                </section>

                <!-- Kartu Info Fleksibilitas Kuliah -->
                <div
                    class="p-4 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100 flex items-start gap-3">
                    <span class="material-symbols-outlined text-blue-600 text-[22px] shrink-0 mt-0.5">verified_user</span>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs font-bold text-slate-900">Garansi Mahasiswa MABU</span>
                        <p class="text-[11px] text-slate-600 font-body leading-relaxed">
                            Semua mitra terikat perjanjian resmi untuk membebaskan mahasiswa dari shift lembur dan
                            dispensasi jadwal saat masa UTS/UAS.
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        // Micro-interaction for Lamar buttons
        document.querySelectorAll('button').forEach((btn) => {
            if (btn.textContent.trim().startsWith('Lamar Cepat')) {
                btn.addEventListener('click', function () {
                    const original = this.innerHTML;
                    this.innerHTML = '<span class="material-symbols-outlined text-[15px] animate-spin">refresh</span><span>Mengirim...</span>';
                    this.disabled = true;
                    setTimeout(() => {
                        this.innerHTML = '<span class="material-symbols-outlined text-[15px]">check_circle</span><span>Terkirim</span>';
                        this.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                        this.classList.add('bg-emerald-600', 'text-white');
                    }, 600);
                });
            }
        });
    </script>
@endpush