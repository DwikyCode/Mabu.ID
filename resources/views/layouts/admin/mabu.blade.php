@php
    $currentAdmin = auth()->user();
    $defaultTitle = 'MABU Admin';
    $brandIcon = 'school';
    $brandSubtitle = 'ADMIN PORTAL';
    $mobileBrand = 'MABU';
    $homeUrl = route('admin.main');
    $profileUrl = route('admin.profil');
    $profileActive = request()->routeIs('admin.profil*');
    $profileLabel = 'Profil Admin';
    $profileName = $currentAdmin?->name ?? 'Admin';
    $profileSubtitle = 'Admin MABU';
    $navAriaLabel = 'Navigasi Admin';
@endphp

@extends('layouts.mabu-shell')

@section('sidebar-nav')
    <a href="{{ route('admin.main') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('admin.main') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">dashboard</span>
        <span>Main Page Admin</span>
    </a>

    <a href="{{ route('admin.kelola-user') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('admin.kelola-user*') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">group</span>
        <span>Kelola User</span>
    </a>

    <a href="{{ route('admin.kelola-perusahaan') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('admin.kelola-perusahaan*') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">storefront</span>
        <span>Kelola Perusahaan</span>
    </a>

    <a href="{{ route('admin.profil') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl font-heading text-sm font-semibold transition-all {{ request()->routeIs('admin.profil*') ? 'bg-surface-container-high text-primary shadow-2xs' : 'text-slate-600 hover:bg-surface-container-high hover:text-ink' }}">
        <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
        <span>Profil Admin</span>
    </a>
@endsection

@section('topbar-left')
    <div class="relative hidden sm:flex items-center w-80">
        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
        <input class="w-full pl-9 pr-4 py-2 bg-surface-container-low rounded-full text-xs text-ink placeholder:text-outline border-0 focus:outline-none focus:ring-2 focus:ring-primary/20"
               placeholder="Cari pengguna, perusahaan, atau lowongan..." type="text">
    </div>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.main') }}" title="Notifikasi" aria-label="Notifikasi"
       class="relative p-2 rounded-full text-slate-600 hover:bg-surface-container-high hover:text-ink transition-colors">
        <span class="material-symbols-outlined text-[20px]">notifications</span>
    </a>
    <div class="h-6 w-px bg-slate-200"></div>
@endsection
