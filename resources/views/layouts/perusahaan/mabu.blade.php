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
    $profileName = $currentCompany?->name ?? 'Mitra UMKM';
    $profileSubtitle = $currentCompany?->email ?? 'Portal Partner';
    $navAriaLabel = 'Navigasi Perusahaan';
@endphp

@extends('layouts.mabu-shell')

@section('sidebar-nav')
    <a href="{{ Route::has('perusahaan.dashboard') ? route('perusahaan.dashboard') : '#' }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('perusahaan.dashboard') || request()->is('perusahaan/dashboard') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">grid_view</span>
        <span>Beranda</span>
    </a>

    <a href="{{ Route::has('perusahaan.lowongan.index') ? route('perusahaan.lowongan.index') : '#' }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('perusahaan.lowongan.*') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">work_outline</span>
        <span>Lowongan Saya</span>
    </a>

    <a href="{{ Route::has('perusahaan.pelamar.index') ? route('perusahaan.pelamar.index') : '#' }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('perusahaan.pelamar.*') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">group</span>
        <span>Pelamar Masuk</span>
    </a>

    <a href="{{ Route::has('perusahaan.kontrak.index') ? route('perusahaan.kontrak.index') : '#' }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('perusahaan.kontrak.*') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">history_edu</span>
        <span>Dokumen &amp; Kontrak</span>
    </a>

    <a href="{{ Route::has('perusahaan.notifikasi') ? route('perusahaan.notifikasi') : '#' }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('perusahaan.notifikasi') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">mail</span>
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
       class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-primary hover:bg-primary-container text-white font-heading text-xs font-semibold transition-colors shadow-xs">
        <span class="material-symbols-outlined text-[18px]">add</span>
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
