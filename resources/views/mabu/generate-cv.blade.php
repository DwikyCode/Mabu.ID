@extends('layouts.user.mabu')

@section('title', 'Generate CV - MABU')

@php
    $user = auth()->user();
    $profile = $user->profile;   // minat, tautan, keahlian
    $dataDiri = $user->dataDiri; // foto, alamat, pendidikan, tentang saya
    $pengalaman = $user->pengalaman; // sudah urut dari yang terbaru (lihat model User)

    // Sementara: tautan jadi "#" kalau route dari Hadi belum ada, supaya halaman tidak error
    $link = fn($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    $avatarUrl = $dataDiri?->photo_path ? asset('storage/' . $dataDiri->photo_path) : null;

    $labelStatus = ['mahasiswa' => 'Mahasiswa', 'pelajar' => 'Pelajar SMA/SMK', 'umum' => 'Umum'];

    $interests = $profile?->interests ?? [];
    // Keahlian belum disimpan di database (menunggu backend), jadi untuk sekarang selalu kosong
    $skills = $profile?->skills ?? [];

    // Hasil CV dari AI, dikirim backend setelah tombol Generate ditekan (nama sementara)
    $hasilCv = session('cv_hasil');

    $kontak = [
        ['icon' => 'mail', 'value' => $user->email],
        ['icon' => 'call', 'value' => $user->phone],
        ['icon' => 'location_on', 'value' => $dataDiri?->address],
    ];

    $pendidikan = [
        ['label' => 'Jenjang', 'value' => $labelStatus[$dataDiri?->education_level] ?? null],
        ['label' => 'Kampus / Sekolah', 'value' => $dataDiri?->campus],
        ['label' => 'Jurusan', 'value' => $dataDiri?->major],
        ['label' => 'Semester', 'value' => $dataDiri?->semester],
    ];

    $tautan = collect([
        ['label' => 'LinkedIn', 'url' => $profile?->linkedin_url],
        ['label' => 'Instagram', 'url' => $profile?->instagram_url],
        ['label' => 'Portofolio', 'url' => $profile?->portfolio_url],
    ])->concat(collect($profile?->custom_urls ?? [])
        ->filter(fn($url) => filled($url))
        ->map(fn($url) => ['label' => 'Tautan Lain', 'url' => $url]));

    // Kartu peringatan muncul kalau masih ada data penting yang kosong
    $profilBelumLengkap = collect([
        $user->phone,
        $dataDiri?->address,
        $dataDiri?->bio,
        $dataDiri?->photo_path,
        $dataDiri?->education_level,
        $dataDiri?->campus,
    ])->contains(fn($v) => blank($v))
        || $pengalaman->isEmpty()
        || empty($skills);

    $caraKerja = [
        'Lengkapi data profilmu',
        'Periksa data untuk CV',
        'Klik Generate CV dengan AI',
        'Periksa hasilnya, lalu download',
    ];
@endphp

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-0.5">
                <div class="flex items-center gap-1.5 text-muted text-xs font-medium">
                    <a class="hover:text-primary transition-colors" href="{{ route('mabu.dashboard') }}">Main Page</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-ink font-semibold">Generate CV</span>
                </div>
                <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Generate CV</h1>
                <p class="text-xs text-muted">CV disusun oleh AI dari data profilmu.</p>
            </div>

            <form action="{{ $link('mabu.cv.generate') }}" method="POST" data-form-generate>
                @csrf
                <button type="submit" data-tombol-generate
                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-primary hover:bg-blue-700 text-white text-xs font-semibold shadow-xs transition-colors disabled:opacity-60 disabled:cursor-wait">
                    <span class="material-symbols-outlined text-[17px]">auto_awesome</span>
                    <span data-teks-generate>Generate CV dengan AI</span>
                </button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Tombol Download CV (besar, setengah layar) - langsung unduh PDF dari data profil -->
    {{-- <a href="{{ $link('mabu.cv.download') }}" data-tombol-download-besar
        class="w-full min-h-[50vh] flex flex-col items-center justify-center gap-4 rounded-3xl bg-primary hover:bg-blue-700 text-white shadow-lg transition-colors">
        <span class="material-symbols-outlined text-[120px] leading-none">download</span>
        <span class="font-heading text-4xl md:text-6xl font-extrabold tracking-tight">Download CV</span>
        <span class="text-sm md:text-base text-white/80">Klik untuk langsung mengunduh CV kamu dalam format PDF</span>
    </a> --}}
    <a href="{{ $link('mabu.cv.download') }}" data-tombol-download-besar
    class="w-full min-h-screen flex flex-col items-center justify-center gap-6 rounded-3xl bg-primary hover:bg-blue-700 text-white shadow-lg transition-colors">

    <span class="material-symbols-outlined text-[160px] leading-none">
        download
    </span>

    <span class="font-heading text-5xl md:text-7xl font-extrabold tracking-tight">
        Download CV
    </span>

    <span class="text-sm md:text-lg text-white/80 text-center px-4">
        Klik untuk langsung mengunduh CV kamu dalam format PDF
    </span>
    </a>

    <!-- Peringatan: hanya muncul kalau masih ada data yang kosong -->
    @if ($profilBelumLengkap)
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="flex items-start gap-3.5 flex-1">
                    <span class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">info</span>
                    </span>
                    <div>
                        <h2 class="font-heading text-base font-bold text-amber-950">Profilmu belum lengkap</h2>
                        <p class="text-xs text-amber-800 mt-0.5">AI hanya menyusun CV dari data yang sudah kamu isi. Lengkapi profilmu agar hasilnya lebih baik.</p>
                    </div>
                </div>
                <a href="{{ route('mabu.profil.data-diri') }}"
                    class="shrink-0 self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border border-amber-200 text-primary hover:bg-primary-light text-xs font-semibold transition-colors">
                    <span class="material-symbols-outlined text-[17px]">edit</span>
                    <span>Lengkapi Profil</span>
                </a>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KIRI (8/12) -->
        <div class="lg:col-span-8 flex flex-col gap-6">

            <!-- Ringkasan data yang dipakai AI -->
            <x-mabu.card title="Data untuk CV" description="Data ini diambil dari profilmu dan dipakai AI untuk menyusun CV" icon="badge">
                <div class="space-y-6">

                    <!-- Identitas -->
                    <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                        <div class="w-20 h-20 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0 overflow-hidden text-muted">
                            @if ($avatarUrl)
                                <img src="{{ $avatarUrl }}" class="w-full h-full object-cover" alt="Foto {{ $user->name }}">
                            @else
                                <span class="material-symbols-outlined text-[36px]">person</span>
                            @endif
                        </div>
                        <div class="space-y-2.5 flex-1 min-w-0">
                            <p class="font-heading text-xl font-bold break-words {{ filled($user->name) ? 'text-ink' : 'italic text-muted' }}">
                                {{ $user->name ?: 'Belum diisi' }}
                            </p>
                            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">
                                @foreach ($kontak as $item)
                                    <div class="flex items-center gap-1.5 min-w-0">
                                        <span class="material-symbols-outlined text-[15px] text-muted">{{ $item['icon'] }}</span>
                                        <span class="break-all {{ filled($item['value']) ? 'text-ink' : 'italic text-muted' }}">{{ $item['value'] ?: 'Belum diisi' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Tentang Saya -->
                    <div class="space-y-2">
                        <h3 class="text-[11px] font-bold uppercase tracking-widest text-primary border-b border-slate-200 pb-1">Tentang Saya</h3>
                        <p class="text-sm leading-relaxed whitespace-pre-line {{ filled($dataDiri?->bio) ? 'text-ink' : 'italic text-muted' }}">{{ $dataDiri?->bio ?: 'Belum diisi' }}</p>
                    </div>

                    <!-- Pendidikan -->
                    <div class="space-y-2">
                        <h3 class="text-[11px] font-bold uppercase tracking-widest text-primary border-b border-slate-200 pb-1">Pendidikan</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                            @foreach ($pendidikan as $item)
                                <div class="min-w-0">
                                    <span class="block text-[11px] text-muted font-medium">{{ $item['label'] }}</span>
                                    <span class="break-words {{ filled($item['value']) ? 'text-ink' : 'italic text-muted' }}">{{ filled($item['value']) ? $item['value'] : 'Belum diisi' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Pengalaman -->
                    <div class="space-y-2">
                        <h3 class="text-[11px] font-bold uppercase tracking-widest text-primary border-b border-slate-200 pb-1">Pengalaman</h3>
                        <div class="space-y-4">
                            @forelse ($pengalaman as $item)
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-baseline justify-between gap-x-3">
                                        <p class="text-sm font-bold text-ink">{{ $item->position }}</p>
                                        <p class="text-xs text-muted whitespace-nowrap">
                                            {{ $item->start_date?->locale('id')->translatedFormat('M Y') }}
                                            -
                                            {{ $item->is_current ? 'Sekarang' : ($item->end_date?->locale('id')->translatedFormat('M Y') ?? '-') }}
                                        </p>
                                    </div>
                                    <p class="text-xs text-ink">
                                        {{ $item->company }}
                                        @if (isset(\App\Models\Pengalaman::JENIS_PEKERJAAN[$item->job_type]))
                                            <span class="text-muted">· {{ \App\Models\Pengalaman::JENIS_PEKERJAAN[$item->job_type] }}</span>
                                        @endif
                                    </p>
                                    @if (filled($item->description))
                                        <p class="text-xs text-ink leading-relaxed whitespace-pre-line">{{ $item->description }}</p>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm italic text-muted">Belum ada pengalaman.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Keahlian -->
                    <div class="space-y-2">
                        <h3 class="text-[11px] font-bold uppercase tracking-widest text-primary border-b border-slate-200 pb-1">Keahlian</h3>
                        @if (! empty($skills))
                            <div class="flex flex-wrap gap-2">
                                @foreach ($skills as $skill)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-light text-primary text-xs font-semibold">{{ $skill }}</span>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-4 py-3 text-sm italic text-muted">Belum ada keahlian.</div>
                        @endif
                    </div>

                    <!-- Minat -->
                    <div class="space-y-2">
                        <h3 class="text-[11px] font-bold uppercase tracking-widest text-primary border-b border-slate-200 pb-1">Minat</h3>
                        @if (! empty($interests))
                            <div class="flex flex-wrap gap-2">
                                @foreach ($interests as $minat)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-light text-primary text-xs font-semibold">{{ $minat }}</span>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-4 py-3 text-sm italic text-muted">Belum ada minat.</div>
                        @endif
                    </div>

                    <!-- Tautan -->
                    <div class="space-y-2">
                        <h3 class="text-[11px] font-bold uppercase tracking-widest text-primary border-b border-slate-200 pb-1">Tautan</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                            @foreach ($tautan as $item)
                                <div class="min-w-0">
                                    <span class="block text-[11px] text-muted font-medium">{{ $item['label'] }}</span>
                                    <span class="block break-all {{ filled($item['url']) ? 'text-ink' : 'italic text-muted' }}">{{ $item['url'] ?: 'Belum diisi' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </x-mabu.card>

            <!-- Hasil CV dari AI -->
            <x-mabu.card title="Hasil CV" description="CV yang disusun AI dari data profilmu" icon="auto_awesome">
                @if (filled($hasilCv))
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5 text-sm text-ink leading-relaxed whitespace-pre-line">{{ $hasilCv }}</div>
                    <div class="flex items-center justify-end">
                        <a href="{{ $link('mabu.cv.download') }}"
                            class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-primary hover:bg-blue-700 text-white text-xs font-semibold shadow-xs transition-colors">
                            <span class="material-symbols-outlined text-[17px]">download</span>
                            <span>Download CV</span>
                        </a>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-4 py-8 text-center space-y-1.5">
                        <span class="material-symbols-outlined text-[28px] text-muted">description</span>
                        <p class="text-sm italic text-muted">CV belum dibuat.</p>
                        <p class="text-xs text-muted">Periksa datamu di atas, lalu klik <span class="font-semibold text-ink">Generate CV dengan AI</span>.</p>
                    </div>
                @endif
            </x-mabu.card>
        </div>

        <!-- KANAN: PANEL SAMPING (4/12) -->
        <div class="lg:col-span-4 space-y-5">

            <x-mabu.card title="Cara Kerja" icon="route">
                <ol class="space-y-3">
                    @foreach ($caraKerja as $langkah)
                        <li class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full bg-primary-light text-primary text-xs font-bold flex items-center justify-center shrink-0">{{ $loop->iteration }}</span>
                            <span class="text-xs text-ink">{{ $langkah }}</span>
                        </li>
                    @endforeach
                </ol>
            </x-mabu.card>

            <x-mabu.card title="Tentang AI" icon="auto_awesome">
                <p class="text-xs text-muted leading-relaxed">
                    Data profilmu dikirim ke layanan AI untuk menyusun CV. AI tidak menambah pengalaman atau keahlian yang tidak kamu isi, tapi tetap periksa hasilnya sebelum dipakai.
                </p>
            </x-mabu.card>

            <x-mabu.card title="Sumber Data" icon="database">
                <p class="text-xs text-muted leading-relaxed">
                    Isi CV diambil dari halaman Profil, Data Diri, dan Pengalaman.
                </p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('mabu.profil.data-diri') }}" class="text-xs font-semibold text-primary hover:underline">Data Diri</a>
                    <a href="{{ route('mabu.profil.pengalaman') }}" class="text-xs font-semibold text-primary hover:underline">Pengalaman</a>
                </div>
            </x-mabu.card>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        // Saat Generate ditekan: tombol dikunci dan teksnya berubah, supaya tidak ditekan dua kali
        // selama AI menyusun CV (bisa butuh beberapa detik).
        document.querySelectorAll('[data-form-generate]').forEach((form) => {
            form.addEventListener('submit', () => {
                const tombol = form.querySelector('[data-tombol-generate]');
                const teks = form.querySelector('[data-teks-generate]');
                tombol.disabled = true;
                teks.textContent = 'AI sedang menyusun CV...';
            });
        });
    </script>
@endpush