@extends('layouts.app')

@section('title', 'Tentang Kami — Lasuarindo Group')
@section('meta_description', 'Pelajari lebih lanjut tentang PT Lasuarindo Group — visi, misi, nilai-nilai perusahaan, dan tim kepemimpinan di balik ekosistem bisnis terpadu kami.')

@section('content')

{{-- ============================================
     HERO BANNER
     ============================================ --}}
<section class="relative pt-32 pb-20 lg:pt-44 lg:pb-28 bg-inverse-surface text-inverse-on-surface overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-20">
        <img src="{{ asset('images/tentang_kami.png') }}"
             alt="Tim meeting di ruang rapat modern"
             class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-b from-inverse-surface via-inverse-surface/80 to-inverse-surface"></div>
    </div>
    <div class="relative z-10 max-w-[1280px] mx-auto px-gutter text-center">
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container-low/10 border border-outline-variant/30 rounded-full font-heading text-label-sm text-primary-fixed-dim uppercase tracking-widest backdrop-blur-sm mb-6 animate-fade-in">
            Tentang Kami
        </div>
        <h1 class="font-display text-headline-xl md:text-display-lg text-on-primary mb-4 animate-slide-up">
            MENGENAL <span class="text-gradient">LASUARINDO</span>
        </h1>
        <p class="font-body text-body-lg text-surface-variant max-w-2xl mx-auto animate-slide-up" style="animation-delay: 0.2s;">
            Membangun fondasi bisnis yang kokoh, terpercaya, dan berdampak nyata bagi masa depan Indonesia.
        </p>
    </div>
</section>

{{-- ============================================
     PROFIL PERUSAHAAN
     ============================================ --}}
<section class="py-section-lg bg-surface">
    <div class="max-w-[1280px] mx-auto px-gutter grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        {{-- Image --}}
        <div class="reveal-left img-zoom rounded-2xl overflow-hidden shadow-2xl">
            <img src="{{ asset('images/tentang_kami.png') }}"
                 alt="Tim Lasuarindo Group dalam meeting strategis"
                 class="w-full h-[400px] lg:h-[500px] object-cover" />
        </div>

        {{-- Content --}}
        <div class="reveal-right">
            <h2 class="font-display text-headline-xl text-on-background mb-4">
                SIAPA <span class="text-primary">KAMI?</span>
            </h2>
            <div class="section-divider mb-6"></div>
            <p class="font-body text-body-lg text-secondary mb-6">
                <strong class="text-on-background">PT Lasuarindo Group</strong> adalah perusahaan bisnis dan investasi terpadu yang didirikan dengan visi untuk membangun ekosistem usaha yang saling terhubung, inovatif, dan berkelanjutan.
            </p>
            <p class="font-body text-body-md text-secondary mb-6">
                Dengan kehadiran di berbagai sektor strategis — mulai dari Properti, Investasi, Teknologi, Perdagangan, Industri Kreatif, Media, hingga Pariwisata — kami berkomitmen untuk mendorong pertumbuhan ekonomi dan menciptakan dampak positif bagi masyarakat.
            </p>
            <p class="font-body text-body-md text-secondary">
                Kami percaya bahwa kolaborasi, integritas, dan inovasi adalah kunci utama dalam membangun bisnis yang tidak hanya menguntungkan, tetapi juga membawa perubahan nyata untuk masa depan yang lebih baik.
            </p>
        </div>
    </div>
</section>

{{-- ============================================
     VISI & MISI
     ============================================ --}}
