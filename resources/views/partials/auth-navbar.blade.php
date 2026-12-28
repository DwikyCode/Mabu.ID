<header class="fixed top-0 w-full z-50 backdrop-blur-xl border-b border-border-light transition-colors duration-200 theme-nav">
    <div class="h-16 sm:h-20 max-w-[1200px] mx-auto px-5 sm:px-8 flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a class="flex items-center group" href="{{ url('/') }}">
                <img src="{{ asset('images/logo%20mabu%20ikon.png') }}" alt="MABU"
                    class="sm:hidden h-11 w-11 object-contain">
                <img src="{{ asset('images/logo%20mabu%20teks.png') }}" alt="MABU"
                    class="hidden sm:block h-20 w-auto -my-3 object-contain">
            </a>
            <div class="hidden sm:block h-5 w-px bg-border-light"></div>
            <a class="inline-flex items-center gap-1.5 text-on-surface-variant hover:text-primary text-xs font-medium transition-colors"
                href="{{ url('/') }}">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span class="hidden sm:inline">Kembali ke Beranda</span>
            </a>
        </div>

        <nav class="flex items-center gap-1.5 p-1 rounded-full bg-surface-container-low border border-border-light">
            <a href="{{ route('login') }}"
                class="px-4 py-1.5 rounded-full text-xs font-semibold transition-colors {{ request()->routeIs('login') ? 'bg-white text-on-surface border border-border-light' : 'text-on-surface-variant hover:text-on-surface' }}">
                Masuk
            </a>
            <a href="{{ route('register') }}"
                class="px-4 py-1.5 rounded-full text-xs font-semibold transition-colors {{ request()->routeIs('register') ? 'bg-white text-on-surface border border-border-light' : 'text-on-surface-variant hover:text-on-surface' }}">
                Daftar
            </a>
        </nav>
    </div>
</header>
