@extends('layouts.user.mabu')

@section('title', 'Data Diri - MABU')

@section('content')
@php
    // Form selalu diisi langsung dari database (users, profiles, data_diri), jadi data tetap tampil setelah disimpan.
    $akun = auth()->user();
    $dd = $akun->dataDiri;
    $dataDiri = [
        'name' => $akun->name,
        'email' => $akun->email,
        'phone' => $akun->phone,
        'photo_url' => $dd?->photo_path ? asset('storage/'.$dd->photo_path) : null,
        'birth_date' => $dd?->birth_date?->toDateString(),
        'gender' => $dd?->gender,
        'address' => $dd?->address,
        'education_level' => $dd?->education_level,
        'campus' => $dd?->campus,
        'major' => $dd?->major,
        'semester' => $dd?->semester,
        'bio' => $dd?->bio,
    ];
    $inisial = collect(explode(' ', $akun->name))->map(fn ($kata) => strtoupper(substr($kata, 0, 1)))->take(2)->join('');

    // Sudah mengisi = semua field wajib sudah terisi di tabel data_diri
    $sudahMengisi = collect([$dd?->birth_date, $dd?->gender, $dd?->address, $dd?->education_level, $dd?->campus])
        ->every(fn ($v) => filled($v));

    // Form tampil kalau belum mengisi, atau kalau user menekan "Ubah Data Diri" (?edit=1), atau ada error validasi
    $tampilForm = ! $sudahMengisi || request()->boolean('edit') || $errors->any();

    $labelGender = ['male' => 'Laki-laki', 'female' => 'Perempuan'];
    $labelStatus = ['mahasiswa' => 'Mahasiswa', 'pelajar' => 'Pelajar SMA/SMK', 'umum' => 'Umum'];

    $barisPribadi = [
        ['icon' => 'person', 'label' => 'Nama Lengkap', 'value' => $dataDiri['name']],
        ['icon' => 'mail', 'label' => 'Email', 'value' => $dataDiri['email']],
        ['icon' => 'call', 'label' => 'Nomor HP / WhatsApp', 'value' => $dataDiri['phone']],
        ['icon' => 'cake', 'label' => 'Tanggal Lahir', 'value' => $dd?->birth_date?->locale('id')->translatedFormat('d F Y')],
        ['icon' => 'wc', 'label' => 'Jenis Kelamin', 'value' => $labelGender[$dataDiri['gender']] ?? null],
        ['icon' => 'home', 'label' => 'Domisili', 'value' => $dataDiri['address']],
    ];
    $barisPendidikan = [
        ['icon' => 'badge', 'label' => 'Status', 'value' => $labelStatus[$dataDiri['education_level']] ?? null],
        ['icon' => 'account_balance', 'label' => 'Kampus / Sekolah', 'value' => $dataDiri['campus']],
        ['icon' => 'school', 'label' => 'Jurusan', 'value' => $dataDiri['major']],
        ['icon' => 'format_list_numbered', 'label' => 'Semester / Kelas', 'value' => $dataDiri['semester']],
    ];

    // Tab antarbagian profil, sama dengan yang ada di halaman Profil Pengguna.
    $tabProfil = [
        'mabu.profil' => 'Ringkasan & Akun',
        'mabu.profil.data-diri' => 'Data Diri Lengkap',
        'mabu.profil.pengalaman' => 'Pengalaman & Keahlian',
    ];
@endphp

