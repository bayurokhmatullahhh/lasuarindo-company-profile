@extends('layouts.app')

@section('title', 'Layanan & Ekosistem — Lasuarindo Group')
@section('meta_description', 'Jelajahi layanan dan ekosistem bisnis terpadu PT Lasuarindo Group — Properti, Investasi, Teknologi, Perdagangan, Kreatif, Media, dan Pariwisata.')

@section('content')

{{-- ============================================
     HERO BANNER
     ============================================ --}}
<section class="relative pt-32 pb-20 lg:pt-44 lg:pb-28 bg-inverse-surface text-inverse-on-surface overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-20">
        <img src="{{ asset('images/Layanan_dan_ekosistem.png') }}"
             alt="Gedung perkantoran Lasuarindo"
             class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-b from-inverse-surface via-inverse-surface/80 to-inverse-surface"></div>
    </div>
    <div class="relative z-10 max-w-[1280px] mx-auto px-gutter text-center">
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container-low/10 border border-outline-variant/30 rounded-full font-heading text-label-sm text-primary-fixed-dim uppercase tracking-widest backdrop-blur-sm mb-6 animate-fade-in">
            Layanan & Ekosistem
        </div>
        <h1 class="font-display text-headline-xl md:text-display-lg text-on-primary mb-4 animate-slide-up">
            LAYANAN & <span class="text-gradient">EKOSISTEM</span>
        </h1>
        <p class="font-body text-body-lg text-surface-variant max-w-2xl mx-auto animate-slide-up" style="animation-delay: 0.2s;">
            Ekosistem bisnis terpadu yang dirancang untuk mendorong pertumbuhan, inovasi, dan dampak nyata di berbagai sektor strategis.
        </p>
    </div>
</section>

{{-- ============================================
     OVERVIEW
     ============================================ --}}
<section class="py-section-lg bg-surface">
    <div class="max-w-[1280px] mx-auto px-gutter grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div class="reveal-left">
            <h2 class="font-display text-headline-xl text-on-background mb-4">
                EKOSISTEM <span class="text-primary">BISNIS TERPADU</span>
            </h2>
            <div class="section-divider mb-6"></div>
            <p class="font-body text-body-lg text-secondary mb-6">
                Lasuarindo Group membangun ekosistem bisnis yang saling terhubung dan mendukung satu sama lain. Setiap sektor dirancang untuk bersinergis, menciptakan nilai yang lebih besar daripada yang bisa dicapai secara individual.
            </p>
            <p class="font-body text-body-md text-secondary mb-8">
                Dengan pendekatan terintegrasi, kami memastikan setiap unit bisnis tidak hanya berdiri sendiri, tetapi menjadi bagian dari visi besar untuk membangun masa depan yang lebih baik.
            </p>
            <a href="{{ route('kontak') }}" class="inline-flex items-center gap-2 bg-primary text-on-primary font-display font-bold px-8 py-4 rounded-lg hover:bg-primary-container transition-colors shadow-lg">
                <span>Bermitra Dengan Kami</span>
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>
        <div class="reveal-right img-zoom rounded-2xl overflow-hidden shadow-2xl">
            <img src="{{ asset('images/Layanan_dan_ekosistem.png') }}"
                 alt="Gedung perkantoran modern Lasuarindo Group"
                 class="w-full h-[400px] lg:h-[500px] object-cover" />
        </div>
    </div>
</section>

{{-- ============================================
     LAYANAN DETAIL
     ============================================ --}}
