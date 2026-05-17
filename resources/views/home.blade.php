@extends('layouts.app')
@section('title', 'Beranda')
@section('content')

{{-- HERO SLIDER --}}
<section class="hero-slider">
    <div class="slider-wrapper">
        <div class="slide active"
            style="background-image: linear-gradient(135deg, rgba(15,27,45,0.7), rgba(30,58,95,0.5)), url('{{ asset('aset/slider-1.jpg') }}');">
            <div class="container">
                <h1>Tanggap, Tangkas, Tangguh</h1>
                <p>BPBD Lampung Barat hadir untuk membangun resiliensi dan kesiapsiagaan masyarakat dalam menghadapi bencana.</p>
                <a href="{{ url('/kontak') }}" class="news-button" style="margin-top:1.5rem;display:inline-block;">
                    <i class="fas fa-phone-alt"></i> Hubungi Kami
                </a>
            </div>
        </div>
        <div class="slide"
            style="background-image: linear-gradient(135deg, rgba(15,27,45,0.7), rgba(30,58,95,0.5)), url('{{ asset('aset/slider-2.jpg') }}');">
            <div class="container">
                <h1>Edukasi & Mitigasi</h1>
                <p>Mengenali ancaman adalah langkah pertama dalam upaya pencegahan dan pengurangan risiko bencana.</p>
            </div>
        </div>
        <div class="slide"
            style="background-image: linear-gradient(135deg, rgba(15,27,45,0.7), rgba(30,58,95,0.5)), url('{{ asset('aset/slider-3.jpg') }}');">
            <div class="container">
                <h1>Kesiapsiagaan Komunitas</h1>
                <p>Gotong royong dan kesiapan komunitas menjadi fondasi utama ketangguhan terhadap bencana.</p>
            </div>
        </div>
    </div>
    <button class="slider-nav prev" id="prev-slide">&#10094;</button>
    <button class="slider-nav next" id="next-slide">&#10095;</button>
</section>

{{-- QUICK INFO BAR --}}
<section style="background: linear-gradient(135deg, #0f1b2d, #1e3a5f); padding: 0;">
    <div class="container" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:0;">
        <div style="padding:1.5rem 1.25rem; text-align:center; border-right: 1px solid rgba(255,255,255,0.08);">
            <div style="color: var(--accent-orange); font-size:1.5rem; margin-bottom:0.5rem;"><i class="fas fa-phone-alt"></i></div>
            <div style="color: white; font-weight: 600; font-size: 0.95rem;">Call Center 24 Jam</div>
            <div style="color: #94a3b8; font-size: 0.85rem;">08117287288</div>
        </div>
        <div style="padding:1.5rem 1.25rem; text-align:center; border-right: 1px solid rgba(255,255,255,0.08);">
            <div style="color: var(--accent-blue-light); font-size:1.5rem; margin-bottom:0.5rem;"><i class="fas fa-map-marker-alt"></i></div>
            <div style="color: white; font-weight: 600; font-size: 0.95rem;">Lokasi Kantor</div>
            <div style="color: #94a3b8; font-size: 0.85rem;">Jl. Mawar No. 5, Liwa</div>
        </div>
        <div style="padding:1.5rem 1.25rem; text-align:center; border-right: 1px solid rgba(255,255,255,0.08);">
            <div style="color: var(--accent-orange); font-size:1.5rem; margin-bottom:0.5rem;"><i class="fas fa-envelope"></i></div>
            <div style="color: white; font-weight: 600; font-size: 0.95rem;">Email Resmi</div>
            <div style="color: #94a3b8; font-size: 0.85rem;">pusdalops.lambar@gmail.com</div>
        </div>
        <div style="padding:1.5rem 1.25rem; text-align:center;">
            <div style="color: var(--accent-blue-light); font-size:1.5rem; margin-bottom:0.5rem;"><i class="fab fa-instagram"></i></div>
            <div style="color: white; font-weight: 600; font-size: 0.95rem;">Media Sosial</div>
            <div style="color: #94a3b8; font-size: 0.85rem;">@pusdalops.pb.bpbd_lambar</div>
        </div>
    </div>
</section>

{{-- MONITORING SECTION --}}
<section class="monitoring-section">
    <div class="container">
        <h2 class="section-title animate-on-scroll">Monitoring Bencana Real-Time</h2>
        <div class="section-divider animate-on-scroll"></div>
        <p class="section-subtitle animate-on-scroll">Pantau kondisi terkini gempa bumi, cuaca, dan prediksi bencana dari sumber data resmi BMKG Indonesia.</p>
        <div class="monitoring-grid">
            <div class="monitoring-box animate-on-scroll">
                <h3><i class="fas fa-globe-asia"></i> Gempa Bumi Terkini</h3>
                <div class="box-content" id="gempa-widget"><p class="loading-text"><i class="fas fa-spinner fa-spin"></i> Memuat data gempa...</p></div>
            </div>
            <div class="monitoring-box animate-on-scroll">
                <h3><i class="fas fa-cloud-sun-rain"></i> Prakiraan Cuaca</h3>
                <div class="box-content tableau-container"><tableau-viz id='tableau-viz' src='https://visklim.bmkg.go.id/views/PDIE/PDCurahHujanTinggi' toolbar='bottom' device='desktop'></tableau-viz></div>
            </div>
            <div class="monitoring-box animate-on-scroll">
                <h3><i class="fas fa-water"></i> Prediksi Daerah Banjir</h3>
                <div class="box-content iframe-container"><iframe src="https://visklim.bmkg.go.id/views/DashboardBulanan__Dasarian/PrakiraanDasarian?:embed=y&:showVizHome=no&:host_url=https%3A%2F%2Fvisklim.bmkg.go.id%2F&:embed_code_version=3&:tabs=no&:toolbar=no" frameborder="0"></iframe></div>
            </div>
        </div>
    </div>
</section>

{{-- NEWS SECTION --}}
<section class="news-section">
    <div class="container">
        <h2 class="section-title animate-on-scroll">Berita & Informasi Terkini</h2>
        <div class="section-divider animate-on-scroll"></div>
        <p class="section-subtitle animate-on-scroll">Kabar terbaru seputar kegiatan, bencana, dan program BPBD Kabupaten Lampung Barat.</p>
        <div class="news-grid">
            @forelse($beritaTerkini as $berita)
                <div class="news-card animate-on-scroll">
                    <a href="{{ $berita->external_link ?: route('berita.show', $berita) }}"
                        target="{{ $berita->external_link ? '_blank' : '_self' }}">
                        <div style="overflow:hidden;">
                            <img src="{{ asset('storage/berita/' . $berita->gambar) }}" alt="{{ $berita->judul }}">
                        </div>
                        <div class="news-card-content">
                            <h3><b>{{ $berita->judul }}</b></h3>
                            <p>{{ $berita->ringkasan }}</p>
                            <span class="news-button">Baca Selengkapnya <i class="fas fa-arrow-right" style="font-size:0.75rem;margin-left:0.3rem;"></i></span>
                        </div>
                    </a>
                </div>
            @empty
                <p style="text-align: center; grid-column: 1 / -1; color: #64748b;">Belum ada berita untuk ditampilkan.</p>
            @endforelse
        </div>
        <div class="see-all-container animate-on-scroll">
            <a href="{{ url('/berita') }}" class="see-all-link">Lihat Semua Berita <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

@endsection