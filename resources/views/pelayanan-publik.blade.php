@extends('layouts.app')
@section('title', 'Pelayanan Publik')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-1.jpg') }}');">
    <div class="container">
        <h1>Pelayanan Publik</h1>
        <p>Komitmen kami dalam memberikan pelayanan terbaik bagi masyarakat Kabupaten Lampung Barat.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container page-content-grid">
        <article class="main-content animate-on-scroll">
            <h2><i class="fas fa-hands-helping" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Standar Pelayanan BPBD</h2>
            <p>Sebagai lembaga publik, BPBD Kabupaten Lampung Barat berkomitmen untuk memberikan pelayanan yang transparan, akuntabel, dan mudah diakses oleh seluruh masyarakat.</p>

            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--border-color);">

            <h2><i class="fas fa-list-check" style="color:var(--accent-orange);margin-right:0.5rem;"></i>Jenis Pelayanan</h2>
            
            @php
            $layanan = [
                ['icon' => 'fas fa-exclamation-triangle', 'color' => '#dc2626', 'title' => 'Laporan Kejadian Bencana (24/7)', 'desc' => 'Masyarakat dapat melaporkan kejadian bencana kapan saja melalui Pusat Pengendalian Operasi (Pusdalops) di nomor <strong>08117287288</strong>. Tim Reaksi Cepat (TRC) siaga 24 jam untuk merespons laporan.'],
                ['icon' => 'fas fa-database', 'color' => '#2563eb', 'title' => 'Permohonan Data Kebencanaan', 'desc' => 'Menyediakan data dan informasi terkait kebencanaan (data kejadian, peta risiko, dll.) untuk keperluan penelitian, pendidikan, atau kebutuhan lainnya.'],
                ['icon' => 'fas fa-chalkboard-teacher', 'color' => '#059669', 'title' => 'Permohonan Sosialisasi & Edukasi', 'desc' => 'Sekolah, institusi, atau komunitas dapat mengajukan permohonan resmi untuk penyelenggaraan kegiatan sosialisasi, pelatihan, atau simulasi kesiapsiagaan bencana.'],
                ['icon' => 'fas fa-file-signature', 'color' => '#d97706', 'title' => 'Konsultasi Rencana Kontingensi', 'desc' => 'Memberikan layanan konsultasi bagi instansi yang ingin menyusun rencana kontingensi atau SOP kebencanaan internal.'],
            ];
            @endphp

            @foreach($layanan as $item)
            <div class="animate-on-scroll" style="margin-bottom: 1.5rem; padding: 1.5rem; border-radius: 12px; border: 1px solid var(--border-color); background: var(--bg-light); display:flex; gap:1rem; align-items:flex-start; transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent-orange)';this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.borderColor='var(--border-color)';this.style.boxShadow='none'">
                <div style="width:44px;height:44px;border-radius:10px;background:{{ $item['color'] }}15;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="{{ $item['icon'] }}" style="color:{{ $item['color'] }};"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">{{ $item['title'] }}</h3>
                    <p style="font-size:0.9rem; color:#64748b; line-height:1.6;">{!! $item['desc'] !!}</p>
                </div>
            </div>
            @endforeach

            <div style="margin-top:2rem; padding:1.25rem; background: linear-gradient(135deg, #0f1b2d, #1e3a5f); border-radius:12px; text-align:center;">
                <p style="color:white; font-weight:600; margin-bottom:0.5rem;"><i class="fas fa-phone-alt" style="margin-right:0.4rem;"></i> Butuh bantuan? Hubungi kami sekarang</p>
                <a href="tel:08117287288" style="color:var(--accent-orange); font-size:1.3rem; font-weight:700;">08117287288</a>
            </div>
        </article>
        
        <x-news-sidebar />
    </div>
</section>

@endsection