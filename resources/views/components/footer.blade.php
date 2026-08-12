{{-- Footer Component --}}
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
                <h4 style="font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; color: #ffffff; margin-bottom: 16px;">Sektor</h4>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; font-family: 'Inter', sans-serif; font-size: 14px;">
                    <li><a href="{{ route('layanan') }}" style="color: #9ca3af; text-decoration: none;">Properti</a></li>
                    <li><a href="{{ route('layanan') }}" style="color: #9ca3af; text-decoration: none;">Investasi</a></li>
                    <li><a href="{{ route('layanan') }}" style="color: #9ca3af; text-decoration: none;">Teknologi</a></li>
                    <li><a href="{{ route('layanan') }}" style="color: #9ca3af; text-decoration: none;">Perdagangan</a></li>
                    <li><a href="{{ route('layanan') }}" style="color: #9ca3af; text-decoration: none;">Kreatif &amp; Media</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h4 style="font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; color: #ffffff; margin-bottom: 16px;">Kontak</h4>
                <div style="display: flex; flex-direction: column; gap: 12px; font-family: 'Inter', sans-serif; font-size: 14px; color: #9ca3af;">
                    <a href="https://www.lasuarindo.co.id" target="_blank" style="display: flex; align-items: center; gap: 8px; color: #9ca3af; text-decoration: none;">
                        <span class="material-symbols-outlined" style="font-size: 18px; color: #b12600;">language</span>
                        <span>www.lasuarindo.co.id</span>
                    </a>
                    <a href="mailto:contact@lasuarindo.co.id" style="display: flex; align-items: center; gap: 8px; color: #9ca3af; text-decoration: none;">
                        <span class="material-symbols-outlined" style="font-size: 18px; color: #b12600;">mail</span>
                        <span>contact@lasuarindo.co.id</span>
                    </a>
                </div>
            </div>

            {{-- Hukum --}}
            <div>
                <h4 style="font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; color: #ffffff; margin-bottom: 16px;">Hukum</h4>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; font-family: 'Inter', sans-serif; font-size: 14px;">
                    <li><a href="{{ route('kebijakan-privasi') }}" style="color: #9ca3af; text-decoration: none;">Kebijakan Privasi</a></li>
                    <li><a href="#" style="color: #9ca3af; text-decoration: none;">Syarat Layanan</a></li>
                    <li><a href="{{ route('kontak') }}" style="color: #9ca3af; text-decoration: none;">Hubungan Investor</a></li>
                    <li><a href="{{ route('kontak') }}" style="color: #9ca3af; text-decoration: none;">Kantor Global</a></li>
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

