@extends('layouts.user.mabu')

@section('title', 'Dokumen Saya - MABU')

@section('content')
@php
    $contracts = $contracts ?? collect();
    $targetEmployers = $targetEmployers ?? collect();
@endphp
<div class="space-y-6">

    <!-- Header Halaman -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-1.5 text-muted text-xs font-medium">
                    <a class="hover:text-primary transition-colors" href="{{ route('mabu.dashboard') }}">Main Page</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-ink font-semibold">Dokumen Saya</span>
                </div>
                <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Dokumen Saya</h1>
                <p class="text-xs sm:text-sm text-muted">
                    Arsip seluruh surat yang pernah kamu buat agar mudah dibuka dan digunakan kembali kapan saja.
                </p>
            </div>

            <button type="button" onclick="openCreateDocumentModal()"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold shadow-xs transition-colors shrink-0">
                <span class="material-symbols-outlined text-[18px]">post_add</span>
                <span>Buat Surat Baru</span>
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] text-emerald-600 shrink-0">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Kontrak Kerja dari Perusahaan -->
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-primary">history_edu</span>
                <h2 class="font-heading font-bold text-sm sm:text-base text-ink">Kontrak Kerja dari Perusahaan</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">{{ $contracts->count() }} Kontrak</span>
            </div>
            <p class="text-[11px] text-muted">Otomatis tampil saat perusahaan menerbitkan kontrak dari lamaran yang diterima</p>
        </div>

        @if ($contracts->isEmpty())
            <div class="px-6 py-10 text-center flex flex-col items-center justify-center">
                <div class="w-12 h-12 rounded-2xl bg-surface-container-low text-primary flex items-center justify-center mb-3">
                    <span class="material-symbols-outlined text-[26px]">assignment_turned_in</span>
                </div>
                <p class="font-heading font-bold text-sm text-ink">Belum ada kontrak kerja aktif</p>
                <p class="text-xs text-muted max-w-md mt-1">
                    Kontrak kerja resmi akan muncul secara otomatis di sini setelah perusahaan menerima lamaranmu dan menerbitkan kontrak.
                </p>
            </div>
        @else
            <div class="p-4 sm:p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($contracts as $contract)
                    @php
                        $issuedDate = $contract->issued_at?->translatedFormat('d M Y') ?? '-';
                        $periodText = ($contract->start_date?->translatedFormat('d M Y') ?? '-')
                            . ($contract->end_date ? ' s/d ' . $contract->end_date->translatedFormat('d M Y') : ' (Hingga disepakati berakhir)');
                        $contractTypeText = \App\Models\JobPosting::CONTRACTS[$contract->contract_type] ?? $contract->contract_type;
                    @endphp
                    <article class="rounded-2xl border border-slate-200/80 bg-white p-4 sm:p-5 hover:border-primary/50 hover:shadow-md transition-all flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-mono text-[11px] font-bold text-primary bg-blue-50 px-2.5 py-0.5 rounded-md">
                                    {{ $contract->contract_number }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                    {{ $contract->statusLabel() }}
                                </span>
                            </div>

                            <div>
                                <h3 class="font-heading font-bold text-base text-ink">{{ $contract->position_title }}</h3>
                                <p class="text-xs text-muted mt-0.5">{{ $contract->company_name }}</p>
                            </div>

                            <div class="space-y-1.5 text-[11px] bg-slate-50 rounded-xl p-3 border border-slate-100">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-muted">Jadwal</span>
                                    <span class="font-semibold text-ink text-right">{{ $contract->schedule_summary }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-muted">Gaji</span>
                                    <span class="font-bold text-primary text-right">{{ $contract->wageLabel() }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-muted">Tanggal Terbit</span>
                                    <span class="font-medium text-ink text-right">{{ $issuedDate }}</span>
                                </div>
                            </div>
                        </div>

                        <button type="button"
                                onclick="openContractModal(@js([
                                    'number'          => $contract->contract_number,
                                    'issued'          => $issuedDate,
                                    'company_name'    => $contract->company_name,
                                    'company_address' => $contract->company_address ?: '-',
                                    'worker_name'     => $contract->worker_name,
                                    'worker_email'    => $contract->worker_email ?: '-',
                                    'worker_phone'    => $contract->worker_phone ?: '-',
                                    'worker_address'  => $contract->worker_address ?: '-',
                                    'position'        => $contract->position_title,
                                    'contract_type'   => $contractTypeText,
                                    'schedule'        => $contract->schedule_summary,
                                    'period'          => $periodText,
                                    'wage'            => $contract->wageLabel(),
                                    'terms'           => $contract->additional_terms ?: '',
                                ]))"
                                class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold transition-colors">
                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                            <span>Buka Kontrak Kerja</span>
                        </button>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Konten Arsip Surat -->
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        @if ($documents->isEmpty())
            <!-- Tampilan Khusus Saat Arsip Kosong -->
            <div class="px-6 py-14 sm:py-20 text-center flex flex-col items-center justify-center">
                <div class="w-16 h-16 rounded-2xl bg-surface-container-low text-primary flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-[34px]">folder_open</span>
                </div>
                <h2 class="font-heading text-lg sm:text-xl font-extrabold text-ink">Arsip dokumen masih kosong</h2>
                <p class="text-xs sm:text-sm text-muted max-w-md mt-2 leading-relaxed">
                    Kamu belum memiliki surat yang tersimpan di arsip. Buat surat lamaran atau surat keterangan pertamamu agar dapat dibuka kembali kapan saja.
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <button type="button" onclick="openCreateDocumentModal()"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold shadow-xs transition-colors">
                        <span class="material-symbols-outlined text-[18px]">post_add</span>
                        <span>Buat Surat Pertama</span>
                    </button>
                    <a href="{{ route('mabu.cv') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-primary font-heading text-xs font-semibold transition-colors">
                        <span class="material-symbols-outlined text-[18px]">description</span>
                        <span>Lihat Generate CV</span>
                    </a>
                </div>
            </div>
        @else
            <!-- Toolbar Pencarian & Jumlah Arsip -->
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                    <span class="font-heading font-bold text-ink text-sm">Histori Dokumen Saya</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-surface-container-low text-primary font-bold text-[11px]">{{ $documents->count() }} Surat</span>
                    <span class="text-[11px] text-muted">• Otomatis terhapus setelah {{ $retentionYears ?? \App\Models\UserDocument::RETENTION_YEARS }} tahun</span>
                </div>

                <div class="relative w-full sm:w-72">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
                    <input id="documentSearch"
                           type="text"
                           oninput="filterDocuments()"
                           placeholder="Cari judul atau tujuan surat..."
                           class="w-full pl-9 pr-4 py-2 bg-surface-container-low border-0 rounded-xl text-xs text-ink placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
            </div>

            <!-- Grid Daftar Surat -->
            <div class="p-4 sm:p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="documentGrid">
                @foreach ($documents as $doc)
                    @php
                        $dateLabel = ($doc->document_date ?? $doc->created_at)?->translatedFormat('d M Y') ?? '-';
                        $categoryLabel = $doc->categoryLabel();
                        $searchHaystack = mb_strtolower($doc->title . ' ' . ($doc->recipient ?? '') . ' ' . $categoryLabel);
                    @endphp
                    <article class="doc-card group rounded-2xl border border-slate-200/80 bg-white p-4 sm:p-5 hover:border-primary/50 hover:shadow-md transition-all flex flex-col justify-between gap-4"
                             data-search="{{ $searchHaystack }}">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[22px]">mail</span>
                                </div>
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    @if ($doc->isSent())
                                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                                            Terkirim
                                        </span>
                                    @endif
                                    <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-primary text-[10px] font-bold">
                                        {{ $categoryLabel }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                <button type="button"
                                        onclick="openViewDocumentModal(@js($doc->title), @js($categoryLabel), @js($dateLabel), @js($doc->recipient ?: '-'), @js($doc->content))"
                                        class="text-left font-heading font-bold text-base text-ink group-hover:text-primary transition-colors line-clamp-2">
                                    {{ $doc->title }}
                                </button>
                                <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-muted">
                                    <span class="inline-flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                        <span>{{ $dateLabel }}</span>
                                    </span>
                                    @if ($doc->recipient)
                                        <span class="inline-flex items-center gap-1 truncate">
                                            <span class="material-symbols-outlined text-[14px]">apartment</span>
                                            <span class="truncate">{{ $doc->recipient }}</span>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                {{ $doc->content }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                        onclick="openViewDocumentModal(@js($doc->title), @js($categoryLabel), @js($dateLabel), @js($doc->recipientDisplayName()), @js($doc->content))"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    <span>Buka Surat</span>
                                </button>

                                @if ($targetEmployers->isNotEmpty())
                                    <button type="button"
                                            onclick="openSendDocumentModal(@js(route('mabu.dokumen.send', $doc)), @js($doc->title), @js($doc->recipient_employer_id))"
                                            class="inline-flex items-center gap-1 px-3 py-2 rounded-xl border border-slate-200 hover:border-primary/40 hover:bg-blue-50 text-primary font-heading text-xs font-semibold transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">send</span>
                                        <span>{{ $doc->isSent() ? 'Kirim Ulang' : 'Kirim' }}</span>
                                    </button>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('mabu.dokumen.destroy', $doc) }}"
                                  onsubmit="return confirm('Hapus surat \"{{ addslashes($doc->title) }}\" dari arsip?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus Surat" aria-label="Hapus Surat"
                                        class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Empty State Saat Pencarian Tidak Cocok -->
            <div id="emptyDocSearchState" class="hidden px-6 py-12 text-center">
                <span class="material-symbols-outlined text-[36px] text-slate-300">search_off</span>
                <p class="font-heading font-bold text-sm text-ink mt-2">Surat tidak ditemukan</p>
                <p class="text-xs text-muted mt-1">Coba gunakan kata kunci judul atau tujuan yang berbeda.</p>
            </div>
        @endif
    </section>
