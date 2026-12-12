@extends('layouts.perusahaan.mabu')

@section('title', 'Informasi Perusahaan - MABU')

@section('content')
@php
    // Form selalu diisi langsung dari database, jadi data tetap tampil setelah disimpan.
    $akun = auth()->user();
    $usaha = $akun->usaha;             // nama relasi sementara, sama dengan di profil-perusahaan
    $profilUsaha = $akun->profilUsaha; // bidang usaha & tautan (nama relasi sementara)

    // Sementara: tautan jadi "#" kalau route dari Hadi belum ada, supaya halaman tidak error
    $link = fn($name, $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';

    $dataUsaha = [
        'nama_usaha' => $usaha?->nama_usaha,
        'email' => $akun->email,
        'phone' => $akun->phone,
        'logo_url' => $usaha?->logo_path ? asset('storage/'.$usaha->logo_path) : null,
        'jenis_usaha' => $usaha?->jenis_usaha,
        'alamat' => $usaha?->alamat,
        'deskripsi' => $usaha?->deskripsi,
        'bidang_usaha' => $profilUsaha?->bidang_usaha ?? [],
        'instagram_url' => $profilUsaha?->instagram_url,
        'website_url' => $profilUsaha?->website_url,
        'custom_urls' => $profilUsaha?->custom_urls ?? [],
    ];
    $inisial = collect(explode(' ', $dataUsaha['nama_usaha'] ?? ''))->map(fn ($kata) => strtoupper(substr($kata, 0, 1)))->take(2)->join('');

    // Sudah mengisi = semua field wajib sudah terisi
    $sudahMengisi = collect([$usaha?->nama_usaha, $usaha?->jenis_usaha, $usaha?->alamat])
        ->every(fn ($v) => filled($v));

    // Form tampil kalau belum mengisi, atau menekan "Ubah Informasi Perusahaan" (?edit=1), atau ada error validasi
    $tampilForm = ! $sudahMengisi || request()->boolean('edit') || $errors->any();

    $labelJenisUsaha = [
        'kuliner' => 'Warung Kopi / Kuliner',
        'umkm' => 'UMKM',
        'booth' => 'Booth Penjualan',
        'rumahan' => 'Usaha Rumahan',
        'lainnya' => 'Lainnya',
    ];
    $saranBidang = ['Kuliner', 'Minuman', 'Retail', 'Jasa', 'Event'];
    $maksTautanLain = 3;

    $barisIdentitas = [
        ['icon' => 'storefront', 'label' => 'Nama Usaha', 'value' => $dataUsaha['nama_usaha']],
        ['icon' => 'mail', 'label' => 'Email', 'value' => $dataUsaha['email']],
        ['icon' => 'call', 'label' => 'Nomor HP / WhatsApp', 'value' => $dataUsaha['phone']],
    ];
    $barisDetail = [
        ['icon' => 'category', 'label' => 'Jenis Usaha', 'value' => $labelJenisUsaha[$dataUsaha['jenis_usaha']] ?? null],
        ['icon' => 'location_on', 'label' => 'Alamat / Kota', 'value' => $dataUsaha['alamat']],
    ];
    $barisTautan = collect([
        ['icon' => 'photo_camera', 'label' => 'Instagram', 'value' => $dataUsaha['instagram_url']],
        ['icon' => 'language', 'label' => 'Website', 'value' => $dataUsaha['website_url']],
    ])->concat(collect($dataUsaha['custom_urls'])->map(
        fn ($url) => ['icon' => 'link', 'label' => 'Tautan Lain', 'value' => $url]
    ));

    // Tab antarbagian profil, sama dengan yang ada di halaman Profil Usaha.
    $tabProfil = [
        'perusahaan.profil' => 'Ringkasan',
        'perusahaan.informasi-perusahaan' => 'Informasi Perusahaan',
    ];
@endphp

<div class="space-y-6">
    <header class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <div class="space-y-0.5">
            <div class="flex items-center gap-1.5 text-muted text-xs font-medium">
                <a class="hover:text-primary transition-colors" href="{{ $link('perusahaan.dashboard') }}">Main Page</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <a class="hover:text-primary transition-colors" href="{{ $link('perusahaan.profil') }}">Profil Usaha</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-ink font-semibold">Informasi Perusahaan</span>
            </div>
            <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Informasi Perusahaan</h1>
            <p class="text-xs text-muted">
                Lengkapi informasi perusahaanmu agar calon pelamar mengenal tempat kerjanya.
            </p>
        </div>

        <nav class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100" aria-label="Bagian profil">
            @foreach ($tabProfil as $namaRoute => $label)
                <a href="{{ $link($namaRoute) }}" @class([
                    'px-3.5 py-1.5 rounded-xl text-xs transition',
                    'font-bold bg-primary text-white' => request()->routeIs($namaRoute),
                    'font-semibold bg-slate-50 border border-slate-200 text-ink hover:bg-primary-light hover:text-primary' => ! request()->routeIs($namaRoute),
                ])>{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

@if ($tampilForm)
    <form action="{{ $link('perusahaan.informasi-perusahaan.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <x-mabu.card title="Identitas Usaha" description="Nama, logo, dan kontak usaha yang bisa dihubungi" icon="storefront">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-mabu.photo-input name="logo" :src="$dataUsaha['logo_url']" :initials="$inisial ?: '?'" />
                <x-mabu.input label="Nama Usaha" name="nama_usaha" :value="old('nama_usaha', $dataUsaha['nama_usaha'])"
                    placeholder="Contoh: Kopi Senja" maxlength="100" required />
                <x-mabu.input label="Email" name="email" type="email" :value="$dataUsaha['email']" readonly
                    hint="Email mengikuti akun dan tidak bisa diubah di sini." />
                <x-mabu.input label="Nomor HP / WhatsApp" name="phone" type="tel" :value="$dataUsaha['phone']"
                    readonly hint="Nomor HP mengikuti akun dan tidak bisa diubah di sini." />
            </div>
        </x-mabu.card>

        <x-mabu.card title="Detail Usaha" description="Jenis dan lokasi tempat kerja" icon="category">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-mabu.input label="Jenis Usaha" name="jenis_usaha" type="select" :value="old('jenis_usaha', $dataUsaha['jenis_usaha'])"
                    :options="$labelJenisUsaha" required />
                <x-mabu.input label="Alamat / Kota" name="alamat" :value="old('alamat', $dataUsaha['alamat'])"
                    placeholder="Jalan, kecamatan, kota" maxlength="150" required />
            </div>
        </x-mabu.card>

        <x-mabu.card title="Bidang Usaha" description="Bidang usahamu, maksimal 5. Tampil sebagai tag di profil" icon="sell">
            <x-mabu.tag-input name="bidang_usaha" :values="$dataUsaha['bidang_usaha']" :suggestions="$saranBidang" :max="5"
                placeholder="Ketik bidang usaha lalu tekan Enter" />
        </x-mabu.card>

        <x-mabu.card title="Media Sosial & Tautan" description="Instagram, website, dan tautan lain usahamu" icon="link">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-mabu.input label="Instagram" name="instagram_url" type="url" :value="old('instagram_url', $dataUsaha['instagram_url'])"
                    placeholder="https://instagram.com/namausaha" maxlength="255" />
                <x-mabu.input label="Website" name="website_url" type="url" :value="old('website_url', $dataUsaha['website_url'])"
                    placeholder="https://namausaha.com" maxlength="255" />
                @for ($i = 0; $i < $maksTautanLain; $i++)
                    <x-mabu.input label="Tautan Lain {{ $i + 1 }}" name="custom_urls[{{ $i }}]" type="url"
                        :value="$dataUsaha['custom_urls'][$i] ?? null"
                        placeholder="https://..." maxlength="255" />
                @endfor
            </div>
        </x-mabu.card>

        <x-mabu.card title="Tentang Usaha" description="Ringkasan singkat yang tampil di profil usaha" icon="edit_note">
            <x-mabu.input label="Deskripsi Singkat" name="deskripsi" type="textarea" :value="old('deskripsi', $dataUsaha['deskripsi'])" maxlength="500"
                placeholder="Ceritakan singkat tentang usahamu dan suasana kerjanya."
                hint="Maksimal 500 karakter." />
        </x-mabu.card>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ $sudahMengisi ? $link('perusahaan.informasi-perusahaan') : $link('perusahaan.profil') }}"
                class="px-5 py-2.5 rounded-full text-xs font-semibold text-muted hover:bg-slate-100 hover:text-ink transition">
                Batal
            </a>
            <button type="submit"
                class="px-7 py-2.5 rounded-full text-xs font-semibold bg-primary text-white hover:bg-blue-700 shadow-sm transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
