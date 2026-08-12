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
            <h1 class="font-display text-display-lg text-on-background mb-8 leading-tight">
                SIAPA<br/>
                <span class="text-primary">KAMI</span>
            </h1>
            <div class="border-l-4 border-primary/30 pl-6">
                <p class="font-body text-body-lg text-secondary mb-5 leading-relaxed">
                    <strong class="text-on-background">Lasuarindo Group</strong> adalah perusahaan terintegrasi yang
                    bergerak di berbagai sektor strategis.
                </p>
                <p class="font-body text-body-md text-secondary leading-relaxed">
                    Sejak 2013, kami tumbuh dengan komitmen kuat untuk
                    menciptakan nilai berkelanjutan, memberikan solusi
                    terbaik, dan memberi dampak positif bagi masyarakat.
                </p>
            </div>
        </div>

        {{-- Image Right with Curved Corner & Feature Overlay --}}
        <div class="reveal-right order-1 lg:order-2">
            <div class="overflow-hidden shadow-2xl relative" style="border-top-right-radius: 120px; border-top-left-radius: 16px; border-bottom-left-radius: 16px; border-bottom-right-radius: 16px; background: #171717;">
                <img src="{{ asset('images/tentang_kami.png') }}"
                     alt="Tim Lasuarindo Group dalam meeting strategis"
                     class="w-full object-cover" style="height: 520px;" />

                {{-- Bottom Feature Overlay --}}
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.82); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; text-align: center;">
                        <div>
                            <span class="material-symbols-outlined" style="color: #b12600; font-size: 20px; display: block; margin-bottom: 4px;">settings_suggest</span>
                            <div style="font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 0.05em; line-height: 1.3;">BISNIS<br>TERINTEGRASI</div>
                            <div style="font-family: 'Inter', sans-serif; font-size: 10px; color: #9ca3af; margin-top: 4px; line-height: 1.3;">Satu visi, berbagai solusi.</div>
                        </div>
                        <div>
                            <span class="material-symbols-outlined" style="color: #b12600; font-size: 20px; display: block; margin-bottom: 4px;">trending_up</span>
                            <div style="font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 0.05em; line-height: 1.3;">SEKTOR<br>STRATEGIS</div>
                            <div style="font-family: 'Inter', sans-serif; font-size: 10px; color: #9ca3af; margin-top: 4px; line-height: 1.3;">Fokus pada sektor yang bertumbuh.</div>
                        </div>
                        <div>
                            <span class="material-symbols-outlined" style="color: #b12600; font-size: 20px; display: block; margin-bottom: 4px;">rocket_launch</span>
                            <div style="font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 0.05em; line-height: 1.3;">BERBASIS<br>INOVASI</div>
                            <div style="font-family: 'Inter', sans-serif; font-size: 10px; color: #9ca3af; margin-top: 4px; line-height: 1.3;">Inovasi untuk dampak nyata.</div>
                        </div>
                        <div>
                            <span class="material-symbols-outlined" style="color: #b12600; font-size: 20px; display: block; margin-bottom: 4px;">volunteer_activism</span>
                            <div style="font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 0.05em; line-height: 1.3;">DAMPAK<br>POSITIF</div>
                            <div style="font-family: 'Inter', sans-serif; font-size: 10px; color: #9ca3af; margin-top: 4px; line-height: 1.3;">Manfaat bagi masyarakat.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     NILAI KAMI
     ============================================ --}}
