@extends('layouts.app')

@section('title', 'Tentang Kami — Lasuarindo Group')
@section('meta_description', 'Pelajari lebih lanjut tentang PT Lasuarindo Group — visi, misi, nilai-nilai perusahaan, dan tim kepemimpinan di balik ekosistem bisnis terpadu kami.')

@section('content')

{{-- ============================================
     SIAPA KAMI
     ============================================ --}}
<section class="py-section-lg bg-surface">
    <div class="max-w-[1280px] mx-auto px-gutter grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        {{-- Content Left --}}
        <div class="reveal-left order-2 lg:order-1">
            <h1 class="font-display text-display-lg text-on-background mb-6 leading-tight">
                SIAPA<br/>
                <span class="text-primary">KAMI</span>
            </h1>
            <p class="font-body text-body-lg text-secondary mb-5">
                <strong class="text-on-background">PT Lasuarindo Group</strong> adalah perusahaan bisnis dan investasi terpadu yang
                bergerak di berbagai sektor strategis sebagai tulang punggung ekosistem bisnisnya.
            </p>
            <p class="font-body text-body-md text-secondary mb-5">
                Sejak 2023, kami terus berinovasi, membentuk visi yang kuat, serta membangun ekosistem bisnis
                yang inovatif, berkelanjutan, dan berorientasi pada dampak nyata. Bersama mitra strategis
                terkuat, kami membentuk masa depan yang lebih baik, lebih bijak, dan lebih bermakna bagi
                masyarakat luas.
            </p>
            <p class="font-body text-body-md text-secondary">
                Kami percaya bahwa kolaborasi, integritas, dan inovasi adalah kunci utama dalam membangun
                bisnis yang tidak hanya menguntungkan, tetapi juga membawa perubahan nyata untuk masa depan
                yang lebih baik.
            </p>
        </div>

        {{-- Image Right --}}
        <div class="reveal-right order-1 lg:order-2 relative">
            <div class="rounded-2xl overflow-hidden shadow-2xl img-zoom">
                <img src="{{ asset('images/tentang_kami.png') }}"
                     alt="Tim Lasuarindo Group dalam meeting strategis"
                     class="w-full h-[420px] lg:h-[520px] object-cover" />
            </div>
            {{-- Stats overlay --}}
            <div class="absolute bottom-6 left-6 right-6 grid grid-cols-3 gap-3">
                <div class="bg-white/90 backdrop-blur-sm rounded-xl p-3 text-center shadow-lg">
                    <div class="font-display font-bold text-xl text-primary">2023</div>
                    <div class="font-heading text-xs text-secondary uppercase tracking-wide">Berdiri</div>
                </div>
                <div class="bg-white/90 backdrop-blur-sm rounded-xl p-3 text-center shadow-lg">
                    <div class="font-display font-bold text-xl text-primary">7+</div>
                    <div class="font-heading text-xs text-secondary uppercase tracking-wide">Sektor</div>
                </div>
                <div class="bg-white/90 backdrop-blur-sm rounded-xl p-3 text-center shadow-lg">
                    <div class="font-display font-bold text-xl text-primary">50+</div>
                    <div class="font-heading text-xs text-secondary uppercase tracking-wide">Tim</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     NILAI KAMI
     ============================================ --}}
