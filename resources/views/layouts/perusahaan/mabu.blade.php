<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda Mitra UMKM — MABU')</title>

    {{-- Google Fonts & Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,0" rel="stylesheet">

    {{-- Tailwind CSS CDN & Konfigurasi Tema MABU --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "outline-variant": "#c3c6d7",
                        "error": "#ba1a1a",
                        "warning": "#F59E0B",
                        "bg-dark": "#060B16",
                        "primary-fixed-dim": "#b4c5ff",
                        "surface-container": "#eaedff",
                        "background": "#faf8ff",
                        "brand-100": "#DBEAFE",
                        "on-tertiary": "#ffffff",
                        "tertiary-container": "#bc4800",
                        "on-primary": "#ffffff",
                        "success": "#10B981",
                        "border-light": "#E2E8F0",
                        "surface-variant": "#dae2fd",
                        "on-background": "#131b2e",
                        "text-faint-light": "#94A3B8",
                        "brand-700": "#1D4ED8",
                        "danger": "#EF4444",
                        "surface-tint": "#0053db",
                        "primary-container": "#2563eb",
                        "purple": "#8B5CF6",
                        "outline": "#737686",
                        "on-surface": "#131b2e",
                        "brand-600": "#2563EB",
                        "surface": "#faf8ff",
                        "brand-900": "#1E3A8A",
                        "surface-container-high": "#e2e7ff",
                        "brand-400": "#60A5FA",
                        "brand-500": "#3B82F6",
                        "on-surface-variant": "#434655",
                        "secondary": "#0058be",
                        "brand-50": "#EFF6FF",
                        "surface-container-lowest": "#ffffff",
                        "text-muted-light": "#475569",
                        "info": "#06B6D4",
                        "surface-container-low": "#f2f3ff",
                        "primary": "#004ac6"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "space-xxs": "0.25rem",
                        "space-xs": "0.5rem",
                        "space-sm": "0.75rem",
                        "space-md": "1rem",
                        "space-lg": "1.5rem",
                        "space-xl": "2rem",
                        "space-2xl": "3rem",
                        "space-3xl": "4rem"
                    },
                    fontFamily: {
                        "body-xs": ["Inter", "sans-serif"],
                        "body-sm": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "label-lg": ["Inter", "sans-serif"],
                        "headline-sm": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-md": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-xl": ["Plus Jakarta Sans", "sans-serif"],
                        "stat-metric": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    fontSize: {
                        "body-xs": ["12px", { lineHeight: "16px", fontWeight: "400" }],
                        "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }],
                        "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
                        "label-sm": ["12px", { lineHeight: "16px", fontWeight: "600" }],
                        "label-md": ["14px", { lineHeight: "20px", fontWeight: "600" }],
                        "headline-sm": ["16px", { lineHeight: "24px", fontWeight: "700" }],
                        "headline-md": ["20px", { lineHeight: "28px", letterSpacing: "-0.01em", fontWeight: "700" }],
                        "headline-lg": ["24px", { lineHeight: "32px", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "headline-xl": ["32px", { lineHeight: "40px", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "stat-metric": ["36px", { lineHeight: "44px", letterSpacing: "-0.02em", fontWeight: "800" }]
                    }
                }
            }
        }
    </script>
    <style>
        body { overscroll-behavior: none; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    </style>
    @stack('styles')
</head>
<body class="bg-surface font-body-md text-on-surface antialiased">

    {{-- Backdrop Sidebar Mobile --}}
    <div id="companySidebarBackdrop" onclick="closeCompanySidebar()" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs hidden lg:hidden transition-opacity"></div>

    {{-- Sidebar Navigasi Perusahaan --}}
    <aside id="companySidebar" class="fixed left-0 top-0 h-full w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between p-space-lg transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="flex flex-col gap-space-lg overflow-y-auto">
            {{-- Brand Logo MABU Mitra UMKM --}}
            <div class="flex items-center justify-between gap-space-sm px-space-xs">
                <div class="flex items-center gap-space-sm">
                    <div class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center text-on-primary shadow-sm flex-shrink-0">
                        <span class="material-symbols-outlined text-[24px]">school</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-space-xs">
                            <span class="font-headline-md text-headline-md font-bold tracking-tight text-on-surface leading-none">MABU</span>
                            <span class="px-2 py-0.5 rounded-full bg-brand-50 text-brand-700 text-[11px] font-semibold border border-brand-100 whitespace-nowrap leading-none">MITRA UMKM</span>
                        </div>
                        <span class="font-body-xs text-body-xs text-text-faint-light leading-tight">Portal Partner Kerja Fleksibel</span>
                    </div>
                </div>
                <button type="button" onclick="closeCompanySidebar()" aria-label="Tutup menu"
                        class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-on-surface transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            {{-- Menu Utama Flowchart POV Perusahaan --}}
            <nav class="flex flex-col gap-space-xxs">
                <a href="{{ Route::has('perusahaan.dashboard') ? route('perusahaan.dashboard') : '#' }}"
                   class="flex items-center gap-space-sm px-space-md py-space-sm rounded-xl transition-all {{ request()->routeIs('perusahaan.dashboard') || request()->is('perusahaan/dashboard') ? 'bg-brand-50 text-brand-700 font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">grid_view</span>
                    <span class="font-label-md text-label-md">Beranda</span>
                </a>

                <a href="{{ Route::has('perusahaan.lowongan.index') ? route('perusahaan.lowongan.index') : '#' }}"
                   class="flex items-center gap-space-sm px-space-md py-space-sm rounded-xl transition-all {{ request()->routeIs('perusahaan.lowongan.*') ? 'bg-brand-50 text-brand-700 font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">work_outline</span>
                    <span class="font-label-md text-label-md">Lowongan Saya</span>
                </a>

                <a href="{{ Route::has('perusahaan.pelamar.index') ? route('perusahaan.pelamar.index') : '#' }}"
                   class="flex items-center gap-space-sm px-space-md py-space-sm rounded-xl transition-all {{ request()->routeIs('perusahaan.pelamar.*') ? 'bg-brand-50 text-brand-700 font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">group</span>
                    <span class="font-label-md text-label-md">Pelamar Masuk</span>
                </a>

                <a href="{{ Route::has('perusahaan.kontrak.index') ? route('perusahaan.kontrak.index') : '#' }}"
                   class="flex items-center gap-space-sm px-space-md py-space-sm rounded-xl transition-all {{ request()->routeIs('perusahaan.kontrak.*') ? 'bg-brand-50 text-brand-700 font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">history_edu</span>
                    <span class="font-label-md text-label-md">Riwayat Kontrak</span>
                </a>

                <a href="{{ Route::has('perusahaan.notifikasi') ? route('perusahaan.notifikasi') : '#' }}"
                   class="flex items-center gap-space-sm px-space-md py-space-sm rounded-xl transition-all {{ request()->routeIs('perusahaan.notifikasi') ? 'bg-brand-50 text-brand-700 font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">mail</span>
                    <span class="font-label-md text-label-md">Kotak Masuk</span>
                </a>
            </nav>
        </div>

        {{-- Profil Mitra di Bawah Sidebar --}}
        <div class="pt-space-md border-t border-border-light flex items-center justify-between gap-2">
            <a href="{{ Route::has('perusahaan.profil') ? route('perusahaan.profil') : '#' }}"
               class="flex items-center gap-space-sm p-2 rounded-xl hover:bg-surface-container-low transition-colors min-w-0 flex-1">
                <div class="w-9 h-9 rounded-lg border border-brand-100 bg-white flex items-center justify-center overflow-hidden flex-shrink-0">
                    <span class="font-bold text-xs text-brand-700">SN</span>
                </div>
                <div class="flex flex-col overflow-hidden">
                    <span class="font-label-sm text-label-sm text-on-surface truncate">{{ auth()->user()->name }}</span>
                    <span class="font-body-xs text-body-xs text-text-faint-light truncate">{{ auth()->user()->email }}</span>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar dari akun ini?')">
                @csrf
                <button type="submit" title="Keluar"
                        class="w-8 h-8 rounded-full flex items-center justify-center text-on-surface-variant hover:text-red-600 hover:bg-red-50 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Area Konten Utama --}}
    <div class="lg:pl-72">
        {{-- Top Header Bar --}}
        <header class="fixed top-0 left-0 lg:left-72 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-4 sm:px-space-xl gap-3">
            <div class="flex items-center gap-2.5 sm:gap-space-md flex-1 max-w-md">
                <button type="button" onclick="openCompanySidebar()" aria-label="Buka menu sidebar"
                        class="lg:hidden p-2 -ml-1 rounded-xl text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[24px]">menu</span>
                </button>
                <a href="{{ Route::has('perusahaan.dashboard') ? route('perusahaan.dashboard') : '#' }}" class="flex lg:hidden items-center gap-2 shrink-0">
                    <div class="w-8 h-8 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">school</span>
                    </div>
                    <span class="font-headline-md font-bold text-base text-on-surface">MABU</span>
                </a>
                <div class="relative w-full hidden sm:block">
                    <span class="material-symbols-outlined absolute left-space-sm top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
                    <input type="text"
                           placeholder="Cari pelamar, posisi kerja, atau shift..."
                           class="w-full pl-10 pr-space-md py-2 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-brand-500 transition-all">
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-space-md">
                <a href="{{ Route::has('perusahaan.lowongan.create') ? route('perusahaan.lowongan.create') : '#' }}"
                   class="inline-flex items-center gap-space-xs px-3 sm:px-space-md py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span class="hidden sm:inline">Buat Lowongan</span>
                </a>

                <button type="button" aria-label="Bantuan" class="hidden sm:inline-flex relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">
                    <span class="material-symbols-outlined text-[22px]">help_outline</span>
                </button>

                <a href="{{ Route::has('perusahaan.notifikasi') ? route('perusahaan.notifikasi') : '#' }}"
                   aria-label="Notifikasi" class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">
                    <span class="material-symbols-outlined text-[22px]">notifications</span>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-danger"></span>
                </a>

                <div class="h-6 w-px bg-outline-variant/30"></div>

                <a href="{{ Route::has('perusahaan.profil') ? route('perusahaan.profil') : '#' }}" title="Profil Usaha" aria-label="Profil Usaha" class="flex items-center">
                    <div class="w-8 h-8 rounded-full overflow-hidden border border-brand-100 bg-brand-50 flex items-center justify-center shadow-sm">
                        <span class="font-bold text-xs text-brand-700">SN</span>
                    </div>
                </a>
            </div>
        </header>

        {{-- Isi Halaman Dinamis --}}
        <main class="w-full pt-24 px-4 sm:px-space-xl pb-space-2xl bg-surface min-h-screen">
            @yield('content')
        </main>
    </div>

    <script>
        function openCompanySidebar() {
            const sidebar = document.getElementById('companySidebar');
            const backdrop = document.getElementById('companySidebarBackdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
        }

        function closeCompanySidebar() {
            const sidebar = document.getElementById('companySidebar');
            const backdrop = document.getElementById('companySidebarBackdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeCompanySidebar();
        });
    </script>

    @stack('scripts')
</body>
</html>