</div>

<!-- Modal Lihat Kontrak Kerja -->
<div id="viewContractModal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-slate-100 overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-start justify-between gap-3">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase tracking-wider">Surat Perjanjian Kerja</span>
                <h3 id="cModalPosition" class="font-heading font-extrabold text-lg sm:text-xl text-ink mt-1">Posisi</h3>
                <p class="text-xs text-muted">Nomor: <strong id="cModalNumber" class="text-ink">-</strong> • Terbit <span id="cModalIssued">-</span></p>
            </div>
            <button type="button" onclick="closeContractModal()" aria-label="Tutup"
                    class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-ink transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="p-5 sm:p-6 overflow-y-auto flex-1 space-y-4 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3.5 rounded-xl bg-surface-container-low/70 border border-slate-200/70 space-y-1">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-primary">Pihak Pertama (Perusahaan)</p>
                    <p id="cModalCompanyName" class="font-heading font-bold text-sm text-ink">-</p>
                    <p id="cModalCompanyAddress" class="text-slate-600">-</p>
                </div>
                <div class="p-3.5 rounded-xl bg-surface-container-low/70 border border-slate-200/70 space-y-1">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-primary">Pihak Kedua (Pekerja)</p>
                    <p id="cModalWorkerName" class="font-heading font-bold text-sm text-ink">-</p>
                    <p id="cModalWorkerContact" class="text-muted">-</p>
                    <p id="cModalWorkerAddress" class="text-slate-600">-</p>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200/80 divide-y divide-slate-100 overflow-hidden">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 p-3 bg-slate-50/60">
                    <span class="font-semibold text-muted">Jenis Kontrak</span>
                    <span id="cModalType" class="sm:col-span-2 font-semibold text-ink">-</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 p-3">
                    <span class="font-semibold text-muted">Jadwal Kerja</span>
                    <span id="cModalSchedule" class="sm:col-span-2 font-semibold text-ink">-</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 p-3 bg-slate-50/60">
                    <span class="font-semibold text-muted">Periode Kontrak</span>
                    <span id="cModalPeriod" class="sm:col-span-2 font-medium text-ink">-</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 p-3 bg-blue-50/40">
                    <span class="font-semibold text-muted">Gaji / Honorarium</span>
                    <span id="cModalWage" class="sm:col-span-2 font-heading font-extrabold text-sm text-primary">-</span>
                </div>
            </div>

            <div id="cModalTermsWrap" class="hidden p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                <p class="font-bold text-ink mb-1">Ketentuan Tambahan:</p>
                <p id="cModalTerms" class="whitespace-pre-line text-slate-600"></p>
            </div>
        </div>

        <div class="p-4 sm:px-6 border-t border-slate-100 flex items-center justify-end gap-2 bg-white">
            <button type="button" onclick="closeContractModal()"
                    class="px-4 py-2 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Baca / Buka Surat -->
