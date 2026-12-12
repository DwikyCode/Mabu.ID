@extends('layouts.user.mabu')
@section('title', 'Cari Lowongan Kerja - MABU')
@section('content')
    @php
        $activeFilterCount =
            count((array) request('bidang', [])) +
            count((array) request('waktu', [])) +
            count((array) request('kontrak', [])) +
            (request('wage_range', 'semua') !== 'semua' ? 1 : 0);
    @endphp

    <div class="space-y-5 sm:space-y-6">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 sm:gap-2 text-muted text-xs font-medium">
            <a class="hover:text-primary transition-colors" href="{{ route('mabu.dashboard') }}">Main Page</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-ink font-semibold">Cari Lowongan</span>
        </nav>

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 sm:gap-4">
            <div class="space-y-1">
                <span class="text-[11px] uppercase tracking-wider text-primary font-bold">Portal Kerja Mahasiswa</span>
                <h1 class="font-heading text-xl sm:text-2xl font-extrabold text-ink tracking-tight">Cari Lowongan Kerja</h1>
                <p class="text-xs sm:text-sm text-muted">Pekerjaan paruh waktu, kasual, dan freelance yang ramah jadwal
                    kuliah.</p>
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

        <!-- Search Bar (Rounded card di mobile, pill di desktop) -->
        <form id="lowongan-form" method="GET" action="{{ route('mabu.lowongan.search') }}"
            class="bg-white p-3 sm:p-2 rounded-2xl sm:rounded-full border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3">
            <div class="flex items-center gap-2.5 sm:gap-3 px-2 sm:pl-4 sm:pr-2 w-full flex-1 min-w-0">
                <span class="material-symbols-outlined text-outline text-[20px] sm:text-[22px] shrink-0">search</span>
                <input id="job-search-input" name="q" value="{{ request('q') }}"
                    class="w-full min-w-0 bg-transparent border-0 outline-none text-sm text-ink placeholder:text-outline focus:ring-0 py-1.5 sm:py-0"
                    placeholder="Cari posisi, kafe, UMKM, atau kata kunci..." type="text">
            </div>

            <div class="hidden sm:block h-6 w-px bg-slate-200 shrink-0"></div>

            <div
                class="flex items-center justify-between sm:justify-start gap-2 px-2 sm:px-3 py-2 border-t border-slate-100 sm:border-t-0 shrink-0 text-muted text-xs font-semibold cursor-pointer hover:text-primary transition-colors">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-outline">location_on</span>
                    <span>Sekitar Kampus ITS</span>
                </div>
                <span class="material-symbols-outlined text-[18px]">expand_more</span>
            </div>

            <button
                class="w-full sm:w-auto px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl sm:rounded-full bg-primary-container hover:bg-primary text-white text-sm font-semibold transition-all shadow-xs flex items-center justify-center gap-2 shrink-0"
                type="submit">
                <span>Cari Pekerjaan</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </form>

        <!-- Grid: hasil + filter -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Kolom hasil -->
            <div class="lg:col-span-8 flex flex-col gap-4 min-w-0">
                <!-- Bar Jumlah Hasil, Tombol Filter Mobile, & Urutkan -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-1">
                    <div class="flex items-center gap-1.5 text-sm text-muted">
                        <span class="font-heading font-extrabold text-ink">{{ $jobs->total() }}</span>
                        <span>lowongan ditemukan</span>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-2 w-full sm:w-auto">
                        <!-- Tombol Buka Drawer Filter (Hanya tampil di < lg) -->
                        <button type="button" onclick="toggleFilterDrawer(true)"
                            class="lg:hidden inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-ink text-xs font-semibold shadow-2xs hover:border-primary hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[16px] text-primary">tune</span>
                            <span>Filter</span>
                            @if ($activeFilterCount > 0)
                                <span class="ml-0.5 px-1.5 py-0.2 rounded-full bg-primary text-white text-[10px] font-bold">
                                    {{ $activeFilterCount }}
                                </span>
                            @endif
                        </button>

                        <!-- Dropdown Urutkan -->
                        <div class="flex items-center gap-2 text-xs ml-auto sm:ml-0">
                            <span class="text-outline hidden xs:inline">Urutkan:</span>
                            <div class="relative inline-block">
                                <select form="lowongan-form" name="sort" onchange="this.form.requestSubmit()"
                                    class="bg-surface-container-high text-ink font-semibold rounded-full px-3.5 py-1.5 pr-8 text-xs outline-none cursor-pointer appearance-none max-w-[190px] sm:max-w-none truncate">
                                    <option value="match" @selected(request('sort', 'match') === 'match')>Paling Sesuai Jadwal
                                    </option>
                                    <option value="wage" @selected(request('sort', 'match') === 'wage')>Upah Tertinggi
                                    </option>
                                    <option value="nearest" @selected(request('sort', 'match') === 'nearest')>Terdekat dari
                                        Kampus</option>
                                    <option value="newest" @selected(request('sort', 'match') === 'newest')>Terbaru
                                        Ditambahkan</option>
                                </select>
                                <span
                                    class="material-symbols-outlined absolute right-2.5 top-1.5 text-[16px] text-outline pointer-events-none">expand_more</span>
                            </div>
                        </div>
                    </div>
                </div>

                @forelse ($jobs as $job)
                    <article
                        class="group bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:shadow-blue-600/10 transition-all duration-200 overflow-hidden">
                        <div class="relative h-24 sm:h-28 overflow-hidden">
                            @if ($job->cover_image)
                                <img src="{{ asset('storage/' . $job->cover_image) }}" alt="{{ $job->title }}"
                                    class="w-full h-full object-cover" style="filter: blur(1.5px); transform: scale(1.04);">
                            @else
                                <div class="w-full h-full bg-gradient-to-r from-primary via-primary-container to-blue-400">
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-white via-white/40 to-transparent"></div>
                        </div>

                        <div class="p-4 sm:p-6 pt-2 flex flex-col gap-3.5 sm:gap-4">
                            <!-- Header Kartu: Avatar, Judul, Perusahaan, & Upah -->
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2.5 sm:gap-4">
                                <div class="flex items-start gap-3 sm:gap-3.5 min-w-0">
                                    <div
                                        class="w-10 h-10 sm:w-11 sm:h-11 rounded-lg font-heading font-bold text-sm sm:text-base flex items-center justify-center shrink-0 bg-surface-container-high text-primary">
                                        {{ $job->initials }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('mabu.lowongan.detail', $job) }}" class="block">
                                            <h2
                                                class="font-heading font-bold text-sm sm:text-base text-ink group-hover:text-primary transition-colors line-clamp-2 sm:truncate">
                                                {{ $job->title }}
                                            </h2>
                                            <p class="text-xs text-muted hover:text-primary transition-colors truncate mt-0.5 sm:mt-1">
                                                {{ $job->company_label }}@if ($job->location) • {{ $job->location }}@endif
                                            </p>
                                        </a>
                                    </div>
                                </div>

                                <div class="flex items-baseline gap-1.5 sm:block sm:text-right shrink-0 pl-[52px] sm:pl-0">
                                    <span
                                        class="font-heading font-extrabold text-sm sm:text-base text-ink">{{ $job->wage_label }}</span>
                                    @if ($job->wage_unit)
                                        <span class="text-xs text-outline sm:block sm:mt-0.5">{{ $job->wage_unit }}</span>
                                    @endif
                                </div>
                            </div>

                            <p class="text-xs text-muted line-clamp-2 sm:line-clamp-1">{{ $job->description }}</p>

                            <!-- Footer Kartu: Tags & Tombol Aksi -->
                            <div
                                class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2.5 border-t border-slate-100 sm:border-t-0 sm:pt-0">
                                <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                                    @foreach ($job->tags as $tag)
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 sm:px-3 py-1 rounded-full text-[11px] font-semibold {{ $tag['class'] }}">
                                            @if (!empty($tag['icon']))
                                                <span class="material-symbols-outlined text-[13px]">{{ $tag['icon'] }}</span>
                                            @endif
                                            {{ $tag['label'] }}
                                        </span>
                                    @endforeach
                                </div>

                                <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                                    <button
                                        class="w-10 h-10 sm:w-9 sm:h-9 rounded-full border border-slate-200 sm:border-transparent flex items-center justify-center text-outline hover:text-primary hover:bg-surface-container-low transition-colors shrink-0"
                                        title="Simpan Lowongan" type="button">
                                        <span class="material-symbols-outlined text-[18px]">bookmark</span>
                                    </button>
                                    @if (in_array($job->id, $appliedJobIds ?? [], true))
                                        <span
                                            class="flex-1 sm:flex-initial px-5 py-2.5 sm:py-2 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold text-center">
                                            Sudah Dilamar
                                        </span>
                                    @else
                                        <form method="POST" action="{{ route('mabu.lowongan.lamar', $job) }}" class="flex-1 sm:flex-initial"
                                              onsubmit="return confirm('Kirim lamaran untuk posisi {{ addslashes($job->title) }}?')">
                                            @csrf
                                            <button
                                                class="w-full sm:w-auto px-5 py-2.5 sm:py-2 rounded-full bg-primary-container hover:bg-primary text-white text-xs font-semibold transition-all shadow-xs text-center"
                                                type="submit">
                                                Lamar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div
                        class="flex flex-col items-center text-center gap-2 py-12 sm:py-16 px-4 rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
                        <span class="material-symbols-outlined text-[36px] text-slate-400">work_off</span>
                        <p class="text-sm font-bold text-ink">Belum Ada Lowongan</p>
                        <p class="text-xs text-muted max-w-sm">
                            @if (request()->hasAny(['q', 'bidang', 'waktu', 'kontrak', 'wage_range']))
                                Tidak ada lowongan yang cocok dengan pencarian atau filtermu. Coba ubah kata kunci atau reset
                                filter.
                            @else
                                Lowongan dari perusahaan mitra akan muncul di sini setelah mereka memasangnya.
                            @endif
                        </p>
                    </div>
                @endforelse

                @if ($jobs->hasPages())
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 px-1">
                        <span class="text-xs text-muted text-center sm:text-left">
                            Menampilkan {{ $jobs->firstItem() }}-{{ $jobs->lastItem() }} dari {{ $jobs->total() }} lowongan
                        </span>
                        <div class="max-w-full overflow-x-auto">
                            {{ $jobs->onEachSide(1)->links() }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Backdrop Drawer Filter (Mobile & Tablet) -->
            <div id="filter-backdrop" onclick="toggleFilterDrawer(false)"
                class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] z-40 hidden lg:hidden transition-opacity"></div>

            <!-- Panel Filter (Slide-over drawer di < lg, Sticky sidebar di lg+) -->
            <aside id="filter-drawer" aria-label="Filter Lowongan"
                class="fixed inset-y-0 right-0 z-50 w-full max-w-sm bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-out overflow-y-auto p-5 flex flex-col gap-6
                           lg:static lg:inset-auto lg:z-auto lg:w-auto lg:max-w-none lg:translate-x-0 lg:overflow-visible lg:col-span-4 lg:rounded-2xl lg:border lg:border-slate-200/80 lg:shadow-xs lg:p-6 lg:sticky lg:top-20">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-primary">tune</span>
                        <h3 class="font-heading font-bold text-ink">Filter</h3>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('mabu.lowongan.search') }}"
                            class="text-xs text-primary font-semibold transition-colors flex items-center gap-1 py-1 px-2.5 rounded-lg hover:bg-surface-container-low">
                            <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                            <span>Reset</span>
                        </a>
                        <button type="button" onclick="toggleFilterDrawer(false)" aria-label="Tutup Filter"
                            class="lg:hidden w-8 h-8 rounded-lg flex items-center justify-center text-muted hover:text-ink hover:bg-slate-100 transition-colors">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>
                    </div>
                </div>

                <!-- Bidang Pekerjaan -->
                <div class="flex flex-col gap-3">
                    <span class="text-[11px] uppercase tracking-wider text-outline font-bold">Bidang Pekerjaan</span>
                    <div class="flex flex-col gap-2.5">
                        <label class="flex items-center justify-between cursor-pointer group py-0.5">
                            <div class="flex items-center gap-3">
                                <input form="lowongan-form" name="bidang[]" value="f-b"
                                    class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                    onchange="this.form.requestSubmit()" @checked(in_array('f-b', (array) request('bidang')))>
                                <span class="text-sm text-ink group-hover:text-primary transition-colors">F&amp;B &amp;
                                    Barista</span>
                            </div>
                            <span
                                class="text-[11px] text-outline px-2 py-0.5 rounded-full bg-surface-container-low">{{ $counts['f-b'] ?? 0 }}</span>
                        </label>

                        <label class="flex items-center justify-between cursor-pointer group py-0.5">
                            <div class="flex items-center gap-3">
                                <input form="lowongan-form" name="bidang[]" value="admin-operasional"
                                    class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                    onchange="this.form.requestSubmit()" @checked(in_array('admin-operasional', (array) request('bidang')))>
                                <span class="text-sm text-ink group-hover:text-primary transition-colors">Admin &amp;
                                    Operasional</span>
                            </div>
                            <span
                                class="text-[11px] text-outline px-2 py-0.5 rounded-full bg-surface-container-low">{{ $counts['admin-operasional'] ?? 0 }}</span>
                        </label>

                        <label class="flex items-center justify-between cursor-pointer group py-0.5">
                            <div class="flex items-center gap-3">
                                <input form="lowongan-form" name="bidang[]" value="kasir-retail"
                                    class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                    onchange="this.form.requestSubmit()" @checked(in_array('kasir-retail', (array) request('bidang')))>
                                <span class="text-sm text-ink group-hover:text-primary transition-colors">Kasir &amp;
                                    Retail</span>
                            </div>
                            <span
                                class="text-[11px] text-outline px-2 py-0.5 rounded-full bg-surface-container-low">{{ $counts['kasir-retail'] ?? 0 }}</span>
                        </label>

                        <label class="flex items-center justify-between cursor-pointer group py-0.5">
                            <div class="flex items-center gap-3">
                                <input form="lowongan-form" name="bidang[]" value="tutor-edukasi"
                                    class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                    onchange="this.form.requestSubmit()" @checked(in_array('tutor-edukasi', (array) request('bidang')))>
                                <span class="text-sm text-ink group-hover:text-primary transition-colors">Tutor &amp;
                                    Edukasi</span>
                            </div>
                            <span
                                class="text-[11px] text-outline px-2 py-0.5 rounded-full bg-surface-container-low">{{ $counts['tutor-edukasi'] ?? 0 }}</span>
                        </label>

                        <label class="flex items-center justify-between cursor-pointer group py-0.5">
                            <div class="flex items-center gap-3">
                                <input form="lowongan-form" name="bidang[]" value="desain-media"
                                    class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                    onchange="this.form.requestSubmit()" @checked(in_array('desain-media', (array) request('bidang')))>
                                <span class="text-sm text-ink group-hover:text-primary transition-colors">Desain &amp;
                                    Media</span>
                            </div>
                            <span
                                class="text-[11px] text-outline px-2 py-0.5 rounded-full bg-surface-container-low">{{ $counts['desain-media'] ?? 0 }}</span>
                        </label>
                    </div>
                </div>

                <div class="h-px w-full bg-slate-100"></div>

                <!-- Waktu & Jadwal Kuliah -->
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] uppercase tracking-wider text-outline font-bold">Waktu &amp; Jadwal
                            Kuliah</span>
                        <span class="text-[11px] text-tertiary-container font-bold">Sinkron KRS</span>
                    </div>
                    <div class="flex flex-col gap-2.5">
                        <label class="flex items-center gap-3 cursor-pointer group py-0.5">
                            <input form="lowongan-form" name="waktu[]" value="sore"
                                class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                onchange="this.form.requestSubmit()" @checked(in_array('sore', (array) request('waktu')))>
                            <span class="text-sm text-ink group-hover:text-primary transition-colors">Shift Sore
                                (17:00+)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group py-0.5">
                            <input form="lowongan-form" name="waktu[]" value="akhir-pekan"
                                class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                onchange="this.form.requestSubmit()" @checked(in_array('akhir-pekan', (array) request('waktu')))>
                            <span class="text-sm text-ink group-hover:text-primary transition-colors">Akhir Pekan (Sabtu -
                                Minggu)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group py-0.5">
                            <input form="lowongan-form" name="waktu[]" value="pagi"
                                class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                onchange="this.form.requestSubmit()" @checked(in_array('pagi', (array) request('waktu')))>
                            <span class="text-sm text-ink group-hover:text-primary transition-colors">Pagi (Sebelum
                                Kelas)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group py-0.5">
                            <input form="lowongan-form" name="waktu[]" value="fleksibel"
                                class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                onchange="this.form.requestSubmit()" @checked(in_array('fleksibel', (array) request('waktu')))>
                            <span class="text-sm text-ink group-hover:text-primary transition-colors">Fleksibel / Jam
                                Bebas</span>
                        </label>
                    </div>
                </div>

                <div class="h-px w-full bg-slate-100"></div>

                <!-- Tipe Kontrak -->
                <div class="flex flex-col gap-3">
                    <span class="text-[11px] uppercase tracking-wider text-outline font-bold">Tipe Kontrak</span>
                    <div class="flex flex-col gap-2.5">
                        <label class="flex items-center gap-3 cursor-pointer group py-0.5">
                            <input form="lowongan-form" name="kontrak[]" value="part-time"
                                class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                onchange="this.form.requestSubmit()" @checked(in_array('part-time', (array) request('kontrak')))>
                            <span class="text-sm text-ink group-hover:text-primary transition-colors">Paruh Waktu
                                (Part-Time)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group py-0.5">
                            <input form="lowongan-form" name="kontrak[]" value="harian"
                                class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                onchange="this.form.requestSubmit()" @checked(in_array('harian', (array) request('kontrak')))>
                            <span class="text-sm text-ink group-hover:text-primary transition-colors">Harian / Kasual
                                Event</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group py-0.5">
                            <input form="lowongan-form" name="kontrak[]" value="magang"
                                class="w-4 h-4 rounded focus:ring-0 cursor-pointer accent-primary" type="checkbox"
                                onchange="this.form.requestSubmit()" @checked(in_array('magang', (array) request('kontrak')))>
                            <span class="text-sm text-ink group-hover:text-primary transition-colors">Magang UMKM</span>
                        </label>
                    </div>
                </div>

                <div class="h-px w-full bg-slate-100"></div>

                <!-- Kisaran Upah -->
                <div class="flex flex-col gap-3">
                    <span class="text-[11px] uppercase tracking-wider text-outline font-bold">Kisaran Upah / Shift</span>
                    <div class="flex flex-col gap-2.5">
                        <label class="flex items-center gap-3 cursor-pointer py-0.5">
                            <input form="lowongan-form" name="wage_range" value="semua"
                                class="w-4 h-4 focus:ring-0 cursor-pointer accent-primary" type="radio"
                                onchange="this.form.requestSubmit()" @checked(request('wage_range', 'semua') === 'semua')>
                            <span class="text-sm text-ink">Semua Besaran</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer py-0.5">
                            <input form="lowongan-form" name="wage_range" value="80-150"
                                class="w-4 h-4 focus:ring-0 cursor-pointer accent-primary" type="radio"
                                onchange="this.form.requestSubmit()" @checked(request('wage_range', 'semua') === '80-150')>
                            <span class="text-sm text-ink">Rp 80.000 - Rp 150.000</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer py-0.5">
                            <input form="lowongan-form" name="wage_range" value="150+"
                                class="w-4 h-4 focus:ring-0 cursor-pointer accent-primary" type="radio"
                                onchange="this.form.requestSubmit()" @checked(request('wage_range', 'semua') === '150+')>
                            <span class="text-sm text-ink">&gt; Rp 150.000 / shift</span>
                        </label>
                    </div>
                </div>

                <div class="h-px w-full bg-slate-100"></div>

                <!-- Radius dari Kampus ITS -->
                <div class="flex flex-col gap-3">
                    <span class="text-[11px] uppercase tracking-wider text-outline font-bold">Radius dari Kampus ITS</span>
                    <div class="grid grid-cols-3 gap-2">
                        <button
                            class="py-2 px-2.5 rounded-lg bg-surface-container-high text-primary text-[11px] font-bold text-center"
                            type="button">&lt; 2 km</button>
                        <button
                            class="py-2 px-2.5 rounded-lg bg-surface-container-low text-muted text-[11px] font-semibold text-center hover:bg-surface-container-high transition-colors"
                            type="button">&lt; 5 km</button>
                        <button
                            class="py-2 px-2.5 rounded-lg bg-surface-container-low text-muted text-[11px] font-semibold text-center hover:bg-surface-container-high transition-colors"
                            type="button">Semua</button>
                    </div>
                </div>

                <!-- Tips -->
                <div class="p-4 rounded-xl bg-surface-container-low flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">tips_and_updates</span>
                    <div class="flex flex-col">
                        <span class="text-[11px] text-ink font-semibold">Tips Mahasiswa MABU</span>
                        <span class="text-xs text-muted mt-1 leading-normal">Pilihlah pekerjaan berjarak &lt; 2 km agar
                            hemat bensin dan waktu transit kuliah.</span>
                    </div>
                </div>

                <!-- Tombol Terapkan di Mobile Drawer -->
                <div class="lg:hidden sticky bottom-0 bg-white pt-3 pb-1 border-t border-slate-100 mt-auto">
                    <button type="button" onclick="toggleFilterDrawer(false)"
                        class="w-full py-2.5 rounded-xl bg-primary-container hover:bg-primary text-white text-xs font-semibold transition-colors">
                        Tampilkan {{ $jobs->total() }} Lowongan
                    </button>
                </div>
            </aside>
        </div>
    </div>

    <script>
        function toggleFilterDrawer(open) {
            const drawer = document.getElementById('filter-drawer');
            const backdrop = document.getElementById('filter-backdrop');
            if (!drawer || !backdrop) return;

            if (open) {
                backdrop.classList.remove('hidden');
                drawer.classList.remove('translate-x-full');
                document.body.classList.add('overflow-hidden');
            } else {
                backdrop.classList.add('hidden');
                drawer.classList.add('translate-x-full');
                document.body.classList.remove('overflow-hidden');
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') toggleFilterDrawer(false);
        });
    </script>
@endsection
