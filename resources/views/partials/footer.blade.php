<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">

            {{-- Kolom 1: Tentang BPBD --}}
            <div class="footer-about">
                <h4>BPBD Lampung Barat</h4>
                <p>Lembaga pemerintah non-departemen yang melaksanakan tugas penanggulangan bencana di Kabupaten Lampung Barat secara terintegrasi, meliputi pra-bencana, saat tanggap darurat, dan pasca-bencana.</p>
                <div style="display:flex; gap:0.75rem; margin-top:1.25rem;">
                    <a href="https://www.instagram.com/pusdalops.pb.bpbd_lambar" target="_blank" rel="noopener" style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;color:#94a3b8;transition:all 0.3s;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="mailto:pusdalops.lambar@gmail.com" style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;color:#94a3b8;transition:all 0.3s;">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="https://wa.me/628117287288" target="_blank" rel="noopener" style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;color:#94a3b8;transition:all 0.3s;">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            {{-- Kolom 2: Tautan --}}
            <div class="footer-links">
                <h4>Tautan Terkait</h4>
                <ul>
                    <li><a href="https://www.bmkg.go.id" target="_blank" rel="noopener noreferrer"><i class="fas fa-external-link-alt" style="font-size:0.7rem;margin-right:0.5rem;"></i>BMKG Indonesia</a></li>
                    <li><a href="https://www.bnpb.go.id" target="_blank" rel="noopener noreferrer"><i class="fas fa-external-link-alt" style="font-size:0.7rem;margin-right:0.5rem;"></i>BNPB Indonesia</a></li>
                    <li><a href="https://lampungbaratkab.go.id" target="_blank" rel="noopener noreferrer"><i class="fas fa-external-link-alt" style="font-size:0.7rem;margin-right:0.5rem;"></i>Pemkab Lampung Barat</a></li>
                    <li><a href="{{ url('/berita') }}"><i class="fas fa-chevron-right" style="font-size:0.6rem;margin-right:0.5rem;"></i>Berita Bencana</a></li>
                    <li><a href="{{ url('/informasi/dokumen') }}"><i class="fas fa-chevron-right" style="font-size:0.6rem;margin-right:0.5rem;"></i>Dokumen Publik</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Hubungi Kami --}}
            <div class="footer-contact">
                <h4>Hubungi Kami</h4>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> <span>Jl. Mawar No. 5, Way Mengaku, Kec. Balik Bukit, Liwa, Lampung Barat</span></li>
                    <li><i class="fas fa-phone-alt"></i> <span><strong>Call Center 24 Jam:</strong> 08117287288</span></li>
                    <li><i class="fas fa-envelope"></i> <span>pusdalops.lambar@gmail.com</span></li>
                    <li><i class="fab fa-instagram"></i> <span>@pusdalops.pb.bpbd_lambar</span></li>
                </ul>
            </div>

        </div>
    </div>

    <div class="footer-bottom">
        <p>Copyright &copy; {{ date('Y') }} BPBD Kabupaten Lampung Barat. Seluruh Hak Cipta Dilindungi.</p>
    </div>
</footer>