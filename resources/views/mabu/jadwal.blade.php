@extends('layouts.user.mabu')

@section('title', 'Atur Jadwal - MABU')

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
    }
</style>
@endpush

@section('content')
<div class="flex flex-col w-full gap-y-6">

    <!-- Container Utama: Atur Jadwal -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col gap-y-5 relative">

        <!-- Header Atur Jadwal & Waktu Luang -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex flex-col gap-1.5 sm:gap-1">
                <div class="flex flex-col items-start sm:flex-row sm:items-center gap-2 sm:gap-3">
                    <h1 class="font-heading text-2xl font-extrabold text-ink tracking-tight">Atur Jadwal</h1>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold">
                        <span class="material-symbols-outlined text-[16px] text-emerald-600">timelapse</span>
                        <span>Waktu Luang: <strong>{{ $stats['free_hours'] }} Jam</strong> / minggu</span>
                    </span>
                </div>
                <p class="text-xs text-muted">Input jadwal kuliah (KRS) atau rutinitas mingguan sekali saja per semester. Sistem otomatis menyaring lowongan kerja yang pas di waktu luangmu.</p>
            </div>

            <!-- Tombol Aksi Kanan -->
            <div class="flex items-center shrink-0">
                <button type="button" id="quickAddBtn" class="w-full sm:w-auto justify-center flex items-center gap-1.5 px-5 py-2.5 bg-primary text-white hover:bg-blue-700 rounded-full text-xs font-semibold shadow-xs transition-colors">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Tambah Jadwal</span>
                </button>
            </div>
        </div>

        <!-- Filter Sub-tabs -->
        <div class="flex flex-wrap items-center gap-1.5" id="scheduleFilterTabs">
            <button type="button" onclick="filterSchedule('all', this)" class="sched-tab whitespace-nowrap shrink-0 flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs text-primary bg-primary-light font-semibold transition">
                <span class="material-symbols-outlined text-[17px]">calendar_view_week</span>
                <span>Semua Jadwal</span>
            </button>
            <button type="button" onclick="filterSchedule('kuliah', this)" class="sched-tab whitespace-nowrap shrink-0 flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs text-muted hover:text-ink hover:bg-slate-100 font-semibold transition">
                <span class="material-symbols-outlined text-[17px]">school</span>
                <span>Kuliah / Akademik</span>
            </button>
            <button type="button" onclick="filterSchedule('kerja', this)" class="sched-tab whitespace-nowrap shrink-0 flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs text-muted hover:text-ink hover:bg-slate-100 font-semibold transition">
                <span class="material-symbols-outlined text-[17px]">work</span>
                <span>Shift Rutin</span>
            </button>
            <button type="button" onclick="filterSchedule('reminder', this)" class="sched-tab whitespace-nowrap shrink-0 flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs text-muted hover:text-ink hover:bg-slate-100 font-semibold transition">
                <span class="material-symbols-outlined text-[17px]">notifications_active</span>
                <span>Aktivitas Tetap</span>
            </button>
        </div>

        @if ($schedules->isEmpty())
        <div class="flex flex-col items-center text-center gap-2 py-12 rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
            <span class="material-symbols-outlined text-[36px] text-slate-400">event_available</span>
            <p class="text-sm font-bold text-ink">Belum Ada Jadwal yang Ditambahkan</p>
            <p class="text-xs text-muted max-w-sm">Masukkan jadwal kuliah semester ini (KRS) atau jam kerja/sekolah tetap. Sistem akan otomatis menghitung waktu luangmu.</p>
            <button type="button" onclick="document.getElementById('quickAddBtn').click()" class="mt-2 px-5 py-2 rounded-full bg-primary text-white text-xs font-semibold hover:bg-blue-700 transition-colors shadow-xs">
                + Tambah Jadwal Pertama
            </button>
        </div>
        @php
    $firstHour = null;
    foreach ($days as $day) {
        foreach ($schedules->get($day, collect()) as $item) {
            $hour = (int)substr($item->start_time, 0, 2);
            if (is_null($firstHour) || $hour < $firstHour) {
                $firstHour = $hour;
            }
        }
    }
    // Default to 0 if no schedule
    $firstHour = $firstHour ?? 0;