<div id="viewDocumentModal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-slate-100 overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-start justify-between gap-3">
            <div class="space-y-1 min-w-0">
                <span id="viewDocCategory" class="inline-block px-2.5 py-0.5 rounded-full bg-blue-50 text-primary text-[10px] font-bold uppercase tracking-wider">Kategori</span>
                <h3 id="viewDocTitle" class="font-heading font-extrabold text-lg sm:text-xl text-ink">Judul Surat</h3>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted">
                    <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                        <span id="viewDocDate">-</span>
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">apartment</span>
                        <span>Kepada: <strong id="viewDocRecipient" class="text-ink">-</strong></span>
                    </span>
                </div>
            </div>
            <button type="button" onclick="closeViewDocumentModal()" aria-label="Tutup"
                    class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-ink transition-colors shrink-0">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="p-5 sm:p-6 overflow-y-auto flex-1 bg-slate-50/50">
            <div id="viewDocContent" class="bg-white rounded-xl border border-slate-200/80 p-5 sm:p-6 text-xs sm:text-sm text-ink leading-relaxed whitespace-pre-line shadow-2xs"></div>
        </div>

        <div class="p-4 sm:px-6 border-t border-slate-100 flex items-center justify-end gap-2 bg-white">
            <button type="button" onclick="copyDocumentContent()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-heading text-xs font-semibold transition-colors">
                <span class="material-symbols-outlined text-[16px]">content_copy</span>
                <span id="copyDocBtnText">Salin Isi</span>
            </button>
            <button type="button" onclick="closeViewDocumentModal()"
                    class="px-4 py-2 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Buat Surat Baru -->
