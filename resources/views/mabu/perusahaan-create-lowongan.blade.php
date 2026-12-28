@extends('layouts.perusahaan.mabu')

@section('title', 'Buat Lowongan Baru - MABU Mitra UMKM')

@section('content')
<div class="w-full flex flex-col gap-space-xl">
    <section class="flex flex-col gap-space-xs">
        <a href="{{ route('perusahaan.lowongan.index') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-brand-700 hover:underline self-start">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Kembali ke Lowongan Saya</span>
        </a>
        <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Buat Lowongan Baru</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Lengkapi detail peran, jadwal shift, dan upah untuk langsung tayang di portal pelamar.</p>
    </section>

    @if ($errors->any())
        <div class="p-space-md rounded-xl bg-rose-50 border border-rose-200 text-rose-800 font-body-sm text-body-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="create-job-form" method="POST" action="{{ route('perusahaan.lowongan.store') }}" class="flex flex-col gap-space-lg">
        @csrf
        <input type="hidden" name="company_name" value="{{ auth()->user()->usaha?->nama_usaha ?: auth()->user()->name }}">

        <section class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col gap-space-md">
            <div class="flex items-center gap-space-xs">
                <span class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">work_outline</span></span>
                <h2 class="font-headline-md text-headline-md font-bold">Informasi Dasar Peran</h2>
            </div>
            <div class="flex flex-col gap-1">
                <label for="job-title" class="font-label-sm text-label-sm">Judul Pekerjaan / Posisi</label>
                <input id="job-title" name="title" type="text" required value="{{ old('title') }}" placeholder="Contoh: Barista Shift Sore, Kasir Akhir Pekan" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-1">
                    <label for="job-category" class="font-label-sm text-label-sm">Kategori Posisi</label>
                    <select id="job-category" name="category" required class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        @foreach (\App\Models\JobPosting::CATEGORIES as $val => $label)
                            <option value="{{ $val }}" @selected(old('category') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="job-branch" class="font-label-sm text-label-sm">Lokasi Cabang</label>
                    <input id="job-branch" name="location" type="text" value="{{ old('location') }}" placeholder="Contoh: Sukolilo, Surabaya" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                </div>
            </div>

            <!-- Pin lokasi cabang di peta (Leaflet + OpenStreetMap) -->
            <div class="flex flex-col gap-1">
                <input type="hidden" id="job-latitude" name="latitude" value="{{ old('latitude') }}">
                <input type="hidden" id="job-longitude" name="longitude" value="{{ old('longitude') }}">

                <div class="flex flex-wrap items-center justify-between gap-space-xs">
                    <span class="font-label-sm text-label-sm">Titik Lokasi di Peta <span class="text-on-surface-variant font-normal">(opsional, agar lowongan muncul di filter jarak pelamar)</span></span>
                    <span id="job-coord-badge" class="font-body-sm text-body-sm text-on-surface-variant">
                        @if (filled(old('latitude')) && filled(old('longitude')))
                            {{ number_format((float) old('latitude'), 5) }}, {{ number_format((float) old('longitude'), 5) }}
                        @else
                            Klik pada peta untuk menandai titik cabang
                        @endif
                    </span>
                </div>

                <div class="relative w-full h-64 sm:h-72 rounded-lg overflow-hidden border border-brand-100/60 bg-surface-container-low">
                    <div id="job-location-map" class="w-full h-full z-0"></div>
                </div>

                <div class="flex flex-wrap items-center gap-space-sm pt-1">
                    <button type="button" onclick="useJobCurrentLocation()" class="inline-flex items-center gap-1 px-space-md py-2 rounded-lg bg-surface-container-low hover:bg-surface-container font-label-md text-label-md text-on-surface transition-colors">
                        <span class="material-symbols-outlined text-[18px]">my_location</span>
                        <span>Gunakan Lokasi Saat Ini</span>
                    </button>
                    <button type="button" onclick="clearJobPin()" class="inline-flex items-center gap-1 px-space-md py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                        <span class="material-symbols-outlined text-[18px]">location_off</span>
                        <span>Hapus Titik</span>
                    </button>
                </div>
            </div>
        </section>

        <section class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col gap-space-md">
            <div class="flex items-center gap-space-xs">
                <span class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">schedule</span></span>
                <h2 class="font-headline-md text-headline-md font-bold">Jenis Kontrak &amp; Slot Waktu</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-1">
                    <label for="job-contract" class="font-label-sm text-label-sm">Jenis Kontrak</label>
                    <select id="job-contract" name="contract_type" required class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        @foreach (\App\Models\JobPosting::CONTRACTS as $val => $label)
                            <option value="{{ $val }}" @selected(old('contract_type') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="job-timeslot" class="font-label-sm text-label-sm">Slot Waktu Shift</label>
                    <select id="job-timeslot" name="time_slot" required class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        @foreach (\App\Models\JobPosting::TIME_SLOTS as $val => $label)
                            <option value="{{ $val }}" @selected(old('time_slot') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <label class="p-space-sm rounded-lg bg-brand-50 flex items-center gap-space-sm cursor-pointer">
                <input id="remote-check" name="is_remote" type="checkbox" value="1" @checked(old('is_remote')) class="w-4 h-4 rounded text-primary-container focus:ring-primary">
                <span class="font-body-sm text-body-sm text-brand-900">Pekerjaan dapat dikerjakan secara remote / jarak jauh</span>
            </label>
        </section>

        <section class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col gap-space-md">
            <div class="flex items-center gap-space-xs">
                <span class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">payments</span></span>
                <h2 class="font-headline-md text-headline-md font-bold">Honorarium &amp; Deskripsi</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-1">
                    <label for="job-wage" class="font-label-sm text-label-sm">Nominal Upah (Rp)</label>
                    <input id="job-wage" name="wage" type="number" min="0" required value="{{ old('wage') }}" placeholder="Contoh: 120000" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="job-unit" class="font-label-sm text-label-sm">Skema Pembayaran / Satuan</label>
                    <input id="job-unit" name="wage_unit" type="text" value="{{ old('wage_unit') }}" placeholder="Contoh: / shift (5 jam)" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <label for="job-desc" class="font-label-sm text-label-sm">Tugas Utama &amp; Kualifikasi Singkat</label>
                <textarea id="job-desc" name="description" rows="4" required placeholder="Jelaskan tugas harian dan syarat yang mudah dipahami pelamar..." class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ old('description') }}</textarea>
            </div>
        </section>

        <div class="flex items-center justify-end gap-space-sm">
            <a href="{{ route('perusahaan.lowongan.index') }}" class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest border border-border-light text-on-surface font-label-md text-label-md hover:bg-surface-container-low">Batal</a>
            <button type="submit" name="status" value="draft" class="px-space-lg py-2.5 rounded-xl bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors">Simpan Draf</button>
            <button type="submit" name="status" value="published" class="inline-flex items-center gap-space-xs px-space-xl py-2.5 rounded-xl bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">publish</span>Posting Lowongan</button>
        </div>
    </form>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
    (function () {
        const latInput = document.getElementById('job-latitude');
        const lngInput = document.getElementById('job-longitude');
        const badge = document.getElementById('job-coord-badge');
        const mapEl = document.getElementById('job-location-map');
        let map = null;
        let marker = null;

        function setPin(lat, lng, centerMap) {
            if (!map) return;

            if (!marker) {
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                marker.on('dragend', function (e) {
                    const pos = e.target.getLatLng();
                    saveCoords(pos.lat, pos.lng);
                });
            } else {
                marker.setLatLng([lat, lng]);
            }

            if (centerMap) map.setView([lat, lng], 15);
            saveCoords(lat, lng);
        }

        function saveCoords(lat, lng) {
            latInput.value = lat.toFixed(7);
            lngInput.value = lng.toFixed(7);
            badge.textContent = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        }

        window.clearJobPin = function () {
            latInput.value = '';
            lngInput.value = '';
            badge.textContent = 'Klik pada peta untuk menandai titik cabang';
            if (marker && map) {
                map.removeLayer(marker);
                marker = null;
            }
        };

        window.useJobCurrentLocation = function () {
            if (!navigator.geolocation) {
                badge.textContent = 'Browser tidak mendukung GPS';
                return;
            }
            badge.textContent = 'Mendeteksi lokasi...';
            navigator.geolocation.getCurrentPosition(
                (pos) => setPin(pos.coords.latitude, pos.coords.longitude, true),
                () => { badge.textContent = 'Izin lokasi ditolak / tidak tersedia'; },
                { enableHighAccuracy: true, timeout: 8000 }
            );
        };

        if (!mapEl || typeof L === 'undefined') return;

        const savedLat = parseFloat(latInput.value);
        const savedLng = parseFloat(lngInput.value);
        const hasSaved = !Number.isNaN(savedLat) && !Number.isNaN(savedLng);

        map = L.map('job-location-map').setView(hasSaved ? [savedLat, savedLng] : [-2.5489, 118.0149], hasSaved ? 15 : 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        if (hasSaved) setPin(savedLat, savedLng, false);

        map.on('click', (e) => setPin(e.latlng.lat, e.latlng.lng, false));
    })();
</script>
@endsection
