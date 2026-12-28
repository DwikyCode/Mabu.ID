<header class="fixed top-0 w-full z-50 backdrop-blur-xl border-b border-border-light transition-colors duration-200 theme-nav">
    <div class="h-20 max-w-[1200px] mx-auto px-margin flex items-center justify-between gap-space-md">
        <div class="flex items-center gap-space-lg">
            <a class="flex items-center group" href="{{ url('/') }}">
                <img src="{{ asset('images/logo%20mabu%20ikon.png') }}" alt="MABU"
                    class="sm:hidden h-12 w-12 object-contain">
                <img src="{{ asset('images/logo%20mabu%20teks.png') }}" alt="MABU"
                    class="hidden sm:block h-20 w-auto -my-3 object-contain">
            </a>
            <div class="hidden sm:block h-6 w-[1px] bg-border-light"></div>
            <a class="inline-flex items-center gap-space-xxs text-on-surface-variant hover:text-primary font-label-md text-label-md transition-colors"
                href="{{ url('/') }}">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
        <div class="flex items-center gap-space-md">
            <nav class="hidden md:flex items-center gap-space-sm">
                <a href="{{ route('login') }}"
                    class="px-space-md py-space-xs rounded-lg font-label-md text-label-md transition-colors {{ request()->routeIs('login') ? 'bg-surface-container-high text-on-surface font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                    class="px-space-md py-space-xs rounded-lg font-label-md text-label-md transition-colors {{ request()->routeIs('register') ? 'bg-surface-container-high text-on-surface font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    Daftar
                </a>
                <a href="#"
                    class="px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-label-md text-label-md transition-colors">
                    Pusat Bantuan
                </a>
            </nav>
            <div class="flex items-center gap-space-xs">
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-white text-[18px]">person</span>
                </div>
            </div>
        </div>
    </div>
</header>
