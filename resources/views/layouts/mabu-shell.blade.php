<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', $defaultTitle ?? 'MABU - Mahasiswa Butuh Uang')</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#004ac6",
                        "primary-container": "#2563eb",
                        "primary-light": "#eef3ff",
                        "primary-fixed": "#dbe1ff",
                        "primary-fixed-dim": "#b4c5ff",
                        "tertiary-container": "#007d55",
                        "on-tertiary": "#ffffff",
                        secondary: "#0058be",
                        "surface-tint": "#0053db",
                        "surface-container": "#eaedff",
                        "surface-container-low": "#f2f3ff",
                        "surface-container-high": "#e2e7ff",
                        "surface-container-lowest": "#ffffff",
                        "surface-variant": "#dae2fd",
                        surface: "#faf8ff",
                        background: "#faf8ff",
                        ink: "#131b2e",
                        "on-background": "#131b2e",
                        "on-surface": "#131b2e",
                        "on-surface-variant": "#434655",
                        "on-primary": "#ffffff",
                        muted: "#64748b",
                        "text-muted-light": "#475569",
                        "text-faint-light": "#94A3B8",
                        "border-light": "#E2E8F0",
                        "bg-subtle-light": "#F8FAFC",
                        "bg-dark": "#060B16",
                        "brand-50": "#EFF6FF",
                        "brand-100": "#DBEAFE",
                        "brand-400": "#60A5FA",
                        "brand-500": "#3B82F6",
                        "brand-600": "#2563EB",
                        "brand-700": "#1D4ED8",
                        "brand-900": "#1E3A8A",
                        "inverse-surface": "#283044",
                        "inverse-on-surface": "#eef0ff",
                        success: "#10B981",
                        warning: "#F59E0B",
                        danger: "#EF4444",
                        error: "#ba1a1a",
                        info: "#06B6D4",
                        purple: "#8B5CF6",
                        outline: "#737686",
                        "outline-variant": "#c3c6d7"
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
                        heading: ["Plus Jakarta Sans", "sans-serif"],
                        sans: ["Inter", "sans-serif"],
                        "headline-xl": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-md": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-sm": ["Plus Jakarta Sans", "sans-serif"],
                        "stat-metric": ["Plus Jakarta Sans", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "body-sm": ["Inter", "sans-serif"],
                        "body-xs": ["Inter", "sans-serif"],
                        "label-lg": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"]
                    },
                    fontSize: {
                        "headline-xl": ["32px", { lineHeight: "40px", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "headline-lg": ["24px", { lineHeight: "32px", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "headline-md": ["20px", { lineHeight: "28px", letterSpacing: "-0.01em", fontWeight: "700" }],
                        "headline-sm": ["16px", { lineHeight: "24px", fontWeight: "700" }],
                        "stat-metric": ["36px", { lineHeight: "44px", letterSpacing: "-0.02em", fontWeight: "800" }],
                        "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
                        "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
                        "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }],
                        "body-xs": ["12px", { lineHeight: "16px", fontWeight: "400" }],
                        "label-lg": ["16px", { lineHeight: "24px", fontWeight: "600" }],
                        "label-md": ["14px", { lineHeight: "20px", fontWeight: "600" }],
                        "label-sm": ["12px", { lineHeight: "16px", fontWeight: "600" }]
                    }
                }
            }
        }
    </script>
    <style>
        body { overscroll-behavior: none; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
        }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    </style>
    @stack('styles')
</head>
<body class="bg-surface font-sans text-ink antialiased min-h-screen">
    @php
        $shellUser = auth()->user();
        $shellName = $profileName ?? $shellUser?->name ?? 'Pengguna';
        $shellSubtitle = $profileSubtitle ?? $shellUser?->email ?? 'MABU';
        $shellInitials = $profileInitials ?? (collect(preg_split('/\s+/', trim($shellName), -1, PREG_SPLIT_NO_EMPTY))
            ->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('') ?: 'MB');
        $shellBrandIcon = $brandIcon ?? 'school';
        $shellBrandSubtitle = $brandSubtitle ?? 'MAHASISWA BUTUH UANG';
        $shellMobileBrand = $mobileBrand ?? 'MABU';
        $shellHomeUrl = $homeUrl ?? '#';
        $shellProfileUrl = $profileUrl ?? '#';
        $shellProfileActive = $profileActive ?? false;
        $shellProfileLabel = $profileLabel ?? 'Profil';
    @endphp

    <!-- BACKDROP SIDEBAR MOBILE -->
    <div id="mabuSidebarBackdrop" onclick="closeMabuSidebar()" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs hidden lg:hidden transition-opacity"></div>

    <!-- SIDEBAR KIRI -->
    <aside id="mabuSidebar" class="fixed left-0 top-0 h-screen w-72 bg-surface-container-lowest z-50 flex flex-col justify-between border-r border-slate-200/80 shadow-[0_1px_8px_rgba(0,0,0,0.04)] transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="flex flex-col overflow-y-auto">
            <!-- Brand Logo -->
            <div class="px-6 pt-6 pb-4 flex items-center justify-between gap-2">
                <a href="{{ $shellHomeUrl }}" class="flex items-center gap-2.5">
                    <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center text-white shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-[24px]">{{ $shellBrandIcon }}</span>
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-center gap-0.5">
                            <span class="font-heading text-lg font-extrabold text-ink tracking-tight">MABU</span>
                            <span class="font-heading text-lg font-extrabold text-primary">.</span>
                        </div>
                        <span class="font-heading text-[11px] font-bold uppercase tracking-wider text-outline">{{ $shellBrandSubtitle }}</span>
                    </div>
                </a>
                <button type="button" onclick="closeMabuSidebar()" aria-label="Tutup menu"
                        class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-ink transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <!-- Menu Navigasi Sidebar -->
            <div class="px-4 py-2">
                <nav class="flex flex-col gap-1.5" aria-label="{{ $navAriaLabel ?? 'Navigasi Utama' }}">
                    @yield('sidebar-nav')
                </nav>
            </div>
        </div>

        <!-- Card Profil & Logout di Bawah Sidebar -->
        <div class="p-3 mx-3 mb-3 rounded-xl bg-surface-container-low flex items-center justify-between gap-2">
            <a href="{{ $shellProfileUrl }}" class="flex items-center gap-2.5 min-w-0 flex-1 hover:opacity-80 transition">
                <div class="w-9 h-9 rounded-full bg-primary shrink-0 flex items-center justify-center text-white font-heading font-bold text-xs">
                    {{ $shellInitials }}
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-heading text-xs font-bold text-ink truncate">{{ $shellName }}</span>
                    <span class="text-[11px] text-outline truncate">{{ $shellSubtitle }}</span>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar dari akun ini?')">
                @csrf
                <button type="submit" title="Keluar" aria-label="Keluar"
                        class="w-8 h-8 rounded-full flex items-center justify-center text-outline hover:text-red-600 hover:bg-red-50 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN KANAN (TOPBAR + MAIN) -->
    <div class="lg:pl-72 flex flex-col min-h-screen">
        <!-- TOPBAR -->
        <header class="sticky top-0 z-40 h-16 bg-surface-container-lowest/85 backdrop-blur-xl px-4 sm:px-8 flex items-center justify-between gap-3 border-b border-slate-200/70">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <!-- Tombol Hamburger Sidebar (Mobile & Tablet) -->
                <button type="button" onclick="openMabuSidebar()" aria-label="Buka menu sidebar"
                        class="lg:hidden p-2 -ml-1 rounded-xl text-slate-600 hover:bg-surface-container-high hover:text-ink transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[24px]">menu</span>
                </button>

                <!-- Logo untuk layar kecil (Mobile) -->
                <a href="{{ $shellHomeUrl }}" class="flex lg:hidden items-center gap-2 shrink-0">
                    <div class="w-8 h-8 rounded-lg bg-primary text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">{{ $shellBrandIcon }}</span>
                    </div>
                    <span class="font-heading font-extrabold text-base text-ink">{{ $shellMobileBrand }}</span>
                </a>

                @yield('topbar-left')
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @yield('topbar-actions')

                <a href="{{ $shellProfileUrl }}" title="{{ $shellProfileLabel }}" aria-label="{{ $shellProfileLabel }}"
                   class="flex items-center justify-center p-1 rounded-full transition {{ $shellProfileActive ? 'ring-2 ring-primary/30 bg-surface-container-high' : 'hover:bg-slate-100' }}">
                    <div class="w-8 h-8 rounded-full bg-primary text-white font-heading font-bold text-xs flex items-center justify-center">
                        {{ $shellInitials }}
                    </div>
                </a>
            </div>
        </header>

        <!-- AREA KONTEN UTAMA -->
        <main class="flex-1 w-full px-4 sm:px-8 py-6">
            @yield('content')
        </main>
    </div>

    <script>
        function openMabuSidebar() {
            const sidebar = document.getElementById('mabuSidebar');
            const backdrop = document.getElementById('mabuSidebarBackdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
        }

        function closeMabuSidebar() {
            const sidebar = document.getElementById('mabuSidebar');
            const backdrop = document.getElementById('mabuSidebarBackdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMabuSidebar();
        });
    </script>
    @stack('scripts')
</body>
</html>