<section style="padding: 80px 0; background: #f3f3f4;">
    <div style="max-width: 1280px; margin: 0 auto; padding: 0 24px;">
        <div style="text-align: center; margin-bottom: 48px;" class="reveal">
            <h2 style="font-family: 'Montserrat', sans-serif; font-size: 48px; font-weight: 700; color: #1a1c1c; margin-bottom: 16px; line-height: 1.2;">
                NILAI <span style="color: #b12600;">KAMI</span>
            </h2>
            <p style="font-family: 'Montserrat', sans-serif; font-size: 14px; color: #5f5e5e; letter-spacing: 0.05em; text-transform: uppercase; line-height: 1.6;">
                PRINSIP YANG MEMANDU KAMI.<br>
                <strong style="color: #b12600;">NILAI-NILAI YANG MENDORONG KAMI.</strong>
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 16px;">
            {{-- Integritas --}}
            <div class="reveal delay-100" style="background: #ffffff; padding: 24px 20px; border-radius: 16px; border: 1px solid rgba(228, 190, 181, 0.3); text-align: center; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: default;">
                <div style="width: 48px; height: 48px; border-radius: 12px; border: 2px solid rgba(177, 38, 0, 0.3); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                    <span class="material-symbols-outlined" style="color: #b12600; font-size: 24px;">shield</span>
                </div>
                <p style="font-family: 'Inter', sans-serif; font-size: 12px; color: #5f5e5e; line-height: 1.6;">Menjunjung tinggi kejujuran, transparansi, dan etika dalam setiap tindakan dan keputusan.</p>
            </div>

            {{-- Inovasi --}}
            <div class="reveal delay-150" style="background: #ffffff; padding: 24px 20px; border-radius: 16px; border: 1px solid rgba(228, 190, 181, 0.3); text-align: center; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: default;">
                <div style="width: 48px; height: 48px; border-radius: 12px; border: 2px solid rgba(177, 38, 0, 0.3); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                    <span class="material-symbols-outlined" style="color: #b12600; font-size: 24px;">lightbulb</span>
                </div>
                <p style="font-family: 'Inter', sans-serif; font-size: 12px; color: #5f5e5e; line-height: 1.6;">Kami terus berinovasi dan beradaptasi untuk menciptakan solusi yang relevan dan bernilai.</p>
            </div>

            {{-- Kolaborasi --}}
            <div class="reveal delay-200" style="background: #ffffff; padding: 24px 20px; border-radius: 16px; border: 1px solid rgba(228, 190, 181, 0.3); text-align: center; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: default;">
                <div style="width: 48px; height: 48px; border-radius: 12px; border: 2px solid rgba(177, 38, 0, 0.3); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                    <span class="material-symbols-outlined" style="color: #b12600; font-size: 24px;">group</span>
                </div>
                <p style="font-family: 'Inter', sans-serif; font-size: 12px; color: #5f5e5e; line-height: 1.6;">Kami percaya bahwa kolaborasi yang kuat menciptakan hasil yang lebih besar dan berkelanjutan.</p>
            </div>

            {{-- Keunggulan --}}
            <div class="reveal delay-250" style="background: #ffffff; padding: 24px 20px; border-radius: 16px; border: 1px solid rgba(228, 190, 181, 0.3); text-align: center; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: default;">
                <div style="width: 48px; height: 48px; border-radius: 12px; border: 2px solid rgba(177, 38, 0, 0.3); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                    <span class="material-symbols-outlined" style="color: #b12600; font-size: 24px;">workspace_premium</span>
                </div>
                <p style="font-family: 'Inter', sans-serif; font-size: 12px; color: #5f5e5e; line-height: 1.6;">Kami berkomitmen memberikan kualitas terbaik dan terus mendorong diri untuk melampaui standar.</p>
            </div>

            {{-- Kepuasan Pelanggan --}}
            <div class="reveal delay-300" style="background: #ffffff; padding: 24px 20px; border-radius: 16px; border: 1px solid rgba(228, 190, 181, 0.3); text-align: center; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: default;">
                <div style="width: 48px; height: 48px; border-radius: 12px; border: 2px solid rgba(177, 38, 0, 0.3); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                    <span class="material-symbols-outlined" style="color: #b12600; font-size: 24px;">favorite</span>
                </div>
                <p style="font-family: 'Inter', sans-serif; font-size: 12px; color: #5f5e5e; line-height: 1.6;">Kami berfokus pada kebutuhan pelanggan dan berupaya memberikan pengalaman terbaik.</p>
            </div>

            {{-- Keberlanjutan --}}
            <div class="reveal delay-350" style="background: #ffffff; padding: 24px 20px; border-radius: 16px; border: 1px solid rgba(228, 190, 181, 0.3); text-align: center; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: default;">
                <div style="width: 48px; height: 48px; border-radius: 12px; border: 2px solid rgba(177, 38, 0, 0.3); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                    <span class="material-symbols-outlined" style="color: #b12600; font-size: 24px;">eco</span>
                </div>
                <p style="font-family: 'Inter', sans-serif; font-size: 12px; color: #5f5e5e; line-height: 1.6;">Kami peduli terhadap lingkungan dan masyarakat dengan mengedepankan keberlanjutan.</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     NILAI KAMI, KEKUATAN KAMI
     ============================================ --}}
