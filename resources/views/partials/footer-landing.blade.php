<!-- BEGIN: MainFooter (Clearday Editorial Footer + Sky Wordmark) -->
<footer class="border-t border-[#0B1220]/[0.08] bg-surface pt-16 pb-8 overflow-hidden" id="kontak">
    <div class="max-w-[1200px] mx-auto px-5 sm:px-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-[#0B1220]/[0.08]">
            <!-- Brand Info -->
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center">
                    <img src="{{ asset('images/logo%20mabu%20teks.png') }}" alt="MABU" class="h-24 w-auto -my-5 object-contain">
                </div>
                <p class="text-sm leading-relaxed text-muted max-w-sm">
                    MABU (Mahasiswa Butuh Uang) adalah platform penghubung inklusif bagi mahasiswa, pelajar SMA/SMK, dan masyarakat umum dengan peluang kerja part-time fleksibel dari UMKM lokal.
                </p>
                <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-muted pt-1">
                    <span>halo@mabu.id</span>
                    <span class="text-[#0B1220]/20">•</span>
                    <span class="cd-num">+62 821-4567-8900</span>
                </div>
            </div>

            <!-- Links -->
            <div class="md:col-span-2 space-y-3">
                <h4 class="font-heading text-xs font-semibold uppercase tracking-wider text-ink">Pencari Kerja</h4>
                <ul class="space-y-2.5 text-xs text-muted">
                    <li><a class="hover:text-primary transition-colors" href="{{ route('login') }}">Cari Lowongan</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#cara-kerja">Panduan Jadwal</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#tentang">Generate CV</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#faq">Pertanyaan Umum</a></li>
                </ul>
            </div>

            <div class="md:col-span-2 space-y-3">
                <h4 class="font-heading text-xs font-semibold uppercase tracking-wider text-ink">Mitra UMKM</h4>
                <ul class="space-y-2.5 text-xs text-muted">
                    <li><a class="hover:text-primary transition-colors" href="{{ route('register') }}">Daftar Mitra</a></li>
                    <li><a class="hover:text-primary transition-colors" href="{{ route('login') }}">Pasang Lowongan</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#tentang">Kelola Pelamar</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#tentang">Kontrak Kerja</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h4 class="font-heading text-xs font-semibold uppercase tracking-wider text-ink">Komitmen</h4>
                <div class="p-4 rounded-2xl bg-tray text-xs text-muted leading-relaxed">
                    Dirancang khusus untuk mendukung efisiensi jadwal studi dan kemandirian finansial generasi muda Indonesia.
                </div>
            </div>
        </div>

        <!-- Bottom Copyright -->
        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-muted">
            <p>© {{ date('Y') }} MABU (Mahasiswa Butuh Uang). Hak cipta dilindungi.</p>
            <a href="#beranda" class="inline-flex items-center gap-1 font-medium text-ink hover:text-primary transition-colors">
                <span>Kembali ke atas</span>
                <span class="material-symbols-outlined text-[15px]">arrow_upward</span>
            </a>
        </div>

        <!-- Clearday-style Giant Sky-Filled Wordmark -->
        <div class="mt-8 sm:mt-10 select-none pointer-events-none text-center" aria-hidden="true">
            <p class="font-heading font-bold tracking-[-0.04em] leading-[0.85] text-[clamp(4.5rem,18vw,14rem)] bg-gradient-to-b from-[#1552C8] via-[#1B63D6] to-[#7EB6F7] bg-clip-text text-transparent">
                MABU
            </p>
        </div>
    </div>
</footer>
<!-- END: MainFooter -->
