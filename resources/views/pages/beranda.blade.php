@extends('layouts.app')

@section('title', 'Lasuarindo Group — Membangun Bisnis, Menciptakan Dampak')
@section('meta_description', 'PT Lasuarindo Group — Perusahaan Bisnis & Investasi Terpadu yang membangun ekosistem bisnis inovatif di sektor Properti, Investasi, Teknologi, Perdagangan, Kreatif, Media, dan Pariwisata.')

@section('content')

{{-- ============================================
     HERO SECTION
     ============================================ --}}
<header class="relative pt-32 pb-section-lg lg:pt-48 lg:pb-32 overflow-hidden bg-inverse-surface text-inverse-on-surface">
    {{-- Background Image --}}
    <div class="absolute inset-0 z-0 opacity-40">
        <img src="{{ asset('images/Header_hero_section_beranda.png') }}"
             alt="Skyline kota modern dengan gedung pencakar langit"
             class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface via-inverse-surface/60 to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-[1280px] mx-auto px-gutter grid grid-cols-1 lg:grid-cols-2 gap-gutter items-center">
        {{-- Left: Content --}}
        <div class="flex flex-col items-start gap-stack">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container-low/10 border border-outline-variant/30 rounded-full font-heading text-label-sm text-primary-fixed-dim uppercase tracking-widest backdrop-blur-sm animate-fade-in">
                Grup Teknologi Kreatif &amp; Gaya Hidup
            </div>

            <h1 class="font-display text-display-lg md:text-[80px] leading-tight text-on-primary animate-slide-up">
                MEMBANGUN <br/>
                <span class="text-gradient">BISNIS,</span><br/>
                MENCIPTAKAN <br/>
                <span class="text-gradient">DAMPAK</span>
            </h1>

            <p class="font-body text-body-lg text-surface-variant max-w-md mt-4 animate-slide-up" style="animation-delay: 0.2s;">
                Perusahaan Bisnis &amp; Investasi Terpadu Mendorong Pertumbuhan untuk Masa Depan yang Lebih Baik.
            </p>

            <div class="mt-8 flex flex-wrap gap-4 animate-slide-up" style="animation-delay: 0.4s;">
                <a href="{{ route('layanan') }}" class="bg-primary text-on-primary font-display font-bold px-8 py-4 rounded-lg hover:bg-primary-container transition-colors shadow-lg hover:shadow-xl">
                    Jelajahi Ekosistem
                </a>
                <a href="{{ route('tentang-kami') }}" class="border-2 border-primary-fixed text-primary-fixed font-display font-bold px-8 py-4 rounded-lg hover:bg-primary hover:text-on-primary hover:border-primary transition-all">
                    Visi Kami
                </a>
            </div>
        </div>

        {{-- Right: Value Cards --}}
        <div class="hidden lg:grid grid-cols-2 gap-4 mt-12 lg:mt-0 relative">
            <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-primary/20 rounded-full blur-3xl z-0"></div>

            <div class="card-glass p-6 rounded-xl hover:border-primary transition-colors z-10 animate-scale-in" style="animation-delay: 0.3s;">
                <span class="material-symbols-outlined text-primary-fixed-dim text-4xl mb-4" style="font-variation-settings: 'FILL' 1;">groups</span>
                <h3 class="font-heading text-headline-md text-on-primary font-bold mb-2">INTEGRITAS</h3>
                <p class="font-body text-body-md text-surface-variant/80">Membangun kepercayaan dalam setiap hal yang kami lakukan</p>
            </div>

            <div class="card-glass p-6 rounded-xl hover:border-primary transition-colors z-10 mt-8 animate-scale-in" style="animation-delay: 0.5s;">
                <span class="material-symbols-outlined text-primary-fixed-dim text-4xl mb-4" style="font-variation-settings: 'FILL' 1;">lightbulb</span>
                <h3 class="font-heading text-headline-md text-on-primary font-bold mb-2">INOVASI</h3>
                <p class="font-body text-body-md text-surface-variant/80">Menciptakan solusi untuk masa depan yang lebih baik</p>
            </div>
        </div>
    </div>
</header>

{{-- ============================================
     EKOSISTEM KAMI — Bento Grid
     ============================================ --}}