<section style="padding: 80px 0; background: #f9f9f9; overflow: hidden;">
    <div style="max-width: 900px; margin: 0 auto; padding: 0 24px; text-align: center;" class="reveal">
        {{-- Open quote with line --}}
        <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 32px;">
            <span style="font-family: 'Montserrat', sans-serif; font-size: 48px; font-weight: 700; color: #b12600; line-height: 1; flex-shrink: 0;">66</span>
            <div style="flex: 1; height: 2px; background: linear-gradient(to right, #b12600, rgba(177,38,0,0.1)); margin-left: 16px;"></div>
        </div>

        <h2 style="font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 700; color: #1a1c1c; margin-bottom: 8px; line-height: 1.3;">
            NILAI KAMI, <span style="color: #b12600;">KEKUATAN KAMI</span>
        </h2>
        <p style="font-family: 'Inter', sans-serif; font-size: 16px; color: #5f5e5e; line-height: 1.7; max-width: 700px; margin: 16px auto 0 auto;">
            Nilai-nilai ini bukan hanya pedoman, tetapi komitmen kami untuk terus tumbuh, memberi manfaat,
            dan menjadi inspirasi bagi masa depan.
        </p>

        {{-- Close quote with line --}}
        <div style="display: flex; align-items: center; justify-content: center; margin-top: 32px;">
            <div style="flex: 1; height: 2px; background: linear-gradient(to left, #b12600, rgba(177,38,0,0.1)); margin-right: 16px;"></div>
            <span style="font-family: 'Montserrat', sans-serif; font-size: 48px; font-weight: 700; color: #b12600; line-height: 1; flex-shrink: 0;">99</span>
        </div>
    </div>
</section>

{{-- ============================================
     PESAN PENDIRI
     ============================================ --}}
