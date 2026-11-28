@php
    $cat = $item->category;
    $timeRange = substr($item->start_time, 0, 5) . ' - ' . substr($item->end_time, 0, 5);

    // Hitung posisi vertikal berdasarkan jam (Base: 07:00, 1 jam = 60px)
    $startMinutes = \App\Models\Schedule::minutes($item->start_time);
    $endMinutes = \App\Models\Schedule::minutes($item->end_time);
    $baseMinutes = 7 * 60; // 07:00

    // Top offset (1 menit = 1px, 60 menit = 60px)
    $topPx = max(0, $startMinutes - $baseMinutes);
    $durationMinutes = max(55, $endMinutes - $startMinutes);
    $heightPx = max(75, $durationMinutes);

    if ($cat === 'kuliah') {
        $cardClass = 'bg-emerald-50 text-emerald-950 border-emerald-300 hover:border-emerald-500';
        $badgeClass = 'bg-emerald-100 text-emerald-800';
        $icon = 'school';
        $categoryLabel = 'Kuliah' . ($item->sks ? " ({$item->sks} SKS)" : '');
    } elseif ($cat === 'kerja') {
        $cardClass = 'bg-blue-50 text-blue-950 border-blue-300 hover:border-blue-500';
        $badgeClass = 'bg-blue-100 text-primary';
        $icon = 'storefront';
        $categoryLabel = 'Shift Kerja';
    } else {
        $cardClass = 'bg-slate-50 text-slate-900 border-slate-300 hover:border-slate-500';
        $badgeClass = 'bg-slate-200 text-slate-700';
        $icon = 'schedule';
        $categoryLabel = 'Aktivitas';
    }
@endphp

<div class="agenda-item group absolute left-1.5 right-1.5 p-2 rounded-xl border shadow-xs transition-all hover:shadow-md hover:z-30 flex flex-col justify-between cursor-pointer select-none {{ $cardClass }}"
     style="top: {{ $topPx }}px; height: {{ $heightPx }}px;"
     data-type="{{ $cat }}"
     data-id="{{ $item->id }}"
     data-title="{{ $item->title }}"
     data-category="{{ $item->category }}"
     data-day="{{ $item->day }}"
     data-start="{{ substr($item->start_time, 0, 5) }}"
     data-end="{{ substr($item->end_time, 0, 5) }}"
     data-sks="{{ $item->sks }}">

    <!-- Bagian Atas: Kategori & Tombol Aksi di Pojok Kanan Atas (Absolute Overlay agar tidak memakan tempat teks) -->
    <div class="relative flex items-center justify-between">
        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider shrink-0 {{ $badgeClass }}">
            <span class="material-symbols-outlined text-[12px]">{{ $icon }}</span>
            <span class="truncate max-w-[85px]">{{ $categoryLabel }}</span>
        </span>

        <!-- Floating Action: Muncul di pojok kanan atas saat hover tanpa menggeser/memotong teks jam -->
        <div class="absolute right-0 top-0 flex items-center gap-0.5 opacity-0 group-hover:opacity-100 transition-opacity z-20">
            <button type="button"
                class="edit-agenda w-6 h-6 rounded-md bg-white/95 text-slate-700 hover:bg-primary hover:text-white shadow-xs border border-slate-200 flex items-center justify-center transition-all"
                title="Edit Jadwal">
                <span class="material-symbols-outlined text-[13px]">edit</span>
            </button>
            <button type="button"
                class="delete-agenda w-6 h-6 rounded-md bg-white/95 text-slate-500 hover:bg-red-500 hover:text-white shadow-xs border border-slate-200 flex items-center justify-center transition-all"
                data-url="{{ route('mabu.schedule.destroy', $item) }}"
                title="Hapus Jadwal">
                <span class="material-symbols-outlined text-[13px]">delete</span>
            </button>
        </div>
    </div>

    <!-- Nama Mata Kuliah / Aktivitas (Diberi ruang penuh) -->
    <div class="text-xs font-bold text-ink truncate leading-tight my-auto" title="{{ $item->title }}">
        {{ $item->title }}
    </div>

    <!-- Bagian Bawah: Waktu Utuh (Ruang Penuh 100%, TIDAK AKAN KEPOTONG TOMBOL LAGI) -->
    <div class="text-[11px] font-semibold text-slate-600 tracking-tight leading-none pt-1 border-t border-black/5 whitespace-nowrap">
        {{ $timeRange }} WIB
    </div>
</div>