<section class="py-section-lg bg-surface-container-low">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="text-center mb-4 reveal">
            <h2 class="font-display text-headline-xl text-on-background mb-2">
                NILAI <span class="text-primary">KAMI</span>
            </h2>
            <div class="section-divider mx-auto mb-4"></div>
            <p class="font-body text-body-md text-secondary max-w-xl mx-auto">
                Fondasi yang menjadi pedoman kami dalam setiap langkah membangun bisnis dan menciptakan dampak.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mt-12">
            {{-- Integritas --}}
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 text-center hover-lift group reveal delay-100 flex flex-col items-center">
                <div class="w-14 h-14 rounded-xl border-2 border-primary/30 flex items-center justify-center mb-4 group-hover:border-primary group-hover:bg-primary/5 transition-all">
                    <span class="material-symbols-outlined text-primary text-3xl">shield</span>
                </div>
                <h3 class="font-heading text-sm text-on-background font-bold mb-2">Integritas</h3>
                <p class="font-body text-xs text-secondary leading-relaxed">Kejujuran dan transparansi menjadi landasan utama dalam setiap keputusan bisnis kami.</p>
            </div>

            {{-- Inovasi --}}
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 text-center hover-lift group reveal delay-150 flex flex-col items-center">
                <div class="w-14 h-14 rounded-xl border-2 border-primary/30 flex items-center justify-center mb-4 group-hover:border-primary group-hover:bg-primary/5 transition-all">
                    <span class="material-symbols-outlined text-primary text-3xl">lightbulb</span>
                </div>
                <h3 class="font-heading text-sm text-on-background font-bold mb-2">Inovasi</h3>
                <p class="font-body text-xs text-secondary leading-relaxed">Terus berinovasi dan beradaptasi dengan perkembangan teknologi dan pasar global.</p>
            </div>

            {{-- Kolaborasi --}}
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 text-center hover-lift group reveal delay-200 flex flex-col items-center">
                <div class="w-14 h-14 rounded-xl border-2 border-primary/30 flex items-center justify-center mb-4 group-hover:border-primary group-hover:bg-primary/5 transition-all">
                    <span class="material-symbols-outlined text-primary text-3xl">group</span>
                </div>
                <h3 class="font-heading text-sm text-on-background font-bold mb-2">Kolaborasi</h3>
                <p class="font-body text-xs text-secondary leading-relaxed">Membangun sinergi dan kerjasama yang saling menguntungkan dengan seluruh mitra.</p>
            </div>

            {{-- Keunggulan --}}
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 text-center hover-lift group reveal delay-250 flex flex-col items-center">
                <div class="w-14 h-14 rounded-xl border-2 border-primary/30 flex items-center justify-center mb-4 group-hover:border-primary group-hover:bg-primary/5 transition-all">
                    <span class="material-symbols-outlined text-primary text-3xl">workspace_premium</span>
                </div>
                <h3 class="font-heading text-sm text-on-background font-bold mb-2">Keunggulan</h3>
                <p class="font-body text-xs text-secondary leading-relaxed">Menghadirkan standar kualitas tertinggi dalam setiap produk dan layanan kami.</p>
            </div>

            {{-- Kepuasan Pelanggan --}}
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 text-center hover-lift group reveal delay-300 flex flex-col items-center">
                <div class="w-14 h-14 rounded-xl border-2 border-primary/30 flex items-center justify-center mb-4 group-hover:border-primary group-hover:bg-primary/5 transition-all">
                    <span class="material-symbols-outlined text-primary text-3xl">sentiment_very_satisfied</span>
                </div>
                <h3 class="font-heading text-sm text-on-background font-bold mb-2">Kepuasan Pelanggan</h3>
                <p class="font-body text-xs text-secondary leading-relaxed">Menempatkan kepuasan pelanggan sebagai prioritas utama dalam operasional kami.</p>
            </div>

            {{-- Keberlanjutan --}}
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 text-center hover-lift group reveal delay-350 flex flex-col items-center">
                <div class="w-14 h-14 rounded-xl border-2 border-primary/30 flex items-center justify-center mb-4 group-hover:border-primary group-hover:bg-primary/5 transition-all">
                    <span class="material-symbols-outlined text-primary text-3xl">eco</span>
                </div>
                <h3 class="font-heading text-sm text-on-background font-bold mb-2">Keberlanjutan</h3>
                <p class="font-body text-xs text-secondary leading-relaxed">Bertanggung jawab terhadap lingkungan dan masyarakat untuk pertumbuhan jangka panjang.</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     NILAI KAMI, KEKUATAN KAMI
     ============================================ --}}
<section class="py-section-lg bg-surface relative overflow-hidden">
    <div class="max-w-[1280px] mx-auto px-gutter text-center reveal">
        <span class="text-primary font-display font-bold" style="font-size:5rem;line-height:1;display:block;margin-bottom:2rem;opacity:0.15;">&ldquo;</span>
<h2 class="font-display text-headline-xl text-on-background mb-4">
    NILAI KAMI, <span class="text-primary">KEKUATAN KAMI</span>
