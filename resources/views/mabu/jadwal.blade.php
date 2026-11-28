@extends('layouts.mabu')

@section('title', 'Manajemen Jadwal - MABU')

@push('styles')
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
    }
</style>
@endpush

@section('content')
<div class="flex flex-col w-full gap-y-6">

    <!-- Top Stat Cards & Smart AI Sync Banner -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Jadwal Kuliah Terdaftar</span>
                <div class="flex items-baseline gap-2">
                    <span class="font-heading text-2xl font-extrabold text-ink">{{ $stats['sks'] }} SKS</span>
                    <span class="text-xs text-primary font-semibold">Senin - Jumat</span>
                </div>
                <div class="flex items-center gap-1.5 mt-1 text-emerald-700">
                    <span class="material-symbols-outlined text-[16px]">sync_saved_locally</span>
                    <span class="text-[11px] font-semibold">SIAKAD ITS Terhubung</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-primary-light flex items-center justify-center text-primary shrink-0">
                <span class="material-symbols-outlined text-[26px]">menu_book</span>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Waktu Luang Tersedia</span>
                <div class="flex items-baseline gap-2">
                    <span class="font-heading text-2xl font-extrabold text-ink">{{ $stats['free_hours'] }} Jam</span>
                    <span class="text-xs text-slate-400">/ minggu</span>
                </div>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1">Ideal untuk 3 - 4 Shift Kerja</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                <span class="material-symbols-outlined text-[26px]">timelapse</span>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pekerjaan Bebas Bentrok</span>
                <div class="flex items-baseline gap-2">
                    <span class="font-heading text-2xl font-extrabold text-primary">8 Lowongan</span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-500 text-xs mt-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    <span>Buffer 45 menit aman</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-primary-light flex items-center justify-center text-primary shrink-0">
                <span class="material-symbols-outlined text-[26px]">verified</span>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-primary-container text-white shadow-sm flex flex-col justify-between relative overflow-hidden">
            <div class="flex items-center justify-between z-10">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px] text-emerald-300">smart_toy</span>
                    <span class="text-xs font-semibold tracking-wide">AI Conflict Guard</span>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-white/20 text-[10px] font-bold">AKTIF</span>
            </div>
            <div class="my-2 z-10">
                <div class="font-heading text-base leading-tight font-bold">0% Potensi Bentrok</div>
                <p class="text-[11px] text-blue-100 mt-0.5">Semua lowongan disaring sesuai jeda mata kuliah &amp; estimasi tempuh.</p>
            </div>
            <div class="flex items-center justify-between z-10 pt-1">
                <button type="button" id="openModalBtn" class="flex items-center gap-1 text-[11px] font-semibold bg-white text-primary px-3 py-1.5 rounded-full hover:bg-blue-50 transition-colors shadow-xs">
                    <span class="material-symbols-outlined text-[15px]">add</span>
                    Tambah Jadwal FRS
                </button>
            </div>
            <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></div>
        </div>
    </div>

    <!-- Calendar Container Main Block -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-5 sm:p-6 flex flex-col gap-y-5 relative">

        <!-- Calendar Controls & Nav Bar -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-2">
            <div class="flex flex-wrap items-center gap-5">
                <div class="flex items-center gap-2">
                    <span class="font-heading text-xl font-bold text-ink">November, 2026</span>
                    <div class="flex items-center gap-1 text-slate-500">
                        <button type="button" class="w-7 h-7 rounded-lg hover:bg-slate-100 flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                        </button>
                        <button type="button" class="w-7 h-7 rounded-lg hover:bg-slate-100 flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                        </button>
                    </div>
                </div>

                <!-- Filter Sub-tabs -->
                <div class="flex items-center gap-1.5 overflow-x-auto" id="scheduleFilterTabs">
                    <button type="button" onclick="filterSchedule('all', this)" class="sched-tab flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs text-primary bg-primary-light font-semibold transition">
                        <span class="material-symbols-outlined text-[17px]">calendar_view_week</span>
                        <span>All Schedule</span>
                    </button>
                    <button type="button" onclick="filterSchedule('kuliah', this)" class="sched-tab flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs text-muted hover:text-ink hover:bg-slate-100 font-semibold transition">
                        <span class="material-symbols-outlined text-[17px]">school</span>
                        <span>Jadwal Kuliah</span>
                    </button>
                    <button type="button" onclick="filterSchedule('kerja', this)" class="sched-tab flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs text-muted hover:text-ink hover:bg-slate-100 font-semibold transition">
                        <span class="material-symbols-outlined text-[17px]">work</span>
                        <span>Shift Kerja</span>
                    </button>
                    <button type="button" onclick="filterSchedule('reminder', this)" class="sched-tab flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs text-muted hover:text-ink hover:bg-slate-100 font-semibold transition">
                        <span class="material-symbols-outlined text-[17px]">notifications_active</span>
                        <span>Reminders</span>
                    </button>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative w-48">
                    <span class="material-symbols-outlined absolute left-3 top-2 text-slate-400 text-[16px]">search</span>
                    <input type="text" id="agendaSearchInput" onkeyup="searchAgenda(this.value)" placeholder="Cari agenda..."
                           class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-ink placeholder:text-slate-400 focus:outline-none focus:border-primary">
                </div>

                <div class="flex items-center bg-slate-100 p-1 rounded-xl">
                    <button type="button" class="px-2.5 py-1 rounded-lg text-[11px] bg-white text-primary font-bold shadow-2xs">Week</button>
                    <button type="button" class="px-2.5 py-1 rounded-lg text-[11px] text-muted hover:text-ink font-semibold transition-colors">Month</button>
                </div>

                <button type="button" id="quickAddBtn" class="flex items-center gap-1 px-3.5 py-1.5 bg-primary text-white hover:bg-blue-700 rounded-full text-xs font-semibold shadow-xs transition-colors">
                    <span class="material-symbols-outlined text-[17px]">add</span>
                    <span>Tambah</span>
                </button>
            </div>
        </div>

        @if ($schedules->isEmpty())
        <div class="flex flex-col items-center text-center gap-2 py-8 rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
            <span class="material-symbols-outlined text-[32px] text-slate-400">event_busy</span>
            <p class="text-sm font-bold text-ink">Belum ada jadwal</p>
            <p class="text-xs text-muted max-w-xs">Tambahkan jadwal kuliah, shift kerja, atau reminder kamu lewat tombol di bawah.</p>
            <button type="button" onclick="document.getElementById('quickAddBtn').click()" class="mt-1 px-4 py-1.5 rounded-full bg-primary text-white text-xs font-semibold hover:bg-blue-700 transition-colors">Tambah Jadwal Pertama</button>
        </div>
        @endif

        <!-- Calendar Schedule Grid Outer -->
        <div class="overflow-x-auto relative border border-slate-200/80 rounded-2xl">
            <div class="min-w-[960px] grid grid-cols-8">
                <div class="p-3 text-center bg-slate-50 border-b border-r border-slate-200/70 text-[11px] font-bold text-slate-400">
                    GMT+7
                </div>
                <div class="p-3 text-center bg-slate-50/70 border-b border-r border-slate-200/70 text-xs font-semibold text-ink">
                    NOV <span class="text-slate-400 font-normal">S16</span>
                </div>
                <div class="p-3 text-center bg-blue-50/80 border-b border-r border-blue-200/70 text-xs font-bold text-primary relative">
                    NOV <span>M17</span>
                    <span class="text-[10px] block font-medium text-primary">Hari Ini</span>
                    <div class="w-1.5 h-1.5 rounded-full bg-primary mx-auto mt-0.5"></div>
                </div>
                <div class="p-3 text-center bg-slate-50/70 border-b border-r border-slate-200/70 text-xs font-semibold text-ink">
                    NOV <span class="text-slate-400 font-normal">T18</span>
                </div>
                <div class="p-3 text-center bg-slate-50/70 border-b border-r border-slate-200/70 text-xs font-semibold text-ink">
                    NOV <span class="text-slate-400 font-normal">W19</span>
                </div>
                <div class="p-3 text-center bg-slate-50/70 border-b border-r border-slate-200/70 text-xs font-semibold text-ink">
                    NOV <span class="text-slate-400 font-normal">T20</span>
                </div>
                <div class="p-3 text-center bg-slate-50/70 border-b border-r border-slate-200/70 text-xs font-semibold text-ink">
                    NOV <span class="text-slate-400 font-normal">S21</span>
                </div>
                <div class="p-3 text-center bg-slate-50/70 border-b border-slate-200/70 text-xs font-semibold text-ink">
                    NOV <span class="text-slate-400 font-normal">M22</span>
                </div>

                <!-- TIMELINE BODY -->
                <div class="col-span-8 grid grid-cols-8 relative bg-white min-h-[620px]">
                    <div class="col-span-8 grid grid-rows-10 pointer-events-none absolute inset-0">
                        <div class="h-16 border-b border-slate-100 bg-slate-50/30"></div>
                        <div class="h-16 border-b border-slate-100"></div>
                        <div class="h-16 border-b border-slate-100 bg-slate-50/30"></div>
                        <div class="h-16 border-b border-slate-100"></div>
                        <div class="h-16 border-b border-slate-100 bg-slate-50/30"></div>
                        <div class="h-16 border-b border-slate-100"></div>
                        <div class="h-16 border-b border-slate-100 bg-slate-50/30"></div>
                        <div class="h-16 border-b border-slate-100"></div>
                        <div class="h-16 border-b border-slate-100 bg-slate-50/30"></div>
                        <div class="h-16"></div>
                    </div>

                    <div class="flex flex-col text-slate-400 text-[11px] font-semibold py-2 px-3 text-right bg-slate-50/50 border-r border-slate-200/70 z-10">
                        <div class="h-16">8 AM</div>
                        <div class="h-16">9 AM</div>
                        <div class="h-16">10 AM</div>
                        <div class="h-16">11 AM</div>
                        <div class="h-16">12 PM</div>
                        <div class="h-16">1 PM</div>
                        <div class="h-16">2 PM</div>
                        <div class="h-16">3 PM</div>
                        <div class="h-16">4 PM</div>
                        <div class="h-16">5 PM</div>
                    </div>

                    @foreach ($days as $day)
                    <div class="relative p-2 z-10 flex flex-col gap-2.5 border-r border-slate-100 last:border-r-0 {{ in_array($day, ['Sabtu', 'Minggu']) ? 'bg-slate-50/40' : '' }}" id="col-{{ $day }}">
                        @foreach ($schedules->get($day, collect()) as $item)
                            @include('mabu.partials.schedule-card', ['item' => $item])
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ADD NEW EVENT POPUP MODAL -->
        <div id="addEventModal" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-6 flex flex-col gap-y-4 border border-slate-100">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="font-heading text-base font-bold text-ink">Tambah Agenda Jadwal Baru</h3>
                    <button type="button" id="closeModalBtn" class="w-7 h-7 rounded-full hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-ink transition-colors">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kategori Jadwal</label>
                    <select id="eventCategoryInput" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-ink focus:outline-none focus:border-primary">
                        <option value="kuliah">Kuliah FRS / SKS</option>
                        <option value="kerja">Shift Kerja Part-Time</option>
                        <option value="reminder">Reminder / Diskusi</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nama Agenda / Mata Kuliah</label>
                    <input type="text" id="eventNameInput" placeholder="Contoh: Kuliah Algoritma / Shift Barista"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-ink focus:outline-none focus:border-primary">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Hari</label>
                        <select id="eventDayInput" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-ink focus:outline-none focus:border-primary">
                            <option value="Senin" selected>Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Lokasi / Ruangan</label>
                        <input type="text" id="eventLocInput" placeholder="Contoh: Gedung Teknik Lt. 3"
                               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-ink focus:outline-none focus:border-primary">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5" id="sksWrapper">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">SKS (khusus kuliah)</label>
                    <input type="number" min="1" max="6" id="eventSksInput" placeholder="1-6"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-ink focus:outline-none focus:border-primary">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Waktu Mulai - Selesai</label>
                    <div class="flex items-center gap-2">
                        <input type="time" id="eventStartInput" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-ink focus:outline-none focus:border-primary">
                        <span class="text-slate-400 font-bold">-</span>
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

    <!-- Bottom Section: Pekerjaan yang Sesuai Waktu Luang Kamu -->
    <div class="flex flex-col gap-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-heading text-lg font-bold text-ink">Pekerjaan di Waktu Luangmu</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">100% BEBAS BENTROK</span>
                </div>
                <p class="text-xs text-muted mt-0.5">Sistem MABU otomatis menyesuaikan shift dengan jadwal kuliah &amp; memberi jeda transit minimal 30 menit.</p>
            </div>
            <a href="{{ route('mabu.dashboard') }}" class="inline-flex items-center gap-1 text-xs text-primary font-semibold hover:underline">
                <span>Lihat Semua Rekomendasi Bebas Jadwal</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-primary transition flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-primary-light text-primary text-[10px] font-bold">Cocok Kamis Sore</span>
                        <span class="text-xs font-extrabold text-primary">Rp 175.000/shift</span>
                    </div>
                    <h4 class="font-heading font-bold text-sm text-ink">Barista &amp; Kasir Shift Malam</h4>
                    <p class="text-xs text-muted mt-0.5">Warkop Titik Kumpul • Sukolilo (800m)</p>
                    <p class="text-[11px] text-slate-600 mt-2.5 bg-slate-50 p-2 rounded-lg">Kamis &amp; Jumat • 18:00 - 23:00 WIB</p>
                </div>
                <a href="{{ route('mabu.dashboard') }}" class="w-full py-2 rounded-xl bg-primary text-white text-center text-xs font-semibold hover:bg-blue-700 transition">
                    Ambil Shift Ini
                </a>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-primary transition flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-primary-light text-primary text-[10px] font-bold">Cocok Senin - Rabu</span>
                        <span class="text-xs font-extrabold text-primary">Rp 120.000/hari</span>
                    </div>
                    <h4 class="font-heading font-bold text-sm text-ink">Penjaga Booth Teh Solo Makmur</h4>
                    <p class="text-xs text-muted mt-0.5">Gebang Putih • 500m dari Asrama ITS</p>
                    <p class="text-[11px] text-slate-600 mt-2.5 bg-slate-50 p-2 rounded-lg">Senin - Rabu • 16:30 - 20:30 WIB</p>
                </div>
                <a href="{{ route('mabu.dashboard') }}" class="w-full py-2 rounded-xl bg-primary text-white text-center text-xs font-semibold hover:bg-blue-700 transition">
                    Ambil Shift Ini
                </a>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-primary transition flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Cocok Akhir Pekan</span>
                        <span class="text-xs font-extrabold text-primary">Rp 150.000/shift</span>
                    </div>
                    <h4 class="font-heading font-bold text-sm text-ink">Admin Packing &amp; Balas Chat</h4>
                    <p class="text-xs text-muted mt-0.5">Dapur Bunda Snack • Mulyorejo</p>
                    <p class="text-[11px] text-slate-600 mt-2.5 bg-slate-50 p-2 rounded-lg">Sabtu &amp; Minggu • 09:00 - 13:00 WIB</p>
                </div>
                <a href="{{ route('mabu.dashboard') }}" class="w-full py-2 rounded-xl bg-primary text-white text-center text-xs font-semibold hover:bg-blue-700 transition">
                    Ambil Shift Ini
                </a>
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

        const modal = document.getElementById('addEventModal');
        const errorBox = document.getElementById('eventFormError');
        const saveBtn = document.getElementById('saveModalBtn');
        const categoryInput = document.getElementById('eventCategoryInput');
        const sksWrapper = document.getElementById('sksWrapper');

        function showError(msg) { errorBox.textContent = msg; errorBox.classList.remove('hidden'); }
        function clearError() { errorBox.textContent = ''; errorBox.classList.add('hidden'); }
        function showModal() { clearError(); modal.classList.remove('hidden'); }
        function hideModal() { modal.classList.add('hidden'); }
        function toggleSks() { sksWrapper.classList.toggle('hidden', categoryInput.value !== 'kuliah'); }

        ['openModalBtn', 'quickAddBtn'].forEach(id => document.getElementById(id)?.addEventListener('click', showModal));
        ['closeModalBtn', 'cancelModalBtn'].forEach(id => document.getElementById(id)?.addEventListener('click', hideModal));
        categoryInput.addEventListener('change', toggleSks);
        toggleSks();

        saveBtn.addEventListener('click', async function () {
            clearError();

            const payload = {
                category: categoryInput.value,
                title: document.getElementById('eventNameInput').value.trim(),
                day: document.getElementById('eventDayInput').value,
                location: document.getElementById('eventLocInput').value.trim(),
                start_time: document.getElementById('eventStartInput').value,
                end_time: document.getElementById('eventEndInput').value,
                sks: categoryInput.value === 'kuliah' ? document.getElementById('eventSksInput').value : null,
            };

            if (!payload.title) return showError('Isi nama agenda terlebih dahulu.');

            saveBtn.disabled = true;
            try {
                const res = await fetch(STORE_URL, {
                    method: 'POST',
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

                window.location.reload(); // muat ulang supaya urutan & statistik ikut diperbarui
            } catch (e) {
                showError('Tidak bisa terhubung ke server.');
            } finally {
                saveBtn.disabled = false;
            }
        });

        // Hapus agenda
        document.addEventListener('click', async function (e) {
            const btn = e.target.closest('.delete-agenda');
            if (!btn || !confirm('Hapus agenda ini?')) return;

            const res = await fetch(btn.dataset.url, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            });
            if (res.ok) window.location.reload();
            else alert('Gagal menghapus jadwal.');
        });
    })();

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
    }

    function searchAgenda(keyword) {
        const q = keyword.toLowerCase();
        document.querySelectorAll('.agenda-item').forEach(item => {
            item.style.display = item.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    }
</script>
@endpush