<section class="py-section-lg bg-surface relative">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="mb-16 max-w-2xl reveal">
            <h2 class="font-display text-headline-xl md:text-display-lg text-on-background mb-4">
                EKOSISTEM <span class="text-primary">KAMI</span>
            </h2>
            <div class="section-divider mb-6"></div>
            <p class="font-body text-body-lg text-secondary">
                Beragam Industri. Satu Visi yang Kuat. Lasuarindo Group membangun ekosistem bisnis yang saling terhubung, inovatif, dan berkelanjutan di berbagai sektor strategis.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Card: Properti --}}
            <div class="bg-surface-container-lowest p-8 border border-outline-variant/50 rounded-xl hover-lift group reveal delay-100">
                <div class="w-12 h-12 flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary text-5xl group-hover:scale-110 transition-transform">domain</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background mb-3">PROPERTI</h3>
                <div class="w-8 h-1 bg-primary mb-4"></div>
                <p class="font-body text-body-md text-secondary">Mengembangkan properti berkualitas dengan desain modern dan nilai investasi yang berkelanjutan.</p>
            </div>

            {{-- Card: Investasi --}}
            <div class="bg-surface-container-lowest p-8 border border-outline-variant/50 rounded-xl hover-lift group reveal delay-200">
                <div class="w-12 h-12 flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary text-5xl group-hover:scale-110 transition-transform">trending_up</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background mb-3">INVESTASI</h3>
                <div class="w-8 h-1 bg-primary mb-4"></div>
                <p class="font-body text-body-md text-secondary">Berinvestasi pada peluang strategis untuk mendorong pertumbuhan dan nilai jangka panjang.</p>
            </div>

            {{-- Card: Teknologi (Tall Card) --}}
            <div class="bg-surface-container-lowest p-8 border border-outline-variant/50 rounded-xl hover-lift group lg:row-span-2 bg-gradient-to-br from-surface-container-lowest to-surface-container flex flex-col justify-between reveal delay-300">
                <div>
                    <div class="w-12 h-12 flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-primary text-5xl group-hover:scale-110 transition-transform">memory</span>
                    </div>
                    <h3 class="font-heading text-headline-md text-on-background mb-3">TEKNOLOGI</h3>
                    <div class="w-8 h-1 bg-primary mb-4"></div>
                    <p class="font-body text-body-md text-secondary mb-6">Mendorong inovasi melalui teknologi digital untuk solusi yang cerdas, aman, dan berkelanjutan.</p>
                </div>
                <div class="mt-auto">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary-container text-on-primary-container rounded-full font-heading text-label-sm uppercase tracking-widest">
                        Fokus Utama
                    </div>
                </div>
            </div>

            {{-- Card: Perdagangan --}}
            <div class="bg-surface-container-lowest p-8 border border-outline-variant/50 rounded-xl hover-lift group reveal delay-400">
                <div class="w-12 h-12 flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary text-5xl group-hover:scale-110 transition-transform">language</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background mb-3">PERDAGANGAN</h3>
                <div class="w-8 h-1 bg-primary mb-4"></div>
                <p class="font-body text-body-md text-secondary">Menjalin perdagangan yang efisien, terpercaya, dan berdaya saing di pasar domestik maupun global.</p>
            </div>

            {{-- Card: Kreatif --}}
            <div class="bg-surface-container-lowest p-8 border border-outline-variant/50 rounded-xl hover-lift group reveal delay-100">
                <div class="w-12 h-12 flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary text-5xl group-hover:scale-110 transition-transform">emoji_objects</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background mb-3">KREATIF</h3>
                <div class="w-8 h-1 bg-primary mb-4"></div>
                <p class="font-body text-body-md text-secondary">Menciptakan ide, konsep, dan karya kreatif yang memberi inspirasi dan menciptakan nilai baru.</p>
            </div>

            {{-- Card: Media --}}
            <div class="bg-surface-container-lowest p-8 border border-outline-variant/50 rounded-xl hover-lift group reveal delay-200">
                <div class="w-12 h-12 flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary text-5xl group-hover:scale-110 transition-transform">play_circle</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background mb-3">MEDIA</h3>
                <div class="w-8 h-1 bg-primary mb-4"></div>
                <p class="font-body text-body-md text-secondary">Menyampaikan pesan, cerita, dan informasi melalui media yang relevan, inspiratif, dan berdampak.</p>
            </div>

            {{-- Card: Pariwisata --}}
            <div class="bg-surface-container-lowest p-8 border border-outline-variant/50 rounded-xl hover-lift group reveal delay-300">
                <div class="w-12 h-12 flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary text-5xl group-hover:scale-110 transition-transform">flight_takeoff</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background mb-3">PARIWISATA</h3>
                <div class="w-8 h-1 bg-primary mb-4"></div>
                <p class="font-body text-body-md text-secondary">Mengembangkan destinasi dan pengalaman wisata terbaik yang mempromosikan keindahan.</p>
            </div>
        </div>

        {{-- Tagline --}}
        <div class="mt-16 text-center reveal">
            <p class="font-display font-bold text-2xl text-on-background mb-2">
                <span class="text-primary text-4xl mr-2">"</span>Satu Ekosistem. Banyak Peluang. Satu Tujuan.<span class="text-primary text-4xl ml-2">"</span>
            </p>
            <h3 class="font-display text-headline-lg text-on-background">
                MEMBANGUN BISNIS. <span class="text-primary">MENCIPTAKAN DAMPAK.</span>
            </h3>
        </div>
    </div>
