@extends('layouts.admin.mabu')

@section('title', 'Kelola Lowongan - MABU')

@section('content')
    @php
        // Daftar lowongan (gunakan variabel dari controller jika ada, atau ambil terbaru dari database)
        $daftarLowongan = $daftarLowongan
            ?? $jobs
            ?? (class_exists(\App\Models\JobPosting::class)
                ? \App\Models\JobPosting::latest()->get()
                : collect());

        // Helper aman agar tautan tidak error jika route belum terdaftar
        $link = fn($name, $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';

        // Mode ubah & mode tambah via query string (?edit=ID atau ?create=1)
        $idDiubah = (int) request('edit');
        $modeTambah = request()->boolean('create');
        $statusAktif = request('status', 'semua');

        // Tab filter status di header (menyerupai tab navigasi di Kelola Perusahaan)
        $tabStatus = [
            'semua' => 'Semua Lowongan',
            'Aktif' => 'Aktif',
            'Menunggu' => 'Menunggu',
            'Ditutup' => 'Ditutup',
        ];
    @endphp

    <div class="space-y-6">
        <!-- Header Halaman (Disamakan dengan Kelola Perusahaan) -->
        <header class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-0.5">
                    <div class="flex items-center gap-1.5 text-muted text-xs font-medium">
                        <a class="hover:text-primary transition-colors" href="{{ $link('admin.main') }}">Main Page</a>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        <span class="text-ink font-semibold">Kelola Lowongan</span>
                    </div>
                    <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Kelola Lowongan</h1>
                    <p class="text-xs text-muted">Daftar lowongan kerja part-time yang terdaftar di MABU.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-primary-light">
                        <span class="material-symbols-outlined text-[16px] text-primary">work</span>
                        <span class="text-xs text-primary font-semibold">{{ $daftarLowongan->count() }} Lowongan</span>
                    </div>

                    <a href="{{ $modeTambah ? request()->url() : request()->fullUrlWithQuery(['create' => 1, 'edit' => null]) }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-primary text-white hover:bg-blue-700 shadow-sm transition">
                        <span class="material-symbols-outlined text-[16px]">{{ $modeTambah ? 'close' : 'add' }}</span>
                        <span>{{ $modeTambah ? 'Tutup' : 'Tambah Lowongan' }}</span>
                    </a>
                </div>
            </div>

            <nav class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100" aria-label="Filter status lowongan">
                @foreach ($tabStatus as $keyStatus => $labelStatus)
                    <button type="button" data-status-tab="{{ $keyStatus }}"
                        class="status-tab-btn px-3.5 py-1.5 rounded-xl text-xs transition {{ $statusAktif === $keyStatus ? 'font-bold bg-primary text-white' : 'font-semibold bg-slate-50 border border-slate-200 text-ink hover:bg-primary-light hover:text-primary' }}">
                        {{ $labelStatus }}
                    </button>
                @endforeach
            </nav>
        </header>

        <!-- Alert Session & Error -->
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

        <!-- Form Tambah Lowongan (Muncul saat tombol Tambah Lowongan diklik) -->
        @if ($modeTambah)
            <x-mabu.card title="Tambah Lowongan Baru" description="Buat lowongan kerja part-time baru untuk mahasiswa" icon="add_business">
                <form action="{{ $link('admin.kelola-lowongan.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-mabu.input label="Posisi / Judul Lowongan" name="title" :value="old('title')"
                            placeholder="Contoh: Barista Weekend Shift" maxlength="120" required />
                        <x-mabu.input label="Nama Mitra / Perusahaan" name="company_name" :value="old('company_name')"
                            placeholder="Contoh: Sego Njamoer" maxlength="120" required />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <x-mabu.input label="Tipe Kerja" name="work_type" :value="old('work_type')"
                            placeholder="Part-Time / Weekend Shift" maxlength="60" required />
                        <x-mabu.input label="Jadwal / Shift" name="schedule" :value="old('schedule')"
                            placeholder="Sabtu - Minggu, 09.00 - 15.00" maxlength="100" />
                        <x-mabu.input label="Nominal Upah" name="wage_label" :value="old('wage_label')"
                            placeholder="Rp 95.000 / shift" maxlength="60" required />
                    </div>

                    <x-mabu.input label="Deskripsi Singkat" name="description" type="textarea" :value="old('description')"
                        maxlength="500" hint="Maksimal 500 karakter." />

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ request()->url() }}"
                            class="px-5 py-2 rounded-full text-xs font-semibold text-muted hover:bg-slate-100 hover:text-ink transition">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-6 py-2 rounded-full text-xs font-semibold bg-primary text-white hover:bg-blue-700 shadow-sm transition">
                            Simpan Lowongan
                        </button>
                    </div>
                </form>
            </x-mabu.card>
        @endif

        <!-- Card Utama Tabel Lowongan (Struktur identik dengan Akun Perusahaan) -->
        <x-mabu.card title="Daftar Lowongan" description="Lihat, verifikasi, ubah, dan hapus lowongan kerja" icon="work">
            <!-- Pencarian Ringkas -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-4 mb-2 border-b border-slate-100">
                <div class="relative flex-1 max-w-md min-w-0">
                    <span class="material-symbols-outlined text-[17px] text-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input id="searchInput" type="text" placeholder="Cari posisi, mitra, atau tipe kerja..."
                        class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-ink placeholder:text-muted focus:bg-white focus:border-primary focus:outline-none transition">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="text-left text-muted border-b border-slate-100">
                            <th class="hidden sm:table-cell pr-3 py-2.5 font-semibold w-10">No</th>
                            <th class="pr-3 sm:pl-3 py-2.5 font-semibold">Posisi &amp; Mitra</th>
                            <th class="hidden md:table-cell px-3 py-2.5 font-semibold">Tipe &amp; Jadwal</th>
                            <th class="hidden sm:table-cell px-3 py-2.5 font-semibold">Upah</th>
                            <th class="hidden lg:table-cell px-3 py-2.5 font-semibold">Pelamar</th>
                            <th class="hidden sm:table-cell px-3 py-2.5 font-semibold">Status</th>
                            <th class="pl-3 py-2.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="jobTableBody">
                        @forelse ($daftarLowongan as $lowongan)
                            @php
                                $namaMitra = $lowongan->company_name ?? $lowongan->company_label ?? $lowongan->user?->name ?? 'Mitra Usaha';
                                $inisial = collect(preg_split('/\s+/', trim((string) $lowongan->title), -1, PREG_SPLIT_NO_EMPTY))
                                    ->take(2)
                                    ->map(fn($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                                    ->implode('') ?: 'LW';

                                $rawStatus = strtolower((string) ($lowongan->status ?? 'pending'));
                                [$statusLabel, $statusClass] = match (true) {
                                    in_array($rawStatus, ['published', 'aktif', 'active']) => ['Aktif', 'bg-emerald-50 text-emerald-700'],
                                    in_array($rawStatus, ['closed', 'ditutup', 'nonaktif', 'inactive']) => ['Ditutup', 'bg-slate-100 text-slate-600'],
                                    default => ['Menunggu', 'bg-amber-50 text-amber-700'],
                                };

                                $tipeKerja = $lowongan->work_type ?? $lowongan->contract_type ?? 'Part-Time';
                                $jadwalKerja = $lowongan->schedule ?? $lowongan->shift ?? null;
                                $upah = $lowongan->wage_label ?? ($lowongan->wage ? 'Rp ' . number_format($lowongan->wage, 0, ',', '.') : '-');
                                $jumlahPelamar = $lowongan->applicants_count ?? $lowongan->applications_count ?? 0;
                            @endphp

                            @if ($idDiubah === $lowongan->id)
                                {{-- Mode Ubah: Form muncul inline di baris lowongan ini --}}
                                <tr class="border-b border-slate-100 bg-primary-light/40">
                                    <td class="hidden sm:table-cell pr-3 py-4 text-muted align-top">{{ $loop->iteration }}</td>
                                    <td colspan="6" class="sm:pl-3 py-4">
                                        <form action="{{ $link('admin.kelola-lowongan.update', $lowongan) }}" method="POST" class="space-y-4">
                                            @csrf
                                            @method('PUT')

                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <x-mabu.input label="Posisi / Judul Lowongan" name="title"
                                                    :value="old('title', $lowongan->title)" maxlength="120" required />
                                                <x-mabu.input label="Mitra Usaha" name="company_name"
                                                    :value="$namaMitra" readonly hint="Nama mitra mengikuti akun perusahaan." />
                                            </div>

                                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                                <x-mabu.input label="Tipe Kerja" name="work_type"
                                                    :value="old('work_type', $tipeKerja)" maxlength="60" required />
                                                <x-mabu.input label="Nominal Upah" name="wage_label"
                                                    :value="old('wage_label', $upah)" maxlength="60" required />
                                                <div class="space-y-1">
                                                    <label class="block text-xs font-semibold text-ink">Status Lowongan</label>
                                                    <select name="status"
                                                        class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink focus:border-primary focus:outline-none">
                                                        <option value="pending" @selected($statusLabel === 'Menunggu')>Menunggu</option>
                                                        <option value="published" @selected($statusLabel === 'Aktif')>Aktif</option>
                                                        <option value="closed" @selected($statusLabel === 'Ditutup')>Ditutup</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <x-mabu.input label="Deskripsi" name="description" type="textarea"
                                                :value="old('description', $lowongan->description)" maxlength="500"
                                                hint="Maksimal 500 karakter." />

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
                                <tr data-job-row data-status="{{ $statusLabel }}"
                                    class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition-colors">
                                    <td class="hidden sm:table-cell pr-3 py-3 text-muted">{{ $loop->iteration }}</td>

                                    <td class="pr-3 sm:pl-3 py-3">
                                        <div class="flex items-center gap-2.5">
                                            <span class="shrink-0 w-8 h-8 rounded-lg bg-primary-light text-primary font-heading font-bold text-[11px] flex items-center justify-center">
                                                {{ $inisial }}
                                            </span>
                                            <div class="min-w-0">
                                                <span class="block font-semibold text-ink break-words">{{ $lowongan->title }}</span>
                                                <span class="block text-muted truncate">{{ $namaMitra }}</span>
                                                {{-- Info tambahan di layar kecil (< sm) --}}
                                                <span class="block sm:hidden text-muted mt-0.5">{{ $tipeKerja }} • {{ $upah }}</span>
                                                <span class="inline-flex sm:hidden items-center px-2 py-0.5 mt-1 rounded-full text-[10px] font-semibold {{ $statusClass }}">
                                                    {{ $statusLabel }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="hidden md:table-cell px-3 py-3 text-ink">
                                        <span class="block font-semibold">{{ $tipeKerja }}</span>
                                        @if ($jadwalKerja)
                                            <span class="block text-muted">{{ $jadwalKerja }}</span>
                                        @endif
                                    </td>

                                    <td class="hidden sm:table-cell px-3 py-3 text-ink font-semibold whitespace-nowrap">
                                        {{ $upah }}
                                    </td>

                                    <td class="hidden lg:table-cell px-3 py-3 text-ink whitespace-nowrap">
                                        {{ $jumlahPelamar }} Pelamar
                                    </td>

                                    <td class="hidden sm:table-cell px-3 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td class="pl-3 py-3">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if ($statusLabel === 'Menunggu')
                                                <form action="{{ $link('admin.kelola-lowongan.approve', $lowongan) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" title="Setujui" aria-label="Setujui lowongan {{ $lowongan->title }}"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 transition-colors">
                                                        <span class="material-symbols-outlined text-[15px]">check</span>
                                                        <span class="hidden xl:inline">Setujui</span>
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ request()->url() }}?edit={{ $lowongan->id }}" title="Ubah" aria-label="Ubah lowongan {{ $lowongan->title }}"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-primary bg-primary-light hover:bg-blue-100 transition-colors">
                                                <span class="material-symbols-outlined text-[15px]">edit</span>
                                                <span class="hidden sm:inline">Ubah</span>
                                            </a>

                                            <form action="{{ $link('admin.kelola-lowongan.destroy', $lowongan) }}" method="POST"
                                                onsubmit="return confirm(@js('Yakin ingin menghapus lowongan ' . $lowongan->title . '? Data yang dihapus tidak bisa dikembalikan.'))">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus" aria-label="Hapus lowongan {{ $lowongan->title }}"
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
                                <td colspan="7" class="py-10 text-center text-muted italic">
                                    Belum ada lowongan kerja yang terdaftar.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="emptyFilterRow" class="hidden">
                            <td colspan="7" class="py-10 text-center text-muted italic">
                                Tidak ada lowongan yang cocok dengan pencarian atau filter.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-mabu.card>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const searchInput = document.getElementById('searchInput');
            const tabButtons = document.querySelectorAll('.status-tab-btn');
            const jobRows = document.querySelectorAll('#jobTableBody tr[data-job-row]');
            const emptyFilterRow = document.getElementById('emptyFilterRow');
            let currentStatus = 'semua';

            function applyFilters() {
                const query = (searchInput?.value || '').toLowerCase().trim();
                let visibleCount = 0;

                jobRows.forEach(row => {
                    const text = row.innerText.toLowerCase();
                    const rowStatus = row.getAttribute('data-status') || '';
                    const matchQuery = text.includes(query);
                    const matchStatus = currentStatus === 'semua' || rowStatus === currentStatus;
                    const show = matchQuery && matchStatus;

                    row.style.display = show ? '' : 'none';
                    if (show) visibleCount++;
                });

                if (emptyFilterRow && jobRows.length > 0) {
                    emptyFilterRow.classList.toggle('hidden', visibleCount > 0);
                }
            }

            tabButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    currentStatus = btn.getAttribute('data-status-tab') || 'semua';

                    tabButtons.forEach(b => {
                        const isActive = b === btn;
                        b.className = isActive
                            ? 'status-tab-btn px-3.5 py-1.5 rounded-xl text-xs transition font-bold bg-primary text-white'
                            : 'status-tab-btn px-3.5 py-1.5 rounded-xl text-xs transition font-semibold bg-slate-50 border border-slate-200 text-ink hover:bg-primary-light hover:text-primary';
                    });

                    applyFilters();
                });
            });

            searchInput?.addEventListener('input', applyFilters);
        })();
    </script>
@endpush