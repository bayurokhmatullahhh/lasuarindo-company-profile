@extends('layouts.app')

@section('title', 'Kebijakan Privasi — Lasuarindo Group')
@section('meta_description', 'Kebijakan Privasi PT Lasuarindo Group — Informasi lengkap mengenai cara kami mengumpulkan, menggunakan, dan melindungi data pribadi Anda sesuai standar perlindungan data yang berlaku.')

@section('content')

{{-- ============================================
     HERO SECTION
     ============================================ --}}
<section class="relative pt-32 pb-20 lg:pt-44 lg:pb-28 overflow-hidden bg-inverse-surface text-inverse-on-surface">
    {{-- Background Decorative Elements --}}
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 left-0 w-[600px] h-[600px] bg-primary/10 rounded-full blur-[120px] -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-primary/8 rounded-full blur-[100px] translate-x-1/3 translate-y-1/3"></div>
        {{-- Grid Pattern --}}
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 60px 60px;"></div>
    </div>

    <div class="relative z-10 max-w-[1280px] mx-auto px-gutter">
        <div class="max-w-3xl">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 mb-8 animate-fade-in" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}" class="font-body text-body-md text-surface-variant/70 hover:text-primary-fixed-dim transition-colors">Beranda</a>
                <span class="material-symbols-outlined text-surface-variant/40" style="font-size: 18px;">chevron_right</span>
                <span class="font-body text-body-md text-primary-fixed-dim">Kebijakan Privasi</span>
            </nav>

            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-surface-container-low/10 border border-outline-variant/30 rounded-full font-heading text-label-sm text-primary-fixed-dim uppercase tracking-widest backdrop-blur-sm mb-6 animate-fade-in">
                <span class="material-symbols-outlined" style="font-size: 16px;">verified_user</span>
                Perlindungan Data
            </div>

            <h1 class="font-display text-display-lg md:text-[72px] leading-tight text-on-primary mb-6 animate-slide-up">
                KEBIJAKAN <br/>
                <span class="text-gradient">PRIVASI</span>
            </h1>

            <p class="font-body text-body-lg text-surface-variant max-w-xl animate-slide-up" style="animation-delay: 0.2s;">
                Komitmen kami dalam melindungi dan menghormati privasi Anda sebagai bagian dari integritas bisnis kami.
            </p>

            {{-- Last Updated --}}
            <div class="mt-8 flex items-center gap-3 animate-slide-up" style="animation-delay: 0.4s;">
                <span class="material-symbols-outlined text-primary-fixed-dim" style="font-size: 20px;">update</span>
                <span class="font-body text-body-md text-surface-variant/70">Terakhir diperbarui: 12 Agustus 2026</span>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     TABLE OF CONTENTS + CONTENT
     ============================================ --}}