<section style="padding: 80px 0; background: #f3f3f4;">
    <div style="max-width: 1280px; margin: 0 auto; padding: 0 24px;">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Foto Pendiri --}}
            <div class="reveal-left">
                <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.12); position: relative;">
                    <img src="{{ asset('images/pendiri.png') }}"
                         alt="Pendiri Lasuarindo Group"
                         style="width: 100%; height: 520px; object-fit: cover; object-position: top;" />
                </div>
            </div>

            {{-- Pesan Pendiri Content --}}
            <div class="reveal-right">
                <h2 style="font-family: 'Montserrat', sans-serif; font-size: 40px; font-weight: 700; color: #1a1c1c; margin-bottom: 8px; line-height: 1.15;">
                    PESAN<br/>
                    <span style="color: #b12600;">PENDIRI</span>
                </h2>
                <div class="section-divider" style="margin-bottom: 32px;"></div>

                {{-- Quote Box --}}
                <div style="background: #ffffff; padding: 32px; border-radius: 16px; border-left: 4px solid #b12600; box-shadow: 0 10px 30px rgba(0,0,0,0.04); margin-bottom: 24px;">
                    <span class="material-symbols-outlined" style="color: #b12600; font-size: 32px; display: block; margin-bottom: 12px; opacity: 0.9;">format_quote</span>
                    <p style="font-family: 'Inter', sans-serif; font-size: 17px; font-weight: 600; font-style: italic; color: #1a1c1c; line-height: 1.6; margin-bottom: 20px;">
                        "Ini bukan tentang angka, melainkan tentang makna yang kita bangun, memberi dampak, dan meninggalkan warisan. Setiap langkah yang kita ambil adalah investasi bagi generasi yang akan datang."
                    </p>
                    <p style="font-family: 'Inter', sans-serif; font-size: 15px; color: #5f5e5e; line-height: 1.6; margin-bottom: 12px;">
                        Bagi saya, mendirikan Lasuarindo Group bukan sekadar membangun bisnis &mdash; ini adalah perjalanan membangun ekosistem yang bermakna, tempat setiap individu bisa tumbuh dan memberikan kontribusi terbaik mereka.
                    </p>
                    <p style="font-family: 'Inter', sans-serif; font-size: 15px; color: #5f5e5e; line-height: 1.6; margin: 0;">
                        Saya percaya bahwa bisnis yang hebat dimulai dari nilai yang kuat &mdash; integritas, kolaborasi, dan semangat untuk terus berinovasi demi kebaikan yang lebih besar. Dengan tim yang luar biasa dan visi yang jelas, kami siap membawa Lasuarindo Group ke level yang lebih tinggi dan berdampak lebih luas.
                    </p>
                </div>

                <div style="padding-left: 8px;">
                    <p style="font-family: 'Montserrat', sans-serif; font-size: 22px; font-weight: 700; color: #1a1c1c; margin: 0;">Ryan Othink</p>
                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                        <span style="font-family: 'Montserrat', sans-serif; font-size: 14px; font-weight: 600; color: #b12600;">Founder &amp; CEO</span>
                        <span style="color: #9ca3af;">&bull;</span>
                        <div style="display: flex; gap: 2px;">
                            <span style="color: #b12600; font-size: 14px;">&#9733;</span>
                            <span style="color: #b12600; font-size: 14px;">&#9733;</span>
                            <span style="color: #b12600; font-size: 14px;">&#9733;</span>
                            <span style="color: #b12600; font-size: 14px;">&#9733;</span>
                            <span style="color: #b12600; font-size: 14px;">&#9733;</span>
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
<section style="padding: 80px 0; background: #ffffff;">
    <div style="max-width: 1280px; margin: 0 auto; padding: 0 24px;">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Pesan Komisaris Content --}}
            <div class="reveal-left order-2 lg:order-1">
                <h2 style="font-family: 'Montserrat', sans-serif; font-size: 40px; font-weight: 700; color: #1a1c1c; margin-bottom: 8px; line-height: 1.15;">
                    PESAN<br/>
                    <span style="color: #b12600;">KOMISARIS</span>
                </h2>
                <div class="section-divider" style="margin-bottom: 32px;"></div>

                {{-- Quote Box --}}
                <div style="background: #f9f9f9; padding: 32px; border-radius: 16px; border-left: 4px solid #b12600; box-shadow: 0 10px 30px rgba(0,0,0,0.04); margin-bottom: 24px;">
                    <span class="material-symbols-outlined" style="color: #b12600; font-size: 32px; display: block; margin-bottom: 12px; opacity: 0.9;">format_quote</span>
                    <p style="font-family: 'Inter', sans-serif; font-size: 17px; font-weight: 600; font-style: italic; color: #1a1c1c; line-height: 1.6; margin-bottom: 20px;">
                        "Kepercayaan adalah fondasi dari segalanya. Tanpa integritas yang kuat dan komitmen yang tulus, bisnis apapun hanya akan menjadi gedung tanpa pondasi yang mudah goyah oleh tantangan zaman."
                    </p>
                    <p style="font-family: 'Inter', sans-serif; font-size: 15px; color: #5f5e5e; line-height: 1.6; margin-bottom: 12px;">
                        Sebagai Komisaris Lasuarindo Group, saya melihat potensi yang luar biasa dalam setiap langkah yang kami ambil bersama. Ini bukan hanya tentang membangun perusahaan &mdash; ini tentang <strong style="color: #b12600;">membangun warisan</strong> dan <strong style="color: #b12600;">menciptakan ekosistem</strong> yang memberikan dampak.
                    </p>
                    <p style="font-family: 'Inter', sans-serif; font-size: 15px; color: #5f5e5e; line-height: 1.6; margin: 0;">
                        Saya bangga menyaksikan pertumbuhan tim dan komitmen kami terhadap nilai-nilai yang telah kami bangun bersama. Dengan kepemimpinan yang visioner dan tim yang berdedikasi, saya yakin Lasuarindo Group akan terus berkembang dan memberikan kontribusi nyata.
                    </p>
                </div>

                <div style="padding-left: 8px;">
                    <p style="font-family: 'Montserrat', sans-serif; font-size: 22px; font-weight: 700; color: #1a1c1c; margin: 0;">Herawati</p>
                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                        <span style="font-family: 'Montserrat', sans-serif; font-size: 14px; font-weight: 600; color: #b12600;">Commissioner</span>
                        <span style="color: #9ca3af;">&bull;</span>
                        <div style="display: flex; gap: 2px;">
                            <span style="color: #b12600; font-size: 14px;">&#9733;</span>
                            <span style="color: #b12600; font-size: 14px;">&#9733;</span>
                            <span style="color: #b12600; font-size: 14px;">&#9733;</span>
                            <span style="color: #b12600; font-size: 14px;">&#9733;</span>
                            <span style="color: #b12600; font-size: 14px;">&#9733;</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Foto Komisaris --}}
            <div class="reveal-right order-1 lg:order-2">
                <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.12); position: relative;">
                    <img src="{{ asset('images/komisaris.png') }}"
                         alt="Komisaris Lasuarindo Group"
                         style="width: 100%; height: 520px; object-fit: cover; object-position: top;" />
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
     JARINGAN STRATEGIS & KOLABORASI
     ============================================ --}}