<section class="py-section-lg bg-surface-container-low">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="text-center mb-16 reveal">
            <h2 class="font-display text-headline-xl text-on-background mb-4">
                SEKTOR <span class="text-primary">LAYANAN</span>
            </h2>
            <div class="section-divider mx-auto mb-6"></div>
            <p class="font-body text-body-lg text-secondary max-w-2xl mx-auto">
                Tujuh sektor strategis yang membentuk fondasi ekosistem bisnis Lasuarindo Group.
            </p>
        </div>

        <div class="space-y-8">
            {{-- Properti --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden hover-scale reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                    <div class="lg:col-span-2 bg-primary/5 flex items-center justify-center p-8 lg:p-12">
                        <span class="material-symbols-outlined text-primary text-7xl" style="font-variation-settings: 'FILL' 1;">domain</span>
                    </div>
                    <div class="lg:col-span-10 p-8 lg:p-12">
                        <div class="flex items-center gap-4 mb-4">
                            <h3 class="font-heading text-headline-lg text-on-background font-bold">PROPERTI</h3>
                            <div class="w-8 h-1 bg-primary"></div>
                        </div>
                        <p class="font-body text-body-lg text-secondary mb-4">
                            Mengembangkan properti berkualitas tinggi dengan desain arsitektur modern, lokasi strategis, dan nilai investasi yang terus berkembang. Dari perumahan residensial hingga proyek komersial skala besar.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">apartment</span> Residensial
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">store</span> Komersial
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">engineering</span> Pengembangan
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Investasi --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden hover-scale reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                    <div class="lg:col-span-2 bg-primary/5 flex items-center justify-center p-8 lg:p-12">
                        <span class="material-symbols-outlined text-primary text-7xl" style="font-variation-settings: 'FILL' 1;">trending_up</span>
                    </div>
                    <div class="lg:col-span-10 p-8 lg:p-12">
                        <div class="flex items-center gap-4 mb-4">
                            <h3 class="font-heading text-headline-lg text-on-background font-bold">INVESTASI</h3>
                            <div class="w-8 h-1 bg-primary"></div>
                        </div>
                        <p class="font-body text-body-lg text-secondary mb-4">
                            Berinvestasi pada peluang strategis di berbagai sektor untuk mendorong pertumbuhan ekonomi dan menciptakan nilai jangka panjang bagi seluruh pemangku kepentingan.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">account_balance</span> Venture Capital
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">analytics</span> Portfolio Management
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Teknologi --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden hover-scale reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                    <div class="lg:col-span-2 bg-primary/5 flex items-center justify-center p-8 lg:p-12">
                        <span class="material-symbols-outlined text-primary text-7xl" style="font-variation-settings: 'FILL' 1;">memory</span>
                    </div>
                    <div class="lg:col-span-10 p-8 lg:p-12">
                        <div class="flex items-center gap-4 mb-4">
                            <h3 class="font-heading text-headline-lg text-on-background font-bold">TEKNOLOGI</h3>
                            <div class="w-8 h-1 bg-primary"></div>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary-container text-on-primary-container rounded-full text-xs font-bold uppercase tracking-wider">
                                Fokus Utama
                            </span>
                        </div>
                        <p class="font-body text-body-lg text-secondary mb-4">
                            Mendorong inovasi melalui teknologi digital terdepan. Kami mengembangkan solusi teknologi yang cerdas, aman, dan berkelanjutan — dari pengembangan perangkat lunak hingga infrastruktur digital.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">code</span> Software Development
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">cloud</span> Cloud & Infrastructure
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">smart_toy</span> AI & Data
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Perdagangan --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden hover-scale reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                    <div class="lg:col-span-2 bg-primary/5 flex items-center justify-center p-8 lg:p-12">
                        <span class="material-symbols-outlined text-primary text-7xl" style="font-variation-settings: 'FILL' 1;">language</span>
                    </div>
                    <div class="lg:col-span-10 p-8 lg:p-12">
                        <div class="flex items-center gap-4 mb-4">
                            <h3 class="font-heading text-headline-lg text-on-background font-bold">PERDAGANGAN</h3>
                            <div class="w-8 h-1 bg-primary"></div>
                        </div>
                        <p class="font-body text-body-lg text-secondary mb-4">
                            Menjalin perdagangan yang efisien, terpercaya, dan berdaya saing tinggi di pasar domestik maupun global. Kami menghubungkan produsen dengan konsumen melalui rantai pasok yang optimal.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">local_shipping</span> Supply Chain
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">public</span> Ekspor-Impor
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kreatif --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden hover-scale reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                    <div class="lg:col-span-2 bg-primary/5 flex items-center justify-center p-8 lg:p-12">
                        <span class="material-symbols-outlined text-primary text-7xl" style="font-variation-settings: 'FILL' 1;">emoji_objects</span>
                    </div>
                    <div class="lg:col-span-10 p-8 lg:p-12">
                        <div class="flex items-center gap-4 mb-4">
                            <h3 class="font-heading text-headline-lg text-on-background font-bold">KREATIF</h3>
                            <div class="w-8 h-1 bg-primary"></div>
                        </div>
                        <p class="font-body text-body-lg text-secondary mb-4">
                            Menciptakan ide, konsep, dan karya kreatif berkualitas tinggi yang memberikan inspirasi, membentuk tren, dan menghasilkan nilai baru di industri kreatif Indonesia.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">palette</span> Desain
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">campaign</span> Branding
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Media --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden hover-scale reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                    <div class="lg:col-span-2 bg-primary/5 flex items-center justify-center p-8 lg:p-12">
                        <span class="material-symbols-outlined text-primary text-7xl" style="font-variation-settings: 'FILL' 1;">play_circle</span>
                    </div>
                    <div class="lg:col-span-10 p-8 lg:p-12">
                        <div class="flex items-center gap-4 mb-4">
                            <h3 class="font-heading text-headline-lg text-on-background font-bold">MEDIA</h3>
                            <div class="w-8 h-1 bg-primary"></div>
                        </div>
                        <p class="font-body text-body-lg text-secondary mb-4">
                            Menyampaikan pesan, cerita, dan informasi melalui berbagai platform media yang relevan, inspiratif, dan berdampak luas bagi audiens target.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">videocam</span> Produksi Konten
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">share</span> Digital Media
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pariwisata --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden hover-scale reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                    <div class="lg:col-span-2 bg-primary/5 flex items-center justify-center p-8 lg:p-12">
                        <span class="material-symbols-outlined text-primary text-7xl" style="font-variation-settings: 'FILL' 1;">flight_takeoff</span>
                    </div>
                    <div class="lg:col-span-10 p-8 lg:p-12">
                        <div class="flex items-center gap-4 mb-4">
                            <h3 class="font-heading text-headline-lg text-on-background font-bold">PARIWISATA</h3>
                            <div class="w-8 h-1 bg-primary"></div>
                        </div>
                        <p class="font-body text-body-lg text-secondary mb-4">
                            Mengembangkan destinasi dan pengalaman wisata terbaik yang mempromosikan keindahan alam dan budaya Indonesia kepada dunia.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">hotel</span> Hospitality
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-semibold">
                                <span class="material-symbols-outlined text-sm">hiking</span> Eco Tourism
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     TEKNOLOGI SPOTLIGHT
     ============================================ --}}
