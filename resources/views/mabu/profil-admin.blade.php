@extends('layouts.user.mabu') {{-- ganti dengan layout sisi admin kalau sudah ada --}}

@section('title', 'Profil Admin - MABU')

@php
    $user = auth()->user();

    // Sementara: tautan jadi "#" kalau route dari Hadi belum ada, supaya halaman tidak error
    $link = fn($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    $initials = collect(preg#_split('/\s+/', trim($user->name), -1, PREG_SPLIT_NO_EMPTY))
        ->take(2)
        ->map(fn($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');
@endphp
@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header Atas Profil -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-0.5">
                <div class="flex items-center gap-1.5 text-muted text-xs font-medium">
                    <a class="hover:text-primary transition-colors" href="{{ $link('admin.main') }}">Main Page</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-ink font-semibold">Profil Admin</span>
                </div>
                <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Profil Admin</h1>
            </div>
        </div>
    </div>

    <!-- Main Layout (hanya tampilan, tidak bisa diedit) -->
    <div class="flex flex-col gap-6">

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div
                    class="relative h-36 w-full bg-gradient-to-r from-primary via-primary-container to-blue-400 flex items-end justify-end p-4 overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-44 h-44 rounded-full bg-white/10 blur-xl"></div>
                    <div class="absolute -bottom-8 left-16 w-32 h-32 rounded-full bg-emerald-300/20 blur-lg"></div>
                </div>

                <div class="px-6 pb-6 pt-0">
                    <div
                        class="relative -mt-12 mb-4 w-24 h-24 rounded-2xl bg-primary-light text-primary font-heading font-extrabold text-2xl flex items-center justify-center overflow-hidden shadow-md ring-4 ring-white">
                        {{ $initials }}
                    </div>

                    <div>
                        <h2 class="font-heading text-base text-ink font-bold">{{ $user->name }}</h2>
                        <p class="text-xs text-muted mt-0.5">Akun pengelola platform MABU.</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <div>
                        <h2 class="font-heading text-base text-ink font-bold">Informasi Akun</h2>
                        <p class="text-xs text-muted">Data akun admin yang sedang login.</p>
                    </div>
                    <span class="w-9 h-9 rounded-full bg-primary-light flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
                    </span>
                </div>

                <div class="space-y-1.5">
                    <p class="text-xs font-bold text-ink">Nama Lengkap</p>
                    <div
                        class="flex items-center gap-2.5 bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3.5 text-xs">
                        <span class="material-symbols-outlined text-[18px] text-muted">person</span>
                        <span
                            class="min-w-0 break-words {{ filled($user->name) ? 'text-ink' : 'text-muted italic' }}">{{ $user->name ?: 'Belum diisi' }}</span>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <p class="text-xs font-bold text-ink">Alamat Email</p>
                    <div
                        class="flex items-center gap-2.5 bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3.5 text-xs">
                        <span class="material-symbols-outlined text-[18px] text-muted">mail</span>
                        <span
                            class="min-w-0 break-words {{ filled($user->email) ? 'text-ink' : 'text-muted italic' }}">{{ $user->email ?: 'Belum diisi' }}</span>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <p class="text-xs font-bold text-ink">Nomor WhatsApp / HP</p>
                    <div
                        class="flex items-center gap-2.5 bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3.5 text-xs">
                        <span class="material-symbols-outlined text-[18px] text-muted">call</span>
                        @php($nomorHp = $user->phone ? preg_replace('/^(\+62|62|0)/', '', $user->phone) : null)
                        @if ($nomorHp)
                            <span class="text-ink font-semibold">+62</span>
                            <span class="text-ink">{{ $nomorHp }}</span>
                        @else
                            <span class="text-muted italic">Belum diisi</span>
                        @endif
                    </div>
                </div>
            </div>
    </div>

    <!-- Form Logout Breeze -->
    <div class="flex justify-start">
        <form method="POST" action="{{ route('logout') }}"
            onsubmit="return confirm('Yakin ingin keluar dari akun ini?')">
            @csrf
            <button type="submit"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-50 transition">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span>Logout dari Akun</span>
            </button>
        </form>
    </div>
</div>
@endsection