<div class="max-w-6xl mx-auto space-y-6">
    <header class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <div class="space-y-0.5">
            <div class="flex items-center gap-1.5 text-muted text-xs font-medium">
                <a class="hover:text-primary transition-colors" href="{{ route('mabu.dashboard') }}">Main Page</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <a class="hover:text-primary transition-colors" href="{{ route('mabu.profil') }}">Profil Pengguna</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-ink font-semibold">Data Diri</span>
            </div>
            <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Data Diri</h1>
            <p class="text-xs text-muted">
                Lengkapi data dirimu agar pemberi kerja mengenalmu dan CV bisa dibuat otomatis.
            </p>
        </div>

        <nav class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100" aria-label="Bagian profil">
            @foreach ($tabProfil as $namaRoute => $label)
                <a href="{{ route($namaRoute) }}" @class([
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
    <form action="{{ route('mabu.profil.data-diri.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <x-mabu.card title="Informasi Pribadi" description="Identitas dan kontak yang bisa dihubungi" icon="person">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-mabu.photo-input name="photo" :src="$dataDiri['photo_url']" :initials="$inisial" />
                <x-mabu.input label="Nama Lengkap" name="name" :value="old('name', $dataDiri['name'])"
                    placeholder="Nama sesuai kartu identitas" maxlength="100" required />
                <x-mabu.input label="Email" name="email" type="email" :value="$dataDiri['email']" readonly
                    hint="Email mengikuti akun dan tidak bisa diubah di sini." />
                <x-mabu.input label="Nomor HP / WhatsApp" name="phone" type="tel" :value="$dataDiri['phone']"
                    readonly hint="Nomor HP mengikuti akun dan tidak bisa diubah di sini." />
                <x-mabu.input label="Tanggal Lahir" name="birth_date" type="date" :value="old('birth_date', $dataDiri['birth_date'])"
                    max="{{ now()->toDateString() }}" required />
                <x-mabu.input label="Jenis Kelamin" name="gender" type="select" :value="old('gender', $dataDiri['gender'])"
                    :options="['male' => 'Laki-laki', 'female' => 'Perempuan']" required />
                <x-mabu.input label="Domisili" name="address" :value="old('address', $dataDiri['address'])"
                    placeholder="Kelurahan, kecamatan, kota" maxlength="150" required />
            </div>
        </x-mabu.card>

        <x-mabu.card title="Pendidikan" description="Dipakai untuk mencocokkan lowongan dengan jadwalmu" icon="school">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-mabu.input label="Status" name="education_level" type="select" :value="old('education_level', $dataDiri['education_level'])"
                    :options="['mahasiswa' => 'Mahasiswa', 'pelajar' => 'Pelajar SMA/SMK', 'umum' => 'Umum']" required />
                <x-mabu.input label="Kampus / Sekolah" name="campus" :value="old('campus', $dataDiri['campus'])"
                    placeholder="Contoh: Institut Teknologi Sepuluh Nopember" maxlength="150" required />
                <x-mabu.input label="Jurusan" name="major" :value="old('major', $dataDiri['major'])"
                    placeholder="Contoh: Teknik Informatika" maxlength="100" />
                <x-mabu.input label="Semester / Kelas" name="semester" type="number" :value="old('semester', $dataDiri['semester'])"
                    placeholder="Contoh: 5" min="1" max="14" />
            </div>
        </x-mabu.card>

        <x-mabu.card title="Tentang Saya" description="Ringkasan singkat yang tampil di profil dan CV" icon="edit_note">
            <x-mabu.input label="Deskripsi Diri" name="bio" type="textarea" :value="old('bio', $dataDiri['bio'])" maxlength="500"
                placeholder="Ceritakan singkat tentang dirimu dan pekerjaan yang kamu cari."
                hint="Maksimal 500 karakter." />
        </x-mabu.card>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ $sudahMengisi ? route('mabu.profil.data-diri') : route('mabu.profil') }}"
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
        <x-mabu.card title="Informasi Pribadi" description="Identitas dan kontak yang bisa dihubungi" icon="person">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 rounded-2xl bg-primary-light text-primary font-heading font-extrabold text-xl flex items-center justify-center overflow-hidden ring-4 ring-white shadow-md">
                    @if ($dataDiri['photo_url'])
                        <img src="{{ $dataDiri['photo_url'] }}" class="w-full h-full object-cover" alt="Foto Profil">
                    @else
                        {{ $inisial }}
                    @endif
                </div>
                <p class="text-sm font-bold text-ink">{{ $dataDiri['name'] }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($barisPribadi as $baris)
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

        <x-mabu.card title="Pendidikan" description="Dipakai untuk mencocokkan lowongan dengan jadwalmu" icon="school">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($barisPendidikan as $baris)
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

        <x-mabu.card title="Tentang Saya" description="Ringkasan singkat yang tampil di profil dan CV" icon="edit_note">
            <p class="text-xs leading-relaxed whitespace-pre-line {{ filled($dataDiri['bio']) ? 'text-ink' : 'text-muted italic' }}">{{ filled($dataDiri['bio']) ? $dataDiri['bio'] : 'Belum diisi' }}</p>
        </x-mabu.card>

        <div class="flex items-center justify-end">
            <a href="{{ route('mabu.profil.data-diri', ['edit' => 1]) }}"
                class="px-7 py-2.5 rounded-full text-xs font-semibold bg-primary text-white hover:bg-blue-700 shadow-sm transition inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[17px]">edit</span>
                <span>Ubah Data Diri</span>
            </a>
        </div>
    </div>
@endif
</div>
@endsection