<section class="py-section-lg bg-inverse-surface text-inverse-on-surface overflow-hidden">
    <div class="max-w-[1280px] mx-auto px-gutter grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div class="reveal-right order-2 lg:order-1 img-zoom rounded-2xl overflow-hidden shadow-2xl">
            <img src="{{ asset('images/layanan_tekonologi.png') }}"
                 alt="Lasuarindo Group Teknologi — Layanan & Ekosistem Digital"
                 class="w-full h-[350px] lg:h-[420px] object-cover" />
        </div>
        <div class="reveal-left order-1 lg:order-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary-container text-on-primary-container rounded-full font-heading text-label-sm uppercase tracking-widest mb-6">
                <span class="material-symbols-outlined text-sm">star</span>
                Sorotan Sektor
            </div>
            <h2 class="font-display text-headline-xl text-on-primary mb-4">
                TEKNOLOGI <span class="text-gradient">DIGITAL</span>
            </h2>
            <div class="section-divider mb-6"></div>
            <p class="font-body text-body-lg text-surface-variant mb-6">
                Sebagai fokus utama Lasuarindo Group, divisi Teknologi kami berkomitmen untuk menghadirkan solusi digital terdepan yang mengubah cara bisnis beroperasi.
            </p>
            <ul class="space-y-4 font-body text-body-md text-surface-variant/90">
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary-fixed-dim text-xl mt-0.5 shrink-0">check_circle</span>
                    <span>Pengembangan aplikasi dan platform digital custom</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary-fixed-dim text-xl mt-0.5 shrink-0">check_circle</span>
                    <span>Infrastruktur cloud dan keamanan siber</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary-fixed-dim text-xl mt-0.5 shrink-0">check_circle</span>
                    <span>Integrasi AI dan analitik data untuk pengambilan keputusan</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary-fixed-dim text-xl mt-0.5 shrink-0">check_circle</span>
                    <span>Konsultasi transformasi digital end-to-end</span>
                </li>
            </ul>
        </div>
    </div>
</section>

{{-- ============================================
     CTA
     ============================================ --}}
<section class="py-section-lg bg-primary relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -right-32 -top-32 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        <div class="absolute -left-32 -bottom-32 w-96 h-96 bg-white rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-[1280px] mx-auto px-gutter text-center relative z-10">
        <h2 class="font-display text-headline-xl md:text-display-lg text-on-primary mb-6 reveal">
            SIAP BERMITRA?
        </h2>
        <p class="font-body text-body-lg text-on-primary/80 max-w-2xl mx-auto mb-10 reveal delay-100">
            Hubungi kami untuk mendiskusikan peluang kemitraan, investasi, atau kolaborasi yang dapat membawa nilai bagi kedua belah pihak.
        </p>
        <a href="{{ route('kontak') }}" class="inline-flex items-center gap-2 bg-on-primary text-primary font-display font-bold px-10 py-5 rounded-xl hover:bg-primary-fixed transition-colors shadow-xl text-lg reveal delay-200">
            <span>Hubungi Kami Sekarang</span>
            <span class="material-symbols-outlined">arrow_forward</span>
        </a>
    </div>
</section>

@endsection
