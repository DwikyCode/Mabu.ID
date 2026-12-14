@extends('layouts.user.mabu')

@section('title', 'Dokumen Saya - MABU')

@section('content')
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
                <div class="flex items-center gap-2 text-xs text-muted">
                    <span class="font-heading font-bold text-ink text-sm">Daftar Surat Tersimpan</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-surface-container-low text-primary font-bold text-[11px]">{{ $documents->count() }} Surat</span>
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
                                <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-primary text-[10px] font-bold">
                                    {{ $categoryLabel }}
                                </span>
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
                            <button type="button"
                                    onclick="openViewDocumentModal(@js($doc->title), @js($categoryLabel), @js($dateLabel), @js($doc->recipient ?: '-'), @js($doc->content))"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-primary hover:bg-blue-700 text-white font-heading text-xs font-semibold transition-colors">
                                <span class="material-symbols-outlined text-[16px]">visibility</span>
                                <span>Buka Surat</span>
                            </button>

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
                    <p class="text-[11px] text-muted">Surat akan tersimpan ke arsip Dokumen Saya</p>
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

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeViewDocumentModal();
            closeCreateDocumentModal();
        }
    });
</script>
@endpush
