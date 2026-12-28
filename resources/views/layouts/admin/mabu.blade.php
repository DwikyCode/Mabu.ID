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
    @php
        $navActive = 'bg-ink text-white';
        $navIdle = 'text-muted hover:bg-[#EEF2F8] hover:text-ink';
    @endphp
    <a href="{{ route('admin.main') }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-full font-heading text-sm font-medium transition-colors {{ request()->routeIs('admin.main') ? $navActive : $navIdle }}">
        <span class="material-symbols-outlined text-[19px]">dashboard</span>
        <span>Main Page Admin</span>
    </a>

    <a href="{{ route('admin.kelola-user') }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-full font-heading text-sm font-medium transition-colors {{ request()->routeIs('admin.kelola-user*') ? $navActive : $navIdle }}">
        <span class="material-symbols-outlined text-[19px]">group</span>
        <span>Kelola User</span>
    </a>

    <a href="{{ route('admin.kelola-perusahaan') }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-full font-heading text-sm font-medium transition-colors {{ request()->routeIs('admin.kelola-perusahaan*') ? $navActive : $navIdle }}">
        <span class="material-symbols-outlined text-[19px]">storefront</span>
        <span>Kelola Perusahaan</span>
    </a>

    <a href="{{ route('admin.profil') }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-full font-heading text-sm font-medium transition-colors {{ request()->routeIs('admin.profil*') ? $navActive : $navIdle }}">
        <span class="material-symbols-outlined text-[19px]">admin_panel_settings</span>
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
