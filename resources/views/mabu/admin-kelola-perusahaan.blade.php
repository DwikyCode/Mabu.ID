@extends('layouts.user.mabu') {{-- ganti dengan layout sisi admin kalau sudah ada --}}

@section('title', 'Kelola Perusahaan - MABU')

@section('content')
@php
    // Daftar akun perusahaan, diambil langsung dari tabel users (yang terbaru di atas)
    $daftarAkun = \App\Models\User::where('role', 'employer')->latest()->get();

    // Sementara: tautan jadi "#" kalau route dari Hadi belum ada, supaya halaman tidak error
    $link = fn($name, $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';

    // Baris yang sedang diubah: tombol "Ubah" membuka ?edit=ID, sama seperti ?edit=1 di halaman Data Diri
    $idDiubah = (int) request('edit');

    // Tab antarhalaman kelola akun, sama dengan yang ada di halaman Kelola User.
    $tabKelola = [
        'admin.kelola-user' => 'Akun User',
        'admin.kelola-perusahaan' => 'Akun Perusahaan',
    ];
@endphp

<div class="space-y-6">
    <header class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-0.5">
                <div class="flex items-center gap-1.5 text-muted text-xs font-medium">
                    <a class="hover:text-primary transition-colors" href="{{ $link('admin.main') }}">Main Page</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-ink font-semibold">Kelola Perusahaan</span>
                </div>
                <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Kelola Perusahaan</h1>
                <p class="text-xs text-muted">Daftar akun perusahaan yang terdaftar di MABU.</p>
            </div>

            <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-primary-light self-start sm:self-auto">
                <span class="material-symbols-outlined text-[16px] text-primary">group</span>
                <span class="text-xs text-primary font-semibold">{{ $daftarAkun->count() }} Akun</span>
            </div>
        </div>

        <nav class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100" aria-label="Kelola akun">
            @foreach ($tabKelola as $namaRoute => $label)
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

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <x-mabu.card title="Akun Perusahaan" description="Lihat, ubah, dan hapus akun perusahaan" icon="storefront">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-left text-muted border-b border-slate-100">
                        <th class="hidden sm:table-cell pr-3 py-2.5 font-semibold w-10">No</th>
                        <th class="pr-3 sm:pl-3 py-2.5 font-semibold">Nama</th>
                        <th class="hidden sm:table-cell px-3 py-2.5 font-semibold">Email</th>
                        <th class="hidden md:table-cell px-3 py-2.5 font-semibold">Nomor HP / WhatsApp</th>
                        <th class="hidden lg:table-cell px-3 py-2.5 font-semibold">Deskripsi</th>
                        <th class="hidden sm:table-cell px-3 py-2.5 font-semibold">Bergabung</th>
                        <th class="pl-3 py-2.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarAkun as $akun)
                        @php
                            $inisial = collect(preg_split('/\s+/', trim($akun->name), -1, PREG_SPLIT_NO_EMPTY))
                                ->take(2)
                                ->map(fn($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                ->implode('');
                            $nomorHp = $akun->phone ? preg_replace('/^(\+62|62|0)/', '', $akun->phone) : null;
                            $deskripsi = $akun->usaha?->deskripsi; // "Deskripsi Singkat" dari halaman Informasi Perusahaan (nama relasi sementara)
                        @endphp

                        @if ($idDiubah === $akun->id)
                            {{-- Mode ubah: form muncul di baris akun ini --}}
                            <tr class="border-b border-slate-100 bg-primary-light/40">
                                <td class="hidden sm:table-cell pr-3 py-4 text-muted align-top">{{ $loop->iteration }}</td>
                                <td colspan="6" class="sm:pl-3 py-4">
                                    <form action="{{ $link('admin.kelola-perusahaan.update', $akun) }}" method="POST" class="space-y-4">
                                        @csrf
                                        @method('PUT')

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <x-mabu.input label="Nama Lengkap" name="name" :value="old('name', $akun->name)"
                                                maxlength="100" required />
                                            <x-mabu.input label="Email" name="email" type="email" :value="$akun->email" readonly
                                                hint="Email tidak bisa diubah di sini." />
                                        </div>
                                        <x-mabu.input label="Deskripsi" name="deskripsi" type="textarea" :value="old('deskripsi', $deskripsi)"
                                            maxlength="500" hint="Maksimal 500 karakter." />

                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ request()->url() }}"
                                                class="px-5 py-2 rounded-full text-xs font-semibold text-muted hover:bg-slate-100 hover:text-ink transition">
                                                Batal
                                            </a>
                                            <button type="submit"
                                                class="px-6 py-2 rounded-full text-xs font-semibold bg-primary text-white hover:bg-blue-700 shadow-sm transition">
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @else
                            <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                <td class="hidden sm:table-cell pr-3 py-3 text-muted">{{ $loop->iteration }}</td>
                                <td class="pr-3 sm:pl-3 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="shrink-0 w-8 h-8 rounded-lg bg-primary-light text-primary font-heading font-bold text-[11px] flex items-center justify-center">{{ $inisial }}</span>
                                        <div class="min-w-0">
                                            <span class="block font-semibold text-ink break-words">{{ $akun->name }}</span>
                                            {{-- Di layar kecil kolom Email dan Bergabung disembunyikan, jadi tampil di bawah nama --}}
                                            <span class="block sm:hidden text-muted break-all">{{ $akun->email }}</span>
                                            <span class="block sm:hidden text-muted">Bergabung {{ $akun->created_at?->locale('id')->translatedFormat('d F Y') }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden sm:table-cell px-3 py-3 text-ink break-all">{{ $akun->email }}</td>
                                <td class="hidden md:table-cell px-3 py-3 whitespace-nowrap">
                                    @if ($nomorHp)
                                        <span class="text-ink font-semibold">+62</span>
                                        <span class="text-ink">{{ $nomorHp }}</span>
                                    @else
                                        <span class="text-muted italic">Belum diisi</span>
                                    @endif
                                </td>
                                <td class="hidden lg:table-cell px-3 py-3 max-w-[220px]">
                                    <span class="line-clamp-2 {{ filled($deskripsi) ? 'text-ink' : 'text-muted italic' }}">{{ filled($deskripsi) ? $deskripsi : 'Belum diisi' }}</span>
                                </td>
                                <td class="hidden sm:table-cell px-3 py-3 text-ink whitespace-nowrap">{{ $akun->created_at?->locale('id')->translatedFormat('d F Y') }}</td>
                                <td class="pl-3 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ request()->url() }}?edit={{ $akun->id }}" title="Ubah" aria-label="Ubah akun {{ $akun->name }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-primary bg-primary-light hover:bg-blue-100 transition-colors">
                                            <span class="material-symbols-outlined text-[15px]">edit</span>
                                            <span class="hidden sm:inline">Ubah</span>
                                        </a>
                                        <form action="{{ $link('admin.kelola-perusahaan.destroy', $akun) }}" method="POST"
                                            onsubmit="return confirm(@js('Yakin ingin menghapus akun ' . $akun->name . '? Data yang dihapus tidak bisa dikembalikan.'))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus" aria-label="Hapus akun {{ $akun->name }}"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-red-600 hover:bg-red-50 transition-colors">
                                                <span class="material-symbols-outlined text-[15px]">delete</span>
                                                <span class="hidden sm:inline">Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-muted italic">Belum ada akun perusahaan yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-mabu.card>
</div>
@endsection