<section class="py-section-lg bg-surface-container-low">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="text-center mb-16 reveal">
            <h2 class="font-display text-headline-xl text-on-background mb-4">
                VISI & <span class="text-primary">MISI</span>
            </h2>
            <div class="section-divider mx-auto mb-6"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Visi --}}
            <div class="bg-surface-container-lowest p-10 rounded-2xl border border-outline-variant/30 shadow-lg reveal delay-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary to-primary-fixed-dim"></div>
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-xl bg-primary/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">visibility</span>
                    </div>
                    <h3 class="font-heading text-headline-lg text-on-background font-bold">VISI</h3>
                </div>
                <p class="font-body text-body-lg text-secondary leading-relaxed">
                    Menjadi grup perusahaan terdepan di Indonesia yang membangun ekosistem bisnis terintegrasi, inovatif, dan berkelanjutan demi menciptakan dampak nyata bagi kemajuan ekonomi dan kesejahteraan masyarakat.
                </p>
            </div>

            {{-- Misi --}}
            <div class="bg-surface-container-lowest p-10 rounded-2xl border border-outline-variant/30 shadow-lg reveal delay-200 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary-fixed-dim to-primary"></div>
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-xl bg-primary/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">rocket_launch</span>
                    </div>
                    <h3 class="font-heading text-headline-lg text-on-background font-bold">MISI</h3>
                </div>
                <ul class="space-y-4 font-body text-body-md text-secondary">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-xl mt-0.5 shrink-0">check_circle</span>
                        <span>Mengembangkan unit bisnis di berbagai sektor strategis yang saling mendukung dan terhubung.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-xl mt-0.5 shrink-0">check_circle</span>
                        <span>Mendorong inovasi dan transformasi digital di setiap lini bisnis.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-xl mt-0.5 shrink-0">check_circle</span>
                        <span>Membangun kemitraan yang kokoh berdasarkan integritas dan kepercayaan.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-xl mt-0.5 shrink-0">check_circle</span>
                        <span>Menciptakan nilai berkelanjutan bagi pemangku kepentingan dan masyarakat.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     NILAI-NILAI PERUSAHAAN
     ============================================ --}}
<section class="py-section-lg bg-surface">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="text-center mb-16 reveal">
            <h2 class="font-display text-headline-xl text-on-background mb-4">
                NILAI-NILAI <span class="text-primary">KAMI</span>
            </h2>
            <div class="section-divider mx-auto mb-6"></div>
            <p class="font-body text-body-lg text-secondary max-w-2xl mx-auto">
                Fondasi yang menjadi pedoman kami dalam setiap langkah membangun bisnis dan menciptakan dampak.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Integritas --}}
            <div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/30 text-center hover-lift group reveal delay-100">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-6 group-hover:bg-primary/20 transition-colors">
                    <span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 1;">shield</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background font-bold mb-3">Integritas</h3>
                <p class="font-body text-body-md text-secondary">Kejujuran dan transparansi menjadi landasan utama dalam setiap keputusan bisnis kami.</p>
            </div>

            {{-- Inovasi --}}
            <div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/30 text-center hover-lift group reveal delay-200">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-6 group-hover:bg-primary/20 transition-colors">
                    <span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 1;">lightbulb</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background font-bold mb-3">Inovasi</h3>
                <p class="font-body text-body-md text-secondary">Terus berinovasi dan beradaptasi dengan perkembangan teknologi dan pasar global.</p>
            </div>

            {{-- Kolaborasi --}}
            <div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/30 text-center hover-lift group reveal delay-300">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-6 group-hover:bg-primary/20 transition-colors">
                    <span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 1;">handshake</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background font-bold mb-3">Kolaborasi</h3>
                <p class="font-body text-body-md text-secondary">Membangun sinergi dan kerjasama yang saling menguntungkan dengan seluruh mitra.</p>
            </div>

            {{-- Keberlanjutan --}}
            <div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/30 text-center hover-lift group reveal delay-400">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-6 group-hover:bg-primary/20 transition-colors">
                    <span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 1;">eco</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-background font-bold mb-3">Keberlanjutan</h3>
                <p class="font-body text-body-md text-secondary">Bertanggung jawab terhadap lingkungan dan masyarakat untuk pertumbuhan jangka panjang.</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     KEPEMIMPINAN
     ============================================ --}}