<section style="padding: 40px 0; background: #f3f3f4; border-top: 1px solid rgba(0,0,0,0.06); border-bottom: 1px solid rgba(0,0,0,0.06);">
    <div style="max-width: 1280px; margin: 0 auto; padding: 0 24px;">
        <div style="text-align: center; margin-bottom: 24px;" class="reveal">
            <span style="font-family: 'Montserrat', sans-serif; font-size: 12px; font-weight: 600; color: #5f5e5e; letter-spacing: 0.15em; text-transform: uppercase;">
                Jaringan Strategis &amp; Kolaborasi
            </span>
        </div>

        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 48px;">
            {{-- KADIN --}}
            <div style="display: flex; align-items: center; gap: 12px;" class="reveal delay-100">
                <span class="material-symbols-outlined" style="color: #5f5e5e; font-size: 28px;">account_balance</span>
                <span style="font-family: 'Montserrat', sans-serif; font-size: 18px; font-weight: 700; color: #1a1c1c;">KADIN</span>
            </div>

            {{-- BPD HIPMI --}}
            <div style="display: flex; align-items: center; gap: 12px;" class="reveal delay-200">
                <span class="material-symbols-outlined" style="color: #5f5e5e; font-size: 28px;">handshake</span>
                <span style="font-family: 'Montserrat', sans-serif; font-size: 18px; font-weight: 700; color: #1a1c1c;">BPD HIPMI</span>
            </div>

            {{-- ARDIN Jawa Barat --}}
            <div style="display: flex; align-items: center; gap: 12px;" class="reveal delay-300">
                <span class="material-symbols-outlined" style="color: #5f5e5e; font-size: 28px;">apartment</span>
                <span style="font-family: 'Montserrat', sans-serif; font-size: 18px; font-weight: 700; color: #1a1c1c;">ARDIN Jawa Barat</span>
            </div>
        </div>
    </div>
</section>

@endsection

{{-- ============================================
     FOOTER KHUSUS HALAMAN TENTANG KAMI
     Override global footer via @section('footer')
     ============================================ --}}
@section('footer')
<footer style="background: #111313; color: #ffffff; width: 100%; padding-top: 60px; padding-bottom: 32px; border-top: 4px solid #b12600;">
    <div style="max-width: 1280px; margin: 0 auto; padding: 0 24px;">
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
                    Membangun Bisnis, Menciptakan Dampak.
                </p>
            </div>

            {{-- Tautan Cepat --}}
            <div>
                <h4 style="font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; color: #ffffff; margin-bottom: 16px;">Tautan Cepat</h4>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; font-family: 'Inter', sans-serif; font-size: 14px;">
                    <li><a href="{{ route('beranda') }}" style="color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">Beranda</a></li>
                    <li><a href="{{ route('tentang-kami') }}" style="color: #ffffff; text-decoration: none; font-weight: 600;">Tentang Kami</a></li>
                    <li><a href="{{ route('layanan') }}" style="color: #9ca3af; text-decoration: none;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">Layanan</a></li>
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

