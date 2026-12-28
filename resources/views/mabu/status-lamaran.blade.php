@extends('layouts.user.mabu')

@section('title', 'Status Lamaran - MABU')

@section('content')
<div class="space-y-6">

    <!-- Header Halaman -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-1.5 text-muted text-xs font-medium">
                    <a class="hover:text-primary transition-colors" href="{{ route('mabu.dashboard') }}">Main Page</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-ink font-semibold">Status Lamaran</span>
                </div>
                <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Status Lamaran</h1>
                <p class="text-xs sm:text-sm text-muted">
                    Pantau seluruh progres lamaran part-time yang telah kamu ajukan di satu halaman.
                </p>
            </div>

            <a href="{{ route('mabu.lowongan') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold shadow-xs transition-colors shrink-0">
                <span class="material-symbols-outlined text-[18px]">search</span>
                <span>Cari Lowongan Lain</span>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] text-emerald-600 shrink-0">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] text-rose-600 shrink-0">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Ringkasan Statistik -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-muted uppercase tracking-wide">Total Lamaran</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">work</span>
                </div>
            </div>
            <div>
                <p class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">{{ $applicationCounts['total'] }}</p>
                <p class="text-[11px] text-muted mt-0.5">{{ $applicationCounts['this_month'] }} diajukan bulan ini</p>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-muted uppercase tracking-wide">Diproses</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">hourglass_top</span>
                </div>
            </div>
            <div>
                <p class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">{{ $applicationCounts['pending'] + $applicationCounts['reviewing'] }}</p>
                <p class="text-[11px] text-muted mt-0.5">{{ $applicationCounts['pending'] }} dikirim, {{ $applicationCounts['reviewing'] }} ditinjau</p>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-muted uppercase tracking-wide">Wawancara</span>
                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">groups</span>
                </div>
            </div>
            <div>
                <p class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">{{ $applicationCounts['interview'] }}</p>
                <p class="text-[11px] text-muted mt-0.5">Menunggu jadwal / hasil</p>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-muted uppercase tracking-wide">Diterima</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">verified</span>
                </div>
            </div>
            <div>
                <p class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">{{ $applicationCounts['accepted'] }}</p>
                <p class="text-[11px] text-muted mt-0.5">{{ $applicationCounts['rejected'] }} tidak lolos seleksi</p>
            </div>
        </div>
    </section>

    <!-- Daftar Lamaran -->
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        @if ($applications->isEmpty())
            <!-- Tampilan Khusus Saat Belum Ada Lamaran -->
            <div class="px-6 py-14 sm:py-20 text-center flex flex-col items-center justify-center">
                <div class="w-16 h-16 rounded-2xl bg-surface-container-low text-primary flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-[34px]">work_history</span>
                </div>
                <h2 class="font-heading text-lg sm:text-xl font-extrabold text-ink">Belum ada lamaran yang diajukan</h2>
                <p class="text-xs sm:text-sm text-muted max-w-md mt-2 leading-relaxed">
                    Kamu belum melamar ke lowongan mana pun. Mulai jelajahi lowongan part-time yang cocok dengan jadwal kuliahmu dan kirim lamaran pertamamu sekarang!
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('mabu.lowongan') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold shadow-xs transition-colors">
                        <span class="material-symbols-outlined text-[18px]">search</span>
                        <span>Jelajahi Lowongan</span>
                    </a>
                    <a href="{{ route('mabu.rekomendasi') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-primary font-heading text-xs font-semibold transition-colors">
                        <span class="material-symbols-outlined text-[18px]">auto_awesome</span>
                        <span>Lihat Rekomendasi</span>
                    </a>
                </div>
            </div>
        @else
            <!-- Filter & Pencarian -->
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0" id="statusFilterTabs" role="tablist">
                    @php
                        $tabs = [
                            ['key' => 'semua',     'label' => 'Semua',     'count' => $applicationCounts['total']],
                            ['key' => 'pending',   'label' => 'Dikirim',   'count' => $applicationCounts['pending']],
                            ['key' => 'reviewing', 'label' => 'Diproses',  'count' => $applicationCounts['reviewing']],
                            ['key' => 'interview', 'label' => 'Wawancara', 'count' => $applicationCounts['interview']],
                            ['key' => 'accepted',  'label' => 'Diterima',  'count' => $applicationCounts['accepted']],
                            ['key' => 'rejected',  'label' => 'Ditolak',   'count' => $applicationCounts['rejected']],
                        ];
                    @endphp
                    @foreach ($tabs as $tab)
                        <button type="button"
                                onclick="setStatusFilter('{{ $tab['key'] }}', this)"
                                data-filter-tab="{{ $tab['key'] }}"
                                class="filter-tab inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-heading font-semibold whitespace-nowrap transition-colors {{ $tab['key'] === 'semua' ? 'bg-primary text-white shadow-2xs' : 'text-slate-600 hover:bg-surface-container-low hover:text-ink' }}">
                            <span>{{ $tab['label'] }}</span>
                            <span class="tab-badge px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $tab['key'] === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $tab['count'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="relative w-full lg:w-72 shrink-0">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
                    <input id="applicationSearch"
                           type="text"
                           oninput="applyFilters()"
                           placeholder="Cari nama lowongan atau perusahaan..."
                           class="w-full pl-9 pr-4 py-2 bg-surface-container-low border-0 rounded-xl text-xs text-ink placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
            </div>

            <!-- Tampilan Tabel (Desktop & Tablet) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-400 uppercase tracking-wider text-[10px]">
                            <th class="py-3.5 px-5 font-semibold">Lowongan &amp; Perusahaan</th>
                            <th class="py-3.5 px-4 font-semibold">Tanggal Melamar</th>
                            <th class="py-3.5 px-4 font-semibold">Jadwal &amp; Upah</th>
                            <th class="py-3.5 px-4 font-semibold text-center">Status</th>
                            <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($applications as $app)
                            @php
                                $job = $app->jobPosting;
                                $badge = $app->statusBadge();
                                $jobTitle = $job?->title ?? 'Lowongan Tidak Tersedia';
                                $companyLabel = $job?->company_label ?? 'Perusahaan';
                                $searchHaystack = mb_strtolower($jobTitle . ' ' . $companyLabel . ' ' . ($job?->location ?? ''));
                                $canCancel = in_array($app->status, [\App\Models\JobApplication::STATUS_PENDING, \App\Models\JobApplication::STATUS_REVIEWING], true);
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors app-item"
                                data-status="{{ $app->status }}"
                                data-search="{{ $searchHaystack }}">
                                <td class="py-4 px-5">
                                    <div class="flex flex-col gap-0.5">
                                        @if ($job)
                                            <a href="{{ route('mabu.lowongan.detail', $job) }}"
                                               class="font-heading font-bold text-sm text-ink hover:text-primary transition-colors">
                                                {{ $jobTitle }}
                                            </a>
                                        @else
                                            <span class="font-heading font-bold text-sm text-ink">{{ $jobTitle }}</span>
                                        @endif
                                        <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-muted">
                                            <span class="font-medium text-slate-600">{{ $companyLabel }}</span>
                                            @if ($job?->location)
                                                <span>•</span>
                                                <span>{{ $job->location }}</span>
                                            @elseif ($job?->is_remote)
                                                <span>•</span>
                                                <span>Remote</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                    <div class="font-medium text-ink">{{ $app->applied_at?->translatedFormat('d M Y') ?? '-' }}</div>
                                    @if ($app->applied_at)
                                        <div class="text-[11px] text-muted">{{ $app->applied_at->format('H:i') }} WIB</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-600">
                                    <div class="font-medium text-ink">
                                        {{ $job ? (\App\Models\JobPosting::TIME_SLOTS[$job->time_slot] ?? $job->time_slot) : '-' }}
                                    </div>
                                    @if ($job?->wage_label)
                                        <div class="text-[11px] text-primary font-semibold">
                                            {{ $job->wage_label }}{{ $job->wage_unit ? ' ' . $job->wage_unit : '' }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <span class="{{ $badge['bg'] }} text-[11px] font-bold px-3 py-1 rounded-full inline-flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                        <span>{{ $app->statusLabel() }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if ($app->status === \App\Models\JobApplication::STATUS_INTERVIEW && $app->interview_notes)
                                            <button type="button"
                                                    onclick="openInterviewModal(@js($jobTitle), @js($companyLabel), @js($app->interview_notes))"
                                                    class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-primary font-semibold transition-colors">
                                                Catatan Wawancara
                                            </button>
                                        @endif

                                        @if ($job)
                                            <a href="{{ route('mabu.lowongan.detail', $job) }}"
                                               class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                                Detail
                                            </a>
                                        @endif

                                        @if ($canCancel)
                                            <form method="POST" action="{{ route('mabu.lamaran.destroy', $app) }}" class="inline"
                                                  onsubmit="return confirm('Apakah kamu yakin ingin membatalkan lamaran untuk posisi {{ addslashes($jobTitle) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg text-rose-600 hover:bg-rose-50 font-semibold transition-colors">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Kartu (Mobile < md) -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach ($applications as $app)
                    @php
                        $job = $app->jobPosting;
                        $badge = $app->statusBadge();
                        $jobTitle = $job?->title ?? 'Lowongan Tidak Tersedia';
                        $companyLabel = $job?->company_label ?? 'Perusahaan';
                        $searchHaystack = mb_strtolower($jobTitle . ' ' . $companyLabel . ' ' . ($job?->location ?? ''));
                        $canCancel = in_array($app->status, [\App\Models\JobApplication::STATUS_PENDING, \App\Models\JobApplication::STATUS_REVIEWING], true);
                    @endphp
                    <div class="p-4 space-y-3 app-item"
                         data-status="{{ $app->status }}"
                         data-search="{{ $searchHaystack }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                @if ($job)
                                    <a href="{{ route('mabu.lowongan.detail', $job) }}"
                                       class="font-heading font-bold text-sm text-ink hover:text-primary transition-colors block truncate">
                                        {{ $jobTitle }}
                                    </a>
                                @else
                                    <p class="font-heading font-bold text-sm text-ink truncate">{{ $jobTitle }}</p>
                                @endif
                                <p class="text-xs text-muted truncate mt-0.5">{{ $companyLabel }}</p>
                            </div>
                            <span class="{{ $badge['bg'] }} text-[10px] font-bold px-2.5 py-1 rounded-full inline-flex items-center gap-1 shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                <span>{{ $app->statusLabel() }}</span>
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-[11px] bg-slate-50 rounded-xl p-3 border border-slate-100">
                            <div>
                                <span class="text-muted block">Tanggal Melamar</span>
                                <span class="font-semibold text-ink">{{ $app->applied_at?->translatedFormat('d M Y') ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-muted block">Jadwal Shift</span>
                                <span class="font-semibold text-ink">{{ $job ? (\App\Models\JobPosting::TIME_SLOTS[$job->time_slot] ?? $job->time_slot) : '-' }}</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
                            @if ($app->status === \App\Models\JobApplication::STATUS_INTERVIEW && $app->interview_notes)
                                <button type="button"
                                        onclick="openInterviewModal(@js($jobTitle), @js($companyLabel), @js($app->interview_notes))"
                                        class="px-3 py-1.5 rounded-lg bg-blue-50 text-primary text-xs font-semibold">
                                    Catatan Wawancara
                                </button>
                            @endif

                            @if ($job)
                                <a href="{{ route('mabu.lowongan.detail', $job) }}"
                                   class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold">
                                    Detail
                                </a>
                            @endif

                            @if ($canCancel)
                                <form method="POST" action="{{ route('mabu.lamaran.destroy', $app) }}" class="inline"
                                      onsubmit="return confirm('Apakah kamu yakin ingin membatalkan lamaran untuk posisi {{ addslashes($jobTitle) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-rose-600 bg-rose-50 text-xs font-semibold">
                                        Batalkan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Empty State Saat Filter / Pencarian Tidak Ditemukan -->
            <div id="emptyFilterState" class="hidden px-6 py-12 text-center">
                <span class="material-symbols-outlined text-[36px] text-slate-300">search_off</span>
                <p class="font-heading font-bold text-sm text-ink mt-2">Tidak ada lamaran yang cocok</p>
                <p class="text-xs text-muted mt-1">Coba ubah filter status atau kata kunci pencarianmu.</p>
            </div>
        @endif
    </section>
</div>

<!-- Modal Catatan Wawancara -->
<div id="interviewNotesModal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-primary bg-blue-50 px-2.5 py-0.5 rounded-full">Info Wawancara</span>
                <h3 id="interviewModalTitle" class="font-heading font-bold text-base text-ink mt-1.5">Judul Lowongan</h3>
                <p id="interviewModalCompany" class="text-xs text-muted">Nama Perusahaan</p>
            </div>
            <button type="button" onclick="closeInterviewModal()" aria-label="Tutup"
                    class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-ink transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="bg-surface-container-low rounded-xl p-4 text-xs text-ink leading-relaxed whitespace-pre-line" id="interviewModalNotes"></div>

        <div class="flex justify-end pt-1">
            <button type="button" onclick="closeInterviewModal()"
                    class="px-4 py-2 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold transition-colors">
                Mengerti
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let activeStatusFilter = 'semua';

    function setStatusFilter(status, buttonEl) {
        activeStatusFilter = status;

        document.querySelectorAll('#statusFilterTabs .filter-tab').forEach((btn) => {
            const isSelected = btn === buttonEl;
            btn.classList.toggle('bg-primary', isSelected);
            btn.classList.toggle('text-white', isSelected);
            btn.classList.toggle('shadow-2xs', isSelected);
            btn.classList.toggle('text-slate-600', !isSelected);
            btn.classList.toggle('hover:bg-surface-container-low', !isSelected);
            btn.classList.toggle('hover:text-ink', !isSelected);

            const badge = btn.querySelector('.tab-badge');
            if (badge) {
                badge.classList.toggle('bg-white/20', isSelected);
                badge.classList.toggle('text-white', isSelected);
                badge.classList.toggle('bg-slate-100', !isSelected);
                badge.classList.toggle('text-slate-600', !isSelected);
            }
        });

        applyFilters();
    }

    function applyFilters() {
        const keyword = (document.getElementById('applicationSearch')?.value || '').trim().toLowerCase();
        const items = document.querySelectorAll('.app-item');
        let visibleCount = 0;

        items.forEach((el) => {
            const status = el.dataset.status || '';
            const search = el.dataset.search || '';
            const matchStatus = activeStatusFilter === 'semua' || status === activeStatusFilter;
            const matchKeyword = !keyword || search.includes(keyword);
            const show = matchStatus && matchKeyword;

            el.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });

        const emptyState = document.getElementById('emptyFilterState');
        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function openInterviewModal(title, company, notes) {
        const modal = document.getElementById('interviewNotesModal');
        if (!modal) return;
        document.getElementById('interviewModalTitle').textContent = title;
        document.getElementById('interviewModalCompany').textContent = company;
        document.getElementById('interviewModalNotes').textContent = notes;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeInterviewModal() {
        const modal = document.getElementById('interviewNotesModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeInterviewModal();
    });
</script>
@endpush
