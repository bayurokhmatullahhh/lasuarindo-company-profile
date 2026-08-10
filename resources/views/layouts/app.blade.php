<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="@yield('meta_description', 'PT Lasuarindo Group — Perusahaan Bisnis & Investasi Terpadu yang mendorong pertumbuhan untuk masa depan yang lebih baik. Membangun Bisnis, Menciptakan Dampak.')" />
    <meta name="keywords" content="Lasuarindo Group, company profile, bisnis, investasi, teknologi, properti, perdagangan, kreatif, media, pariwisata" />
    <meta name="author" content="PT Lasuarindo Group" />

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', 'Lasuarindo Group — Membangun Bisnis, Menciptakan Dampak')" />
    <meta property="og:description" content="@yield('meta_description', 'Perusahaan Bisnis & Investasi Terpadu Mendorong Pertumbuhan untuk Masa Depan yang Lebih Baik.')" />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="{{ asset('images/Header_hero_section_beranda.png') }}" />

    <title>@yield('title', 'Lasuarindo Group — Membangun Bisnis, Menciptakan Dampak')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet" />

    {{-- Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body antialiased">

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Mobile Menu --}}
    <div class="mobile-menu-overlay" id="mobile-menu-overlay"></div>
    <div class="mobile-menu-panel" id="mobile-menu-panel">
        <div class="flex items-center justify-between p-6 border-b border-outline-variant/30">
            <span class="font-display font-bold text-lg text-on-surface">LASUARINDO</span>
            <button id="mobile-menu-close" class="text-on-surface hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-3xl">close</span>
            </button>
        </div>
        <nav class="flex flex-col p-6 gap-1">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface hover:bg-primary/5 hover:text-primary transition-all font-heading font-semibold text-sm uppercase tracking-widest {{ request()->routeIs('beranda') ? 'bg-primary/10 text-primary' : '' }}">
                <span class="material-symbols-outlined text-xl">home</span>
                Beranda
            </a>
            <a href="{{ route('tentang-kami') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface hover:bg-primary/5 hover:text-primary transition-all font-heading font-semibold text-sm uppercase tracking-widest {{ request()->routeIs('tentang-kami') ? 'bg-primary/10 text-primary' : '' }}">
                <span class="material-symbols-outlined text-xl">info</span>
                Tentang Kami
            </a>
            <a href="{{ route('layanan') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface hover:bg-primary/5 hover:text-primary transition-all font-heading font-semibold text-sm uppercase tracking-widest {{ request()->routeIs('layanan') ? 'bg-primary/10 text-primary' : '' }}">
                <span class="material-symbols-outlined text-xl">design_services</span>
                Layanan
            </a>
            <a href="{{ route('kontak') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface hover:bg-primary/5 hover:text-primary transition-all font-heading font-semibold text-sm uppercase tracking-widest {{ request()->routeIs('kontak') ? 'bg-primary/10 text-primary' : '' }}">
                <span class="material-symbols-outlined text-xl">mail</span>
                Kontak
            </a>
        </nav>
        <div class="p-6 mt-auto">
            <a href="{{ route('kontak') }}" class="block w-full bg-primary text-on-primary font-display font-bold px-6 py-3 rounded-lg text-center hover:bg-primary-container transition-colors">
                Bermitra Dengan Kami
            </a>
        </div>
    </div>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @if(View::hasSection('footer'))
        @yield('footer')
    @else
        @include('components.footer')
    @endif

    {{-- Back to Top --}}
    <button id="back-to-top" class="back-to-top" aria-label="Kembali ke atas">
        <span class="material-symbols-outlined">keyboard_arrow_up</span>
    </button>

</body>
</html>