</section>

{{-- ============================================
     BERGABUNG DALAM PERJALANAN
     ============================================ --}}
<section class="py-section-lg bg-inverse-surface text-inverse-on-surface relative overflow-hidden">
    {{-- Right Image (Desktop) --}}
    <div class="absolute right-0 top-0 bottom-0 w-1/2 hidden lg:block">
        <img src="{{ asset('images/Gambar_Kemitraan_beranda.png') }}"
             alt="Gedung perkantoran modern dari sudut bawah"
             class="w-full h-full object-cover rounded-l-[3rem]" />
    </div>

    <div class="max-w-[1280px] mx-auto px-gutter relative z-10">
        <div class="max-w-xl">
            <h2 class="font-display text-headline-xl md:text-display-lg text-on-primary mb-4 reveal">
                BERGABUNG DALAM <br/>
                <span class="text-gradient">PERJALANAN</span>
            </h2>
            <div class="w-16 h-1 bg-primary-fixed-dim mb-8 reveal delay-100"></div>

            <p class="font-body text-body-lg text-surface-variant mb-6 reveal delay-200">
                Mari tumbuh, berkolaborasi, dan menciptakan masa depan yang lebih baik bersama. Setiap perjalanan besar dimulai dari satu langkah, satu visi, dan satu keberanian untuk tumbuh bersama.
            </p>
            <p class="font-body text-body-md text-surface-variant/80 mb-10 reveal delay-300">
                Lasuarindo Group terus membangun ekosistem bisnis yang terintegrasi melalui kolaborasi, inovasi, dan semangat menciptakan dampak nyata bagi masa depan.
            </p>

            {{-- Partnership Links --}}
            <div class="flex flex-col gap-4 mb-12">
                <a href="{{ route('kontak') }}" class="flex items-center gap-4 py-4 border-b border-outline-variant/30 hover:border-primary-fixed-dim transition-colors group reveal delay-100">
                    <span class="material-symbols-outlined text-primary-fixed-dim group-hover:scale-110 transition-transform">handshake</span>
                    <span class="font-heading text-body-lg font-bold uppercase tracking-wide group-hover:text-primary-fixed-dim transition-colors">Kemitraan Strategis</span>
                    <span class="material-symbols-outlined ml-auto text-surface-variant group-hover:text-primary-fixed-dim transition-colors">arrow_forward</span>
                </a>
                <a href="{{ route('kontak') }}" class="flex items-center gap-4 py-4 border-b border-outline-variant/30 hover:border-primary-fixed-dim transition-colors group reveal delay-200">
                    <span class="material-symbols-outlined text-primary-fixed-dim group-hover:scale-110 transition-transform">trending_up</span>
                    <span class="font-heading text-body-lg font-bold uppercase tracking-wide group-hover:text-primary-fixed-dim transition-colors">Hubungan Investor</span>
                    <span class="material-symbols-outlined ml-auto text-surface-variant group-hover:text-primary-fixed-dim transition-colors">arrow_forward</span>
                </a>
                <a href="{{ route('kontak') }}" class="flex items-center gap-4 py-4 border-b border-outline-variant/30 hover:border-primary-fixed-dim transition-colors group reveal delay-300">
                    <span class="material-symbols-outlined text-primary-fixed-dim group-hover:scale-110 transition-transform">group_add</span>
                    <span class="font-heading text-body-lg font-bold uppercase tracking-wide group-hover:text-primary-fixed-dim transition-colors">Kolaborasi</span>
                    <span class="material-symbols-outlined ml-auto text-surface-variant group-hover:text-primary-fixed-dim transition-colors">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Mobile Image --}}
    <div class="lg:hidden mt-8 px-gutter">
        <img src="{{ asset('images/Gambar_Kemitraan_beranda.png') }}"
             alt="Gedung perkantoran modern"
             class="w-full h-64 object-cover rounded-2xl" />
    </div>
</section>

@endsection
