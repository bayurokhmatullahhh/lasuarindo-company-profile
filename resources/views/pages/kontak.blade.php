@extends('layouts.app')

@section('title', 'Hubungi Kami — Lasuarindo Group')
@section('meta_description', 'Hubungi PT Lasuarindo Group untuk kemitraan, investasi, atau kolaborasi bisnis. Alamat kantor, email, telepon, dan formulir kontak.')

@section('content')

{{-- ============================================
     HERO BANNER
     ============================================ --}}
<section class="relative pt-32 pb-20 lg:pt-44 lg:pb-28 bg-inverse-surface text-inverse-on-surface overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-15">
        <img src="{{ asset('images/Header_hero_section_beranda.png') }}"
             alt="Skyline kota modern"
             class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-b from-inverse-surface via-inverse-surface/80 to-inverse-surface"></div>
    </div>
    <div class="relative z-10 max-w-[1280px] mx-auto px-gutter text-center">
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container-low/10 border border-outline-variant/30 rounded-full font-heading text-label-sm text-primary-fixed-dim uppercase tracking-widest backdrop-blur-sm mb-6 animate-fade-in">
            Hubungi Kami
        </div>
        <h1 class="font-display text-headline-xl md:text-display-lg text-on-primary mb-4 animate-slide-up">
            MARI BERGABUNG
DALAM <span class="text-gradient">PERJALANAN INI</span>
        </h1>
        <p class="font-body text-body-lg text-surface-variant max-w-2xl mx-auto animate-slide-up" style="animation-delay: 0.2s;">
            Setiap perjalanan besar dimulai dari satu langkah,<br>
            satu visi, dan satu keberanian untuk tumbuh
            bersama.<br>
            Lasuarindo Group terus membangun ekosistem bisnis yang
            terintegrasi melalui kolaborasi, inovasi, dan semangat
            menciptakan dampak nyata bagi masa depan.
        </p>
    </div>
</section>

{{-- ============================================
     KONTAK INFO & FORM
     ============================================ --}}
