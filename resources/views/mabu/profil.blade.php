@extends('layouts.user.mabu')

@section('title', 'Profil Pengguna - MABU')

@php
    $user = auth()->user();
    $profile = $user->profile; // null kalau user belum pernah mengisi profil
    $dataDiri = $user->dataDiri; // foto, kampus & jurusan disimpan di tabel data_diri

    $initials = collect(preg_split('/\s+/', trim($user->name), -1, PREG_SPLIT_NO_EMPTY))
        ->take(2)
        ->map(fn($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    // Sama seperti halaman Data Diri: file ada di storage/app/public, diakses lewat /storage
    $avatarUrl = $dataDiri?->photo_path ? asset('storage/' . $dataDiri->photo_path) : null;

    // Gabungan "Kampus - Jurusan", kosong kalau dua-duanya belum diisi
    $kampusJurusan = collect([$dataDiri?->campus, $dataDiri?->major])->filter(fn($v) => filled($v))->implode(' - ');

    $interests = $profile?->interests ?? [];

    $links = collect([
        ['icon' => null, 'label' => 'LinkedIn', 'url' => $profile?->linkedin_url],
        ['icon' => 'photo_camera', 'label' => 'Instagram', 'url' => $profile?->instagram_url],
        ['icon' => 'code', 'label' => 'Portofolio', 'url' => $profile?->portfolio_url],
    ])
        ->concat(collect($profile?->custom_urls ?? [])->map(
            fn($url) => ['icon' => 'language', 'label' => 'Tautan Lain', 'url' => $url]
        ))
        ->filter(fn($link) => filled($link['url']));

    // Persentase kelengkapan dihitung dari data asli
    $fields = [
        $user->name,
        $user->email,
        $user->phone,
        $dataDiri?->campus,
        $dataDiri?->photo_path,
        $interests,
        $profile?->linkedin_url,
        $profile?->instagram_url,
        $profile?->portfolio_url,
    ];
    $completion = (int) round(collect($fields)->filter(fn($v) => filled($v))->count() / count($fields) * 100);
@endphp
@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header Atas Profil + Tab Navigasi ke Halaman Dwiky -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-0.5">
                <div class="flex items-center gap-1.5 text-muted text-xs font-medium">
                    <a class="hover:text-primary transition-colors" href="{{ route('mabu.dashboard') }}">Main Page</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-ink font-semibold">Profil Pengguna</span>
                </div>
                <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Profil Pengguna</h1>
            </div>

            <div class="flex items-center gap-2.5 self-start sm:self-auto">
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200">
                    <div class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></div>
                    <span class="text-xs text-emerald-800 font-semibold">Profil {{ $completion }}% Lengkap</span>
                </div>
                <a href="{{ route('mabu.jadwal') }}"
                    class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-primary-light text-primary hover:bg-blue-100 transition-colors text-xs font-semibold">
                    <span>Atur Jadwal Kuliah</span>
                    <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                </a>
            </div>
        </div>

        <!-- Tab Sub-menu Profil -->
        <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
            <a href="{{ route('mabu.profil') }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-primary text-white shadow-2xs">
                Ringkasan &amp; Akun
            </a>
            <a href="{{ route('mabu.profil.data-diri') }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-50 border border-slate-200 text-ink hover:bg-primary-light hover:text-primary transition">
                Data Diri Lengkap
            </a>
            <a href="{{ route('mabu.profil.pengalaman') }}"
                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-50 border border-slate-200 text-ink hover:bg-primary-light hover:text-primary transition">
                Pengalaman &amp; Keahlian
            </a>
        </div>
    </div>

    <!-- Main Grid Layout (hanya tampilan, tidak bisa diedit) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI (7/12) -->
        <div class="lg:col-span-7 flex flex-col gap-6">

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div
                    class="relative h-36 w-full bg-gradient-to-r from-primary via-primary-container to-blue-400 flex items-end justify-end p-4 overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-44 h-44 rounded-full bg-white/10 blur-xl"></div>
                    <div class="absolute -bottom-8 left-16 w-32 h-32 rounded-full bg-emerald-300/20 blur-lg"></div>
                </div>

                <div class="px-6 pb-6 pt-0">
                    <div
                        class="relative -mt-12 mb-4 w-24 h-24 rounded-2xl bg-primary-light text-primary font-heading font-extrabold text-2xl flex items-center justify-center overflow-hidden shadow-md ring-4 ring-white">
                        @if ($avatarUrl)
                            <img src="{{ $avatarUrl }}" class="w-full h-full object-cover"
                                alt="Foto Profil {{ $user->name }}">
                        @else
                            {{ $initials }}
                        @endif
                    </div>

                    <div>
                        <h2 class="font-heading text-base text-ink font-bold">Foto Profil Kamu</h2>
                        <p class="text-xs text-muted mt-0.5">
                            Foto ini akan ditampilkan pada kartu pelamar kerja dan portofolio resmi MABU.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <div>
                        <h2 class="font-heading text-base text-ink font-bold">Informasi Pribadi</h2>
                        <p class="text-xs text-muted">Data diri akademik dan kontak untuk verifikasi mitra usaha.</p>
                    </div>
                    <span class="w-9 h-9 rounded-full bg-primary-light flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[18px]">badge</span>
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
                    <p class="text-xs font-bold text-ink">Alamat Email Kampus / Aktif</p>
                    <div
                        class="flex items-center gap-2.5 bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3.5 text-xs">
                        <span class="material-symbols-outlined text-[18px] text-muted">mail</span>
                        <span
                            class="min-w-0 break-words {{ filled($user->email) ? 'text-ink' : 'text-muted italic' }}">{{ $user->email ?: 'Belum diisi' }}</span>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <p class="text-xs font-bold text-ink">Nomor WhatsApp Aktif</p>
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

                <div class="space-y-1.5">
                    <p class="text-xs font-bold text-ink">Universitas &amp; Jurusan</p>
                    <div
                        class="flex items-center gap-2.5 bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3.5 text-xs">
                        <span class="material-symbols-outlined text-[18px] text-muted">account_balance</span>
                        <span
                            class="min-w-0 break-words {{ filled($kampusJurusan) ? 'text-ink' : 'text-muted italic' }}">{{ $kampusJurusan ?: 'Belum diisi' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN (5/12) -->
        <div class="lg:col-span-5 flex flex-col gap-6">

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 flex flex-col gap-4">
                <div>
                    <h2 class="font-heading text-base text-ink font-bold">Bidang yang Diminati</h2>
                    <p class="text-xs text-muted mt-1 leading-snug">
                        Bidang minat part-time yang dipakai untuk rekomendasi lowongan di Main Page.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @forelse ($interests as $minat)
                        <span
                            class="inline-flex items-center px-3 py-1.5 rounded-full bg-primary-light text-primary text-xs font-semibold">{{ $minat }}</span>
                    @empty
                        <span class="text-xs text-muted italic">Belum ada bidang minat.</span>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-heading text-base text-ink font-bold">Akun Media Sosial &amp; Tautan</h2>
                        <p class="text-xs text-muted mt-0.5">Portofolio dan akun profesionalmu.</p>
                    </div>
                    <span class="w-8 h-8 rounded-full bg-primary-light flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[18px]">link</span>
                    </span>
                </div>

                <div class="flex flex-col gap-2.5">
                    @forelse ($links as $link)
                        <div
                            class="flex items-center gap-2.5 bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3 text-xs">
                            <span
                                class="shrink-0 w-6 h-6 rounded-md bg-primary-light flex items-center justify-center text-primary"
                                title="{{ $link['label'] }}">
                                @if ($link['icon'])
                                    <span class="material-symbols-outlined text-[15px]">{{ $link['icon'] }}</span>
                                @else
                                    <span class="text-[11px] font-bold">in</span>
                                @endif
                            </span>
                            {{-- Hanya http/https yang bisa diklik, supaya aman dari URL "javascript:" --}}
                            @if (\Illuminate\Support\Str::startsWith($link['url'], ['http://', 'https://']))
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                                    class="min-w-0 truncate text-ink hover:text-primary">{{ $link['url'] }}</a>
                            @else
                                <span class="min-w-0 truncate text-ink">{{ $link['url'] }}</span>
                            @endif
                        </div>
                    @empty
                        <span class="text-xs text-muted italic">Belum ada tautan.</span>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ACTION BAR BAWAH -->
        <div
            class="lg:col-span-12 flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center gap-2 text-muted text-xs">
                <span class="material-symbols-outlined text-[18px] text-emerald-600">check_circle</span>
                <span>Mau mengubah data? Klik tombol Edit Data Diri.</span>
            </div>

            <div class="flex items-center w-full sm:w-auto justify-end">
                <a href="{{ route('mabu.profil.data-diri') }}"
                    class="px-7 py-2.5 rounded-full bg-primary text-white hover:bg-blue-700 transition font-semibold text-xs shadow-xs flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px]">person_edit</span>
                    <span>Edit Data Diri</span>
                </a>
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