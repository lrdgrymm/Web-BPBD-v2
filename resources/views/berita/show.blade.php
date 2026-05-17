@extends('layouts.app')
@section('title', $berita->judul)
@section('content')

<section class="page-content-section" style="padding-top:2rem;">
    <div class="container page-content-grid">
        <article class="main-content animate-on-scroll">
            <div style="margin-bottom:1.5rem;">
                <a href="{{ url('/berita') }}" style="color:var(--accent-blue); font-size:0.9rem; font-weight:500;">
                    <i class="fas fa-arrow-left" style="margin-right:0.3rem;"></i> Kembali ke Arsip Berita
                </a>
            </div>

            <h1 style="font-size:1.8rem; font-weight:700; line-height:1.3; margin-bottom:1rem; color:var(--text-dark);">{{ $berita->judul }}</h1>
            
            <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1.5rem; padding:0.75rem 1rem; background:var(--bg-section); border-radius:10px;">
                <div style="width:36px;height:36px;border-radius:8px;background:var(--accent-blue);display:flex;align-items:center;justify-content:center;color:white;font-size:0.85rem;">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <span style="font-weight:600; font-size:0.9rem;">{{ $berita->penulis }}</span>
                    <span style="color:#94a3b8; font-size:0.85rem; display:block;">{{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->format('d F Y') }}</span>
                </div>
            </div>

            <img src="{{ asset('storage/berita/' . $berita->gambar) }}" alt="{{ $berita->judul }}" style="width:100%; border-radius: 12px; margin-bottom: 1.5rem;">

            <div class="article-body" style="font-size: 1.05rem; line-height: 1.9; color:#334155;">{!! nl2br(e($berita->isi_berita)) !!}</div>

            {{-- Share buttons --}}
            <div style="margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--border-color);">
                <p style="font-weight:600; font-size:0.9rem; margin-bottom:0.75rem;">Bagikan berita ini:</p>
                <div style="display:flex; gap:0.5rem;">
                    <a href="https://wa.me/?text={{ urlencode($berita->judul . ' - ' . url()->current()) }}" target="_blank" style="width:40px;height:40px;border-radius:10px;background:#25D366;display:flex;align-items:center;justify-content:center;color:white;">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" style="width:40px;height:40px;border-radius:10px;background:#1877F2;display:flex;align-items:center;justify-content:center;color:white;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($berita->judul) }}&url={{ url()->current() }}" target="_blank" style="width:40px;height:40px;border-radius:10px;background:#1DA1F2;display:flex;align-items:center;justify-content:center;color:white;">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
        </article>

        <aside class="sidebar">
            <div class="sidebar-widget">
                <h3>Berita Lainnya</h3>
                <ul class="sidebar-news-list">
                    @forelse($beritaLainnya as $item)
                        <li><a href="{{ $item->external_link ?: route('berita.show', $item) }}" target="{{ $item->external_link ? '_blank' : '_self' }}"><div class="sidebar-news-item"><img src="{{ asset('storage/berita/' . $item->gambar) }}" alt="Thumbnail"><div class="sidebar-news-item-content"><h4>{{ $item->judul }}</h4><small style="color:#94a3b8;">{{ \Carbon\Carbon::parse($item->tanggal_publikasi)->format('d M Y') }}</small></div></div></a></li>
                    @empty
                        <li><p style="color:#94a3b8;">Tidak ada berita lain.</p></li>
                    @endforelse
                </ul>
            </div>
        </aside>
    </div>
</section>

@endsection