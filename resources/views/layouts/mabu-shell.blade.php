<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="theme-color" content="#1552C8"/>
    <title>@yield('title', $defaultTitle ?? 'MABU - Mahasiswa Butuh Uang')</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#1257E3",
                        "primary-hover": "#0E46BD",
                        "primary-pressed": "#0B3A9E",
                        "primary-container": "#1257E3",
                        "primary-light": "#DCEBFD",
                        "primary-fixed": "#DCEBFD",
                        "primary-fixed-dim": "#B8D6FA",
                        "tertiary-container": "#176B39",
                        "on-tertiary": "#FFFFFF",
                        secondary: "#1B63D6",
                        "surface-tint": "#1257E3",
                        "surface-container": "#E6ECF5",
                        "surface-container-low": "#EEF2F8",
                        "surface-container-high": "#DCEBFD",
                        "surface-container-lowest": "#FFFFFF",
                        "surface-variant": "#DCEBFD",
                        surface: "#FCFCFE",
                        background: "#FCFCFE",
                        ink: "#0B1220",
                        "on-background": "#0B1220",
                        "on-surface": "#0B1220",
                        "on-surface-variant": "#5A6475",
                        "on-primary": "#FFFFFF",
                        muted: "#5A6475",
                        "text-muted-light": "#5A6475",
                        "text-faint-light": "#7A8599",
                        "border-light": "rgba(11, 18, 32, 0.08)",
                        "bg-subtle-light": "#EEF2F8",
                        "bg-dark": "#0B1220",
                        "brand-50": "#EEF5FF",
                        "brand-100": "#DCEBFD",
                        "brand-400": "#4A90EA",
                        "brand-500": "#1B63D6",
                        "brand-600": "#1257E3",
                        "brand-700": "#0E46BD",
                        "brand-900": "#0B1220",
                        "inverse-surface": "#0B1220",
                        "inverse-on-surface": "#FCFCFE",
                        success: "#176B39",
                        warning: "#B45309",
                        danger: "#C5221F",
                        error: "#C5221F",
                        info: "#1257E3",
                        purple: "#4F46E5",
                        outline: "#5A6475",
                        "outline-variant": "rgba(11, 18, 32, 0.16)"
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
                        heading: ["Figtree", "sans-serif"],
                        sans: ["Inter", "sans-serif"],
                        "headline-xl": ["Figtree", "sans-serif"],
                        "headline-lg": ["Figtree", "sans-serif"],
                        "headline-md": ["Figtree", "sans-serif"],
                        "headline-sm": ["Figtree", "sans-serif"],
                        "stat-metric": ["Inter", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "body-sm": ["Inter", "sans-serif"],
                        "body-xs": ["Inter", "sans-serif"],
                        "label-lg": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"]
                    },
                    fontSize: {
                        "headline-xl": ["32px", { lineHeight: "1.12", letterSpacing: "-0.025em", fontWeight: "600" }],
                        "headline-lg": ["24px", { lineHeight: "1.2", letterSpacing: "-0.02em", fontWeight: "600" }],
                        "headline-md": ["20px", { lineHeight: "1.25", letterSpacing: "-0.015em", fontWeight: "600" }],
                        "headline-sm": ["16px", { lineHeight: "1.35", letterSpacing: "-0.01em", fontWeight: "600" }],
                        "stat-metric": ["34px", { lineHeight: "1.1", letterSpacing: "-0.025em", fontWeight: "600" }],
                        "body-lg": ["18px", { lineHeight: "1.55", fontWeight: "400" }],
                        "body-md": ["15px", { lineHeight: "1.55", fontWeight: "400" }],
                        "body-sm": ["14px", { lineHeight: "1.5", fontWeight: "400" }],
                        "body-xs": ["12px", { lineHeight: "1.45", fontWeight: "400" }],
                        "label-lg": ["15px", { lineHeight: "1.4", fontWeight: "500" }],
                        "label-md": ["14px", { lineHeight: "1.4", fontWeight: "500" }],
                        "label-sm": ["12px", { lineHeight: "1.35", fontWeight: "500" }]
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --cd-primary: #1257E3;
            --cd-primary-hover: #0E46BD;
            --cd-tint: #DCEBFD;
            --cd-surface: #FCFCFE;
            --cd-card: #FFFFFF;
            --cd-tray: #EEF2F8;
            --cd-ink: #0B1220;
            --cd-muted: #5A6475;
            --cd-sky-top: #1552C8;
            --cd-sky: #1B63D6;
            --cd-sky-low: #4A90EA;
            --cd-hairline: rgba(11, 18, 32, 0.08);
            --cd-hairline-strong: rgba(11, 18, 32, 0.16);
            --cd-ease: cubic-bezier(0.22, 1, 0.36, 1);
        }
        body {
            overscroll-behavior: none;
            background-color: var(--cd-surface);
            color: var(--cd-ink);
            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
        }
        .cd-num, .tabular-nums { font-variant-numeric: tabular-nums lining-nums; }
        .cd-tray {
            background: var(--cd-tray);
            padding: 8px;
            border-radius: 28px;
        }
        .cd-face {
            background: var(--cd-card);
            border: 1px solid var(--cd-hairline);
            border-radius: 20px;
        }
        .cd-sky-panel {
            background: linear-gradient(160deg, var(--cd-sky-top) 0%, var(--cd-sky) 62%, var(--cd-sky-low) 100%);
        }
        .cd-sky-grid {
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.09) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.09) 1px, transparent 1px);
            background-size: 36px 36px;
        }
        .cd-glass {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 24;
        }
        /* Clearday App-Wide Anti-Slop Surface & Typography Engine */
        main h1, main h2, main h3, main .font-heading {
            font-family: "Figtree", sans-serif !important;
            font-weight: 600;
            letter-spacing: -0.025em;
        }
        main .shadow-xs,
        main .shadow-2xs,
        main .shadow-sm,
        main .shadow-md,
        main .shadow-lg {
            box-shadow: none !important;
        }
        /* Frame primary white cards with Clearday's signature hairline + subtle #EEF2F8 tray */
        main section.bg-white,
        main section.bg-surface-container-lowest,
        main > div > div.bg-white.rounded-2xl,
        main > div > div.bg-white.rounded-3xl,
        main section > div.bg-white.rounded-2xl,
        main section > div.bg-surface-container-lowest.rounded-xl,
        main .grid > div.bg-white.rounded-2xl,
        main .grid > div.bg-surface-container-lowest.rounded-xl {
            border: 1px solid rgba(11, 18, 32, 0.08) !important;
            border-radius: 20px !important;
            box-shadow: 0 0 0 6px #EEF2F8 !important;
        }
        /* Clean hairline dividers & crisp inputs */
        main table thead tr {
            background-color: #EEF2F8 !important;
        }
        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        main select,
        main textarea {
            border-color: rgba(11, 18, 32, 0.09) !important;
            border-radius: 12px !important;
        }
        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        main select:focus,
        main textarea:focus {
            border-color: #1257E3 !important;
            box-shadow: 0 0 0 3px rgba(18, 87, 227, 0.14) !important;
        }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: rgba(11, 18, 32, 0.18); border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(11, 18, 32, 0.3); }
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
    <div id="mabuSidebarBackdrop" onclick="closeMabuSidebar()" class="fixed inset-0 z-40 bg-[#0B1220]/45 backdrop-blur-xs hidden lg:hidden transition-opacity"></div>

    <!-- SIDEBAR KIRI (Clearday Tray-Framed Flat Rail) -->
    <aside id="mabuSidebar" class="fixed left-0 top-0 h-screen w-72 bg-[#FCFCFE] lg:p-3 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]">
        <div class="h-full w-full lg:bg-[#EEF2F8] lg:p-1.5 lg:rounded-[26px]">
            <div class="h-full w-full bg-white lg:rounded-[20px] border-r lg:border border-[#0B1220]/[0.08] flex flex-col justify-between overflow-hidden">
                <div class="flex flex-col overflow-y-auto">
                    <!-- Brand Logo -->
                    <div class="px-5 pt-4 pb-3 flex items-center justify-between gap-2 border-b border-[#0B1220]/[0.06]">
                        <a href="{{ $shellHomeUrl }}" class="flex items-center overflow-hidden">
                            <img src="{{ asset('images/logo%20mabu%20teks.png') }}" alt="MABU" class="h-24 w-auto -my-5 object-contain">
                        </a>
                        <button type="button" onclick="closeMabuSidebar()" aria-label="Tutup menu"
                                class="lg:hidden p-1.5 rounded-full text-muted hover:bg-surface-container-low hover:text-ink transition-colors shrink-0">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>
                    </div>

                    <!-- Menu Navigasi Sidebar -->
                    <div class="px-3 py-4">
                        <nav class="flex flex-col gap-1" aria-label="{{ $navAriaLabel ?? 'Navigasi Utama' }}">
                            @yield('sidebar-nav')
                        </nav>
                    </div>
                </div>

                <!-- Card Profil & Logout di Bawah Sidebar -->
                <div class="p-2 mx-2.5 mb-2.5 rounded-[18px] bg-[#EEF2F8]">
                    <div class="p-2 rounded-[14px] bg-white border border-[#0B1220]/[0.08] flex items-center justify-between gap-2">
                        <a href="{{ $shellProfileUrl }}" class="flex items-center gap-2.5 min-w-0 flex-1 hover:opacity-80 transition">
                            <div class="w-8 h-8 rounded-full bg-[#DCEBFD] text-[#1257E3] border border-[#0B1220]/[0.08] shrink-0 flex items-center justify-center font-heading font-semibold text-xs">
                                {{ $shellInitials }}
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-heading text-xs font-semibold text-ink truncate">{{ $shellName }}</span>
                                <span class="text-[11px] text-muted truncate">{{ $shellSubtitle }}</span>
                            </div>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar dari akun ini?')">
                            @csrf
                            <button type="submit" title="Keluar" aria-label="Keluar"
                                    class="w-8 h-8 rounded-full flex items-center justify-center text-muted hover:text-[#C5221F] hover:bg-[#FDE7E5] transition-colors">
                                <span class="material-symbols-outlined text-[18px]">logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- KONTEN KANAN (TOPBAR + MAIN) -->
    <div class="lg:pl-72 flex flex-col min-h-screen">
        <!-- TOPBAR (Clearday Frosted Minimalist Bar) -->
        <header class="sticky top-0 z-40 h-16 bg-[#FCFCFE]/85 backdrop-blur-xl px-4 sm:px-8 flex items-center justify-between gap-3 border-b border-[#0B1220]/[0.08]">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <!-- Tombol Hamburger Sidebar (Mobile & Tablet) -->
                <button type="button" onclick="openMabuSidebar()" aria-label="Buka menu sidebar"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-ink text-white hover:bg-[#1B2740] transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[20px]">menu</span>
                </button>

                <!-- Logo untuk layar kecil (Mobile & Tablet) -->
                <a href="{{ $shellHomeUrl }}" class="flex lg:hidden items-center shrink-0">
                    <img src="{{ asset('images/logo%20mabu%20ikon.png') }}" alt="MABU" class="sm:hidden h-11 w-11 object-contain">
                    <img src="{{ asset('images/logo%20mabu%20teks.png') }}" alt="MABU" class="hidden sm:block h-20 w-auto -my-4 object-contain">
                </a>

                @yield('topbar-left')
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @yield('topbar-actions')

                <a href="{{ $shellProfileUrl }}" title="{{ $shellProfileLabel }}" aria-label="{{ $shellProfileLabel }}"
                   class="flex items-center justify-center p-0.5 rounded-full transition {{ $shellProfileActive ? 'ring-2 ring-primary/35' : 'hover:ring-2 hover:ring-[#0B1220]/10' }}">
                    <div class="w-8 h-8 rounded-full bg-primary text-white font-heading font-semibold text-xs flex items-center justify-center">
                        {{ $shellInitials }}
                    </div>
                </a>
            </div>
        </header>

        <!-- AREA KONTEN UTAMA -->
        <main class="flex-1 w-full px-4 sm:px-8 py-7">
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
