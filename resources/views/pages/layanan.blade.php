@extends('layouts.app')

@section('title', 'Layanan & Ekosistem — Lasuarindo Group')
@section('meta_description', 'Jelajahi layanan dan ekosistem bisnis terpadu PT Lasuarindo Group — Properti, Media Kreatif, Teknologi, dan kolaborasi strategis untuk masa depan industri.')

@section('content')

{{-- ============================================
     1. HERO SECTION
     ============================================ --}}
<section class="relative min-h-[85vh] flex items-center overflow-hidden bg-inverse-surface text-inverse-on-surface">
    {{-- Background Image --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/header_new_HD.png') }}"
             alt="Skyline gedung pencakar langit modern"
             class="w-full h-full object-cover opacity-50" />
        <div class="absolute inset-0 bg-gradient-to-r from-[#111313]/90 via-[#111313]/60 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#111313]/80 via-transparent to-[#111313]/30"></div>
    </div>

    <div class="relative z-10 max-w-[1280px] mx-auto px-gutter w-full py-32 lg:py-40">
        <div class="max-w-2xl">
            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-white/10 border border-white/20 rounded-full font-heading text-label-sm text-primary-fixed-dim uppercase tracking-widest backdrop-blur-sm mb-8 animate-fade-in">
                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">business</span>
                Lasuarindo Group
            </div>

            {{-- Heading --}}
            <h1 class="font-display text-headline-xl md:text-display-lg text-white mb-6 animate-slide-up leading-tight">
                Membangun Masa Depan di <span class="text-gradient">Industri Kunci</span>
            </h1>

            {{-- Description --}}
            <p class="font-body text-body-lg text-white/70 mb-10 max-w-lg animate-slide-up" style="animation-delay: 0.2s;">
                Lasuarindo Group menghadirkan ekosistem bisnis terpadu yang mendorong pertumbuhan, inovasi, dan dampak nyata di sektor-sektor strategis Indonesia.
            </p>

            {{-- CTA --}}
            <div class="animate-slide-up" style="animation-delay: 0.4s;">
                <a href="{{ route('kontak') }}" class="inline-flex items-center gap-2 bg-primary text-on-primary font-display font-bold px-8 py-4 rounded-lg hover:bg-primary-container transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                    <span>Bermitra Dengan Kami</span>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 animate-float">
        <span class="material-symbols-outlined text-white/40 text-3xl">expand_more</span>
    </div>
</section>

{{-- ============================================
     2. PROPERTI SECTION
     ============================================ --}}
<section class="py-section-lg bg-surface">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/20 overflow-hidden shadow-xl reveal">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                {{-- Left Content --}}
                <div class="p-8 lg:p-12 xl:p-16 flex flex-col justify-center">
                    <h2 class="font-display text-headline-lg text-primary mb-2 tracking-wide">PROPERTI</h2>
                    <h3 class="font-display text-headline-md lg:text-headline-lg text-on-background mb-6 leading-tight">
                        MENGEMBANGKAN RUANG UNTUK KEHIDUPAN LEBIH BAIK
                    </h3>
                    <p class="font-body text-body-md text-secondary mb-8 leading-relaxed">
                        Kami mengembangkan properti berkualitas tinggi dengan desain arsitektur modern, lokasi strategis, dan nilai investasi yang terus berkembang. Dari perumahan residensial hingga proyek komersial skala besar, setiap proyek dirancang untuk memberikan kenyamanan dan kepuasan tertinggi.
                    </p>

                    {{-- Features --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                        <div class="flex flex-col items-start gap-2">
                            <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings: 'FILL' 1;">location_city</span>
                            </div>
                            <span class="font-heading text-sm font-bold text-on-background">Perencanaan Tata Kota</span>
                            <span class="font-body text-xs text-secondary leading-relaxed">Perencanaan komprehensif untuk kawasan hunian modern.</span>
                        </div>
                        <div class="flex flex-col items-start gap-2">
                            <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings: 'FILL' 1;">architecture</span>
                            </div>
                            <span class="font-heading text-sm font-bold text-on-background">Desain & Konstruksi</span>
                            <span class="font-body text-xs text-secondary leading-relaxed">Arsitektur inovatif dengan standar kualitas tertinggi.</span>
                        </div>
                        <div class="flex flex-col items-start gap-2">
                            <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings: 'FILL' 1;">apartment</span>
                            </div>
                            <span class="font-heading text-sm font-bold text-on-background">Manajemen Properti</span>
                            <span class="font-body text-xs text-secondary leading-relaxed">Pengelolaan profesional untuk aset bernilai tinggi.</span>
                        </div>
                    </div>

                    {{-- Badge --}}
                    <a href="#proyek-masa-depan" class="inline-flex items-center gap-2 px-4 py-2 bg-primary/10 text-primary rounded-full font-heading text-sm font-bold hover:bg-primary/20 transition-colors w-fit">
                        <span class="material-symbols-outlined text-sm">trending_up</span>
                        Proyek Terkini
                    </a>
                </div>

                {{-- Right Images --}}
                <div class="grid grid-cols-1 grid-rows-2 gap-1 min-h-[400px] lg:min-h-0">
                    <div class="img-zoom overflow-hidden">
                        <img src="{{ asset('images/layanan_properti_hero.png') }}"
                             alt="Gedung properti modern Lasuarindo"
                             class="w-full h-full object-cover" />
                    </div>
                    <div class="img-zoom overflow-hidden">
                        <img src="{{ asset('images/Layanan_dan_ekosistem.png') }}"
                             alt="Proyek properti residensial Lasuarindo"
                             class="w-full h-full object-cover" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     3. MEDIA KREATIF SECTION
     ============================================ --}}
<section class="py-section-lg bg-surface-container-low">
    <div class="max-w-[1280px] mx-auto px-gutter">
        {{-- Section Header --}}
        <div class="text-center mb-16 reveal">
            <h2 class="font-display text-headline-xl text-on-background mb-2">
                MEDIA <span class="text-primary">KREATIF</span>
            </h2>
            <p class="font-heading text-sm font-bold text-secondary uppercase tracking-widest mb-4">
                Di Balik Layar, Cerita, Pengaruh & Media
            </p>
            <div class="section-divider mx-auto mb-6"></div>
            <p class="font-body text-body-md text-secondary max-w-2xl mx-auto">
                Kami menghadirkan layanan kreatif terdepan yang menyatu dengan kebutuhan bisnis modern — dari desain visual hingga produksi event berskala besar, semua dirancang untuk memberikan dampak maksimal.
            </p>
        </div>

        {{-- 3 Columns --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            {{-- Desain --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 p-8 hover-lift reveal delay-100">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 1;">public</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background font-bold mb-1">MSS</h3>
                <p class="font-heading text-xs text-primary uppercase tracking-widest font-bold mb-4">MEDIA ONLINE</p>
                <p class="font-body text-body-md text-secondary mb-6">
                    Menyediakan solusi media digital terintegrasi untuk menjangkau audiens secara luas dan relevan.
                </p>
                <ul class="space-y-3">
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        Logo & Brand Identity
                    </li>
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        Portal Berita
                    </li>
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        Media Online
                    </li>
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        Sosial Media
                    </li>
                </ul>
            </div>

            {{-- Artikel & Copywriting --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 p-8 hover-lift reveal delay-200">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 1;">camera</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background font-bold mb-1">Arcadia Segara Cita</h3>
                <p class="font-heading text-xs text-primary uppercase tracking-widest font-bold mb-4">PRODUCTION HOUSE</p>
                <p class="font-body text-body-md text-secondary mb-6">
                    Berfokus pada produksi konten visual berkualitas tinggi untuk kebutuhan komersial dan hiburan.
                </p>
                <ul class="space-y-3">
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        Pembuatan Film
                    </li>
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        Pembuatan Video dan musik
                    </li>
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        TVC  dan iklan
                    </li>
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        Script & Storytelling
                    </li>
                </ul>
            </div>

            {{-- Event & Music --}}
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 p-8 hover-lift reveal delay-300">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 1;">QR_code</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background font-bold mb-1">Berkah Media Gemilang</h3>
                <p class="font-heading text-xs text-primary uppercase tracking-widest font-bold mb-4">Media Luar Ruangan</p>
                <p class="font-body text-body-md text-secondary mb-6">
                    Menyediakan solusi media luar ruang dan layanan pendukung untuk membangun brand yang kuat dan berkesan.
                </p>
                <ul class="space-y-3">
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        Event Management
                    </li>
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        Bilboard
                    </li>
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        Vidiotron
                    </li>
                    <li class="flex items-center gap-2 font-body text-sm text-secondary">
                        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
                        branding & Signage
                    </li>
                </ul>
            </div>
        </div>

        {{-- Social/Platform Icons --}}
        <div class="flex flex-wrap items-center justify-center gap-6 reveal delay-400">
            <span class="font-heading text-sm text-secondary font-bold uppercase tracking-wider">Platform Kami:</span>
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center hover:bg-primary/10 transition-colors cursor-pointer" title="Social Media">
                    <span class="material-symbols-outlined text-secondary text-xl">share</span>
                </div>
                <div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center hover:bg-primary/10 transition-colors cursor-pointer" title="Video">
                    <span class="material-symbols-outlined text-secondary text-xl">videocam</span>
                </div>
                <div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center hover:bg-primary/10 transition-colors cursor-pointer" title="Music">
                    <span class="material-symbols-outlined text-secondary text-xl">music_note</span>
                </div>
                <div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center hover:bg-primary/10 transition-colors cursor-pointer" title="Podcast">
                    <span class="material-symbols-outlined text-secondary text-xl">podcasts</span>
                </div>
                <div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center hover:bg-primary/10 transition-colors cursor-pointer" title="Blog">
                    <span class="material-symbols-outlined text-secondary text-xl">article</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     4. TEKNOLOGI SECTION
     ============================================ --}}
<section class="py-section-lg bg-inverse-surface text-inverse-on-surface overflow-hidden">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-16">
            {{-- Content --}}
            <div class="reveal-left">
                <h2 class="font-display text-headline-lg text-primary mb-2 tracking-wide">TEKNOLOGI</h2>
                <h3 class="font-display text-headline-md lg:text-headline-lg text-white mb-2 leading-tight">
                    MELINDUNGI MEREK MELALUI INOVASI
                </h3>
                <div class="section-divider mb-6"></div>
                <p class="font-body text-body-lg text-white/70 mb-8 leading-relaxed">
                    Lasuarindo Group membangun fondasi digital yang kuat melalui layanan teknologi terdepan. Dari pengembangan perangkat lunak hingga infrastruktur cloud, kami menghadirkan solusi yang cerdas, aman, dan berkelanjutan untuk mendorong transformasi digital bisnis Anda.
                </p>

                {{-- CTA Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="group bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 hover:bg-white/10 hover:border-primary/40 transition-all duration-300 cursor-pointer">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-lg bg-primary/20 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary-fixed-dim text-xl" style="font-variation-settings: 'FILL' 1;">router</span>
                            </div>
                            <h4 class="font-heading text-sm font-bold text-white">Authentic Guards Technology</h4>
                        </div>
                        <p class="font-body text-xs text-white/50">Sistem teknologi terdepan yang melindungi produk dari pemalsuan dan memastikan keaslian melalui verifikasi digital yang aman, cepat, dan terpercaya.</p>
                    </div>
                    <div class="group bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 hover:bg-white/10 hover:border-primary/40 transition-all duration-300 cursor-pointer">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-lg bg-primary/20 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary-fixed-dim text-xl" style="font-variation-settings: 'FILL' 1;">deployed_code</span>
                            </div>
                            <h4 class="font-heading text-sm font-bold text-white">Berkah Megah Abadi</h4>
                        </div>
                        <p class="font-body text-xs text-white/50">Solusi teknologi untuk melindungi
                            hak cipta musisi dan pencipta
                            lagu dari pembajakan serta
                            memastikan mereka
                            mendapatkan royalti yang adil
                            dan transparan.</p>
                    </div>
                </div>
            </div>

            {{-- Images Grid --}}
            <div class="reveal-right">
                <div class="grid grid-cols-2 gap-3">
                    <div class="img-zoom rounded-xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('images/layanan_tekonologi.png') }}"
                             alt="Teknologi digital Lasuarindo"
                             class="w-full h-[200px] lg:h-[240px] object-cover" />
                    </div>
                    <div class="img-zoom rounded-xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('images/layanan_teknologi_grid.png') }}"
                             alt="Server dan infrastruktur IT"
                             class="w-full h-[200px] lg:h-[240px] object-cover" />
                    </div>
                    <div class="col-span-2 img-zoom rounded-xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('images/proyek_masadepan_teknologi.png') }}"
                             alt="Inovasi teknologi masa depan"
                             class="w-full h-[200px] lg:h-[240px] object-cover" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     5. VAMOS PADELON SINERGI SECTION
     ============================================ --}}
<section class="py-section-lg bg-[#1a1c1e] text-white overflow-hidden">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            {{-- Image --}}
            <div class="reveal-left">
                <div class="img-zoom rounded-2xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('images/layanan_vamos_sinergi.png') }}"
                         alt="Tim Lasuarindo berkolaborasi dalam meeting"
                         class="w-full h-[350px] lg:h-[450px] object-cover" />
                </div>
            </div>

            {{-- Content --}}
            <div class="reveal-right">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/20 border border-primary/30 rounded-full font-heading text-label-sm text-primary-fixed-dim uppercase tracking-widest mb-6">
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">handshake</span>
                    Olahraga dan Gaya hidup
                </div>

                <h2 class="font-display text-headline-xl text-white mb-6 leading-tight">
                    VAMOS PADELON <span class="text-gradient">SINERGI</span>
                </h2>

                <p class="font-body text-body-lg text-white/70 mb-8 leading-relaxed">
                    Vamos Padelon Sinergi (VPS) adalah sarana olahraga padel berkualitas
                        dengan fasilitas modern, nyaman, dan berstandar profesional untuk semua
                            kalangan.
                </p>

                {{-- Tags --}}
                <div class="flex flex-wrap gap-3 mb-8">
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-white/10 border border-white/15 rounded-full text-sm font-heading font-semibold text-white/80 hover:bg-primary/20 hover:text-white transition-colors cursor-default">
                        <span class="material-symbols-outlined text-primary-fixed-dim text-base">sports_tennis</span> lapangan padel premium
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-white/10 border border-white/15 rounded-full text-sm font-heading font-semibold text-white/80 hover:bg-primary/20 hover:text-white transition-colors cursor-default">
                        <span class="material-symbols-outlined text-primary-fixed-dim text-base">shop</span> pro shope
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-white/10 border border-white/15 rounded-full text-sm font-heading font-semibold text-white/80 hover:bg-primary/20 hover:text-white transition-colors cursor-default">
                        <span class="material-symbols-outlined text-primary-fixed-dim text-base">coffee</span> cafe dan area relaksasi
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-white/10 border border-white/15 rounded-full text-sm font-heading font-semibold text-white/80 hover:bg-primary/20 hover:text-white transition-colors cursor-default">
                        <span class="material-symbols-outlined text-primary-fixed-dim text-base">play_circle</span> Media
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-white/10 border border-white/15 rounded-full text-sm font-heading font-semibold text-white/80 hover:bg-primary/20 hover:text-white transition-colors cursor-default">
                        <span class="material-symbols-outlined text-primary-fixed-dim text-base">flight_takeoff</span> fasilitas modern
                    </span>
        
                    </span>
                </div>

                {{-- Social --}}
                <div class="flex items-center gap-3">
                    <a href="#" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white/60 hover:text-white hover:border-primary/50 hover:bg-primary/20 transition-all" aria-label="Facebook">
                        <span class="material-symbols-outlined text-lg">public</span>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white/60 hover:text-white hover:border-primary/50 hover:bg-primary/20 transition-all" aria-label="Twitter">
                        <span class="material-symbols-outlined text-lg">tag</span>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white/60 hover:text-white hover:border-primary/50 hover:bg-primary/20 transition-all" aria-label="Instagram">
                        <span class="material-symbols-outlined text-lg">photo_camera</span>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white/60 hover:text-white hover:border-primary/50 hover:bg-primary/20 transition-all" aria-label="LinkedIn">
                        <span class="material-symbols-outlined text-lg">work</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     6. PROYEK MASA DEPAN KAMI
     ============================================ --}}
<section id="proyek-masa-depan" class="py-section-lg bg-surface">
    <div class="max-w-[1280px] mx-auto px-gutter">
        {{-- Section Header --}}
        <div class="text-center mb-16 reveal">
            <h2 class="font-display text-headline-xl text-on-background mb-4">
                PROYEK <span class="text-primary">MASA DEPAN</span> KAMI
            </h2>
            <div class="section-divider mx-auto mb-6"></div>
            <p class="font-body text-body-lg text-secondary max-w-2xl mx-auto">
                Inilah proyek-proyek strategis yang kami kembangkan untuk membangun masa depan yang lebih baik dan berkelanjutan.
            </p>
        </div>

        {{-- Project Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Project 1 --}}
            <div class="group relative rounded-2xl overflow-hidden shadow-lg hover-scale reveal delay-100 aspect-[3/4]">
                <img src="{{ asset('images/proyek_masadepan_properti.png') }}"
                     alt="Proyek Properti Masa Depan"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-5">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-primary/80 rounded text-white text-xs font-heading font-bold mb-2">Properti</span>
                    <h4 class="font-heading text-lg font-bold text-white leading-tight">Kawasan Residensial Premium</h4>
                </div>
            </div>

            {{-- Project 2 --}}
            <div class="group relative rounded-2xl overflow-hidden shadow-lg hover-scale reveal delay-200 aspect-[3/4]">
                <img src="{{ asset('images/proyek_masadepan_teknologi.png') }}"
                     alt="Proyek Teknologi Masa Depan"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-5">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-primary/80 rounded text-white text-xs font-heading font-bold mb-2">Teknologi</span>
                    <h4 class="font-heading text-lg font-bold text-white leading-tight">Digital Hub Indonesia</h4>
                </div>
            </div>

            {{-- Project 3 --}}
            <div class="group relative rounded-2xl overflow-hidden shadow-lg hover-scale reveal delay-300 aspect-[3/4]">
                <img src="{{ asset('images/proyek_masadepan_ekosistem.png') }}"
                     alt="Proyek Ekosistem Masa Depan"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-5">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-primary/80 rounded text-white text-xs font-heading font-bold mb-2">Ekosistem</span>
                    <h4 class="font-heading text-lg font-bold text-white leading-tight">Ekosistem Bisnis Terpadu</h4>
                </div>
            </div>

            {{-- Project 4 --}}
            <div class="group relative rounded-2xl overflow-hidden shadow-lg hover-scale reveal delay-400 aspect-[3/4]">
                <img src="{{ asset('images/proyek_masadepan_karbon.png') }}"
                     alt="Proyek Karbon Masa Depan"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-5">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-primary/80 rounded text-white text-xs font-heading font-bold mb-2">Sustainability</span>
                    <h4 class="font-heading text-lg font-bold text-white leading-tight">Green Development Initiative</h4>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

{{-- ============================================
     7. FOOTER KHUSUS HALAMAN LAYANAN
     Override global footer via @section('footer')
     ============================================ --}}
@section('footer')
<footer style="background: #111313; color: #ffffff; width: 100%; border-top: 4px solid #b12600;">

    {{-- Ekosistem Kreatif Gallery Strip --}}
    <div style="padding: 32px 0 0 0;">
        <div style="max-width: 1280px; margin: 0 auto; padding: 0 24px;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                <div style="width: 4px; height: 24px; background: #b12600; border-radius: 2px;"></div>
                <span style="font-family: 'Montserrat', sans-serif; font-size: 14px; font-weight: 700; color: #b12600; letter-spacing: 0.08em; text-transform: uppercase;">Ekosistem Kreatif</span>
            </div>
        </div>
        <div style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 3px; max-width: 1280px; margin: 0 auto; padding: 0 24px;" class="footer-gallery-grid">
            <div style="overflow: hidden; border-radius: 4px; aspect-ratio: 16/10;">
                <img src="{{ asset('images/layanan_properti_hero.png') }}" alt="Properti" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7; transition: opacity 0.3s ease, transform 0.3s ease;" onmouseover="this.style.opacity='1'; this.style.transform='scale(1.05)'" onmouseout="this.style.opacity='0.7'; this.style.transform='scale(1)'">
            </div>
            <div style="overflow: hidden; border-radius: 4px; aspect-ratio: 16/10;">
                <img src="{{ asset('images/layanan_media_kreatif.png') }}" alt="Media Kreatif" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7; transition: opacity 0.3s ease, transform 0.3s ease;" onmouseover="this.style.opacity='1'; this.style.transform='scale(1.05)'" onmouseout="this.style.opacity='0.7'; this.style.transform='scale(1)'">
            </div>
            <div style="overflow: hidden; border-radius: 4px; aspect-ratio: 16/10;">
                <img src="{{ asset('images/layanan_tekonologi.png') }}" alt="Teknologi" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7; transition: opacity 0.3s ease, transform 0.3s ease;" onmouseover="this.style.opacity='1'; this.style.transform='scale(1.05)'" onmouseout="this.style.opacity='0.7'; this.style.transform='scale(1)'">
            </div>
            <div style="overflow: hidden; border-radius: 4px; aspect-ratio: 16/10;">
                <img src="{{ asset('images/proyek_masadepan_ekosistem.png') }}" alt="Ekosistem" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7; transition: opacity 0.3s ease, transform 0.3s ease;" onmouseover="this.style.opacity='1'; this.style.transform='scale(1.05)'" onmouseout="this.style.opacity='0.7'; this.style.transform='scale(1)'">
            </div>
            <div style="overflow: hidden; border-radius: 4px; aspect-ratio: 16/10;">
                <img src="{{ asset('images/layanan_vamos_sinergi.png') }}" alt="Sinergi" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7; transition: opacity 0.3s ease, transform 0.3s ease;" onmouseover="this.style.opacity='1'; this.style.transform='scale(1.05)'" onmouseout="this.style.opacity='0.7'; this.style.transform='scale(1)'">
            </div>
            <div style="overflow: hidden; border-radius: 4px; aspect-ratio: 16/10;">
                <img src="{{ asset('images/Layanan_dan_ekosistem.png') }}" alt="Layanan" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7; transition: opacity 0.3s ease, transform 0.3s ease;" onmouseover="this.style.opacity='1'; this.style.transform='scale(1.05)'" onmouseout="this.style.opacity='0.7'; this.style.transform='scale(1)'">
            </div>
        </div>
    </div>

    {{-- Main Footer Content --}}
    <div style="max-width: 1280px; margin: 0 auto; padding: 48px 24px 32px;">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; margin-bottom: 48px;" class="footer-grid">

            {{-- Brand Column --}}
            <div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <img src="{{ asset('images/logoHD-rmv.png') }}" alt="PT. LASUARINDO Logo" style="height: 36px; width: auto; object-fit: contain;">
                    <span style="font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 18px; color: #ffffff; letter-spacing: 0.03em;">LASUARINDO</span>
                </div>
                <p style="font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 600; color: #b12600; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 16px;">
                    GRUP TEKNOLOGI KREATIF GAYA HIDUP
                </p>
                <p style="font-family: 'Inter', sans-serif; font-size: 13px; color: #9ca3af; line-height: 1.6; margin-bottom: 20px;">
                    Membangun Bisnis, Menciptakan Dampak. Perusahaan Bisnis &amp; Investasi Terpadu.
                </p>
                <div style="display: flex; gap: 12px;">
                    <a href="https://www.lasuarindo.co.id" target="_blank" style="width: 36px; height: 36px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; color: #d1d5db; text-decoration: none; transition: border-color 0.3s ease, color 0.3s ease;" aria-label="Website" onmouseover="this.style.borderColor='#b12600'; this.style.color='#ffffff'" onmouseout="this.style.borderColor='rgba(255,255,255,0.2)'; this.style.color='#d1d5db'">
                        <span class="material-symbols-outlined" style="font-size: 18px;">language</span>
                    </a>
                    <a href="https://www.instagram.com/lasuarindogroup" target="_blank" style="width: 36px; height: 36px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; color: #d1d5db; text-decoration: none; transition: border-color 0.3s ease, color 0.3s ease;" aria-label="Instagram" onmouseover="this.style.borderColor='#b12600'; this.style.color='#ffffff'" onmouseout="this.style.borderColor='rgba(255,255,255,0.2)'; this.style.color='#d1d5db'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                    <a href="mailto:contact@lasuarindo.co.id" style="width: 36px; height: 36px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; color: #d1d5db; text-decoration: none; transition: border-color 0.3s ease, color 0.3s ease;" aria-label="Email" onmouseover="this.style.borderColor='#b12600'; this.style.color='#ffffff'" onmouseout="this.style.borderColor='rgba(255,255,255,0.2)'; this.style.color='#d1d5db'">
                        <span class="material-symbols-outlined" style="font-size: 18px;">mail</span>
                    </a>
                </div>
            </div>

            {{-- Tautan Cepat --}}
            <div>
                <h4 style="font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; color: #ffffff; margin-bottom: 16px;">Tautan Cepat</h4>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; font-family: 'Inter', sans-serif; font-size: 14px;">
                    <li><a href="{{ route('beranda') }}" style="color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">Beranda</a></li>
                    <li><a href="{{ route('tentang-kami') }}" style="color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">Tentang Kami</a></li>
                    <li><a href="{{ route('layanan') }}" style="color: #ffffff; text-decoration: none; font-weight: 600;">Layanan</a></li>
                    <li><a href="{{ route('kontak') }}" style="color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">Kontak</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h4 style="font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; color: #ffffff; margin-bottom: 16px;">Kontak</h4>
                <div style="display: flex; flex-direction: column; gap: 12px; font-family: 'Inter', sans-serif; font-size: 14px; color: #9ca3af;">
                    <a href="https://www.lasuarindo.co.id" target="_blank" style="display: flex; align-items: center; gap: 8px; color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">
                        <span class="material-symbols-outlined" style="font-size: 18px; color: #b12600;">language</span>
                        <span>www.lasuarindo.co.id</span>
                    </a>
                    <a href="mailto:contact@lasuarindo.co.id" style="display: flex; align-items: center; gap: 8px; color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">
                        <span class="material-symbols-outlined" style="font-size: 18px; color: #b12600;">mail</span>
                        <span>contact@lasuarindo.co.id</span>
                    </a>
                </div>
            </div>

            {{-- Hukum --}}
            <div>
                <h4 style="font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; color: #ffffff; margin-bottom: 16px;">Hukum</h4>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; font-family: 'Inter', sans-serif; font-size: 14px;">
                    <li><a href="{{ route('kebijakan-privasi') }}" style="color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">Kebijakan Privasi</a></li>
                    <li><a href="#" style="color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">Syarat Layanan</a></li>
                    <li><a href="{{ route('kontak') }}" style="color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">Hubungan Investor</a></li>
                    <li><a href="{{ route('kontak') }}" style="color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">Kantor Global</a></li>
                </ul>
            </div>
        </div>

        {{-- Bottom Copyright Bar --}}
        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 24px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;">
            <p style="font-family: 'Inter', sans-serif; font-size: 13px; color: #9ca3af; margin: 0;">
                &copy; {{ date('Y') }} PT Lasuarindo Group. Membangun Bisnis, Menciptakan Dampak.
            </p>
            <div style="font-family: 'Montserrat', sans-serif; font-size: 12px; font-weight: 600; color: #9ca3af;">
                #GrupTeknologiKreatifGayaHidup
            </div>
        </div>
    </div>
</footer>
@endsection
