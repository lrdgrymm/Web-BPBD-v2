@extends('layouts.app')
@section('title', 'Pencegahan & Kesiapsiagaan')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-3.jpg') }}');">
    <div class="container">
        <h1>Bidang Pencegahan & Kesiapsiagaan</h1>
        <p>Garda terdepan dalam membangun budaya sadar bencana dan mengurangi risiko.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container page-content-grid">
        <article class="main-content animate-on-scroll">
            <h2><i class="fas fa-shield-alt" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Fokus Utama Bidang</h2>
            <p>Bidang Pencegahan dan Kesiapsiagaan memiliki peran strategis sebagai garda terdepan dalam siklus penanggulangan bencana. Fokus utama kami adalah membangun budaya sadar bencana dan mengurangi tingkat risiko di masyarakat <strong>sebelum</strong> bencana terjadi.</p>
            <p style="margin-top:0.75rem;">Melalui serangkaian program yang terencana dan berkelanjutan, kami berupaya menciptakan komunitas yang tangguh, mandiri, dan siap menghadapi segala potensi ancaman bencana di Kabupaten Lampung Barat.</p>

            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--border-color);">

            <h2><i class="fas fa-star" style="color:var(--accent-orange);margin-right:0.5rem;"></i>Program Unggulan</h2>
            
            <div class="animate-on-scroll" style="margin-bottom: 1.25rem; padding: 1.25rem; border-left: 4px solid var(--accent-orange); background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">Sosialisasi dan Edukasi Masyarakat</h3>
                <p style="font-size:0.9rem; color:#64748b;">Menyebarluaskan informasi mengenai potensi risiko, cara-cara mitigasi, dan langkah penyelamatan diri kepada sekolah, komunitas, aparatur desa, dan masyarakat umum melalui berbagai media.</p>
            </div>
            
            <div class="animate-on-scroll" style="margin-bottom: 1.25rem; padding: 1.25rem; border-left: 4px solid var(--accent-blue); background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">Pembentukan Desa Tangguh Bencana (DESTANA)</h3>
                <p style="font-size:0.9rem; color:#64748b;">Program membangun desa yang memiliki kemampuan mandiri untuk beradaptasi dan menghadapi potensi ancaman bencana, serta memulihkan diri dari dampak bencana.</p>
            </div>
        </article>
        
        <x-news-sidebar />
    </div>
</section>

@endsection