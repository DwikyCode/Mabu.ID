@extends('layouts.admin.mabu')

@section('title', 'MABU Admin — Main Page Admin')

@section('content')
@php
    $namaAdmin = auth()->user()?->name ?? 'Admin';
    $metrik = $metrik ?? ['user' => 0, 'perusahaan' => 0, 'lowongan' => 0, 'pertumbuhan' => 0, 'menunggu' => 0];
    $antrean = $antrean ?? [];
    $aktivitas = $aktivitas ?? [];
@endphp

<div class="max-w-[1200px] w-full mx-auto space-y-8">
    <!-- 1. Header Sapaan Ringkas -->
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="space-y-1">
            <h1 class="font-headline-xl text-headline-xl text-on-surface">Selamat datang, {{ $namaAdmin }}👋</h1>
            <p class="font-body-md text-body-md text-text-muted-light">
                Pantau aktivitas platform MABU, kelola pengguna, perusahaan mitra, dan lowongan aktif.
            </p>
        </div>
        <div class="shrink-0"></div>
    </section>

    <!-- 2. Kartu Metrik Utama -->
    <section class="grid grid-cols-1 sm:grid-cols-2 gap-5 lg:grid-cols-3">
        <!-- Card 1 -->
        <div class="bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-text-muted-light">Total User (Mahasiswa &amp; Pelajar)</span>
                <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">group</span>
                </div>
            </div>
            <div class="space-y-1">
                <p class="font-stat-metric text-stat-metric text-on-surface">{{ number_format($metrik['user'], 0, ',', '.') }}</p>
                <p class="font-label-sm text-label-sm text-success flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">trending_up</span>
                    <span>+{{ $metrik['pertumbuhan'] }}% bulan ini</span>
                </p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-text-muted-light">Perusahaan / Mitra UMKM</span>
                <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">storefront</span>
                </div>
            </div>
            <div class="space-y-1">
                <p class="font-stat-metric text-stat-metric text-on-surface">{{ number_format($metrik['perusahaan'], 0, ',', '.') }}</p>
                <p class="font-label-sm text-label-sm text-warning flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">schedule</span>
                    <span>{{ $metrik['menunggu'] }} menunggu verifikasi</span>
                </p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-text-muted-light">Lowongan Aktif</span>
                <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">work</span>
                </div>
            </div>
            <div class="space-y-1">
                <p class="font-stat-metric text-stat-metric text-on-surface">{{ number_format($metrik['lowongan'], 0, ',', '.') }}</p>
                <p class="font-label-sm text-label-sm text-success flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">verified</span>
                    <span>Terverifikasi</span>
                </p>
            </div>
        </div>
    </section>

    <!-- 3. Bagian Utama (2 Kolom Seimbang) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri (Lebih Lebar): Antrean Verifikasi Perusahaan -->
        <div class="lg:col-span-8 bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-headline-md text-headline-md text-on-surface">Antrean Verifikasi Perusahaan</h2>
                    <p class="font-body-sm text-body-sm text-text-muted-light">Tinjau kelengkapan dokumen NIB dan KTP mitra UMKM baru.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-600 font-label-sm text-label-sm">
                    {{ count($antrean) }} Menunggu
                </span>
            </div>
            <div class="divide-y divide-border-light" id="verificationQueue">
                @forelse ($antrean as $mitra)
                    <div class="py-4 first:pt-2 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4 verification-item">
                        <div class="flex items-start gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">{{ $mitra['ikon'] }}</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">{{ $mitra['nama'] }}</h3>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-bg-subtle-light border border-border-light font-label-sm text-label-sm text-text-muted-light">
                                        <span class="material-symbols-outlined text-[14px] {{ $mitra['lengkap'] ? 'text-success' : 'text-warning' }}">{{ $mitra['lengkap'] ? 'check_circle' : 'pending' }}</span>
                                        {{ $mitra['lengkap'] ? 'Profil Usaha Lengkap' : 'Profil Usaha Belum Lengkap' }}
                                    </span>
                                    <span class="font-body-xs text-body-xs text-text-faint-light">Terdaftar {{ $mitra['waktu'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 shrink-0">
                            <button class="px-4 py-2 rounded-lg border border-border-light text-on-surface font-label-md text-label-md hover:bg-bg-subtle-light transition-colors duration-200" onclick="handleVerification(this, @js($mitra['nama']), 'ditolak')" type="button">
                                Tolak
                            </button>
                            <button class="px-4 py-2 rounded-lg bg-brand-600 text-on-primary font-label-md text-label-md hover:bg-brand-700 transition-colors duration-200 shadow-sm" onclick="handleVerification(this, @js($mitra['nama']), 'disetujui')" type="button">
                                Setujui
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-text-muted-light">Tidak ada antrean verifikasi.</p>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan: Aksi Cepat & Aktivitas Terbaru -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Aksi Cepat -->
            <div class="bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm space-y-4">
                <h2 class="font-headline-md text-headline-md text-on-surface">Aksi Cepat</h2>
                <div class="space-y-2.5">
                    <a class="flex items-center justify-between p-3.5 rounded-lg border border-border-light bg-bg-subtle-light hover:bg-brand-50 hover:border-brand-100 transition-colors duration-200 group" href="{{ route('admin.kelola-user') }}">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[20px] text-brand-600">group</span>
                            <span class="font-label-md text-label-md text-on-surface group-hover:text-brand-600">Kelola User</span>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-text-faint-light group-hover:text-brand-600">chevron_right</span>
                    </a>
                    <a class="flex items-center justify-between p-3.5 rounded-lg border border-border-light bg-bg-subtle-light hover:bg-brand-50 hover:border-brand-100 transition-colors duration-200 group" href="{{ route('admin.kelola-perusahaan') }}">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[20px] text-brand-600">storefront</span>
                            <span class="font-label-md text-label-md text-on-surface group-hover:text-brand-600">Kelola Perusahaan</span>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-text-faint-light group-hover:text-brand-600">chevron_right</span>
                    </a>
                    <a class="flex items-center justify-between p-3.5 rounded-lg border border-border-light bg-bg-subtle-light hover:bg-brand-50 hover:border-brand-100 transition-colors duration-200 group" href="{{ route('admin.profil') }}">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[20px] text-brand-600">admin_panel_settings</span>
                            <span class="font-label-md text-label-md text-on-surface group-hover:text-brand-600">Profil Admin</span>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-text-faint-light group-hover:text-brand-600">chevron_right</span>
                    </a>
                </div>
            </div>

            <!-- Aktivitas Terbaru -->
            <div class="bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm space-y-4">
                <h2 class="font-headline-md text-headline-md text-on-surface">Aktivitas Terbaru</h2>
                <div class="space-y-4">
                    @forelse ($aktivitas as $item)
                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 rounded-full {{ $item['warna'] }} mt-2 shrink-0"></div>
                            <div>
                                <p class="font-body-sm text-body-sm text-on-surface">{{ $item['teks'] }}</p>
                                <p class="font-body-xs text-body-xs text-text-faint-light mt-0.5">{{ $item['waktu'] }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="font-body-sm text-body-sm text-text-muted-light">Belum ada aktivitas terbaru.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Toast Notification -->
<div class="fixed bottom-6 right-6 z-50 items-center gap-3 px-4 py-3 rounded-xl bg-inverse-surface text-inverse-on-surface shadow-lg font-body-sm text-body-sm hidden" id="toast">
    <span class="material-symbols-outlined text-[20px] text-success">check_circle</span>
    <span id="toastMessage"></span>
</div>
@endsection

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
