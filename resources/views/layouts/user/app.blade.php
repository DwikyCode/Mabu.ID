<!DOCTYPE html>
<html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1552C8">

    <title>@yield('title', 'MABU - Portal Kerja Fleksibel & Part-Time')</title>

    <!-- Google Fonts: Figtree + Inter (Clearday Typography) -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#1257E3",
                        "primary-hover": "#0E46BD",
                        tint: "#DCEBFD",
                        surface: "#FCFCFE",
                        tray: "#EEF2F8",
                        ink: "#0B1220",
                        muted: "#5A6475",
                        "sky-top": "#1552C8",
                        "sky-mid": "#1B63D6",
                        "sky-low": "#4A90EA",
                        success: "#176B39",
                        danger: "#C5221F"
                    },
                    fontFamily: {
                        heading: ["Figtree", "sans-serif"],
                        sans: ["Inter", "sans-serif"]
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #FCFCFE;
            color: #0B1220;
            font-family: "Inter", sans-serif;
            overflow-x: hidden;
        }
        .cd-num { font-variant-numeric: tabular-nums lining-nums; }
        .cd-sky {
            background: linear-gradient(180deg, #1552C8 0%, #1B63D6 58%, #4A90EA 100%);
        }
        .cd-tray {
            background: #EEF2F8;
            padding: 8px;
            border-radius: 28px;
        }
        .cd-face {
            background: #FFFFFF;
            border: 1px solid rgba(11, 18, 32, 0.08);
            border-radius: 20px;
        }
        .cd-glass-rim {
            background: rgba(255, 255, 255, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.38);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 6px;
            border-radius: 24px;
            box-shadow: 0 24px 60px -18px rgba(11, 18, 32, 0.24);
        }
        .cd-glass-face {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(11, 18, 32, 0.06);
            border-radius: 18px;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 24;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-surface text-ink antialiased selection:bg-primary selection:text-white min-h-screen flex flex-col justify-between">

    <!-- Navbar Partial -->
    @include('partials.navbar-landing')

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Partial -->
    @include('partials.footer-landing')

    @stack('scripts')
</body>

</html>
