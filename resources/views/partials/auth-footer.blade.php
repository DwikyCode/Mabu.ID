<footer class="w-full bg-surface py-6 border-t border-border-light">
    <div class="max-w-[1200px] mx-auto px-5 sm:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-on-surface-variant">
        <div class="flex items-center gap-2">
            <span class="font-heading font-semibold text-on-surface">MABU</span>
            <span>© {{ date('Y') }} Mahasiswa Butuh Uang. Hak cipta dilindungi.</span>
        </div>
        <div class="flex items-center gap-5">
            <a class="hover:text-primary transition-colors" href="{{ url('/') }}#cara-kerja">Cara Kerja</a>
            <a class="hover:text-primary transition-colors" href="{{ url('/') }}#faq">Bantuan</a>
        </div>
    </div>
</footer>
