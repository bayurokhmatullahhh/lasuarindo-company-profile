{{-- Footer Component --}}
<footer class="bg-on-background w-full pt-section-lg pb-10 border-t-4 border-primary">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-gutter max-w-[1280px] mx-auto mb-12">
        {{-- Brand Column --}}
        <div class="col-span-1 md:col-span-2">
            <div class="text-headline-lg font-display font-bold text-surface mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">all_inclusive</span>
                LASUARINDO GROUP
            </div>
            <p class="font-body text-body-md text-surface-variant/70 max-w-sm mb-6">
                Membangun Bisnis, Menciptakan Dampak. Perusahaan Bisnis &amp; Investasi Terpadu Mendorong Pertumbuhan untuk Masa Depan yang Lebih Baik.
            </p>
            <div class="flex gap-4">
                <a href="#" class="w-10 h-10 rounded-full border border-surface-variant/30 flex items-center justify-center text-surface hover:text-primary hover:border-primary transition-colors" aria-label="Website">
                    <span class="material-symbols-outlined">language</span>
                </a>
                <a href="#" class="w-10 h-10 rounded-full border border-surface-variant/30 flex items-center justify-center text-surface hover:text-primary hover:border-primary transition-colors" aria-label="Email">
                    <span class="material-symbols-outlined">mail</span>
                </a>
                <a href="#" class="w-10 h-10 rounded-full border border-surface-variant/30 flex items-center justify-center text-surface hover:text-primary hover:border-primary transition-colors" aria-label="Instagram">
                    <span class="material-symbols-outlined">photo_camera</span>
                </a>
            </div>
        </div>

        {{-- Sector Links --}}
        <div>
            <h4 class="font-heading text-body-lg font-bold text-surface mb-4">Sektor</h4>
            <ul class="flex flex-col gap-2 font-body text-body-md">
                <li><a class="text-surface-variant/70 hover:text-surface transition-colors hover:translate-x-1 inline-block duration-200" href="{{ route('layanan') }}">Properti</a></li>
                <li><a class="text-surface-variant/70 hover:text-surface transition-colors hover:translate-x-1 inline-block duration-200" href="{{ route('layanan') }}">Investasi</a></li>
                <li><a class="text-surface-variant/70 hover:text-surface transition-colors hover:translate-x-1 inline-block duration-200" href="{{ route('layanan') }}">Teknologi</a></li>
                <li><a class="text-surface-variant/70 hover:text-surface transition-colors hover:translate-x-1 inline-block duration-200" href="{{ route('layanan') }}">Perdagangan</a></li>
                <li><a class="text-surface-variant/70 hover:text-surface transition-colors hover:translate-x-1 inline-block duration-200" href="{{ route('layanan') }}">Kreatif & Media</a></li>
            </ul>
        </div>

        {{-- Legal Links --}}
        <div>
            <h4 class="font-heading text-body-lg font-bold text-surface mb-4">Hukum</h4>
            <ul class="flex flex-col gap-2 font-body text-body-md">
                <li><a class="text-surface-variant/70 hover:text-surface transition-colors hover:translate-x-1 inline-block duration-200" href="#">Kebijakan Privasi</a></li>
                <li><a class="text-surface-variant/70 hover:text-surface transition-colors hover:translate-x-1 inline-block duration-200" href="#">Syarat Layanan</a></li>
                <li><a class="text-surface-variant/70 hover:text-surface transition-colors hover:translate-x-1 inline-block duration-200" href="{{ route('kontak') }}">Hubungan Investor</a></li>
                <li><a class="text-surface-variant/70 hover:text-surface transition-colors hover:translate-x-1 inline-block duration-200" href="{{ route('kontak') }}">Kantor Global</a></li>
            </ul>
        </div>
    </div>

    {{-- Copyright Bar --}}
    <div class="border-t border-surface-variant/20 pt-8 px-gutter max-w-[1280px] mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="font-body text-body-md text-surface-variant/50 text-center md:text-left">
            &copy; {{ date('Y') }} PT Lasuarindo Group. Membangun Bisnis, Menciptakan Dampak.
        </p>
        <div class="font-heading text-label-sm text-surface-variant/50 flex gap-4">
            <span>#GrupTeknologiKreatifGayaHidup</span>
        </div>
    </div>
</footer>