<section class="py-section-lg bg-surface">
    <div class="max-w-[1280px] mx-auto px-gutter grid grid-cols-1 lg:grid-cols-2 gap-16">
        {{-- Left: Contact Information --}}
        <div class="reveal-left">
            <h2 class="font-display text-headline-xl text-on-background mb-4">
                INFORMASI <span class="text-primary">KONTAK</span>
            </h2>
            <div class="section-divider mb-8"></div>

            <div class="space-y-8">
                {{-- Alamat --}}
                <div class="flex items-start gap-5 group">
                    <div class="w-14 h-14 shrink-0 rounded-2xl bg-primary/10 flex items-center justify-center group-hover:bg-primary/20 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">location_on</span>
                    </div>
                    <div>
                        <h3 class="font-heading text-headline-md text-on-background font-bold mb-1">Alamat Kantor</h3>
                        <p class="font-body text-body-md text-secondary">
                            Jl. Tamblong No.46, Kb. Pisang, Kec. Sumur Bandung, Kota Bandung, Jawa Barat 40112, Indonesia<br/>
                            <span class="text-secondary/70">Area Kota Bandung</span>
                        </p>
                    </div>
                </div>

                {{-- Email --}}
                <div class="flex items-start gap-5 group">
                    <div class="w-14 h-14 shrink-0 rounded-2xl bg-primary/10 flex items-center justify-center group-hover:bg-primary/20 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">mail</span>
                    </div>
                    <div>
                        <h3 class="font-heading text-headline-md text-on-background font-bold mb-1">Email</h3>
                        <p class="font-body text-body-md text-secondary">
                            <a href="mailto:info@lasuarindo.com" class="hover:text-primary transition-colors">info@lasuarindo.co.id</a><br/>
                            <a href="mailto:partnership@lasuarindo.com" class="hover:text-primary transition-colors text-secondary/70">info@lasuarindo.co.id</a>
                        </p>
                    </div>
                </div>

                {{-- Telepon --}}
                <div class="flex items-start gap-5 group">
                    <div class="w-14 h-14 shrink-0 rounded-2xl bg-primary/10 flex items-center justify-center group-hover:bg-primary/20 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">phone</span>
                    </div>
                    <div>
                        <h3 class="font-heading text-headline-md text-on-background font-bold mb-1">Telepon</h3>
                        <p class="font-body text-body-md text-secondary">
                            <a href="tel:+6221XXXXXXXX" class="hover:text-primary transition-colors">(022) 4204027</a><br/>
                            <span class="text-secondary/70">Senin - Jumat, 09:00 - 17:00 WIB</span>
                        </p>
                    </div>
                </div>

                {{-- Jam Operasional --}}
                <div class="flex items-start gap-5 group">
                    <div class="w-14 h-14 shrink-0 rounded-2xl bg-primary/10 flex items-center justify-center group-hover:bg-primary/20 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">schedule</span>
                    </div>
                    <div>
                        <h3 class="font-heading text-headline-md text-on-background font-bold mb-1">Jam Operasional</h3>
                        <p class="font-body text-body-md text-secondary">
                            Senin - Jumat: 09:00 - 17:00 WIB<br/>
                            <span class="text-secondary/70">Sabtu - Minggu: Tutup</span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Social Links --}}
            <div class="mt-10 pt-8 border-t border-outline-variant/30">
                <h3 class="font-heading text-body-lg font-bold text-on-background mb-4">Ikuti Kami</h3>
                <div class="flex gap-4">
                    <a href="#" class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary hover:bg-primary hover:text-on-primary transition-all" aria-label="Website">
                        <span class="material-symbols-outlined">language</span>
                    </a>
                    <a href="#" class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary hover:bg-primary hover:text-on-primary transition-all" aria-label="Instagram">
                        <span class="material-symbols-outlined">photo_camera</span>
                    </a>
                    <a href="#" class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary hover:bg-primary hover:text-on-primary transition-all" aria-label="LinkedIn">
                        <span class="material-symbols-outlined">work</span>
                    </a>
                    <a href="#" class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary hover:bg-primary hover:text-on-primary transition-all" aria-label="Email">
                        <span class="material-symbols-outlined">mail</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Right: Contact Form --}}
        <div class="reveal-right">
            <div class="bg-surface-container-lowest p-8 lg:p-12 rounded-2xl border border-outline-variant/30 shadow-xl">
                <h2 class="font-display text-headline-lg text-on-background mb-2 font-bold">Kirim Pesan</h2>
                <p class="font-body text-body-md text-secondary mb-8">
                    Isi formulir di bawah ini dan tim kami akan menghubungi Anda dalam waktu 1x24 jam.
                </p>

                <form id="contact-form" class="space-y-6" onsubmit="event.preventDefault(); alert('Terima kasih! Pesan Anda telah dikirim. Tim kami akan segera menghubungi Anda.');">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nama" class="block font-heading text-sm font-semibold text-on-background mb-2 uppercase tracking-wide">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-input" placeholder="Masukkan nama lengkap" required />
                        </div>
                        <div>
                            <label for="email" class="block font-heading text-sm font-semibold text-on-background mb-2 uppercase tracking-wide">Email</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="email@contoh.com" required />
                        </div>
                    </div>

                    <div>
                        <label for="perusahaan" class="block font-heading text-sm font-semibold text-on-background mb-2 uppercase tracking-wide">Perusahaan / Organisasi</label>
                        <input type="text" id="perusahaan" name="perusahaan" class="form-input" placeholder="Nama perusahaan (opsional)" />
                    </div>

                    <div>
                        <label for="subjek" class="block font-heading text-sm font-semibold text-on-background mb-2 uppercase tracking-wide">Subjek</label>
                        <select id="subjek" name="subjek" class="form-input" required>
                            <option value="" disabled selected>Pilih subjek</option>
                            <option value="kemitraan">Kemitraan Strategis</option>
                            <option value="investasi">Hubungan Investor</option>
                            <option value="kolaborasi">Kolaborasi Proyek</option>
                            <option value="teknologi">Layanan Teknologi</option>
                            <option value="umum">Pertanyaan Umum</option>
                        </select>
                    </div>

                    <div>
                        <label for="pesan" class="block font-heading text-sm font-semibold text-on-background mb-2 uppercase tracking-wide">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="5" class="form-input resize-none" placeholder="Tuliskan pesan Anda di sini..." required></textarea>
                    </div>

                    <button type="submit" class="w-full bg-primary text-on-primary font-display font-bold px-8 py-4 rounded-xl hover:bg-primary-container transition-colors shadow-lg hover:shadow-xl flex items-center justify-center gap-2 text-lg">
                        <span class="material-symbols-outlined">send</span>
                        <span>Kirim Pesan</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     MAP SECTION
     ============================================ --}}
<section class="py-section-lg bg-surface-container-low">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="text-center mb-12 reveal">
            <h2 class="font-display text-headline-xl text-on-background mb-4">
                LOKASI <span class="text-primary">KAMI</span>
            </h2>
            <div class="section-divider mx-auto mb-6"></div>
        </div>

        <div class="rounded-2xl overflow-hidden shadow-xl border border-outline-variant/30 reveal">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.7983637172087!2d107.6119859!3d-6.9189088!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6302dc3a29b%3A0x6002fef9a8f27807!2sJl.%20Tamblong%20No.46%2C%20Kb.%20Pisang%2C%20Kec.%20Sumur%20Bandung%2C%20Kota%20Bandung%2C%20Jawa%20Barat%2040112!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Lokasi Kantor Lasuarindo Group"
                class="w-full">
            </iframe>
        </div>
    </div>