</h2>
        <div class="section-divider mx-auto mb-6"></div>
        <p class="font-body text-body-lg text-secondary max-w-3xl mx-auto leading-relaxed">
            Nilai-nilai inilah yang mendorong kami untuk terus berkembang, berinovasi, dan menciptakan dampak
            yang sesungguhnya &mdash; tidak hanya untuk bisnis kami, tetapi juga untuk masyarakat luas dan generasi
            yang akan datang.
        </p>
        <span class="text-primary font-display font-bold" style="font-size:5rem;line-height:1;display:block;margin-top:-1rem;opacity:0.15;">&rdquo;</span>
    </div>
</section>

{{-- ============================================
     PESAN PENDIRI
     ============================================ --}}
<section class="py-section-lg bg-surface-container-low">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Foto Pendiri --}}
            <div class="reveal-left">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('images/pendiri.png') }}"
                         alt="Pendiri Lasuarindo Group"
                         class="w-full h-[520px] object-cover object-top" />
                </div>
            </div>

            {{-- Pesan Pendiri Content --}}
            <div class="reveal-right">
                <h2 class="font-display text-display-md text-on-background mb-2 leading-tight">
                    PESAN<br/>
                    <span class="text-primary">PENDIRI</span>
                </h2>
                <div class="section-divider mb-8"></div>

                <div class="relative">
                    <span class="text-primary font-display font-bold absolute -top-4 -left-2"
                          style="font-size:4rem;line-height:1;opacity:0.9;">&ldquo;</span>
                    <div class="pl-8 pt-4">
                        <p class="font-body text-body-lg text-on-background font-semibold italic mb-6 leading-relaxed">
                            &ldquo;Itu bukan tentang angka, melainkan tentang makna yang kita bangun, memberi dampak,
                            dan meninggalkan warisan. Setiap langkah yang kita ambil adalah investasi bagi
                            generasi yang akan datang.&rdquo;
                        </p>
                        <p class="font-body text-body-md text-secondary mb-4 leading-relaxed">
                            Bagi saya, mendirikan Lasuarindo Group bukan sekadar membangun bisnis &mdash; ini adalah
                            perjalanan membangun ekosistem yang bermakna, tempat setiap individu bisa tumbuh
                            dan memberikan kontribusi terbaik mereka.
                        </p>
                        <p class="font-body text-body-md text-secondary mb-6 leading-relaxed">
                            Saya percaya bahwa bisnis yang hebat dimulai dari nilai yang kuat &mdash; integritas,
                            kolaborasi, dan semangat untuk terus berinovasi demi kebaikan yang lebih besar.
                            Dengan tim yang luar biasa dan visi yang jelas, kami siap membawa Lasuarindo
                            Group ke level yang lebih tinggi dan berdampak lebih luas.
                        </p>
                    </div>
                </div>

                <div class="pl-8 mt-2">
                    <p class="font-heading text-headline-md text-on-background font-bold">Ryan Dharmik</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-primary font-heading text-sm font-semibold">Founder &amp; CEO</span>
                        <span class="text-outline-variant">&bull;</span>
                        <div class="flex gap-1">
                            <span class="text-primary text-sm">&#9733;</span>
                            <span class="text-primary text-sm">&#9733;</span>
                            <span class="text-primary text-sm">&#9733;</span>
                            <span class="text-primary text-sm">&#9733;</span>
                            <span class="text-primary text-sm">&#9733;</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     PESAN KOMISARIS
     ============================================ --}}