<section class="py-section-lg bg-surface">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-12">

            {{-- Sidebar — Table of Contents --}}
            <aside class="reveal-left">
                <div class="lg:sticky lg:top-28">
                    <h3 class="font-heading text-headline-md text-on-background mb-6">Daftar Isi</h3>
                    <div class="section-divider mb-6"></div>
                    <nav class="flex flex-col gap-1" id="toc-nav">
                        <a href="#pendahuluan" class="toc-link flex items-center gap-3 px-4 py-3 rounded-lg font-body text-body-md text-secondary hover:bg-primary/5 hover:text-primary transition-all">
                            <span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/10 text-primary font-heading text-label-sm font-bold shrink-0">1</span>
                            Pendahuluan
                        </a>
                        <a href="#informasi-dikumpulkan" class="toc-link flex items-center gap-3 px-4 py-3 rounded-lg font-body text-body-md text-secondary hover:bg-primary/5 hover:text-primary transition-all">
                            <span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/10 text-primary font-heading text-label-sm font-bold shrink-0">2</span>
                            Informasi yang Dikumpulkan
                        </a>
                        <a href="#penggunaan-informasi" class="toc-link flex items-center gap-3 px-4 py-3 rounded-lg font-body text-body-md text-secondary hover:bg-primary/5 hover:text-primary transition-all">
                            <span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/10 text-primary font-heading text-label-sm font-bold shrink-0">3</span>
                            Penggunaan Informasi
                        </a>
                        <a href="#perlindungan-data" class="toc-link flex items-center gap-3 px-4 py-3 rounded-lg font-body text-body-md text-secondary hover:bg-primary/5 hover:text-primary transition-all">
                            <span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/10 text-primary font-heading text-label-sm font-bold shrink-0">4</span>
                            Perlindungan Data
                        </a>
                        <a href="#berbagi-data" class="toc-link flex items-center gap-3 px-4 py-3 rounded-lg font-body text-body-md text-secondary hover:bg-primary/5 hover:text-primary transition-all">
                            <span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/10 text-primary font-heading text-label-sm font-bold shrink-0">5</span>
                            Berbagi Data dengan Pihak Ketiga
                        </a>
                        <a href="#cookies" class="toc-link flex items-center gap-3 px-4 py-3 rounded-lg font-body text-body-md text-secondary hover:bg-primary/5 hover:text-primary transition-all">
                            <span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/10 text-primary font-heading text-label-sm font-bold shrink-0">6</span>
                            Cookie & Teknologi Pelacakan
                        </a>
                        <a href="#hak-pengguna" class="toc-link flex items-center gap-3 px-4 py-3 rounded-lg font-body text-body-md text-secondary hover:bg-primary/5 hover:text-primary transition-all">
                            <span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/10 text-primary font-heading text-label-sm font-bold shrink-0">7</span>
                            Hak-Hak Pengguna
                        </a>
                        <a href="#perubahan-kebijakan" class="toc-link flex items-center gap-3 px-4 py-3 rounded-lg font-body text-body-md text-secondary hover:bg-primary/5 hover:text-primary transition-all">
                            <span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/10 text-primary font-heading text-label-sm font-bold shrink-0">8</span>
                            Perubahan Kebijakan
                        </a>
                    </nav>
                </div>
            </aside>

            {{-- Main Content --}}
            <div class="reveal">
                {{-- Section 1: Pendahuluan --}}
                <article id="pendahuluan" class="policy-section mb-16 scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary/10">
                            <span class="material-symbols-outlined text-primary" style="font-size: 28px;">description</span>
                        </div>
                        <h2 class="font-display text-headline-lg text-on-background">Pendahuluan</h2>
                    </div>
                    <div class="border-l-4 border-primary/30 pl-6 mb-6">
                        <p class="font-body text-body-lg text-secondary leading-relaxed">
                            Kebijakan Privasi ini menjelaskan bagaimana <strong class="text-on-background">PT Lasuarindo Group</strong> ("Perusahaan", "kami", atau "kita") mengumpulkan, menggunakan, menyimpan, dan melindungi informasi pribadi Anda saat Anda mengunjungi situs web kami di <a href="https://www.lasuarindo.co.id" target="_blank" class="text-primary hover:underline font-semibold">www.lasuarindo.co.id</a> atau berinteraksi dengan layanan kami.
                        </p>
                    </div>
                    <p class="font-body text-body-md text-secondary leading-relaxed">
                        Sebagai perusahaan bisnis & investasi terpadu yang bergerak di sektor Properti, Investasi, Teknologi, Perdagangan, Kreatif & Media, serta Pariwisata, kami memahami pentingnya menjaga kepercayaan Anda. Kebijakan ini berlaku untuk seluruh unit bisnis dan anak perusahaan dalam lingkup Lasuarindo Group.
                    </p>
                </article>

                <hr class="border-outline-variant/30 mb-16" />

                {{-- Section 2: Informasi yang Dikumpulkan --}}
                <article id="informasi-dikumpulkan" class="policy-section mb-16 scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary/10">
                            <span class="material-symbols-outlined text-primary" style="font-size: 28px;">database</span>
                        </div>
                        <h2 class="font-display text-headline-lg text-on-background">Informasi yang Kami Kumpulkan</h2>
                    </div>
                    <p class="font-body text-body-md text-secondary leading-relaxed mb-6">
                        Kami dapat mengumpulkan dan memproses jenis informasi berikut:
                    </p>

                    {{-- Sub-section Cards --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        {{-- Data Pribadi --}}
                        <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/50 hover-lift">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="material-symbols-outlined text-primary" style="font-size: 22px;">person</span>
                                <h3 class="font-heading text-body-lg font-bold text-on-background">Data Pribadi</h3>
                            </div>
                            <ul class="font-body text-body-md text-secondary space-y-2">
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-primary shrink-0" style="font-size: 18px; margin-top: 3px;">check_circle</span>
                                    Nama lengkap
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-primary shrink-0" style="font-size: 18px; margin-top: 3px;">check_circle</span>
                                    Alamat email
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-primary shrink-0" style="font-size: 18px; margin-top: 3px;">check_circle</span>
                                    Nomor telepon
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-primary shrink-0" style="font-size: 18px; margin-top: 3px;">check_circle</span>
                                    Nama perusahaan / organisasi
                                </li>
                            </ul>
                        </div>

                        {{-- Data Teknis --}}
                        <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/50 hover-lift">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="material-symbols-outlined text-primary" style="font-size: 22px;">devices</span>
                                <h3 class="font-heading text-body-lg font-bold text-on-background">Data Teknis</h3>
                            </div>
                            <ul class="font-body text-body-md text-secondary space-y-2">
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-primary shrink-0" style="font-size: 18px; margin-top: 3px;">check_circle</span>
                                    Alamat IP dan jenis perangkat
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-primary shrink-0" style="font-size: 18px; margin-top: 3px;">check_circle</span>
                                    Jenis browser dan versinya
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-primary shrink-0" style="font-size: 18px; margin-top: 3px;">check_circle</span>
                                    Halaman yang dikunjungi dan waktu akses
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-primary shrink-0" style="font-size: 18px; margin-top: 3px;">check_circle</span>
                                    Data cookie dan identifikasi perangkat
                                </li>
                            </ul>
                        </div>
                    </div>
                </article>

                <hr class="border-outline-variant/30 mb-16" />

                {{-- Section 3: Penggunaan Informasi --}}
                <article id="penggunaan-informasi" class="policy-section mb-16 scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary/10">
                            <span class="material-symbols-outlined text-primary" style="font-size: 28px;">settings_suggest</span>
                        </div>
                        <h2 class="font-display text-headline-lg text-on-background">Penggunaan Informasi</h2>
                    </div>
                    <p class="font-body text-body-md text-secondary leading-relaxed mb-6">
                        Informasi yang kami kumpulkan digunakan untuk tujuan berikut:
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-5 bg-surface-container-lowest rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary shrink-0 mt-0.5" style="font-size: 24px;">handshake</span>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background mb-1">Layanan & Komunikasi</h4>
                                <p class="font-body text-body-md text-secondary">Memproses pertanyaan, permintaan kemitraan, dan memberikan informasi mengenai layanan kami di seluruh sektor bisnis.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 bg-surface-container-lowest rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary shrink-0 mt-0.5" style="font-size: 24px;">insights</span>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background mb-1">Peningkatan Layanan</h4>
                                <p class="font-body text-body-md text-secondary">Menganalisis penggunaan situs web untuk meningkatkan pengalaman pengguna, konten, dan performa platform kami.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 bg-surface-container-lowest rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary shrink-0 mt-0.5" style="font-size: 24px;">gavel</span>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background mb-1">Kepatuhan Hukum</h4>
                                <p class="font-body text-body-md text-secondary">Memenuhi kewajiban hukum, regulasi, dan standar industri yang berlaku di Indonesia, termasuk UU No. 27 Tahun 2022 tentang Perlindungan Data Pribadi (UU PDP).</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 bg-surface-container-lowest rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary shrink-0 mt-0.5" style="font-size: 24px;">security</span>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background mb-1">Keamanan</h4>
                                <p class="font-body text-body-md text-secondary">Mendeteksi, mencegah, dan menangani aktivitas penipuan, penyalahgunaan, atau potensi ancaman keamanan terhadap layanan kami.</p>
                            </div>
                        </div>
                    </div>
                </article>

                <hr class="border-outline-variant/30 mb-16" />

                {{-- Section 4: Perlindungan Data --}}
                <article id="perlindungan-data" class="policy-section mb-16 scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary/10">
                            <span class="material-symbols-outlined text-primary" style="font-size: 28px;">shield</span>
                        </div>
                        <h2 class="font-display text-headline-lg text-on-background">Perlindungan Data</h2>
                    </div>

                    {{-- Highlight Box --}}
                    <div class="bg-gradient-to-r from-primary/5 to-transparent border-l-4 border-primary p-6 rounded-r-xl mb-6">
                        <p class="font-body text-body-lg text-on-background leading-relaxed">
                            Kami berkomitmen menjaga keamanan data Anda dengan menerapkan langkah-langkah teknis dan organisasi yang sesuai dengan standar industri.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center p-6 bg-surface-container-lowest rounded-xl border border-outline-variant/50">
                            <div class="w-14 h-14 flex items-center justify-center rounded-full bg-primary/10 mx-auto mb-4">
                                <span class="material-symbols-outlined text-primary" style="font-size: 28px;">encrypted</span>
                            </div>
                            <h4 class="font-heading text-body-md font-bold text-on-background mb-2">Enkripsi SSL/TLS</h4>
                            <p class="font-body text-body-md text-secondary">Seluruh transmisi data melalui protokol terenkripsi.</p>
                        </div>
                        <div class="text-center p-6 bg-surface-container-lowest rounded-xl border border-outline-variant/50">
                            <div class="w-14 h-14 flex items-center justify-center rounded-full bg-primary/10 mx-auto mb-4">
                                <span class="material-symbols-outlined text-primary" style="font-size: 28px;">lock</span>
                            </div>
                            <h4 class="font-heading text-body-md font-bold text-on-background mb-2">Kontrol Akses</h4>
                            <p class="font-body text-body-md text-secondary">Akses data dibatasi hanya untuk personel yang berwenang.</p>
                        </div>
                        <div class="text-center p-6 bg-surface-container-lowest rounded-xl border border-outline-variant/50">
                            <div class="w-14 h-14 flex items-center justify-center rounded-full bg-primary/10 mx-auto mb-4">
                                <span class="material-symbols-outlined text-primary" style="font-size: 28px;">monitoring</span>
                            </div>
                            <h4 class="font-heading text-body-md font-bold text-on-background mb-2">Audit Berkala</h4>
                            <p class="font-body text-body-md text-secondary">Peninjauan keamanan secara rutin untuk menjaga integritas data.</p>
                        </div>
                    </div>
                </article>

                <hr class="border-outline-variant/30 mb-16" />

                {{-- Section 5: Berbagi Data --}}
                <article id="berbagi-data" class="policy-section mb-16 scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary/10">
                            <span class="material-symbols-outlined text-primary" style="font-size: 28px;">share</span>
                        </div>
                        <h2 class="font-display text-headline-lg text-on-background">Berbagi Data dengan Pihak Ketiga</h2>
                    </div>
                    <p class="font-body text-body-md text-secondary leading-relaxed mb-6">
                        Kami <strong class="text-on-background">tidak menjual</strong> data pribadi Anda kepada pihak ketiga. Namun, kami dapat membagikan informasi Anda dalam keadaan terbatas berikut:
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-5 rounded-xl border border-outline-variant/30 bg-surface-container-lowest">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full bg-primary/10 shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-primary" style="font-size: 20px;">apartment</span>
                            </div>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background mb-1">Afiliasi & Anak Perusahaan</h4>
                                <p class="font-body text-body-md text-secondary">Informasi dapat dibagikan kepada entitas dalam lingkup Lasuarindo Group untuk mendukung operasional bisnis terpadu.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 rounded-xl border border-outline-variant/30 bg-surface-container-lowest">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full bg-primary/10 shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-primary" style="font-size: 20px;">engineering</span>
                            </div>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background mb-1">Penyedia Layanan Terpercaya</h4>
                                <p class="font-body text-body-md text-secondary">Mitra layanan yang membantu kami dalam pengelolaan situs web, analitik, dan komunikasi — seluruhnya terikat perjanjian kerahasiaan.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 rounded-xl border border-outline-variant/30 bg-surface-container-lowest">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full bg-primary/10 shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-primary" style="font-size: 20px;">balance</span>
                            </div>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background mb-1">Kewajiban Hukum</h4>
                                <p class="font-body text-body-md text-secondary">Kami dapat mengungkapkan data jika diwajibkan oleh hukum, proses hukum, atau permintaan pemerintah yang berwenang.</p>
                            </div>
                        </div>
                    </div>
                </article>

                <hr class="border-outline-variant/30 mb-16" />

                {{-- Section 6: Cookies --}}
                <article id="cookies" class="policy-section mb-16 scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary/10">
                            <span class="material-symbols-outlined text-primary" style="font-size: 28px;">cookie</span>
                        </div>
                        <h2 class="font-display text-headline-lg text-on-background">Cookie & Teknologi Pelacakan</h2>
                    </div>
                    <p class="font-body text-body-md text-secondary leading-relaxed mb-6">
                        Situs web kami menggunakan cookie dan teknologi pelacakan serupa untuk meningkatkan pengalaman browsing Anda. Berikut jenis cookie yang kami gunakan:
                    </p>

                    {{-- Cookie Table --}}
                    <div class="overflow-x-auto rounded-xl border border-outline-variant/50">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-surface-container-high">
                                    <th class="text-left px-6 py-4 font-heading text-body-md font-bold text-on-background border-b border-outline-variant/30">Jenis Cookie</th>
                                    <th class="text-left px-6 py-4 font-heading text-body-md font-bold text-on-background border-b border-outline-variant/30">Tujuan</th>
                                    <th class="text-left px-6 py-4 font-heading text-body-md font-bold text-on-background border-b border-outline-variant/30">Durasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-outline-variant/20">
                                    <td class="px-6 py-4 font-body text-body-md text-on-background font-semibold">Cookie Esensial</td>
                                    <td class="px-6 py-4 font-body text-body-md text-secondary">Diperlukan untuk fungsionalitas dasar situs web</td>
                                    <td class="px-6 py-4 font-body text-body-md text-secondary">Sesi</td>
                                </tr>
                                <tr class="border-b border-outline-variant/20 bg-surface-container-lowest">
                                    <td class="px-6 py-4 font-body text-body-md text-on-background font-semibold">Cookie Analitik</td>
                                    <td class="px-6 py-4 font-body text-body-md text-secondary">Membantu kami memahami interaksi pengunjung</td>
                                    <td class="px-6 py-4 font-body text-body-md text-secondary">1 tahun</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-body text-body-md text-on-background font-semibold">Cookie Preferensi</td>
                                    <td class="px-6 py-4 font-body text-body-md text-secondary">Menyimpan pengaturan bahasa dan tampilan</td>
                                    <td class="px-6 py-4 font-body text-body-md text-secondary">6 bulan</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="font-body text-body-md text-secondary leading-relaxed mt-6">
                        Anda dapat mengatur preferensi cookie melalui pengaturan browser Anda. Perlu diketahui bahwa menonaktifkan cookie tertentu dapat memengaruhi fungsionalitas situs web.
                    </p>
                </article>

                <hr class="border-outline-variant/30 mb-16" />

                {{-- Section 7: Hak Pengguna --}}
                <article id="hak-pengguna" class="policy-section mb-16 scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary/10">
                            <span class="material-symbols-outlined text-primary" style="font-size: 28px;">admin_panel_settings</span>
                        </div>
                        <h2 class="font-display text-headline-lg text-on-background">Hak-Hak Pengguna</h2>
                    </div>
                    <p class="font-body text-body-md text-secondary leading-relaxed mb-6">
                        Sesuai dengan UU No. 27 Tahun 2022 tentang Perlindungan Data Pribadi (UU PDP), Anda memiliki hak-hak berikut atas data pribadi Anda:
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 p-4 bg-surface-container-lowest rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary shrink-0 mt-0.5" style="font-size: 22px;">visibility</span>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background">Hak Akses</h4>
                                <p class="font-body text-body-md text-secondary">Meminta salinan data pribadi yang kami simpan.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 bg-surface-container-lowest rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary shrink-0 mt-0.5" style="font-size: 22px;">edit</span>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background">Hak Koreksi</h4>
                                <p class="font-body text-body-md text-secondary">Meminta perbaikan data yang tidak akurat atau tidak lengkap.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 bg-surface-container-lowest rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary shrink-0 mt-0.5" style="font-size: 22px;">delete</span>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background">Hak Penghapusan</h4>
                                <p class="font-body text-body-md text-secondary">Meminta penghapusan data dalam kondisi tertentu.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 bg-surface-container-lowest rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary shrink-0 mt-0.5" style="font-size: 22px;">block</span>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background">Hak Pembatasan</h4>
                                <p class="font-body text-body-md text-secondary">Meminta pembatasan pemrosesan data Anda.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 bg-surface-container-lowest rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary shrink-0 mt-0.5" style="font-size: 22px;">download</span>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background">Hak Portabilitas</h4>
                                <p class="font-body text-body-md text-secondary">Meminta data Anda dalam format yang dapat dibaca mesin.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 bg-surface-container-lowest rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary shrink-0 mt-0.5" style="font-size: 22px;">cancel</span>
                            <div>
                                <h4 class="font-heading text-body-md font-bold text-on-background">Hak Keberatan</h4>
                                <p class="font-body text-body-md text-secondary">Menolak pemrosesan data untuk tujuan tertentu.</p>
                            </div>
                        </div>
                    </div>

                    <p class="font-body text-body-md text-secondary leading-relaxed mt-6">
                        Untuk menggunakan hak-hak Anda, silakan hubungi kami melalui <a href="{{ route('kontak') }}" class="text-primary font-semibold hover:underline">Halaman Kontak</a>. Kami akan merespons permintaan Anda dalam waktu <strong class="text-on-background">14 hari kerja</strong>.
                    </p>
                </article>

                <hr class="border-outline-variant/30 mb-16" />

                {{-- Section 8: Perubahan Kebijakan --}}
                <article id="perubahan-kebijakan" class="policy-section mb-16 scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-primary/10">
                            <span class="material-symbols-outlined text-primary" style="font-size: 28px;">history</span>
                        </div>
                        <h2 class="font-display text-headline-lg text-on-background">Perubahan Kebijakan</h2>
                    </div>
                    <div class="bg-gradient-to-r from-primary/5 to-transparent border-l-4 border-primary p-6 rounded-r-xl">
                        <p class="font-body text-body-md text-secondary leading-relaxed mb-4">
                            Kami berhak memperbarui Kebijakan Privasi ini sewaktu-waktu. Perubahan signifikan akan diberitahukan melalui pemberitahuan yang jelas di situs web kami.
                        </p>
                        <p class="font-body text-body-md text-secondary leading-relaxed">
                            Kami menyarankan Anda untuk meninjau halaman ini secara berkala agar tetap memahami kebijakan terbaru kami. Penggunaan berkelanjutan atas layanan kami setelah perubahan dipublikasikan merupakan bentuk penerimaan Anda terhadap kebijakan yang diperbarui.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

@endsection
