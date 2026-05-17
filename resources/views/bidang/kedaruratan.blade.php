@extends('layouts.app')
@section('title', 'Kedaruratan & Logistik')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-1.jpg') }}');">
    <div class="container">
        <h1>Bidang Kedaruratan & Logistik</h1>
        <p>Ujung tombak respons bencana dengan prinsip kecepatan dan akurasi.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container page-content-grid">
        <article class="main-content animate-on-scroll">
            <h2><i class="fas fa-ambulance" style="color:var(--accent-orange);margin-right:0.5rem;"></i>Ujung Tombak Respon Bencana</h2>
            <p>Bidang Kedaruratan dan Logistik adalah garda terdepan BPBD pada saat fase tanggap darurat berlangsung. Tugas kami memastikan respons yang cepat, tepat, dan terkoordinasi untuk menyelamatkan jiwa dan meringankan penderitaan korban.</p>
            <p style="margin-top:0.75rem;">Kecepatan dan akurasi menjadi prinsip utama kerja kami, didukung oleh manajemen logistik yang andal dan personel Tim Reaksi Cepat (TRC) yang selalu siaga 24/7.</p>

            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--border-color);">

            <h2><i class="fas fa-tasks" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Lingkup Tugas</h2>
            
            <div class="animate-on-scroll" style="margin-bottom: 1.25rem; padding: 1.25rem; border-left: 4px solid #dc2626; background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">Kaji Cepat dan Penyelamatan</h3>
                <p style="font-size:0.9rem; color:#64748b;">Melakukan pengkajian secara cepat dan tepat terhadap lokasi, kerusakan, kerugian, dan sumber daya. Melaksanakan operasi pencarian, pertolongan, dan evakuasi korban bencana.</p>
            </div>
            
            <div class="animate-on-scroll" style="margin-bottom: 1.25rem; padding: 1.25rem; border-left: 4px solid var(--accent-blue); background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">Manajemen Logistik dan Peralatan</h3>
                <p style="font-size:0.9rem; color:#64748b;">Mengelola penerimaan, penyimpanan, dan pendistribusian bantuan logistik serta peralatan penanggulangan bencana secara transparan dan akuntabel.</p>
            </div>

            <div class="animate-on-scroll" style="margin-bottom: 1.25rem; padding: 1.25rem; border-left: 4px solid var(--accent-orange); background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">Aktivasi Pos Komando (Posko)</h3>
                <p style="font-size:0.9rem; color:#64748b;">Mendirikan dan mengoperasikan Pos Komando Lapangan sebagai pusat kendali operasi tanggap darurat untuk mengoordinasikan seluruh sumber daya yang terlibat.</p>
            </div>
        </article>
        
        <x-news-sidebar />
    </div>
</section>

@endsection