@endphp
@endif

        @if ($schedules->isNotEmpty())
        <!-- Tampilan Jadwal Ramah Mobile (< md): Pilih Hari + Daftar Kartu -->
        @php
            $activeMobileDay = collect($days)->first(fn ($d) => $schedules->get($d, collect())->isNotEmpty()) ?? ($days[0] ?? 'Senin');
        @endphp
        <div class="md:hidden flex flex-col gap-4" id="mobileScheduleView">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1" id="mobileDayTabs">
                @foreach ($days as $day)
                    @php
                        $dayCount = $schedules->get($day, collect())->count();
                        $isActiveDay = $day === $activeMobileDay;
                    @endphp
                    <button type="button"
                            data-day="{{ $day }}"
                            onclick="selectMobileDay('{{ $day }}', this)"
                            class="mobile-day-tab whitespace-nowrap shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ $isActiveDay ? 'bg-primary text-white shadow-xs' : 'bg-slate-100 text-muted hover:text-ink' }}">
                        <span>{{ $day }}</span>
                        @if ($dayCount > 0)
                            <span class="mobile-day-count px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $isActiveDay ? 'bg-white/20 text-white' : 'bg-white text-ink' }}">{{ $dayCount }}</span>
                        @endif
                    </button>
                @endforeach
            </div>

            @foreach ($days as $day)
                @php
                    $dayItems = $schedules->get($day, collect())->sortBy('start_time');
                @endphp
                <div class="mobile-day-panel flex flex-col gap-3 {{ $day === $activeMobileDay ? '' : 'hidden' }}" data-day="{{ $day }}">
                    @foreach ($dayItems as $item)
                        @php
                            $mCat = $item->category;
                            $mTime = substr($item->start_time, 0, 5) . ' - ' . substr($item->end_time, 0, 5);
                            if ($mCat === 'kuliah') {
                                $mCardClass = 'bg-emerald-50 text-emerald-950 border-emerald-200';
                                $mBadgeClass = 'bg-emerald-100 text-emerald-800';
                                $mIcon = 'school';
                                $mLabel = 'Kuliah' . ($item->sks ? " ({$item->sks} SKS)" : '');
                            } elseif ($mCat === 'kerja') {
                                $mCardClass = 'bg-blue-50 text-blue-950 border-blue-200';
                                $mBadgeClass = 'bg-blue-100 text-primary';
                                $mIcon = 'storefront';
                                $mLabel = 'Shift Kerja';
                            } else {
                                $mCardClass = 'bg-slate-50 text-slate-900 border-slate-200';
                                $mBadgeClass = 'bg-slate-200 text-slate-700';
                                $mIcon = 'schedule';
                                $mLabel = 'Aktivitas';
                            }
                        @endphp
                        <div class="agenda-item rounded-2xl border p-3.5 flex items-start justify-between gap-3 {{ $mCardClass }}"
                             data-type="{{ $mCat }}"
                             data-id="{{ $item->id }}"
                             data-title="{{ $item->title }}"
                             data-category="{{ $item->category }}"
                             data-day="{{ $item->day }}"
                             data-start="{{ substr($item->start_time, 0, 5) }}"
                             data-end="{{ substr($item->end_time, 0, 5) }}"
                             data-sks="{{ $item->sks }}">
                            <div class="min-w-0 flex-1 space-y-1.5">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $mBadgeClass }}">
                                    <span class="material-symbols-outlined text-[12px]">{{ $mIcon }}</span>
                                    <span>{{ $mLabel }}</span>
                                </span>
                                <p class="text-sm font-bold text-ink leading-snug break-words">{{ $item->title }}</p>
                                <p class="text-xs font-semibold text-slate-600 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                                    <span>{{ $mTime }} WIB</span>
                                </p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button"
                                        class="edit-agenda w-8 h-8 rounded-lg bg-white/90 text-slate-700 hover:bg-primary hover:text-white border border-slate-200 flex items-center justify-center transition-colors"
                                        title="Edit Jadwal" aria-label="Edit Jadwal">
                                    <span class="material-symbols-outlined text-[16px]">edit</span>
                                </button>
                                <button type="button"
                                        class="delete-agenda w-8 h-8 rounded-lg bg-white/90 text-slate-500 hover:bg-red-500 hover:text-white border border-slate-200 flex items-center justify-center transition-colors"
                                        data-url="{{ route('mabu.schedule.destroy', $item) }}"
                                        title="Hapus Jadwal" aria-label="Hapus Jadwal">
                                    <span class="material-symbols-outlined text-[16px]">delete</span>
                                </button>
                            </div>
                        </div>
                    @endforeach

                    <div class="mobile-day-empty {{ $dayItems->isNotEmpty() ? 'hidden' : '' }} flex flex-col items-center text-center gap-1.5 py-8 px-4 rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
                        <span class="material-symbols-outlined text-[28px] text-slate-400">event_busy</span>
                        <p class="text-xs font-semibold text-ink">Tidak ada jadwal di hari {{ $day }}</p>
                        <button type="button" onclick="openAddModalForDay('{{ $day }}')" class="mt-1 text-xs font-semibold text-primary hover:underline">
                            + Tambah jadwal hari {{ $day }}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
        @endif

        <!-- Calendar Schedule Grid: 07:00 - 22:00 (15 Jam = 900px tinggi) -->
        <div id="scheduleContainer" class="hidden md:block overflow-y-auto relative border border-slate-200/80 rounded-2xl h-[600px]">
            <div class="min-w-[960px] grid grid-cols-8">
                <!-- Day Headers -->
                <div class="py-3 px-2 bg-slate-100/80 font-heading text-xs font-bold text-slate-400 text-center border-b border-r border-slate-200/80">WAKTU</div>
                @foreach ($days as $day)
                <div class="py-3 px-2 bg-slate-50 font-heading text-xs font-bold text-ink text-center border-b border-r border-slate-200/80 last:border-r-0 {{ in_array($day, ['Sabtu', 'Minggu']) ? 'bg-amber-50/40 text-amber-900' : '' }}">
                    <span>{{ $day }}</span>
                </div>
                @endforeach

                <!-- Main Schedule Matrix (00:00 s/d 23:00 = 24 baris @ 60px = 1440px) -->
                <div class="col-span-8 grid grid-cols-8 relative h-[1440px]">
                    <!-- Background Time Stripes -->
                    <div class="absolute inset-0 flex flex-col pointer-events-none z-0">
                        @for ($h = 0; $h <= 23; $h++)
                            <div class="h-[60px] border-b border-slate-100 {{ $h % 2 === 0 ? 'bg-slate-50/30' : '' }}"></div>
                        @endfor
                    </div>

                    <!-- Time Indicator Column (Setiap 1 jam @ 60px) -->
                    <div class="flex flex-col text-slate-400 text-[11px] font-semibold py-0 text-right bg-slate-50/50 border-r border-slate-200/70 z-10 select-none">
                        @for ($h = 0; $h <= 23; $h++)
                            <div class="h-[60px] pr-2.5 pt-1">{{ $h == 23 ? '23:59' : sprintf('%02d:00', $h) }}</div>
                        @endfor
                    </div>

                    <!-- Day Columns (Cards posisi absolute presisi jam) -->
                    @foreach ($days as $day)
                    <div class="relative h-[1080px] z-10 border-r border-slate-100 last:border-r-0 {{ in_array($day, ['Sabtu', 'Minggu']) ? 'bg-amber-50/20' : '' }}" id="col-{{ $day }}">
                        @foreach ($schedules->get($day, collect()) as $item)
                            @include('partials.schedule-card', ['item' => $item])
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- POPUP MODAL (TAMBAH & EDIT JADWAL) -->
    <div id="scheduleModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="w-full max-w-md max-h-[90vh] overflow-y-auto bg-white rounded-3xl shadow-2xl p-5 sm:p-6 flex flex-col gap-y-4 border border-slate-100">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span id="modalIcon" class="material-symbols-outlined text-primary text-[22px]">calendar_month</span>
                    <h3 id="modalTitle" class="font-heading text-base font-bold text-ink">Tambah Jadwal</h3>
                </div>
                <button type="button" id="closeModalBtn" class="w-7 h-7 rounded-full hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-ink transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>

            <!-- Hidden input for edit mode -->
            <input type="hidden" id="scheduleIdInput" value="">

            <div class="flex flex-col gap-1.5">
                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kategori Jadwal</label>
                <select id="eventCategoryInput" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-ink focus:outline-none focus:border-primary">
                    <option value="kuliah">Kuliah / Akademik</option>
                    <option value="kerja">Shift Kerja</option>
                    <option value="reminder">Aktivitas Lainnya</option>
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nama Mata Kuliah / Aktivitas</label>
                <input type="text" id="eventNameInput" placeholder="Contoh: Pemrograman Web / Shift Barista"
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-ink focus:outline-none focus:border-primary">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Hari Rutin</label>
                <select id="eventDayInput" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-ink focus:outline-none focus:border-primary">
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                    <option value="Sabtu">Sabtu</option>
                    <option value="Minggu">Minggu</option>
                </select>
            </div>

            <div class="flex flex-col gap-1.5" id="sksWrapper">
                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Beban SKS (Khusus Kuliah)</label>
                <input type="number" min="1" max="6" id="eventSksInput" placeholder="Jumlah SKS (misal: 3)"
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-ink focus:outline-none focus:border-primary">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Jam Mulai - Jam Selesai</label>
                <div class="flex items-center gap-2">
                    <input type="time" id="eventStartInput" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-ink focus:outline-none focus:border-primary">
                    <span class="text-slate-400 font-bold">s/d</span>
                    <input type="time" id="eventEndInput" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-ink focus:outline-none focus:border-primary">
                </div>
            </div>

            <p id="eventFormError" class="hidden text-xs font-semibold text-red-700 bg-red-50 rounded-xl px-3 py-2"></p>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" id="cancelModalBtn" class="px-4 py-2 rounded-full text-xs font-semibold text-muted hover:bg-slate-100 transition-colors">
                    Batal
                </button>
                <button type="button" id="saveModalBtn" class="px-5 py-2 rounded-full text-xs bg-primary text-white hover:bg-blue-700 font-semibold transition-colors shadow-xs">
                    Simpan Jadwal
                </button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    (function () {
        const STORE_URL = @json(route('mabu.schedule.store'));
        const CSRF = @json(csrf_token());

        const modal = document.getElementById('scheduleModal');
        const modalTitle = document.getElementById('modalTitle');
        const scheduleIdInput = document.getElementById('scheduleIdInput');
        const errorBox = document.getElementById('eventFormError');
        const saveBtn = document.getElementById('saveModalBtn');
        const categoryInput = document.getElementById('eventCategoryInput');
        const sksWrapper = document.getElementById('sksWrapper');

        function showError(msg) { errorBox.textContent = msg; errorBox.classList.remove('hidden'); }
        function clearError() { errorBox.textContent = ''; errorBox.classList.add('hidden'); }
        function hideModal() { modal.classList.add('hidden'); }
        function toggleSks() { sksWrapper.classList.toggle('hidden', categoryInput.value !== 'kuliah'); }

        // Buka modal untuk mode tambah baru
        function openAddModal(defaultDay = null) {
            clearError();
            scheduleIdInput.value = '';
            modalTitle.textContent = 'Tambah Jadwal';
            saveBtn.textContent = 'Simpan Jadwal';
            document.getElementById('eventNameInput').value = '';
            if (defaultDay) {
                document.getElementById('eventDayInput').value = defaultDay;
            }
            document.getElementById('eventStartInput').value = '08:00';
            document.getElementById('eventEndInput').value = '10:00';
            document.getElementById('eventSksInput').value = '3';
            categoryInput.value = 'kuliah';
            toggleSks();
            modal.classList.remove('hidden');
        }

        window.openAddModalForDay = function (day) {
            openAddModal(day);
        };

        // Buka modal untuk mode edit
        function openEditModal(card) {
            clearError();
            const id = card.dataset.id;
            scheduleIdInput.value = id;
            modalTitle.textContent = 'Edit Jadwal';
            saveBtn.textContent = 'Perbarui Jadwal';

            categoryInput.value = card.dataset.category || 'kuliah';
            document.getElementById('eventNameInput').value = card.dataset.title || '';
            document.getElementById('eventDayInput').value = card.dataset.day || 'Senin';
            document.getElementById('eventStartInput').value = card.dataset.start || '08:00';
            document.getElementById('eventEndInput').value = card.dataset.end || '10:00';
            document.getElementById('eventSksInput').value = card.dataset.sks || '';

            toggleSks();
            modal.classList.remove('hidden');
        }

        ['quickAddBtn'].forEach(id => document.getElementById(id)?.addEventListener('click', () => openAddModal()));
        ['closeModalBtn', 'cancelModalBtn'].forEach(id => document.getElementById(id)?.addEventListener('click', hideModal));
        categoryInput.addEventListener('change', toggleSks);
        toggleSks();

        // Listener klik tombol Edit pada kartu jadwal
        document.addEventListener('click', function (e) {
            const editBtn = e.target.closest('.edit-agenda');
            if (editBtn) {
                const card = editBtn.closest('.agenda-item');
                if (card) openEditModal(card);
            }
        });

        // Submit simpan (POST untuk Tambah, PUT untuk Edit)
        saveBtn.addEventListener('click', async function () {
            clearError();

            const isEdit = Boolean(scheduleIdInput.value);
            const targetUrl = isEdit
                ? `${window.location.origin}/dashboard/jadwal/${scheduleIdInput.value}`
                : STORE_URL;

            const payload = {
                category: categoryInput.value,
                title: document.getElementById('eventNameInput').value.trim(),
                day: document.getElementById('eventDayInput').value,
                location: null,
                start_time: document.getElementById('eventStartInput').value,
                end_time: document.getElementById('eventEndInput').value,
                sks: categoryInput.value === 'kuliah' ? document.getElementById('eventSksInput').value : null,
            };

            if (!payload.title) return showError('Isi nama mata kuliah / aktivitas terlebih dahulu.');
            if (!payload.start_time || !payload.end_time) return showError('Lengkapi jam mulai dan selesai.');

            saveBtn.disabled = true;
            try {
                const res = await fetch(targetUrl, {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();

                if (!res.ok) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
                    return showError(firstError || data.message || 'Gagal menyimpan jadwal.');
                }

                window.location.reload();
            } catch (e) {
                showError('Tidak bisa terhubung ke server.');
            } finally {
                saveBtn.disabled = false;
            }
        });

        // Hapus agenda
        document.addEventListener('click', async function (e) {
            const btn = e.target.closest('.delete-agenda');
            if (!btn || !confirm('Apakah Anda yakin ingin menghapus jadwal ini?')) return;

            const res = await fetch(btn.dataset.url, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            });
            if (res.ok) window.location.reload();
            else alert('Gagal menghapus jadwal.');
        });
    })();

    function updateMobileDayEmptyStates() {
        document.querySelectorAll('.mobile-day-panel').forEach(panel => {
            const emptyBox = panel.querySelector('.mobile-day-empty');
            if (!emptyBox) return;
            const visibleCount = Array.from(panel.querySelectorAll('.agenda-item'))
                .filter(item => item.style.display !== 'none').length;
            emptyBox.classList.toggle('hidden', visibleCount > 0);
        });
    }

    function selectMobileDay(day, btn) {
        document.querySelectorAll('.mobile-day-tab').forEach(tab => {
            tab.classList.remove('bg-primary', 'text-white', 'shadow-xs');
            tab.classList.add('bg-slate-100', 'text-muted');
            const badge = tab.querySelector('.mobile-day-count');
            if (badge) {
                badge.classList.remove('bg-white/20', 'text-white');
                badge.classList.add('bg-white', 'text-ink');
            }
        });

        btn.classList.add('bg-primary', 'text-white', 'shadow-xs');
        btn.classList.remove('bg-slate-100', 'text-muted');
        const activeBadge = btn.querySelector('.mobile-day-count');
        if (activeBadge) {
            activeBadge.classList.add('bg-white/20', 'text-white');
            activeBadge.classList.remove('bg-white', 'text-ink');
        }

        document.querySelectorAll('.mobile-day-panel').forEach(panel => {
            panel.classList.toggle('hidden', panel.dataset.day !== day);
        });
    }

    function filterSchedule(type, btn) {
        document.querySelectorAll('.sched-tab').forEach(tab => {
            tab.classList.remove('text-primary', 'bg-primary-light');
            tab.classList.add('text-muted');
        });
        btn.classList.add('text-primary', 'bg-primary-light');
        btn.classList.remove('text-muted');

        document.querySelectorAll('.agenda-item').forEach(item => {
            item.style.display = (type === 'all' || item.getAttribute('data-type') === type) ? '' : 'none';
        });
        updateMobileDayEmptyStates();
    }

    function searchAgenda(keyword) {
        const q = keyword.toLowerCase();
        document.querySelectorAll('.agenda-item').forEach(item => {
            item.style.display = item.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
        updateMobileDayEmptyStates();
    }
</script>
@endpush