</section>

{{-- ============================================
     PARTNERSHIP CTA
     ============================================ --}}
<section class="py-section-lg bg-inverse-surface text-inverse-on-surface">
    <div class="max-w-[1280px] mx-auto px-gutter">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="card-glass p-8 rounded-2xl text-center hover-lift reveal delay-100">
                <div class="w-16 h-16 rounded-2xl bg-primary/20 flex items-center justify-center mx-auto mb-6">
                    <span class="material-symbols-outlined text-primary-fixed-dim text-4xl" style="font-variation-settings: 'FILL' 1;">handshake</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-primary font-bold mb-3">Kemitraan Strategis</h3>
                <p class="font-body text-body-md text-surface-variant">
                    Bangun kolaborasi yang saling menguntungkan dan menciptakan dampak nyata bersama kami.
                </p>
            </div>
            <div class="card-glass p-8 rounded-2xl text-center hover-lift reveal delay-200">
                <div class="w-16 h-16 rounded-2xl bg-primary/20 flex items-center justify-center mx-auto mb-6">
                    <span class="material-symbols-outlined text-primary-fixed-dim text-4xl" style="font-variation-settings: 'FILL' 1;">trending_up</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-primary font-bold mb-3">Hubungan Investor</h3>
                <p class="font-body text-body-md text-surface-variant">
                    Investasikan di ekosistem bisnis yang terintegrasi dan terus berkembang.
                </p>
            </div>
            <div class="card-glass p-8 rounded-2xl text-center hover-lift reveal delay-300">
                <div class="w-16 h-16 rounded-2xl bg-primary/20 flex items-center justify-center mx-auto mb-6">
                    <span class="material-symbols-outlined text-primary-fixed-dim text-4xl" style="font-variation-settings: 'FILL' 1;">group_add</span>
                </div>
                <h3 class="font-heading text-headline-md text-on-primary font-bold mb-3">Kolaborasi</h3>
                <p class="font-body text-body-md text-surface-variant">
                    Bergabunglah dengan komunitas profesional dan kreatif kami untuk proyek berdampak.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

@section('footer')
{{-- Footer Khusus Kontak Page (Desain Minimal) --}}
<footer class="bg-[#121212] text-white w-full pt-16 pb-12 border-t border-white/5">
    <div class="max-w-[1280px] mx-auto px-gutter flex flex-col lg:flex-row justify-between items-start gap-8 lg:gap-4">
        {{-- Brand & Tagline --}}
        <div class="flex flex-col gap-4 max-w-[320px] w-full text-center lg:text-left items-center lg:items-start">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 font-display text-2xl font-bold text-white hover:opacity-80 transition-opacity shrink-0">
                <img src="{{ asset('images/logoHD-rmv.png') }}" alt="PT. LASUARINDO Logo" class="h-8 w-auto object-contain">
                <span class="tracking-wider uppercase">LASUARINDO</span>
            </a>
            <p class="font-body text-sm text-white/50 leading-relaxed max-w-[280px]">
                Membangun Bisnis, Menciptakan Dampak. Sebuah ekosistem teknologi kreatif dan gaya hidup.
            </p>
        </div>

        {{-- Legal / Footer Links --}}
        <div class="flex flex-wrap justify-center lg:justify-start gap-x-8 gap-y-4 lg:pt-2 w-full lg:w-auto">
            <a href="{{ route('kebijakan-privasi') }}" class="font-heading text-sm font-semibold text-white/50 hover:text-white transition-colors">Kebijakan Privasi</a>
            <a href="#" class="font-heading text-sm font-semibold text-white/50 hover:text-white transition-colors">Ketentuan Layanan</a>
            <a href="{{ route('kontak') }}" class="font-heading text-sm font-semibold text-white/50 hover:text-white transition-colors">Hubungan Investor</a>
            <a href="{{ route('kontak') }}" class="font-heading text-sm font-semibold text-white/50 hover:text-white transition-colors">Kantor Global</a>
        </div>

        {{-- Copyright --}}
        <div class="font-body text-sm text-white/40 text-center lg:text-right shrink-0 lg:self-end lg:pb-1 w-full lg:w-auto mt-4 lg:mt-0">
            &copy; {{ date('Y') }} PT Lasuarindo Group.
        </div>
    </div>
</footer>
@endsection
