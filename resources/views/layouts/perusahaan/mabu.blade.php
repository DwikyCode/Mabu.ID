@php
    $currentCompany = auth()->user();
    $defaultTitle = 'Beranda Mitra UMKM — MABU';
    $brandIcon = 'school';
    $brandSubtitle = 'MITRA UMKM';
    $mobileBrand = 'MABU';
    $homeUrl = Route::has('perusahaan.dashboard') ? route('perusahaan.dashboard') : '#';
    $profileUrl = Route::has('perusahaan.profil') ? route('perusahaan.profil') : '#';
    $profileActive = request()->routeIs('perusahaan.profil*') || request()->routeIs('perusahaan.informasi-perusahaan*');
    $profileLabel = 'Profil Usaha';
    $profileName = $currentCompany?->usaha?->nama_usaha ?: ($currentCompany?->name ?? 'Mitra UMKM');
    $profileSubtitle = $currentCompany?->email ?? 'Portal Partner';
    $navAriaLabel = 'Navigasi Perusahaan';
@endphp

@extends('layouts.mabu-shell')

@section('sidebar-nav')
    @php
        $navActive = 'bg-ink text-white';
        $navIdle = 'text-muted hover:bg-[#EEF2F8] hover:text-ink';
    @endphp
    <a href="{{ Route::has('perusahaan.dashboard') ? route('perusahaan.dashboard') : '#' }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-full font-heading text-sm font-medium transition-colors {{ request()->routeIs('perusahaan.dashboard') || request()->is('perusahaan/dashboard') ? $navActive : $navIdle }}">
        <span class="material-symbols-outlined text-[19px]">grid_view</span>
        <span>Beranda</span>
    </a>

    <a href="{{ Route::has('perusahaan.lowongan.index') ? route('perusahaan.lowongan.index') : '#' }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-full font-heading text-sm font-medium transition-colors {{ request()->routeIs('perusahaan.lowongan.*') ? $navActive : $navIdle }}">
        <span class="material-symbols-outlined text-[19px]">work_outline</span>
        <span>Lowongan Saya</span>
    </a>

    <a href="{{ Route::has('perusahaan.pelamar.index') ? route('perusahaan.pelamar.index') : '#' }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-full font-heading text-sm font-medium transition-colors {{ request()->routeIs('perusahaan.pelamar.*') ? $navActive : $navIdle }}">
        <span class="material-symbols-outlined text-[19px]">group</span>
        <span>Pelamar Masuk</span>
    </a>

    <a href="{{ Route::has('perusahaan.kontrak.index') ? route('perusahaan.kontrak.index') : '#' }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-full font-heading text-sm font-medium transition-colors {{ request()->routeIs('perusahaan.kontrak.*') ? $navActive : $navIdle }}">
        <span class="material-symbols-outlined text-[19px]">history_edu</span>
        <span>Dokumen &amp; Kontrak</span>
    </a>

    <a href="{{ Route::has('perusahaan.notifikasi') ? route('perusahaan.notifikasi') : '#' }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-full font-heading text-sm font-medium transition-colors {{ request()->routeIs('perusahaan.notifikasi') ? $navActive : $navIdle }}">
        <span class="material-symbols-outlined text-[19px]">mail</span>
        <span>Kotak Masuk</span>
    </a>
@endsection

@section('topbar-left')
    <div class="relative hidden sm:flex items-center w-80">
        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
        <input class="w-full pl-9 pr-4 py-2 bg-surface-container-low rounded-full text-xs text-ink placeholder:text-outline border-0 focus:outline-none focus:ring-2 focus:ring-primary/20"
               placeholder="Cari pelamar, posisi kerja, atau shift..." type="text">
    </div>
@endsection

@section('topbar-actions')
    <a href="{{ Route::has('perusahaan.lowongan.create') ? route('perusahaan.lowongan.create') : '#' }}"
       class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-ink hover:bg-[#1B2740] text-white font-heading text-xs font-medium transition-colors">
        <span class="material-symbols-outlined text-[17px]">add</span>
        <span>Buat Lowongan</span>
    </a>

    <a href="{{ Route::has('perusahaan.notifikasi') ? route('perusahaan.notifikasi') : '#' }}" title="Notifikasi" aria-label="Notifikasi"
       class="relative p-2 rounded-full text-slate-600 hover:bg-surface-container-high hover:text-ink transition-colors">
        <span class="material-symbols-outlined text-[20px]">notifications</span>
        @if ($currentCompany?->unreadNotifications()->exists())
            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-600"></span>
        @endif
    </a>

    <div class="h-6 w-px bg-slate-200"></div>
@endsection
