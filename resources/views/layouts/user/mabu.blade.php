@php
    $currentUser = auth()->user();
    $defaultTitle = 'MABU - Mahasiswa Butuh Uang';
    $brandIcon = 'school';
    $brandSubtitle = 'MAHASISWA BUTUH UANG';
    $mobileBrand = 'MABU';
    $homeUrl = route('mabu.dashboard');
    $profileUrl = route('mabu.profil');
    $profileActive = request()->routeIs('mabu.profil*');
    $profileLabel = 'Profil';
    $profileName = $currentUser?->name ?? 'Pengguna MABU';
    $profileSubtitle = $currentUser?->dataDiri?->campus ?: ($currentUser?->email ?? 'Pelamar MABU');
    $navAriaLabel = 'Navigasi Pengguna';
@endphp

@extends('layouts.mabu-shell')

@section('sidebar-nav')
    <a href="{{ route('mabu.dashboard') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('mabu.dashboard') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">grid_view</span>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('mabu.lowongan') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('mabu.lowongan*') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">search</span>
        <span>Cari Kerja</span>
    </a>

    <a href="{{ route('mabu.rekomendasi') }}"
       class="flex items-center justify-between px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('mabu.rekomendasi') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-[20px]">auto_awesome</span>
            <span>Rekomendasi</span>
        </div>
        <span class="px-2 py-0.5 rounded-full font-heading text-[10px] font-bold bg-tertiary-container text-white shadow-2xs">NEW</span>
    </a>

    <a href="{{ route('mabu.jadwal') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('mabu.jadwal') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">calendar_today</span>
        <span>Manajemen Jadwal</span>
    </a>

    <a href="{{ route('mabu.lamaran') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('mabu.lamaran') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">work</span>
        <span>Status Lamaran</span>
    </a>

    <a href="{{ route('mabu.cv') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('mabu.cv') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">description</span>
        <span>Generate CV</span>
    </a>

    <a href="{{ route('mabu.dokumen') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('mabu.dokumen') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">folder_managed</span>
        <span>Dokumen Saya</span>
    </a>
@endsection

@section('topbar-left')
    <div class="relative hidden sm:flex items-center w-80">
        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
        <input class="w-full pl-9 pr-4 py-2 bg-surface-container-low rounded-full text-xs text-ink placeholder:text-outline border-0 focus:outline-none focus:ring-2 focus:ring-primary/20"
               placeholder="Cari lowongan, jadwal, atau perusahaan..." type="text">
    </div>
@endsection

@section('topbar-actions')
    <a href="{{ route('mabu.notifikasi') }}" title="Notifikasi" aria-label="Notifikasi"
       class="relative p-2 rounded-full text-slate-600 hover:bg-surface-container-high hover:text-ink transition-colors">
        <span class="material-symbols-outlined text-[20px]">notifications</span>
        @if ($currentUser?->unreadNotifications()->exists())
            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-600"></span>
        @endif
    </a>
    <div class="h-6 w-px bg-slate-200"></div>
@endsection
