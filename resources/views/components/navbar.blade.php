{{-- Navigation Bar Component --}}
<nav id="main-navbar" class="fixed top-0 w-full z-50 glass-nav border-b border-outline-variant/30 transition-all duration-300">
    <div class="flex justify-between items-center px-gutter py-4 max-w-[1280px] mx-auto">
        {{-- Logo --}}
        <a href="{{ route('beranda') }}" class="font-display text-xl font-bold text-on-surface flex items-center gap-2 hover:opacity-80 transition-opacity">
            <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">all_inclusive</span>
            LASUARINDO GROUP
        </a>

        {{-- Desktop Menu --}}
        <div class="hidden md:flex items-center gap-8 font-heading text-label-sm uppercase tracking-widest">
            <a href="{{ route('beranda') }}"
               class="{{ request()->routeIs('beranda') ? 'text-primary border-b-2 border-primary pb-1' : 'text-secondary hover:text-primary' }} transition-colors duration-300">
                Beranda
            </a>
            <a href="{{ route('tentang-kami') }}"
               class="{{ request()->routeIs('tentang-kami') ? 'text-primary border-b-2 border-primary pb-1' : 'text-secondary hover:text-primary' }} transition-colors duration-300">
                Tentang Kami
            </a>
            <a href="{{ route('layanan') }}"
               class="{{ request()->routeIs('layanan') ? 'text-primary border-b-2 border-primary pb-1' : 'text-secondary hover:text-primary' }} transition-colors duration-300">
                Layanan
            </a>
            <a href="{{ route('kontak') }}"
               class="{{ request()->routeIs('kontak') ? 'text-primary border-b-2 border-primary pb-1' : 'text-secondary hover:text-primary' }} transition-colors duration-300">
                Kontak
            </a>
        </div>

        {{-- CTA Button --}}
        <a href="{{ route('kontak') }}" class="bg-primary text-on-primary font-display font-bold px-6 py-2 rounded-lg hover:bg-primary-container transition-colors hidden md:block">
            Bermitra Dengan Kami
        </a>

        {{-- Mobile Menu Button --}}
        <button id="mobile-menu-btn" class="md:hidden text-on-surface hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-3xl">menu</span>
        </button>
    </div>
</nav>
