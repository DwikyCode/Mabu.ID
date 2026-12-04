<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>MABU Admin — Main Page Admin</title>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "brand-100": "#DBEAFE",
            "bg-dark": "#060B16",
            "tertiary": "#943700",
            "primary-container": "#2563eb",
            "tertiary-fixed-dim": "#ffb596",
            "surface-hover-dark": "#131D31",
            "on-primary-fixed": "#00174b",
            "text-muted-dark": "#9FB0C8",
            "on-surface": "#131b2e",
            "border-dark": "#1E2A40",
            "on-error-container": "#93000a",
            "text-faint-light": "#94A3B8",
            "primary-fixed-dim": "#b4c5ff",
            "on-tertiary-fixed-variant": "#7d2d00",
            "success": "#10B981",
            "brand-600": "#2563EB",
            "on-error": "#ffffff",
            "secondary-fixed": "#d8e2ff",
            "on-primary-fixed-variant": "#003ea8",
            "brand-400": "#60A5FA",
            "bg-subtle-light": "#F8FAFC",
            "surface-tint": "#0053db",
            "on-secondary": "#ffffff",
            "warning": "#F59E0B",
            "primary-fixed": "#dbe1ff",
            "border-light": "#E2E8F0",
            "on-surface-variant": "#434655",
            "on-tertiary-container": "#ffede6",
            "surface-container-lowest": "#ffffff",
            "error": "#ba1a1a",
            "secondary": "#0058be",
            "inverse-primary": "#b4c5ff",
            "bg-subtle-dark": "#0A1220",
            "on-tertiary": "#ffffff",
            "inverse-on-surface": "#eef0ff",
            "tertiary-container": "#bc4800",
            "secondary-container": "#2170e4",
            "inverse-surface": "#283044",
            "tertiary-fixed": "#ffdbcd",
            "text-dark": "#F1F5F9",
            "outline": "#737686",
            "surface-container-low": "#f2f3ff",
            "on-secondary-container": "#fefcff",
            "on-secondary-fixed": "#001a42",
            "surface": "#faf8ff",
            "surface-variant": "#dae2fd",
            "on-tertiary-fixed": "#360f00",
            "brand-700": "#1D4ED8",
            "error-container": "#ffdad6",
            "on-primary-container": "#eeefff",
            "on-primary": "#ffffff",
            "brand-900": "#1E3A8A",
            "text-muted-light": "#475569",
            "on-background": "#131b2e",
            "surface-container-high": "#e2e7ff",
            "background": "#faf8ff",
            "brand-500": "#3B82F6",
            "surface-container-highest": "#dae2fd",
            "surface-bright": "#faf8ff",
            "primary": "#004ac6",
            "outline-variant": "#c3c6d7",
            "surface-container": "#eaedff",
            "surface-dim": "#d2d9f4",
            "secondary-fixed-dim": "#adc6ff",
            "surface-dark": "#0E1626",
            "info": "#06B6D4",
            "brand-50": "#EFF6FF",
            "text-faint-dark": "#6B7C96",
            "purple": "#8B5CF6",
            "danger": "#EF4444",
            "on-secondary-fixed-variant": "#004395"
          },
          "borderRadius": {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          "spacing": {
            "gutter": "1rem",
            "space-2xl": "3rem",
            "margin": "1.5rem",
            "space-xxs": "0.25rem",
            "space-xs": "0.5rem",
            "margin-mobile": "1rem",
            "gutter-mobile": "0.75rem",
            "space-3xl": "4rem",
            "space-md": "1rem",
            "space-sm": "0.75rem",
            "space-lg": "1.5rem",
            "space-xl": "2rem"
          },
          "fontFamily": {
            "label-sm": ["Inter"],
            "label-lg": ["Inter"],
            "body-xs": ["Inter"],
            "display-hero": ["Plus Jakarta Sans"],
            "stat-metric": ["Plus Jakarta Sans"],
            "body-sm": ["Inter"],
            "body-lg": ["Inter"],
            "headline-sm": ["Plus Jakarta Sans"],
            "body-md": ["Inter"],
            "label-md": ["Inter"],
            "headline-lg": ["Plus Jakarta Sans"],
            "display-hero-mobile": ["Plus Jakarta Sans"],
            "headline-xl": ["Plus Jakarta Sans"],
            "headline-md": ["Plus Jakarta Sans"]
          },
          "fontSize": {
            "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "600" }],
            "label-lg": ["16px", { "lineHeight": "24px", "fontWeight": "600" }],
            "body-xs": ["12px", { "lineHeight": "16px", "fontWeight": "400" }],
            "display-hero": ["44px", { "lineHeight": "52px", "letterSpacing": "-0.02em", "fontWeight": "800" }],
            "stat-metric": ["36px", { "lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "800" }],
            "body-sm": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
            "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
            "headline-sm": ["16px", { "lineHeight": "24px", "fontWeight": "700" }],
            "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
            "label-md": ["14px", { "lineHeight": "20px", "fontWeight": "600" }],
            "headline-lg": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.015em", "fontWeight": "700" }],
            "display-hero-mobile": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.015em", "fontWeight": "800" }],
            "headline-xl": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "headline-md": ["20px", { "lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "700" }]
          }
        }
      }
    }
  </script>
</head>
@php
    $namaAdmin = auth()->user()?->name ?? 'Admin';
    $metrik = $metrik ?? ['user' => 3842, 'perusahaan' => 418, 'lowongan' => 186, 'pertumbuhan' => 12, 'menunggu' => 12];
    $antrean = $antrean ?? [
        ['nama' => 'Kopi Kenangan - Cabang Gubeng', 'ikon' => 'local_cafe', 'lengkap' => true, 'waktu' => '2 jam lalu'],
        ['nama' => 'Sego Njamoer - Royal Plaza', 'ikon' => 'restaurant', 'lengkap' => true, 'waktu' => '5 jam lalu'],
        ['nama' => 'Percetakan Jaya Mandiri', 'ikon' => 'print', 'lengkap' => false, 'waktu' => 'kemarin'],
    ];
@endphp
<body class="bg-background text-on-background antialiased selection:bg-brand-100 selection:text-brand-900 min-h-screen flex flex-col lg:flex-row">
<!-- Mobile Header -->
<header class="lg:hidden bg-surface-container-lowest border-b border-border-light px-4 h-16 flex items-center justify-between sticky top-0 z-30">
<a class="flex items-center gap-2.5" href="#">
<div class="w-8 h-8 rounded-lg bg-brand-600 flex items-center justify-center text-on-primary shadow-sm">
<span class="material-symbols-outlined text-[20px]">bolt</span>
</div>
<span class="font-headline-lg text-headline-md text-brand-600 tracking-tight">MABU ADMIN</span>
</a>
<img class="w-8 h-8 rounded-full object-cover border border-border-light" data-alt="A clean, friendly portrait photograph of a young Indonesian male administrator named Dwiky Rahman wearing a smart casual navy polo shirt, smiling warmly in a bright modern office with soft natural lighting, minimalist light-mode aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDXjxy1Ebv0805SdbuTMflxTNtuT2dZwVbx-Ai8_Evuh5kO8P6In_Q3zzSpXPfwIYciqXudtsvnufAlysTY1NtPesfyJgMPx_wYGBa9axeBOCQZx__xZZQstkdqy-YMGMplMiyltsmqTEgCelzR4XIu80fchQRMd-Cbpp9FsxqdQas12fe2J-033AfCkfxB_uHt6yNs54EfBLCz8sMlJ8dv-0m6j48bcYw0NNWShtM">
</header>
<!-- Left Sidebar Navigation -->
<aside class="hidden lg:flex lg:flex-col lg:justify-between w-64 shrink-0 bg-surface-container-lowest dark:bg-surface-dark border-r border-border-light dark:border-border-dark sticky top-0 h-screen z-30">
<div class="p-6 space-y-8">
<!-- Brand Logo -->
<a class="flex items-center gap-2.5" href="#">
<div class="w-8 h-8 rounded-lg bg-brand-600 flex items-center justify-center text-on-primary shadow-sm">
<span class="material-symbols-outlined text-[20px]">bolt</span>
</div>
<span class="font-headline-lg text-headline-md text-brand-600 dark:text-brand-400 tracking-tight">MABU ADMIN</span>
</a>
<!-- Menu Navigasi Vertikal -->
<nav aria-label="Navigasi Utama" class="space-y-1.5">
<a class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg bg-brand-50 text-brand-600 dark:text-brand-400 font-label-md text-label-sm transition-colors duration-200" href="#">
<span class="material-symbols-outlined text-[20px]">dashboard</span>
<span>Main Page Admin</span>
</a>

<a class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-text-muted-light dark:text-text-muted-dark font-label-md text-label-sm hover:bg-bg-subtle-light dark:hover:bg-surface-hover-dark hover:text-on-surface dark:hover:text-text-dark transition-colors duration-200" href="#">
<span class="material-symbols-outlined text-[20px]">group</span>
<span>Kelola User</span>
</a>
<a class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-text-muted-light dark:text-text-muted-dark font-label-md text-label-sm hover:bg-bg-subtle-light dark:hover:bg-surface-hover-dark hover:text-on-surface dark:hover:text-text-dark transition-colors duration-200" href="#">
<span class="material-symbols-outlined text-[20px]">storefront</span>
<span>Kelola Perusahaan</span>
</a>
<a class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-text-muted-light dark:text-text-muted-dark font-label-md text-label-sm hover:bg-bg-subtle-light dark:hover:bg-surface-hover-dark hover:text-on-surface dark:hover:text-text-dark transition-colors duration-200" href="#">
<span class="material-symbols-outlined text-[20px]">work</span>
<span>Kelola Lowongan</span>
</a>
</nav>
</div>
<!-- Profil Admin di Bagian Bawah Sidebar -->
<div class="p-4 border-t border-border-light dark:border-border-dark">
<div class="flex items-center gap-3 p-2 rounded-lg hover:bg-bg-subtle-light dark:hover:bg-surface-hover-dark transition-colors duration-200">
<img class="w-9 h-9 rounded-full object-cover border border-border-light shrink-0" data-alt="A clean, friendly portrait photograph of a young Indonesian male administrator named Dwiky Rahman wearing a smart casual navy polo shirt, smiling warmly in a bright modern office with soft natural lighting, minimalist light-mode aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDXjxy1Ebv0805SdbuTMflxTNtuT2dZwVbx-Ai8_Evuh5kO8P6In_Q3zzSpXPfwIYciqXudtsvnufAlysTY1NtPesfyJgMPx_wYGBa9axeBOCQZx__xZZQstkdqy-YMGMplMiyltsmqTEgCelzR4XIu80fchQRMd-Cbpp9FsxqdQas12fe2J-033AfCkfxB_uHt6yNs54EfBLCz8sMlJ8dv-0m6j48bcYw0NNWShtM">
<div class="leading-tight min-w-0">
<p class="font-label-md text-label-sm text-on-surface dark:text-text-dark truncate">{{ $namaAdmin }}</p>
<p class="font-body-xs text-body-xs text-text-muted-light dark:text-text-muted-dark truncate">Admin MABU</p>
</div>
</div>
</div>
</aside>
<!-- Main Canvas -->
<main class="flex-1 min-w-0 px-6 lg:px-10 py-8 max-w-[1200px] w-full mx-auto space-y-8">
<!-- 1. Header Sapaan Ringkas -->
<section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
<div class="space-y-1">
<h1 class="font-headline-xl text-headline-xl text-on-surface">Selamat datang, {{ $namaAdmin }}👋</h1>
<p class="font-body-md text-body-md text-text-muted-light">
            Pantau aktivitas platform MABU, kelola pengguna, perusahaan mitra, dan lowongan aktif.
          </p>
</div>
<div class="shrink-0">

</div>
</section>
<!-- 2. 4 Kartu Metrik Utama -->
<section class="grid grid-cols-1 sm:grid-cols-2 gap-5 lg:grid-cols-3">
<!-- Card 1 -->
<div class="bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col justify-between space-y-4">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-text-muted-light">Total User (Mahasiswa &amp; Pelajar)</span>
<div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">group</span>
</div>
</div>
<div class="space-y-1">
<p class="font-stat-metric text-stat-metric text-on-surface">{{ number_format($metrik['user'], 0, ',', '.') }}</p>
<p class="font-label-sm text-label-sm text-success flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">trending_up</span>
<span>+{{ $metrik['pertumbuhan'] }}% bulan ini</span>
</p>
</div>
</div>
<!-- Card 2 -->
<div class="bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col justify-between space-y-4">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-text-muted-light">Perusahaan / Mitra UMKM</span>
<div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">storefront</span>
</div>
</div>
<div class="space-y-1">
<p class="font-stat-metric text-stat-metric text-on-surface">{{ number_format($metrik['perusahaan'], 0, ',', '.') }}</p>
<p class="font-label-sm text-label-sm text-warning flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">schedule</span>
<span>{{ $metrik['menunggu'] }} menunggu verifikasi</span>
</p>
</div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col justify-between space-y-4">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-text-muted-light">Lowongan Aktif</span>
<div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">work</span>
</div>
</div>
<div class="space-y-1">
<p class="font-stat-metric text-stat-metric text-on-surface">{{ number_format($metrik['lowongan'], 0, ',', '.') }}</p>
<p class="font-label-sm text-label-sm text-success flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span>Terverifikasi</span>
</p>
</div>
</div>
<!-- Card 4 -->

</section>
<!-- 3. Bagian Utama (2 Kolom Seimbang) -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
<!-- Kolom Kiri (Lebih Lebar): Antrean Verifikasi Perusahaan -->
<div class="lg:col-span-8 bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm space-y-5">
<div class="flex items-center justify-between">
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Antrean Verifikasi Perusahaan</h2>
<p class="font-body-sm text-body-sm text-text-muted-light">Tinjau kelengkapan dokumen NIB dan KTP mitra UMKM baru.</p>
</div>
<span class="px-3 py-1 rounded-full bg-brand-50 text-brand-600 font-label-sm text-label-sm">
              {{ count($antrean) }} Menunggu
            </span>
</div>
<div class="divide-y divide-border-light" id="verificationQueue">
@forelse ($antrean as $mitra)
<div class="py-4 first:pt-2 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4 verification-item">
<div class="flex items-start gap-3.5">
<div class="w-11 h-11 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">{{ $mitra['ikon'] }}</span>
</div>
<div class="space-y-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface">{{ $mitra['nama'] }}</h3>
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-bg-subtle-light border border-border-light font-label-sm text-label-sm text-text-muted-light">
<span class="material-symbols-outlined text-[14px] {{ $mitra['lengkap'] ? 'text-success' : 'text-warning' }}">{{ $mitra['lengkap'] ? 'check_circle' : 'pending' }}</span>
                      {{ $mitra['lengkap'] ? 'Dokumen: NIB & KTP Lengkap' : 'Dokumen: KTP Terlampir (NIB Menunggu)' }}
                    </span>
<span class="font-body-xs text-body-xs text-text-faint-light">Diajukan {{ $mitra['waktu'] }}</span>
</div>
</div>
</div>
<div class="flex items-center gap-2.5 shrink-0">
<button class="px-4 py-2 rounded-lg border border-border-light text-on-surface font-label-md text-label-md hover:bg-bg-subtle-light transition-colors duration-200" onclick="handleVerification(this, @js($mitra['nama']), 'ditolak')" type="button">
                  Tolak
                </button>
<button class="px-4 py-2 rounded-lg bg-brand-600 text-on-primary font-label-md text-label-md hover:bg-brand-700 transition-colors duration-200 shadow-sm" onclick="handleVerification(this, @js($mitra['nama']), 'disetujui')" type="button">
                  Setujui
                </button>
</div>
</div>
@empty
<p class="py-4 text-text-muted-light">Tidak ada antrean verifikasi.</p>
@endforelse
</div>
</div>
<!-- Kolom Kanan: Aksi Cepat & Aktivitas Terbaru -->
<div class="lg:col-span-4 space-y-6">
<!-- Aksi Cepat -->
<div class="bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm space-y-4">
<h2 class="font-headline-md text-headline-md text-on-surface">Aksi Cepat</h2>
<div class="space-y-2.5">
<a class="flex items-center justify-between p-3.5 rounded-lg border border-border-light bg-bg-subtle-light hover:bg-brand-50 hover:border-brand-100 transition-colors duration-200 group" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-[20px] text-brand-600">group</span>
<span class="font-label-md text-label-md text-on-surface group-hover:text-brand-600">Kelola User</span>
</div>
<span class="material-symbols-outlined text-[18px] text-text-faint-light group-hover:text-brand-600">chevron_right</span>
</a>
<a class="flex items-center justify-between p-3.5 rounded-lg border border-border-light bg-bg-subtle-light hover:bg-brand-50 hover:border-brand-100 transition-colors duration-200 group" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-[20px] text-brand-600">storefront</span>
<span class="font-label-md text-label-md text-on-surface group-hover:text-brand-600">Kelola Perusahaan</span>
</div>
<span class="material-symbols-outlined text-[18px] text-text-faint-light group-hover:text-brand-600">chevron_right</span>
</a>
<a class="flex items-center justify-between p-3.5 rounded-lg border border-border-light bg-bg-subtle-light hover:bg-brand-50 hover:border-brand-100 transition-colors duration-200 group" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-[20px] text-brand-600">work</span>
<span class="font-label-md text-label-md text-on-surface group-hover:text-brand-600">Kelola Lowongan</span>
</div>
<span class="material-symbols-outlined text-[18px] text-text-faint-light group-hover:text-brand-600">chevron_right</span>
</a>
</div>
</div>
<!-- Aktivitas Terbaru -->
<div class="bg-surface-container-lowest border border-border-light rounded-xl p-6 shadow-sm space-y-4">
<h2 class="font-headline-md text-headline-md text-on-surface">Aktivitas Terbaru</h2>
<div class="space-y-4">
<div class="flex items-start gap-3">
<div class="w-2 h-2 rounded-full bg-success mt-2 shrink-0"></div>
<div>
<p class="font-body-sm text-body-sm text-on-surface">{{ $namaAdmin }} menyetujui verifikasi <span class="font-label-md">Warung Mbak Tin</span>.
                  </p>
<p class="font-body-xs text-body-xs text-text-faint-light mt-0.5">15 menit yang lalu</p>
</div>
</div>
<div class="flex items-start gap-3">
<div class="w-2 h-2 rounded-full bg-brand-600 mt-2 shrink-0"></div>
<div>
<p class="font-body-sm text-body-sm text-on-surface">
                    Lowongan baru <span class="font-label-md">Barista Part-Time</span> dipublikasikan oleh Janji Jiwa.
                  </p>
<p class="font-body-xs text-body-xs text-text-faint-light mt-0.5">1 jam yang lalu</p>
</div>
</div>
<div class="flex items-start gap-3">
<div class="w-2 h-2 rounded-full bg-warning mt-2 shrink-0"></div>
<div>
<p class="font-body-sm text-body-sm text-on-surface">
                    1 laporan kendala baru diterima dari mahasiswa terkait jadwal shift.
                  </p>
<p class="font-body-xs text-body-xs text-text-faint-light mt-0.5">3 jam yang lalu</p>
</div>
</div>
</div>
</div>
</div>
</section>
</main>
<!-- Toast Notification -->
<div class="fixed bottom-6 right-6 z-50 items-center gap-3 px-4 py-3 rounded-xl bg-inverse-surface text-inverse-on-surface shadow-lg font-body-sm text-body-sm hidden" id="toast">
<span class="material-symbols-outlined text-[20px] text-success">check_circle</span>
<span id="toastMessage">Laporan ringkasan MABU sedang diunduh...</span>
</div>
<script>
    function showToast(message) {
      const toast = document.getElementById('toast');
      const toastMessage = document.getElementById('toastMessage');
      toastMessage.textContent = message;
      toast.classList.remove('hidden');
      toast.classList.add('flex');
      setTimeout(() => {
        toast.classList.add('hidden');
        toast.classList.remove('flex');
      }, 3000);
    }

    function handleVerification(button, companyName, status) {
      const row = button.closest('.verification-item');
      row.style.opacity = '0.5';
      row.style.pointerEvents = 'none';
      showToast(`${companyName} telah ${status}.`);
    }

    document.getElementById('downloadReportBtn')?.addEventListener('click', () => {
      showToast('Laporan ringkasan MABU sedang diunduh...');
    });
  </script>


</body></html>
