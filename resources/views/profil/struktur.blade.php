@extends('layouts.app')
@section('title', 'Struktur Organisasi & Tupoksi')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-2.jpg') }}');">
    <div class="container">
        <h1>Struktur Organisasi & Tupoksi</h1>
        <p>Bagan organisasi dan tugas pokok setiap bidang BPBD Lampung Barat.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container page-content-grid">
        <article class="main-content animate-on-scroll">
            <h2><i class="fas fa-sitemap" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Struktur Organisasi</h2>
            <p style="margin-bottom:1rem;">Berikut adalah bagan struktur organisasi BPBD Kabupaten Lampung Barat:</p>
            <div style="padding:1rem; border:1px solid var(--border-color); border-radius:12px; background:var(--bg-light);">
                <img src="{{ asset('aset/struktur-organisasi.png') }}" alt="Bagan Struktur Organisasi" style="width: 100%; border-radius:8px;">
            </div>

            <hr style="margin: 2.5rem 0; border: 0; border-top: 1px solid var(--border-color);">

            <h2><i class="fas fa-user-tie" style="color:var(--accent-orange);margin-right:0.5rem;"></i>Tugas Pokok dan Fungsi</h2>
            <p style="margin-bottom:1.5rem; color:#64748b;">Penjelasan detail mengenai tugas pokok dan fungsi dari setiap jabatan dan bidang:</p>

            @php
            $tupoksi = [
                ['title'=>'Kepala Pelaksana', 'desc'=>'Memimpin dan mengoordinasikan seluruh penyelenggaraan penanggulangan bencana, mulai dari perencanaan, komando saat darurat, hingga pelaporan kepada Kepala Daerah.', 'color'=>'var(--accent-orange)'],
                ['title'=>'Sekretariat', 'desc'=>'Melaksanakan dukungan administrasi, perencanaan, keuangan, serta pengelolaan sumber daya manusia untuk menunjang kelancaran tugas seluruh bidang operasional.', 'color'=>'var(--accent-blue)'],
                ['title'=>'Bidang Pencegahan dan Kesiapsiagaan', 'desc'=>'Berfokus pada upaya pra-bencana dengan melakukan mitigasi risiko, menyusun peta rawan bencana, serta meningkatkan kesadaran masyarakat melalui sosialisasi dan pelatihan.', 'color'=>'#059669'],
                ['title'=>'Bidang Kedaruratan dan Logistik', 'desc'=>'Bertanggung jawab saat tanggap darurat, meliputi kaji cepat, operasi SAR, evakuasi korban, serta pengelolaan dan pendistribusian logistik bantuan.', 'color'=>'#dc2626'],
                ['title'=>'Bidang Rehabilitasi dan Rekonstruksi', 'desc'=>'Melaksanakan upaya pemulihan pasca-bencana, mencakup perbaikan infrastruktur dan sosial, serta pembangunan kembali wilayah terdampak.', 'color'=>'#7c3aed'],
            ];
            @endphp

            @foreach($tupoksi as $i => $item)
            <div class="animate-on-scroll" style="margin-bottom: 1rem; padding: 1.25rem; border-left: 4px solid {{ $item['color'] }}; background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.05rem; font-weight: 600; margin-bottom:0.35rem; display:flex; align-items:center; gap:0.5rem;">
                    <span style="width:28px;height:28px;border-radius:6px;background:{{ $item['color'] }};display:inline-flex;align-items:center;justify-content:center;color:white;font-size:0.8rem;font-weight:700;">{{ $i + 1 }}</span>
                    {{ $item['title'] }}
                </h3>
                <p style="font-size:0.9rem; color:#64748b; padding-left:2.4rem;">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </article>

        <x-news-sidebar />
    </div>
</section>

@endsection