<section class="py-section-lg bg-inverse-surface text-inverse-on-surface">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="text-center mb-16 reveal">
            <h2 class="font-display text-headline-xl text-on-primary mb-4">
                TIM <span class="text-gradient">KEPEMIMPINAN</span>
            </h2>
            <div class="section-divider mx-auto mb-6"></div>
            <p class="font-body text-body-lg text-surface-variant max-w-2xl mx-auto">
                Dipimpin oleh profesional berpengalaman yang berkomitmen untuk membawa Lasuarindo Group ke puncak kesuksesan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-4xl mx-auto">
            {{-- Founder / CEO --}}
            <div class="reveal delay-100">
                <div class="relative mb-8 group">
                    <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface to-transparent z-10 rounded-2xl opacity-0 group-hover:opacity-60 transition-opacity"></div>
                    <img src="{{ asset('images/pendiri.png') }}"
                         alt="Pendiri Lasuarindo Group"
                         class="w-full h-[400px] object-cover object-top rounded-2xl shadow-xl" />
                </div>
                <div class="text-center">
                    <h3 class="font-heading text-headline-lg text-on-primary font-bold mb-1">Founder & CEO</h3>
                    <p class="font-heading text-body-lg text-primary-fixed-dim font-semibold mb-4">PT Lasuarindo Group</p>
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <span class="text-primary text-2xl font-display">"</span>
                        <p class="font-body text-body-md text-surface-variant italic">
                            Membangun bisnis bukan hanya soal profit, tapi soal dampak yang kita tinggalkan untuk generasi berikutnya.
                        </p>
                        <span class="text-primary text-2xl font-display">"</span>
                    </div>
                </div>
            </div>

            {{-- Komisaris --}}
            <div class="reveal delay-200">
                <div class="relative mb-8 group">
                    <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface to-transparent z-10 rounded-2xl opacity-0 group-hover:opacity-60 transition-opacity"></div>
                    <img src="{{ asset('images/komisaris.png') }}"
                         alt="Komisaris Lasuarindo Group"
                         class="w-full h-[400px] object-cover object-top rounded-2xl shadow-xl" />
                </div>
                <div class="text-center">
                    <h3 class="font-heading text-headline-lg text-on-primary font-bold mb-1">Komisaris</h3>
                    <p class="font-heading text-body-lg text-primary-fixed-dim font-semibold mb-4">PT Lasuarindo Group</p>
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <span class="text-primary text-2xl font-display">"</span>
                        <p class="font-body text-body-md text-surface-variant italic">
                            Dengan integritas dan kolaborasi, kita menciptakan ekosistem bisnis yang kokoh dan berdampak.
                        </p>
                        <span class="text-primary text-2xl font-display">"</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     STATISTIK
     ============================================ --}}
<section class="py-section-lg bg-surface">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center reveal delay-100">
                <div class="stat-number" data-counter="2024" data-prefix="">0</div>
                <p class="font-heading text-body-md text-secondary mt-2 uppercase tracking-wide">Tahun Berdiri</p>
            </div>
            <div class="text-center reveal delay-200">
                <div class="stat-number" data-counter="7" data-suffix="+">0</div>
                <p class="font-heading text-body-md text-secondary mt-2 uppercase tracking-wide">Sektor Bisnis</p>
            </div>
            <div class="text-center reveal delay-300">
                <div class="stat-number" data-counter="15" data-suffix="+">0</div>
                <p class="font-heading text-body-md text-secondary mt-2 uppercase tracking-wide">Proyek Aktif</p>
            </div>
            <div class="text-center reveal delay-400">
                <div class="stat-number" data-counter="50" data-suffix="+">0</div>
                <p class="font-heading text-body-md text-secondary mt-2 uppercase tracking-wide">Tim Profesional</p>
            </div>
        </div>
    </div>
</section>

@endsection