<div id="createDocumentModal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-slate-100 overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-surface-container-low text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">edit_document</span>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-base text-ink">Buat &amp; Simpan Surat</h3>
                    <p class="text-[11px] text-muted">Surat akan tersimpan ke histori Dokumen Saya selama {{ $retentionYears ?? \App\Models\UserDocument::RETENTION_YEARS }} tahun</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateDocumentModal()" aria-label="Tutup"
                    class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-ink transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form method="POST" action="{{ route('mabu.dokumen.store') }}" class="p-5 sm:p-6 space-y-4 overflow-y-auto text-xs">
            @csrf
            <div>
                <label for="doc-title" class="block font-semibold text-ink mb-1">Judul Surat</label>
                <input id="doc-title" name="title" type="text" required value="{{ old('title') }}"
                       placeholder="Contoh: Surat Lamaran Kerja - Barista Part-Time"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="doc-category" class="block font-semibold text-ink mb-1">Kategori</label>
                    <select id="doc-category" name="category" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach ($categories as $val => $label)
                            <option value="{{ $val }}" @selected(old('category', 'surat_lamaran') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="doc-date" class="block font-semibold text-ink mb-1">Tanggal Surat</label>
                    <input id="doc-date" name="document_date" type="date" value="{{ old('document_date', now()->toDateString()) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
            </div>

            @if ($targetEmployers->isNotEmpty())
                <div>
                    <label for="doc-recipient-employer" class="block font-semibold text-ink mb-1">Kirim Langsung ke Perusahaan Target (Opsional)</label>
                    <select id="doc-recipient-employer" name="recipient_employer_id"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">-- Simpan di arsip saja (tanpa kirim langsung) --</option>
                        @foreach ($targetEmployers as $employer)
                            <option value="{{ $employer['id'] }}" @selected((string) old('recipient_employer_id') === (string) $employer['id'])>
                                {{ $employer['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label for="doc-recipient" class="block font-semibold text-ink mb-1">Tujuan / Perusahaan (Opsional)</label>
                <input id="doc-recipient" name="recipient" type="text" value="{{ old('recipient') }}"
                       placeholder="Contoh: Kedai Kopi Nusantara"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>

            <div>
                <label for="doc-content" class="block font-semibold text-ink mb-1">Isi Surat</label>
                <textarea id="doc-content" name="content" rows="6" required
                          placeholder="Tuliskan isi surat kamu di sini..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20">{{ old('content') }}</textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeCreateDocumentModal()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading font-semibold shadow-xs transition-colors">
                    Simpan Surat
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Kirim Surat ke Perusahaan Target -->
<div id="sendDocumentModal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-3">
            <div>
                <h3 class="font-heading font-bold text-base text-ink">Kirim Surat ke Perusahaan</h3>
                <p id="sendDocTitle" class="text-[11px] text-muted truncate">-</p>
            </div>
            <button type="button" onclick="closeSendDocumentModal()" aria-label="Tutup"
                    class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-ink transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form id="sendDocumentForm" method="POST" action="" class="p-5 space-y-4 text-xs">
            @csrf
            <div>
                <label for="send-recipient-employer" class="block font-semibold text-ink mb-1">Pilih Perusahaan Tujuan</label>
                <select id="send-recipient-employer" name="recipient_employer_id" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border-0 text-ink focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <option value="">-- Pilih Perusahaan --</option>
                    @foreach ($targetEmployers as $employer)
                        <option value="{{ $employer['id'] }}">{{ $employer['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeSendDocumentModal()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading font-semibold shadow-xs transition-colors">
                    Kirim Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function filterDocuments() {
        const keyword = (document.getElementById('documentSearch')?.value || '').trim().toLowerCase();
        const cards = document.querySelectorAll('#documentGrid .doc-card');
        let visibleCount = 0;

        cards.forEach((card) => {
            const haystack = card.dataset.search || '';
            const show = !keyword || haystack.includes(keyword);
            card.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });

        const emptySearch = document.getElementById('emptyDocSearchState');
        if (emptySearch) {
            emptySearch.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function openViewDocumentModal(title, category, dateLabel, recipient, content) {
        const modal = document.getElementById('viewDocumentModal');
        if (!modal) return;
        document.getElementById('viewDocTitle').textContent = title;
        document.getElementById('viewDocCategory').textContent = category;
        document.getElementById('viewDocDate').textContent = dateLabel;
        document.getElementById('viewDocRecipient').textContent = recipient;
        document.getElementById('viewDocContent').textContent = content;
        document.getElementById('copyDocBtnText').textContent = 'Salin Isi';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeViewDocumentModal() {
        const modal = document.getElementById('viewDocumentModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function copyDocumentContent() {
        const text = document.getElementById('viewDocContent')?.textContent || '';
        if (!text) return;
        navigator.clipboard.writeText(text).then(() => {
            const btnText = document.getElementById('copyDocBtnText');
            if (btnText) btnText.textContent = 'Tersalin!';
        });
    }

    function openCreateDocumentModal() {
        const modal = document.getElementById('createDocumentModal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCreateDocumentModal() {
        const modal = document.getElementById('createDocumentModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openSendDocumentModal(actionUrl, title, selectedEmployerId) {
        const modal = document.getElementById('sendDocumentModal');
        const form = document.getElementById('sendDocumentForm');
        const select = document.getElementById('send-recipient-employer');
        if (!modal || !form || !select) return;
        form.action = actionUrl;
        document.getElementById('sendDocTitle').textContent = title || '-';
        select.value = selectedEmployerId ? String(selectedEmployerId) : '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeSendDocumentModal() {
        const modal = document.getElementById('sendDocumentModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openContractModal(data) {
        const modal = document.getElementById('viewContractModal');
        if (!modal || !data) return;
        document.getElementById('cModalPosition').textContent = data.position || '-';
        document.getElementById('cModalNumber').textContent = data.number || '-';
        document.getElementById('cModalIssued').textContent = data.issued || '-';
        document.getElementById('cModalCompanyName').textContent = data.company_name || '-';
        document.getElementById('cModalCompanyAddress').textContent = data.company_address || '-';
        document.getElementById('cModalWorkerName').textContent = data.worker_name || '-';
        document.getElementById('cModalWorkerContact').textContent = `${data.worker_email || '-'} • ${data.worker_phone || '-'}`;
        document.getElementById('cModalWorkerAddress').textContent = data.worker_address || '-';
        document.getElementById('cModalType').textContent = data.contract_type || '-';
        document.getElementById('cModalSchedule').textContent = data.schedule || '-';
        document.getElementById('cModalPeriod').textContent = data.period || '-';
        document.getElementById('cModalWage').textContent = data.wage || '-';

        const termsWrap = document.getElementById('cModalTermsWrap');
        const termsEl = document.getElementById('cModalTerms');
        if (termsWrap && termsEl) {
            termsEl.textContent = data.terms || '';
            termsWrap.classList.toggle('hidden', !data.terms);
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeContractModal() {
        const modal = document.getElementById('viewContractModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeViewDocumentModal();
            closeCreateDocumentModal();
            closeSendDocumentModal();
            closeContractModal();
        }
    });
</script>
@endpush
