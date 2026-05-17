@extends('layouts.app')
@section('title', 'Arsip Berita')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-3.jpg') }}');">
    <div class="container">
        <h1>Arsip Berita</h1>
        <p>Kumpulan berita dan informasi terkini dari BPBD Kabupaten Lampung Barat.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container">
        <div class="news-grid">
            @forelse($semua_berita as $berita)
                <div class="news-card animate-on-scroll">
                    <a href="{{ $berita->external_link ?: route('berita.show', $berita) }}" target="{{ $berita->external_link ? '_blank' : '_self' }}">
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
                <div style="grid-column:1/-1; text-align:center; padding:3rem; color:#94a3b8;">
                    <i class="fas fa-newspaper" style="font-size:3rem; margin-bottom:1rem; display:block;"></i>
                    <p>Belum ada berita untuk ditampilkan.</p>
                </div>
            @endforelse
        </div>
        <div style="margin-top: 2rem;">{{ $semua_berita->links() }}</div>
    </div>
</section>

@endsection