<section class="py-section-lg bg-surface">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Pesan Komisaris Content --}}
            <div class="reveal-left order-2 lg:order-1">
                <h2 class="font-display text-display-md text-on-background mb-2 leading-tight">
                    PESAN<br/>
                    <span class="text-primary">KOMISARIS</span>
                </h2>
                <div class="section-divider mb-8"></div>

                <div class="relative">
                    <span class="text-primary font-display font-bold absolute -top-4 -left-2"
                          style="font-size:4rem;line-height:1;opacity:0.9;">&ldquo;</span>
                    <div class="pl-8 pt-4">
                        <p class="font-body text-body-lg text-on-background font-semibold italic mb-6 leading-relaxed">
                            &ldquo;Kepercayaan adalah fondasi dari segalanya. Tanpa integritas yang kuat dan
                            komitmen yang tulus, bisnis apapun hanya akan menjadi gedung tanpa pondasi
                            yang mudah goyah oleh tantangan zaman.&rdquo;
                        </p>
                        <p class="font-body text-body-md text-secondary mb-4 leading-relaxed">
                            Sebagai Komisaris Lasuarindo Group, saya melihat potensi yang luar biasa dalam
                            setiap langkah yang kami ambil bersama. Ini bukan hanya tentang membangun
                            perusahaan &mdash; ini tentang <span class="text-primary font-semibold">membangun warisan</span>,
                            tentang <span class="text-primary font-semibold">menciptakan ekosistem</span> yang
                            benar-benar memberikan dampak.
                        </p>
                        <p class="font-body text-body-md text-secondary mb-4 leading-relaxed">
                            Saya bangga menyaksikan pertumbuhan tim dan komitmen kami terhadap nilai-nilai yang
                            telah kami bangun bersama. Dengan <span class="text-primary font-semibold">kepemimpinan yang visioner</span>
                            dan <span class="text-primary font-semibold">tim yang berdedikasi</span>, saya yakin
                            Lasuarindo Group akan terus berkembang dan memberikan kontribusi nyata.
                        </p>
                        <p class="font-body text-body-md text-secondary mb-6 leading-relaxed">
                            Bersama, kita wujudkan masa depan yang lebih cerah dan bermakna untuk seluruh
                            pemangku kepentingan kami.
                        </p>
                    </div>
                </div>

                <div class="pl-8 mt-2">
                    <p class="font-heading text-headline-md text-on-background font-bold">Hartini,</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-primary font-heading text-sm font-semibold">Komisaris</span>
                        <span class="text-outline-variant">&bull;</span>
                        <div class="flex gap-1">
                            <span class="text-primary text-sm">&#9733;</span>
                            <span class="text-primary text-sm">&#9733;</span>
                            <span class="text-primary text-sm">&#9733;</span>
                            <span class="text-primary text-sm">&#9733;</span>
                            <span class="text-primary text-sm">&#9733;</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Foto Komisaris --}}
            <div class="reveal-right order-1 lg:order-2">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('images/komisaris.png') }}"
                         alt="Komisaris Lasuarindo Group"
                         class="w-full h-[520px] object-cover object-top" />
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     JARINGAN STRATEGIS & KOLABORASI
     Letakkan section ini SETELAH section "PESAN KOMISARIS"
     dan SEBELUM @endsection (yaitu tepat di atas footer)
     ============================================ --}}
<section class="py-10 bg-surface-container-low border-y border-outline-variant/20">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="text-center mb-8 reveal">
            <span class="font-heading text-label-sm text-secondary tracking-widest uppercase">
                Jaringan Strategis &amp; Kolaborasi
            </span>
        </div>

        <div class="flex flex-wrap items-center justify-center" style="gap: 3rem;">
            {{-- KADIN --}}
            <div class="flex items-center reveal delay-100" style="gap: 0.75rem;">
                <span class="material-symbols-outlined text-secondary" style="font-size: 1.75rem;">account_balance</span>
                <span class="font-heading text-lg font-bold text-on-background">KADIN</span>
            </div>

            {{-- BPD HIPMI --}}
            <div class="flex items-center reveal delay-200" style="gap: 0.75rem;">
                <span class="material-symbols-outlined text-secondary" style="font-size: 1.75rem;">handshake</span>
                <span class="font-heading text-lg font-bold text-on-background">BPD HIPMI</span>
            </div>

            {{-- ARDIN Jawa Barat --}}
            <div class="flex items-center reveal delay-300" style="gap: 0.75rem;">
                <span class="material-symbols-outlined text-secondary" style="font-size: 1.75rem;">apartment</span>
                <span class="font-heading text-lg font-bold text-on-background">ARDIN Jawa Barat</span>
            </div>
        </div>
    </div>
</section>

@endsection