@else
    {{-- Mode tampil: data sudah diisi, tampilkan isi variabel (tidak bisa diedit) --}}
    <div class="space-y-6">
        <x-mabu.card title="Identitas Usaha" description="Nama, logo, dan kontak usaha yang bisa dihubungi" icon="storefront">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 rounded-2xl bg-primary-light text-primary font-heading font-extrabold text-xl flex items-center justify-center overflow-hidden ring-4 ring-white shadow-md">
                    @if ($dataUsaha['logo_url'])
                        <img src="{{ $dataUsaha['logo_url'] }}" class="w-full h-full object-cover" alt="Logo Usaha">
                    @else
                        {{ $inisial }}
                    @endif
                </div>
                <p class="text-sm font-bold text-ink">{{ $dataUsaha['nama_usaha'] }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($barisIdentitas as $baris)
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold text-ink">{{ $baris['label'] }}</p>
                        <div class="flex items-center gap-2.5 bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3.5 text-xs">
                            <span class="material-symbols-outlined text-[18px] text-muted">{{ $baris['icon'] }}</span>
                            <span class="min-w-0 break-words {{ filled($baris['value']) ? 'text-ink' : 'text-muted italic' }}">{{ filled($baris['value']) ? $baris['value'] : 'Belum diisi' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-mabu.card>

        <x-mabu.card title="Detail Usaha" description="Jenis dan lokasi tempat kerja" icon="category">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($barisDetail as $baris)
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold text-ink">{{ $baris['label'] }}</p>
                        <div class="flex items-center gap-2.5 bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3.5 text-xs">
                            <span class="material-symbols-outlined text-[18px] text-muted">{{ $baris['icon'] }}</span>
                            <span class="min-w-0 break-words {{ filled($baris['value']) ? 'text-ink' : 'text-muted italic' }}">{{ filled($baris['value']) ? $baris['value'] : 'Belum diisi' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-mabu.card>

        <x-mabu.card title="Bidang Usaha" description="Tampil sebagai tag di profil" icon="sell">
            <div class="flex flex-wrap gap-2">
                @forelse ($dataUsaha['bidang_usaha'] as $bidang)
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-primary-light text-primary text-xs font-semibold">{{ $bidang }}</span>
                @empty
                    <span class="text-xs text-muted italic">Belum ada bidang usaha.</span>
                @endforelse
            </div>
        </x-mabu.card>

        <x-mabu.card title="Media Sosial & Tautan" description="Instagram, website, dan tautan lain usahamu" icon="link">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($barisTautan as $baris)
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold text-ink">{{ $baris['label'] }}</p>
                        <div class="flex items-center gap-2.5 bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-3.5 text-xs">
                            <span class="material-symbols-outlined text-[18px] text-muted">{{ $baris['icon'] }}</span>
                            <span class="min-w-0 truncate {{ filled($baris['value']) ? 'text-ink' : 'text-muted italic' }}">{{ filled($baris['value']) ? $baris['value'] : 'Belum diisi' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-mabu.card>

        <x-mabu.card title="Tentang Usaha" description="Ringkasan singkat yang tampil di profil usaha" icon="edit_note">
            <p class="text-xs leading-relaxed whitespace-pre-line {{ filled($dataUsaha['deskripsi']) ? 'text-ink' : 'text-muted italic' }}">{{ filled($dataUsaha['deskripsi']) ? $dataUsaha['deskripsi'] : 'Belum diisi' }}</p>
        </x-mabu.card>

        <div class="flex items-center justify-end">
            <a href="{{ $link('perusahaan.informasi-perusahaan', ['edit' => 1]) }}"
                class="px-7 py-2.5 rounded-full text-xs font-semibold bg-primary text-white hover:bg-blue-700 shadow-sm transition inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[17px]">edit</span>
                <span>Ubah Informasi Perusahaan</span>
            </a>
        </div>
    </div>
@endif
</div>
@endsection