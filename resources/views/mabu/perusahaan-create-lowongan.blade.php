@extends('layouts.perusahaan.mabu')

@section('title', 'Buat Lowongan Baru - MABU Mitra UMKM')

@section('content')
<div class="w-full max-w-5xl mx-auto flex flex-col gap-space-xl">
    <section class="flex flex-col gap-space-xs">
        <a href="{{ route('perusahaan.lowongan.index') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-brand-700 hover:underline self-start">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Kembali ke Lowongan Saya</span>
        </a>
        <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Buat Lowongan Baru</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Lengkapi detail peran, jadwal shift yang ramah jam kuliah, dan upah untuk langsung tayang di portal mahasiswa.</p>
    </section>

    <form id="create-job-form" class="flex flex-col gap-space-lg" onsubmit="handlePublish(event)">
        <section class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col gap-space-md">
            <div class="flex items-center gap-space-xs">
                <span class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">work_outline</span></span>
                <h2 class="font-headline-md text-headline-md font-bold">Informasi Dasar Peran</h2>
            </div>
            <div class="flex flex-col gap-1">
                <label for="job-title" class="font-label-sm text-label-sm">Judul Pekerjaan / Posisi</label>
                <input id="job-title" type="text" required value="Kitchen - Time Shift Sore" placeholder="Contoh: Kitchen - Time Shift Sore, Kasir Akhir Pekan" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-1"><label for="job-category" class="font-label-sm text-label-sm">Kategori Posisi</label><input id="job-category" type="text" required value="Kitchen &amp; Produksi" placeholder="Contoh: Kitchen &amp; Produksi, Kasir" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"></div>
                <div class="flex flex-col gap-1"><label for="job-branch" class="font-label-sm text-label-sm">Lokasi Cabang</label><input id="job-branch" type="text" required value="Royal Plaza, Surabaya" placeholder="Contoh: Royal Plaza, Surabaya" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"></div>
            </div>
        </section>

        <section class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col gap-space-md">
            <div class="flex items-center gap-space-xs">
                <span class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">schedule</span></span>
                <h2 class="font-headline-md text-headline-md font-bold">Jadwal Shift &amp; Kuota</h2>
            </div>
            <div class="flex flex-col gap-1.5">
                <span class="font-label-sm text-label-sm">Pilih Hari Kerja</span>
                <div class="flex flex-wrap gap-space-xs">
                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                        <button type="button" onclick="toggleDay(this)" class="day-pill px-space-sm py-1.5 rounded-lg font-label-sm text-label-sm transition-colors {{ in_array($day, ['Senin', 'Selasa', 'Rabu', 'Kamis']) ? 'bg-primary-container text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">{{ $day }}</button>
                    @endforeach
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                <div class="flex flex-col gap-1"><label for="shift-start" class="font-label-sm text-label-sm">Jam Mulai</label><input id="shift-start" type="time" value="15:00" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"></div>
                <div class="flex flex-col gap-1"><label for="shift-end" class="font-label-sm text-label-sm">Jam Selesai</label><input id="shift-end" type="time" value="22:00" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"></div>
                <div class="flex flex-col gap-1"><label for="job-quota" class="font-label-sm text-label-sm">Kuota Dibutuhkan</label><input id="job-quota" type="number" min="1" max="15" value="2" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"></div>
            </div>
            <label class="p-space-sm rounded-lg bg-brand-50 flex items-center gap-space-sm cursor-pointer"><input id="flexible-check" type="checkbox" checked class="w-4 h-4 rounded text-primary-container focus:ring-primary"><span class="font-body-sm text-body-sm text-brand-900">Ramah jadwal kuliah (boleh tukar shift dengan konfirmasi H-1)</span></label>
        </section>

        <section class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm border border-brand-100/60 flex flex-col gap-space-md">
            <div class="flex items-center gap-space-xs">
                <span class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">payments</span></span>
                <h2 class="font-headline-md text-headline-md font-bold">Honorarium &amp; Deskripsi</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-1"><label for="job-wage" class="font-label-sm text-label-sm">Nominal Upah</label><input id="job-wage" type="text" required value="Rp 120.000" placeholder="Contoh: Rp 120.000" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"></div>
                <div class="flex flex-col gap-1"><label for="job-unit" class="font-label-sm text-label-sm">Skema Pembayaran</label><input id="job-unit" type="text" required value="Per Shift (Harian Fleksibel)" placeholder="Contoh: Per Shift (Harian Fleksibel)" class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"></div>
            </div>
            <div class="flex flex-col gap-1"><label for="job-desc" class="font-label-sm text-label-sm">Tugas Utama &amp; Kualifikasi Singkat</label><textarea id="job-desc" rows="4" placeholder="Jelaskan tugas harian dan syarat yang mudah dipahami mahasiswa..." class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">Menyiapkan bahan makanan, memasak menu jamur crispy, serta menjaga standar higienitas dan kebersihan area kitchen kedai selama shift sore.</textarea></div>
        </section>

        <div class="flex items-center justify-end gap-space-sm">
            <a href="{{ route('perusahaan.lowongan.index') }}" class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest border border-border-light text-on-surface font-label-md text-label-md hover:bg-surface-container-low">Batal</a>
            <button type="submit" class="inline-flex items-center gap-space-xs px-space-xl py-2.5 rounded-xl bg-primary-container text-on-primary font-label-md text-label-md hover:bg-brand-700 shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">publish</span>Posting Lowongan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function toggleDay(button) {
        button.classList.toggle('bg-primary-container');
        button.classList.toggle('text-on-primary');
        button.classList.toggle('bg-surface-container-low');
        button.classList.toggle('text-on-surface-variant');
    }
    function handlePublish(event) {
        event.preventDefault();
        alert(`Lowongan "${document.getElementById('job-title').value}" berhasil disiapkan.`);
    }
</script>
@endpush
