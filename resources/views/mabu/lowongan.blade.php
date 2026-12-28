@extends('layouts.user.mabu')
@section('title', 'Cari Lowongan Kerja - MABU')
@section('content')
    @php
        $provinceOptions = collect($provinces ?? [])
            ->mapWithKeys(fn($label, $key) => [is_int($key) ? $label : $key => $label])
            ->all();

        $cityOptions = collect($cities ?? [])
            ->mapWithKeys(fn($label, $key) => [is_int($key) ? $label : $key => $label])
            ->all();

        $districtOptions = collect($districts ?? ($kecamatans ?? []))
            ->mapWithKeys(fn($label, $key) => [is_int($key) ? $label : $key => $label])
            ->all();

        $villageOptions = collect($villages ?? ($desas ?? []))
            ->mapWithKeys(fn($label, $key) => [is_int($key) ? $label : $key => $label])
            ->all();

        $selectedLocationLabel = collect([
            $villageOptions[request('desa')] ?? request('desa'),
            $districtOptions[request('kecamatan')] ?? request('kecamatan'),
            $cityOptions[request('kota')] ?? request('kota'),
            $provinceOptions[request('provinsi')] ?? request('provinsi'),
        ])->filter()->implode(', ');

        $hasLocationFilter =
            filled(request('provinsi')) ||
            filled(request('kota')) ||
            filled(request('kecamatan')) ||
            filled(request('desa')) ||
            (filled(request('lat')) && filled(request('lng')));

        $hasWageFilter = filled(request('wage_max')) && (int) request('wage_max') > 0;

        $wageSliderMax = 500000;
        $wageSliderVal = $hasWageFilter ? min($wageSliderMax, (int) request('wage_max')) : 0;

        $activeFilterCount =
            count((array) request('bidang', [])) +
            count((array) request('waktu', [])) +
            count((array) request('kontrak', [])) +
            ($hasWageFilter ? 1 : 0) +
            ($hasLocationFilter ? 1 : 0) +
            (filled(request('radius')) && request('radius') !== 'semua' ? 1 : 0);
    @endphp

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    @push('styles')
        <style>
            .wage-range-input {
                -webkit-appearance: none;
                appearance: none;
                background: transparent;
                cursor: pointer;
            }

            .wage-range-input::-webkit-slider-thumb {
                -webkit-appearance: none;
                appearance: none;
                width: 18px;
                height: 18px;
                border-radius: 9999px;
                background: #ffffff;
                border: 2.5px solid #2563eb;
                box-shadow: 0 1px 3px rgba(15, 23, 42, 0.18);
                cursor: pointer;
                transition: transform 0.15s ease, border-color 0.15s ease;
            }

            .wage-range-input::-webkit-slider-thumb:hover {
                transform: scale(1.1);
                border-color: #004ac6;
            }

            .wage-range-input:focus-visible::-webkit-slider-thumb {
                outline: 2px solid #004ac6;
                outline-offset: 2px;
            }

            .wage-range-input::-moz-range-thumb {
                width: 18px;
                height: 18px;
                border-radius: 9999px;
                background: #ffffff;
                border: 2.5px solid #2563eb;
                box-shadow: 0 1px 3px rgba(15, 23, 42, 0.18);
                cursor: pointer;
                transition: transform 0.15s ease, border-color 0.15s ease;
            }

            .wage-range-input::-moz-range-thumb:hover {
                transform: scale(1.1);
                border-color: #004ac6;
            }
        </style>
    @endpush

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
            <div
                class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-emerald-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-rose-600">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Search Bar -->
        <form id="lowongan-form" method="GET" action="{{ route('mabu.lowongan.search') }}"
            class="bg-white p-3 sm:p-2.5 rounded-2xl border border-slate-200/80 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3">
            <!-- Hidden inputs lokasi untuk dikirim ke backend -->
            <input type="hidden" id="input-provinsi" name="provinsi" value="{{ request('provinsi') }}">
            <input type="hidden" id="input-kota" name="kota" value="{{ request('kota') }}">
            <input type="hidden" id="input-kecamatan" name="kecamatan" value="{{ request('kecamatan') }}">
            <input type="hidden" id="input-desa" name="desa" value="{{ request('desa') }}">
            <input type="hidden" id="input-lat" name="lat" value="{{ request('lat') }}">
            <input type="hidden" id="input-lng" name="lng" value="{{ request('lng') }}">
            <input type="hidden" id="radius-input" name="radius" value="{{ request('radius', '') }}">

            <div class="flex items-center gap-2.5 sm:gap-3 px-2 sm:pl-3 sm:pr-2 w-full flex-1 min-w-0">
                <span class="material-symbols-outlined text-outline text-[20px] sm:text-[22px] shrink-0">search</span>
                <input id="job-search-input" name="q" value="{{ request('q') }}"
                    class="w-full min-w-0 bg-transparent border-0 outline-none text-sm text-ink placeholder:text-outline focus:ring-0 py-1.5 sm:py-0"
                    placeholder="Cari posisi" type="text">
            </div>
            <button
                class="w-full sm:w-auto px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl bg-primary-container hover:bg-primary text-white text-sm font-semibold transition-all flex items-center justify-center gap-2 shrink-0"
                type="submit">
                <span>Cari Pekerjaan</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </form>

        <!-- Bar Jumlah Hasil & Tombol Filter Mobile -->
        <div class="flex items-center justify-between gap-3 px-1">
            <div class="flex items-center gap-1.5 text-sm text-muted">
                <span class="font-heading font-extrabold text-ink">{{ $jobs->total() }}</span>
                <span>lowongan ditemukan</span>
            </div>

            <!-- Tombol Buka Drawer Filter (Hanya tampil di < lg) -->
            <button type="button" onclick="toggleFilterDrawer(true)"
                class="lg:hidden inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white border border-slate-200/80 text-ink text-xs font-semibold hover:border-slate-300 transition-colors">
                <span class="material-symbols-outlined text-[16px] text-ink">tune</span>
                <span>Filter</span>
                @if ($activeFilterCount > 0)
                    <span class="ml-0.5 px-1.5 py-0.2 rounded-full bg-primary text-white text-[10px] font-bold">
                        {{ $activeFilterCount }}
                    </span>
                @endif
            </button>
        </div>

        <!-- Grid: hasil + filter -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Kolom hasil -->
            <div class="lg:col-span-8 flex flex-col gap-4 min-w-0">
                @forelse ($jobs as $job)
                    <article
                        class="group bg-white rounded-2xl border border-slate-200/80 hover:border-primary/40 transition-all duration-200 overflow-hidden">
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
                                        class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl font-heading font-bold text-sm sm:text-base flex items-center justify-center shrink-0 bg-surface-container-high text-primary">
                                        {{ $job->initials }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('mabu.lowongan.detail', $job) }}" class="block">
                                            <h2
                                                class="font-heading font-bold text-sm sm:text-base text-ink group-hover:text-primary transition-colors line-clamp-2 sm:truncate">
                                                {{ $job->title }}
                                            </h2>
                                            <p
                                                class="text-xs text-muted hover:text-primary transition-colors truncate mt-0.5 sm:mt-1">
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
                                        class="w-10 h-10 sm:w-9 sm:h-9 rounded-full border border-slate-200/80 sm:border-transparent flex items-center justify-center text-outline hover:text-primary hover:bg-surface-container-low transition-colors shrink-0"
                                        title="Simpan Lowongan" type="button">
                                        <span class="material-symbols-outlined text-[18px]">bookmark</span>
                                    </button>
                                    @if (in_array($job->id, $appliedJobIds ?? [], true))
                                        <span
                                            class="flex-1 sm:flex-initial px-5 py-2.5 sm:py-2 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold text-center">
                                            Sudah Dilamar
                                        </span>
                                    @else
                                        <form method="POST" action="{{ route('mabu.lowongan.lamar', $job) }}"
                                            class="flex-1 sm:flex-initial"
                                            onsubmit="return confirm('Kirim lamaran untuk posisi {{ addslashes($job->title) }}?')">
                                            @csrf
                                            <button
                                                class="w-full sm:w-auto px-5 py-2.5 sm:py-2 rounded-full bg-primary-container hover:bg-primary text-white text-xs font-semibold transition-all text-center"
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
                        class="flex flex-col items-center text-center gap-2 py-12 sm:py-16 px-4 rounded-2xl border border-slate-200/80 bg-white">
                        <span class="material-symbols-outlined text-[36px] text-slate-400">work_off</span>
                        <p class="text-sm font-bold text-ink">Belum Ada Lowongan</p>
                        <p class="text-xs text-muted max-w-sm">
                            @if (request()->hasAny(['q', 'bidang', 'waktu', 'kontrak', 'wage_max', 'provinsi', 'kota', 'kecamatan', 'desa', 'lat', 'lng', 'radius']))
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
                            Menampilkan {{ $jobs->firstItem() }}-{{ $jobs->lastItem() }} dari {{ $jobs->total() }}
                            lowongan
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

            <!-- Panel Filter (Tanpa shadow) -->
            <aside id="filter-drawer" aria-label="Filter Lowongan"
                class="fixed inset-y-0 right-0 z-50 w-full max-w-sm bg-white border-l border-slate-200/80 shadow-none transform translate-x-full transition-transform duration-300 ease-out overflow-y-auto p-5 flex flex-col gap-6
                                       lg:static lg:inset-auto lg:z-auto lg:w-auto lg:max-w-none lg:translate-x-0 lg:overflow-visible lg:col-span-4 lg:rounded-2xl lg:border lg:border-slate-200/80 lg:shadow-none lg:p-6 lg:sticky lg:top-20">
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

                <!-- Lokasi / Wilayah (Netral tanpa warna biru) -->
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] uppercase tracking-wider text-outline font-bold">Lokasi / Wilayah</span>
                        @if ($hasLocationFilter)
                            <button type="button" onclick="resetLocationFilter(true)"
                                class="text-[11px] text-muted hover:text-ink font-semibold hover:underline">
                                Reset
                            </button>
                        @endif
                    </div>

                    <button type="button" id="location-modal-trigger" onclick="openLocationModal()"
                        class="w-full min-h-[44px] p-3 rounded-xl border border-slate-200/80 hover:border-slate-300 bg-white hover:bg-slate-50 text-left transition-colors flex items-center justify-between gap-2.5 cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="material-symbols-outlined text-[18px] text-slate-600 shrink-0"
                                aria-hidden="true">location_on</span>
                            <div class="min-w-0">
                                <span class="block text-xs font-semibold text-ink truncate">
                                    {{ $selectedLocationLabel ?: ($hasLocationFilter ? 'Titik Peta Dipilih' : 'Semua Lokasi') }}
                                </span>
                                <span class="block text-[11px] text-slate-600 truncate">
                                    {{ $hasLocationFilter ? 'Klik untuk ubah wilayah atau pin peta' : 'Pilih provinsi, kota, kecamatan & desa' }}
                                </span>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-slate-600 shrink-0"
                            aria-hidden="true">chevron_right</span>
                    </button>
                </div>

                <div class="h-px w-full bg-slate-100"></div>

                <!-- Waktu -->
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] uppercase tracking-wider text-outline font-bold">Waktu</span>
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

                <!-- Tipe Pekerjaan -->
                <div class="flex flex-col gap-3">
                    <span class="text-[11px] uppercase tracking-wider text-outline font-bold">Tipe Pekerjaan</span>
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

                <!-- Kisaran Gaji (Slider Saja) -->
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <label for="wage-slider" class="text-[11px] uppercase tracking-wider text-outline font-bold">Kisaran Gaji</label>
                        @if ($hasWageFilter)
                            <button type="button" onclick="resetWageFilter(true)"
                                class="text-[11px] text-muted hover:text-ink font-semibold hover:underline cursor-pointer">
                                Reset
                            </button>
                        @endif
                    </div>

                    <div class="flex items-center justify-between text-xs font-semibold text-ink">
                        <span id="wage-slider-label">
                            @if ($wageSliderVal > 0)
                                Hingga Rp {{ number_format($wageSliderVal, 0, ',', '.') }}
                            @else
                                Semua Besaran
                            @endif
                        </span>
                    </div>

                    <input form="lowongan-form" id="wage-max-input" name="wage_max" type="hidden"
                        value="{{ $hasWageFilter ? $wageSliderVal : '' }}">

                    <!-- Slide Bar Kisaran Gaji (kiri ke kanan) -->
                    <div class="flex flex-col gap-2">
                        <div class="relative h-6 flex items-center">
                            <div class="w-full h-1.5 rounded-full bg-slate-200 relative overflow-hidden">
                                <div id="wage-slider-fill"
                                    class="absolute left-0 top-0 bottom-0 bg-primary-container rounded-full"
                                    style="width: {{ min(100, ($wageSliderVal / $wageSliderMax) * 100) }}%;">
                                </div>
                            </div>
                            <input id="wage-slider" type="range" min="0" max="{{ $wageSliderMax }}" step="5000"
                                value="{{ $wageSliderVal }}"
                                oninput="updateWageSliderUI()"
                                onchange="submitWageSlider()"
                                aria-label="Kisaran gaji maksimal per shift"
                                class="wage-range-input absolute inset-0 z-10 w-full h-6 m-0">
                        </div>
                        <div class="flex items-center justify-between text-[11px] font-medium text-slate-500">
                            <span>Rp 0</span>
                            <span>Rp 500.000</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Terapkan di Mobile Drawer -->
                <div class="lg:hidden sticky bottom-0 bg-white pt-3 pb-1 border-t border-slate-100 mt-auto">
                    <button type="button" onclick="toggleFilterDrawer(false)"
                        class="w-full py-2.5 rounded-xl bg-ink hover:bg-slate-800 text-white text-xs font-semibold transition-colors">
                        Tampilkan {{ $jobs->total() }} Lowongan
                    </button>
                </div>
            </aside>
        </div>
    </div>

    <!-- Popup UI: Pilih Lokasi & Peta Interaktif -->
    <div id="location-modal" role="dialog" aria-modal="true" aria-labelledby="location-modal-title"
        class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/50 backdrop-blur-xs hidden">
        <div
            class="bg-white w-full max-w-3xl rounded-t-2xl sm:rounded-2xl shadow-2xl border border-slate-200/80 overflow-hidden flex flex-col max-h-[92vh] sm:max-h-[90vh]">
            <!-- Header Popup -->
            <div
                class="px-4 py-4 sm:px-6 sm:py-5 border-b border-slate-100 flex items-start justify-between gap-3 bg-slate-50/70 shrink-0">
                <div class="flex items-start gap-3 min-w-0">
                    <div
                        class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200/80 text-ink flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">location_on</span>
                    </div>
                    <div class="min-w-0">
                        <h2 id="location-modal-title"
                            class="font-heading font-bold text-base sm:text-lg text-ink leading-snug">
                            Pilih Lokasi Pekerjaan
                        </h2>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Tentukan provinsi, kota, kecamatan, desa, atau tandai titik lokasi langsung pada peta.
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeLocationModal(true)" aria-label="Tutup Popup Lokasi"
                    class="min-w-[44px] min-h-[44px] -mr-2 -mt-1 inline-flex items-center justify-center text-slate-600 hover:text-ink hover:bg-slate-200/60 rounded-lg transition-colors shrink-0 cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                </button>
            </div>

            <!-- Body Popup: Form Wilayah + Maps -->
            <div class="p-4 sm:p-6 overflow-y-auto grid grid-cols-1 md:grid-cols-12 gap-5 items-stretch">
                <!-- Kolom Kiri: Field Provinsi, Kota, Kecamatan & Desa -->
                <div class="md:col-span-5 flex flex-col gap-3.5">
                    <div class="flex flex-col gap-1.5">
                        <label for="modal-provinsi" class="text-xs font-semibold text-slate-700">Provinsi</label>
                        <div class="relative">
                            <select id="modal-provinsi" style="background-image: none;"
                                class="w-full min-h-[44px] px-3.5 py-2.5 pr-10 rounded-xl bg-slate-50 bg-none border border-slate-200/80 text-xs sm:text-sm text-ink font-medium focus:bg-white focus:border-slate-400 focus:ring-2 focus:ring-slate-200/60 outline-none appearance-none cursor-pointer transition">
                                <option value="">Semua Provinsi</option>
                                @foreach ($provinceOptions as $val => $label)
                                    <option value="{{ $val }}" @selected((string) request('provinsi') === (string) $val)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <span
                                class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[20px] leading-none text-slate-600 pointer-events-none select-none"
                                aria-hidden="true">expand_more</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="modal-kota" class="text-xs font-semibold text-slate-700">Kota / Kabupaten</label>
                        <div class="relative">
                            <select id="modal-kota" style="background-image: none;"
                                class="w-full min-h-[44px] px-3.5 py-2.5 pr-10 rounded-xl bg-slate-50 bg-none border border-slate-200/80 text-xs sm:text-sm text-ink font-medium focus:bg-white focus:border-slate-400 focus:ring-2 focus:ring-slate-200/60 outline-none appearance-none cursor-pointer transition">
                                <option value="">Semua Kota / Kabupaten</option>
                                @foreach ($cityOptions as $val => $label)
                                    <option value="{{ $val }}" @selected((string) request('kota') === (string) $val)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <span
                                class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[20px] leading-none text-slate-600 pointer-events-none select-none"
                                aria-hidden="true">expand_more</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="modal-kecamatan" class="text-xs font-semibold text-slate-700">Kecamatan</label>
                        <div class="relative">
                            <select id="modal-kecamatan" style="background-image: none;"
                                class="w-full min-h-[44px] px-3.5 py-2.5 pr-10 rounded-xl bg-slate-50 bg-none border border-slate-200/80 text-xs sm:text-sm text-ink font-medium focus:bg-white focus:border-slate-400 focus:ring-2 focus:ring-slate-200/60 outline-none appearance-none cursor-pointer transition">
                                <option value="">Semua Kecamatan</option>
                                @foreach ($districtOptions as $val => $label)
                                    <option value="{{ $val }}" @selected((string) request('kecamatan') === (string) $val)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <span
                                class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[20px] leading-none text-slate-600 pointer-events-none select-none"
                                aria-hidden="true">expand_more</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="modal-desa" class="text-xs font-semibold text-slate-700">Desa / Kelurahan</label>
                        <div class="relative">
                            <select id="modal-desa" style="background-image: none;"
                                class="w-full min-h-[44px] px-3.5 py-2.5 pr-10 rounded-xl bg-slate-50 bg-none border border-slate-200/80 text-xs sm:text-sm text-ink font-medium focus:bg-white focus:border-slate-400 focus:ring-2 focus:ring-slate-200/60 outline-none appearance-none cursor-pointer transition">
                                <option value="">Semua Desa / Kelurahan</option>
                                @foreach ($villageOptions as $val => $label)
                                    <option value="{{ $val }}" @selected((string) request('desa') === (string) $val)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <span
                                class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[20px] leading-none text-slate-600 pointer-events-none select-none"
                                aria-hidden="true">expand_more</span>
                        </div>
                    </div>

                    <button type="button" onclick="useCurrentGeolocation()"
                        class="mt-auto w-full min-h-[44px] py-2.5 px-3.5 rounded-xl border border-slate-200/80 hover:border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-ink transition-colors flex items-center justify-center gap-2 cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <span class="material-symbols-outlined text-[18px] text-ink" aria-hidden="true">my_location</span>
                        <span>Gunakan Lokasi Saat Ini</span>
                    </button>
                </div>

                <!-- Kolom Kanan: Preview & Pin Maps -->
                <div class="md:col-span-7 flex flex-col gap-2 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-700">Tampilan Peta</span>
                        <span id="map-coord-badge" class="text-[11px] text-slate-600 font-medium">
                            @if (filled(request('lat')) && filled(request('lng')))
                                {{ number_format((float) request('lat'), 5) }}, {{ number_format((float) request('lng'), 5) }}
                            @else
                                Klik pada peta untuk menandai titik
                            @endif
                        </span>
                    </div>

                    <div
                        class="relative w-full h-56 sm:h-64 md:h-full md:min-h-[300px] rounded-xl border border-slate-200/80 overflow-hidden bg-slate-100">
                        <div id="location-map" class="w-full h-full z-0"></div>
                    </div>
                </div>
            </div>

            <!-- Footer Popup -->
            <div
                class="px-4 py-3.5 sm:px-6 sm:py-4 border-t border-slate-100 bg-slate-50/80 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-2.5 shrink-0">
                <button type="button" onclick="resetLocationFilter(false)"
                    class="w-full sm:w-auto min-h-[44px] px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-ink hover:bg-slate-200/60 transition-colors text-center cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    Reset Lokasi
                </button>

                <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2">
                    <button type="button" onclick="closeLocationModal(true)"
                        class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 sm:py-2 rounded-xl border border-slate-200/80 bg-white text-ink font-semibold text-xs hover:bg-slate-100 transition-colors cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        Batal
                    </button>
                    <button type="button" onclick="applyLocationFilter()"
                        class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-1.5 px-5 py-2.5 sm:py-2 rounded-xl bg-primary-container hover:bg-primary text-white font-semibold text-xs transition-colors cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check</span>
                        <span>Terapkan Lokasi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        let locationMap = null;
        let locationMarker = null;

        const WAGE_SLIDER_MAX = {{ $wageSliderMax }};

        function updateWageSliderUI() {
            const slider = document.getElementById('wage-slider');
            const fillBar = document.getElementById('wage-slider-fill');
            const label = document.getElementById('wage-slider-label');
            const inputMax = document.getElementById('wage-max-input');
            if (!slider) return;

            const val = Math.max(0, parseInt(slider.value, 10) || 0);
            const pct = Math.max(0, Math.min(100, (val / WAGE_SLIDER_MAX) * 100));

            if (fillBar) fillBar.style.width = `${pct}%`;
            if (inputMax) inputMax.value = val > 0 ? val : '';
            if (label) {
                label.textContent = val > 0
                    ? `Hingga Rp ${val.toLocaleString('id-ID')}`
                    : 'Semua Besaran';
            }
        }

        function submitWageSlider() {
            updateWageSliderUI();
            document.getElementById('lowongan-form')?.requestSubmit();
        }

        function resetWageFilter(submitImmediately = false) {
            const slider = document.getElementById('wage-slider');
            if (slider) slider.value = 0;
            updateWageSliderUI();

            if (submitImmediately) {
                document.getElementById('lowongan-form')?.requestSubmit();
            }
        }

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

        function initLocationMap() {
            const mapContainer = document.getElementById('location-map');
            if (!mapContainer || typeof L === 'undefined') return;

            const savedLat = parseFloat(document.getElementById('input-lat')?.value);
            const savedLng = parseFloat(document.getElementById('input-lng')?.value);
            const hasSavedCoords = !Number.isNaN(savedLat) && !Number.isNaN(savedLng);

            const defaultCenter = hasSavedCoords ? [savedLat, savedLng] : [-2.5489, 118.0149];
            const defaultZoom = hasSavedCoords ? 14 : 5;

            if (!locationMap) {
                locationMap = L.map('location-map').setView(defaultCenter, defaultZoom);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(locationMap);

                if (hasSavedCoords) {
                    setMapPin(savedLat, savedLng, false);
                }

                locationMap.on('click', function (e) {
                    setMapPin(e.latlng.lat, e.latlng.lng, false);
                });
            }

            setTimeout(() => {
                locationMap.invalidateSize();
            }, 120);
        }

        function setMapPin(lat, lng, centerMap = true) {
            if (!locationMap) return;

            if (!locationMarker) {
                locationMarker = L.marker([lat, lng], { draggable: true }).addTo(locationMap);
                locationMarker.on('dragend', function (e) {
                    const pos = e.target.getLatLng();
                    updateTempCoords(pos.lat, pos.lng);
                });
            } else {
                locationMarker.setLatLng([lat, lng]);
            }

            if (centerMap) {
                locationMap.setView([lat, lng], 14);
            }

            updateTempCoords(lat, lng);
        }

        function updateTempCoords(lat, lng) {
            const modal = document.getElementById('location-modal');
            const badge = document.getElementById('map-coord-badge');
            if (modal) {
                modal.dataset.tempLat = lat.toFixed(6);
                modal.dataset.tempLng = lng.toFixed(6);
            }
            if (badge) {
                badge.textContent = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            }
        }

        function openLocationModal() {
            const modal = document.getElementById('location-modal');
            if (!modal) return;

            modal.dataset.tempLat = document.getElementById('input-lat')?.value || '';
            modal.dataset.tempLng = document.getElementById('input-lng')?.value || '';

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            initLocationMap();
        }

        function closeLocationModal(restoreFocus = false) {
            const modal = document.getElementById('location-modal');
            if (!modal) return;

            if (!modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                if (restoreFocus) {
                    document.getElementById('location-modal-trigger')?.focus();
                }
            }
        }

        function useCurrentGeolocation() {
            const badge = document.getElementById('map-coord-badge');
            if (!navigator.geolocation) {
                if (badge) badge.textContent = 'Browser tidak mendukung GPS';
                return;
            }

            if (badge) badge.textContent = 'Mendeteksi lokasi...';

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    initLocationMap();
                    setMapPin(position.coords.latitude, position.coords.longitude, true);
                },
                function () {
                    if (badge) badge.textContent = 'Izin lokasi ditolak / tidak tersedia';
                },
                { enableHighAccuracy: true, timeout: 8000 }
            );
        }

        function applyLocationFilter() {
            const modal = document.getElementById('location-modal');
            const form = document.getElementById('lowongan-form');

            document.getElementById('input-provinsi').value = document.getElementById('modal-provinsi')?.value || '';
            document.getElementById('input-kota').value = document.getElementById('modal-kota')?.value || '';
            document.getElementById('input-kecamatan').value = document.getElementById('modal-kecamatan')?.value || '';
            document.getElementById('input-desa').value = document.getElementById('modal-desa')?.value || '';
            document.getElementById('input-lat').value = modal?.dataset.tempLat || '';
            document.getElementById('input-lng').value = modal?.dataset.tempLng || '';

            closeLocationModal(false);
            if (form) form.requestSubmit();
        }

        function resetLocationFilter(submitImmediately = false) {
            const modal = document.getElementById('location-modal');
            const badge = document.getElementById('map-coord-badge');

            [
                'modal-provinsi',
                'modal-kota',
                'modal-kecamatan',
                'modal-desa',
                'input-provinsi',
                'input-kota',
                'input-kecamatan',
                'input-desa',
                'input-lat',
                'input-lng',
            ].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = '';
            });

            if (modal) {
                modal.dataset.tempLat = '';
                modal.dataset.tempLng = '';
            }
            if (badge) {
                badge.textContent = 'Klik pada peta untuk menandai titik';
            }
            if (locationMarker && locationMap) {
                locationMap.removeLayer(locationMarker);
                locationMarker = null;
            }

            if (submitImmediately) {
                const form = document.getElementById('lowongan-form');
                if (form) form.requestSubmit();
            } else {
                document.dispatchEvent(new CustomEvent('location:province-changed', {
                    detail: { province: '' }
                }));
            }
        }

        // Event hook untuk backend AJAX cascading dropdown (Provinsi -> Kota -> Kecamatan -> Desa)
        document.getElementById('modal-provinsi')?.addEventListener('change', function (e) {
            document.dispatchEvent(new CustomEvent('location:province-changed', {
                detail: { province: e.target.value }
            }));
        });

        document.getElementById('modal-kota')?.addEventListener('change', function (e) {
            document.dispatchEvent(new CustomEvent('location:city-changed', {
                detail: { city: e.target.value }
            }));
        });

        document.getElementById('modal-kecamatan')?.addEventListener('change', function (e) {
            document.dispatchEvent(new CustomEvent('location:district-changed', {
                detail: { district: e.target.value }
            }));
        });

        document.getElementById('modal-desa')?.addEventListener('change', function (e) {
            document.dispatchEvent(new CustomEvent('location:village-changed', {
                detail: { village: e.target.value }
            }));
        });

        let cityFetchSeq = 0;
        let districtFetchSeq = 0;
        let villageFetchSeq = 0;
        const citiesApiUrl = @js(route('mabu.api.lokasi.kota'));
        const districtsApiUrl = @js(route('mabu.api.lokasi.kecamatan'));
        const villagesApiUrl = @js(route('mabu.api.lokasi.desa'));

        function resetRegionSelect(selectEl, placeholder) {
            if (!selectEl) return;
            selectEl.innerHTML = '';
            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = placeholder;
            selectEl.appendChild(defaultOption);
            selectEl.value = '';
        }

        function populateRegionSelect(selectEl, placeholder, items, previousValue = '') {
            if (!selectEl) return;
            resetRegionSelect(selectEl, placeholder);

            let stillAvailable = false;
            items.forEach((item) => {
                const opt = document.createElement('option');
                opt.value = item.value;
                opt.textContent = item.label;
                if (previousValue !== '' && String(item.value) === String(previousValue)) {
                    opt.selected = true;
                    stillAvailable = true;
                }
                selectEl.appendChild(opt);
            });

            if (!stillAvailable) {
                selectEl.value = '';
            }
        }

        document.addEventListener('location:province-changed', async function (e) {
            const citySelect = document.getElementById('modal-kota');
            const districtSelect = document.getElementById('modal-kecamatan');
            const villageSelect = document.getElementById('modal-desa');
            if (!citySelect) return;

            const province = (e.detail?.province || '').trim();
            const previousCity = citySelect.value;
            const seq = ++cityFetchSeq;
            districtFetchSeq++;
            villageFetchSeq++;

            resetRegionSelect(districtSelect, 'Semua Kecamatan');
            resetRegionSelect(villageSelect, 'Semua Desa / Kelurahan');

            if (province === '') {
                resetRegionSelect(citySelect, 'Semua Kota / Kabupaten');
                return;
            }

            const url = new URL(citiesApiUrl, window.location.origin);
            url.searchParams.set('provinsi', province);

            citySelect.disabled = true;

            try {
                const response = await fetch(url.toString(), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (!response.ok || seq !== cityFetchSeq) return;

                const payload = await response.json();
                const cities = Array.isArray(payload.data) ? payload.data : [];
                populateRegionSelect(citySelect, 'Semua Kota / Kabupaten', cities, previousCity);
            } catch (_) {
                // Biarkan opsi yang sudah ada jika permintaan gagal
            } finally {
                if (seq === cityFetchSeq) {
                    citySelect.disabled = false;
                }
            }
        });

        document.addEventListener('location:city-changed', async function (e) {
            const provinceSelect = document.getElementById('modal-provinsi');
            const districtSelect = document.getElementById('modal-kecamatan');
            const villageSelect = document.getElementById('modal-desa');
            if (!districtSelect) return;

            const city = (e.detail?.city || '').trim();
            const province = (provinceSelect?.value || '').trim();
            const previousDistrict = districtSelect.value;
            const seq = ++districtFetchSeq;
            villageFetchSeq++;

            resetRegionSelect(villageSelect, 'Semua Desa / Kelurahan');

            if (city === '') {
                resetRegionSelect(districtSelect, 'Semua Kecamatan');
                return;
            }

            const url = new URL(districtsApiUrl, window.location.origin);
            url.searchParams.set('kota', city);
            if (province !== '') {
                url.searchParams.set('provinsi', province);
            }

            districtSelect.disabled = true;

            try {
                const response = await fetch(url.toString(), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (!response.ok || seq !== districtFetchSeq) return;

                const payload = await response.json();
                const districts = Array.isArray(payload.data) ? payload.data : [];
                populateRegionSelect(districtSelect, 'Semua Kecamatan', districts, previousDistrict);
            } catch (_) {
                // Biarkan opsi yang sudah ada jika permintaan gagal
            } finally {
                if (seq === districtFetchSeq) {
                    districtSelect.disabled = false;
                }
            }
        });

        document.addEventListener('location:district-changed', async function (e) {
            const provinceSelect = document.getElementById('modal-provinsi');
            const citySelect = document.getElementById('modal-kota');
            const villageSelect = document.getElementById('modal-desa');
            if (!villageSelect) return;

            const district = (e.detail?.district || '').trim();
            const city = (citySelect?.value || '').trim();
            const province = (provinceSelect?.value || '').trim();
            const previousVillage = villageSelect.value;
            const seq = ++villageFetchSeq;

            if (district === '') {
                resetRegionSelect(villageSelect, 'Semua Desa / Kelurahan');
                return;
            }

            const url = new URL(villagesApiUrl, window.location.origin);
            url.searchParams.set('kecamatan', district);
            if (city !== '') {
                url.searchParams.set('kota', city);
            }
            if (province !== '') {
                url.searchParams.set('provinsi', province);
            }

            villageSelect.disabled = true;

            try {
                const response = await fetch(url.toString(), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (!response.ok || seq !== villageFetchSeq) return;

                const payload = await response.json();
                const villages = Array.isArray(payload.data) ? payload.data : [];
                populateRegionSelect(villageSelect, 'Semua Desa / Kelurahan', villages, previousVillage);
            } catch (_) {
                // Biarkan opsi yang sudah ada jika permintaan gagal
            } finally {
                if (seq === villageFetchSeq) {
                    villageSelect.disabled = false;
                }
            }
        });

        // Tutup modal saat klik backdrop luar
        document.getElementById('location-modal')?.addEventListener('click', function (e) {
            if (e.target === this) closeLocationModal(true);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                toggleFilterDrawer(false);
                closeLocationModal(true);
            }
        });
    </script>
@endsection