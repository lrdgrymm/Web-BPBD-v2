@extends('layouts.app')
@section('title', 'Sejarah & Visi Misi')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/bg-sejarah.jpg') }}');">
    <div class="container">
        <h1>Sejarah & Visi Misi</h1>
        <p>Mengenal lebih dekat BPBD Kabupaten Lampung Barat.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container page-content-grid">
        <article class="main-content animate-on-scroll">
            <h2><i class="fas fa-landmark" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Sejarah Pembentukan</h2>
            <p>Badan Penanggulangan Bencana Daerah (BPBD) Kabupaten Lampung Barat dibentuk sebagai wujud komitmen pemerintah daerah dalam menyelenggarakan penanggulangan bencana secara serius, terencana, dan terpadu...</p>

            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--border-color);">

            <h2><i class="fas fa-eye" style="color:var(--accent-orange);margin-right:0.5rem;"></i>Visi</h2>
            <blockquote style="border-left: 4px solid var(--accent-orange); padding: 1.25rem 1.5rem; background: linear-gradient(135deg, #fff7ed, #ffedd5); border-radius: 0 12px 12px 0; margin: 1rem 0; font-style: italic; font-weight:500; color: #92400e;">
                "Terwujudnya Kabupaten Lampung Barat yang Tangguh dan Berketahanan dalam Menghadapi Bencana..."
            </blockquote>

            <h2><i class="fas fa-bullseye" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Misi</h2>
            <ol style="padding-left:0; list-style:none; counter-reset:misi;">
                @php
                $misi = [
                    'Meningkatkan kapasitas kelembagaan dan tata kelola penanggulangan bencana.',
                    'Menyelenggarakan program edukasi dan mitigasi bencana secara berkelanjutan.',
                    'Memperkuat sistem peringatan dini dalam menghadapi potensi bencana.'
                ];
                @endphp
                @foreach($misi as $item)
                <li class="animate-on-scroll" style="display:flex; gap:1rem; align-items:flex-start; margin-bottom:1rem; padding:1rem; background:var(--bg-light); border-radius:10px; border:1px solid var(--border-color);">
                    <span style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,var(--accent-blue),var(--accent-blue-light));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:0.85rem;flex-shrink:0;">{{ $loop->iteration }}</span>
                    <span style="font-size:0.95rem; padding-top:0.3rem;">{{ $item }}</span>
                </li>
                @endforeach
            </ol>
        </article>

        <x-news-sidebar />
    </div>
</section>

@endsection