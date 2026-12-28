<!-- BEGIN: MainHeader (Clearday Floating Pill Header) -->
<header id="cdSiteHeader" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="max-w-[1200px] mx-auto px-5 sm:px-8 h-16 sm:h-20 flex items-center justify-between gap-4">
        <!-- Brand Logo -->
        <a class="inline-flex items-center px-3 py-1.5 rounded-full bg-white/95 border border-[#0B1220]/[0.08] shadow-xs transition-transform hover:scale-[1.02] shrink-0"
           href="{{ url('/') }}#beranda">
            <img src="{{ asset('images/logo%20mabu%20ikon.png') }}" alt="MABU"
                 class="sm:hidden h-8 w-8 object-contain">
            <img src="{{ asset('images/logo%20mabu%20teks.png') }}" alt="MABU"
                 class="hidden sm:block h-14 w-auto -my-3 object-contain">
        </a>

        <!-- Center Navigation Pill -->
        <nav id="cdNavPill"
             class="hidden md:flex items-center gap-1 px-2 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-medium transition-all duration-300"
             aria-label="Navigasi Utama">
            <a class="px-3.5 py-1.5 rounded-full hover:bg-white/15 transition-colors" href="#beranda">Beranda</a>
            <a class="px-3.5 py-1.5 rounded-full hover:bg-white/15 transition-colors" href="#cara-kerja">Cara Kerja</a>
            <a class="px-3.5 py-1.5 rounded-full hover:bg-white/15 transition-colors" href="#tentang">Keunggulan</a>
            <a class="px-3.5 py-1.5 rounded-full hover:bg-white/15 transition-colors" href="#faq">FAQ</a>
        </nav>

        <!-- Right Controls -->
        <div class="flex items-center gap-2">
            @guest
                <a id="cdLoginLink"
                   class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded-full text-xs font-medium text-white bg-white/15 hover:bg-white/25 border border-white/25 backdrop-blur-md transition-all"
                   href="{{ route('login') }}">
                    Masuk
                </a>
                <a class="inline-flex items-center justify-center gap-1.5 px-4 sm:px-5 py-2 rounded-full text-xs font-semibold bg-ink hover:bg-[#1B2740] text-white transition-all"
                   href="{{ route('register') }}">
                    <span>Daftar Gratis</span>
                </a>
            @else
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" id="cdLogoutBtn"
                            class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded-full text-xs font-medium text-white bg-white/15 hover:bg-white/25 border border-white/25 backdrop-blur-md transition-all">
                        Keluar
                    </button>
                </form>
                <a class="inline-flex items-center justify-center gap-1.5 px-4 sm:px-5 py-2 rounded-full text-xs font-semibold bg-ink hover:bg-[#1B2740] text-white transition-all"
                   href="{{ auth()->user()->dashboardRoute() }}">
                    <span>Dashboard</span>
                </a>
            @endguest

            <!-- Mobile Menu Button -->
            <button type="button" onclick="toggleLandingMenu()" aria-label="Buka menu"
                    class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-ink text-white hover:bg-[#1B2740] transition-colors">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="cdMobileMenu" class="hidden md:hidden mx-5 mb-4 p-2 rounded-[24px] bg-tray border border-[#0B1220]/[0.08] shadow-xl">
        <div class="p-4 rounded-[18px] bg-white border border-[#0B1220]/[0.08] space-y-1.5 text-sm font-medium text-ink">
            <a onclick="toggleLandingMenu()" class="block px-3.5 py-2.5 rounded-xl hover:bg-tray transition-colors" href="#beranda">Beranda</a>
            <a onclick="toggleLandingMenu()" class="block px-3.5 py-2.5 rounded-xl hover:bg-tray transition-colors" href="#cara-kerja">Cara Kerja</a>
            <a onclick="toggleLandingMenu()" class="block px-3.5 py-2.5 rounded-xl hover:bg-tray transition-colors" href="#tentang">Keunggulan</a>
            <a onclick="toggleLandingMenu()" class="block px-3.5 py-2.5 rounded-xl hover:bg-tray transition-colors" href="#faq">FAQ</a>
            <div class="pt-2 mt-2 border-t border-[#0B1220]/[0.08] flex flex-col gap-2">
                @guest
                    <a class="w-full text-center px-4 py-2.5 rounded-full border border-[#0B1220]/[0.12] text-xs font-semibold text-ink hover:bg-tray" href="{{ route('login') }}">Masuk</a>
                    <a class="w-full text-center px-4 py-2.5 rounded-full bg-ink text-white text-xs font-semibold hover:bg-[#1B2740]" href="{{ route('register') }}">Daftar Gratis</a>
                @else
                    <a class="w-full text-center px-4 py-2.5 rounded-full bg-ink text-white text-xs font-semibold hover:bg-[#1B2740]" href="{{ auth()->user()->dashboardRoute() }}">Buka Dashboard</a>
                @endguest
            </div>
        </div>
    </div>
</header>

<script>
    function toggleLandingMenu() {
        const menu = document.getElementById('cdMobileMenu');
        if (menu) menu.classList.toggle('hidden');
    }

    window.addEventListener('scroll', () => {
        const header = document.getElementById('cdSiteHeader');
        const navPill = document.getElementById('cdNavPill');
        const loginLink = document.getElementById('cdLoginLink');
        const logoutBtn = document.getElementById('cdLogoutBtn');
        const scrolled = window.scrollY > 40;

        if (header) {
            header.classList.toggle('bg-[#FCFCFE]/90', scrolled);
            header.classList.toggle('backdrop-blur-xl', scrolled);
            header.classList.toggle('border-b', scrolled);
            header.classList.toggle('border-[#0B1220]/[0.08]', scrolled);
        }
        if (navPill) {
            navPill.classList.toggle('bg-tray', scrolled);
            navPill.classList.toggle('border-[#0B1220]/[0.08]', scrolled);
            navPill.classList.toggle('text-ink', scrolled);
            navPill.classList.toggle('bg-white/15', !scrolled);
            navPill.classList.toggle('border-white/25', !scrolled);
            navPill.classList.toggle('text-white', !scrolled);
        }
        [loginLink, logoutBtn].forEach((el) => {
            if (!el) return;
            el.classList.toggle('text-ink', scrolled);
            el.classList.toggle('bg-tray', scrolled);
            el.classList.toggle('border-[#0B1220]/[0.08]', scrolled);
            el.classList.toggle('text-white', !scrolled);
            el.classList.toggle('bg-white/15', !scrolled);
            el.classList.toggle('border-white/25', !scrolled);
        });
    });
</script>
<!-- END: MainHeader -->
