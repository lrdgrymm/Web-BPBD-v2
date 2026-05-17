@extends('layouts.app')
@section('title', 'Galeri Video')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-2.jpg') }}');">
    <div class="container">
        <h1>Galeri Video</h1>
        <p>Dokumentasi audio visual kegiatan dan edukasi bencana.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container">
        <div class="video-grid">
            @foreach($videos as $video)
                <div class="video-card animate-on-scroll">
                    <div class="video-frame">
                        @if($video->sumber_tipe === 'upload')
                            <video controls preload="metadata">
                                <source src="{{ asset('storage/' . $video->path) }}" type="video/mp4">
                            </video>
                        @else
                            <iframe src="{{ $video->path }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        @endif
                    </div>
                    <div class="video-body">
                        <h3 class="video-title" title="{{ $video->judul }}">{{ $video->judul }}</h3>
                        <div class="video-desc">
                            @if(!empty($video->keterangan))
                                {{ $video->keterangan }}
                            @else
                                <span style="font-style: italic; color: #94a3b8;">Tidak ada keterangan.</span>
                            @endif
                        </div>
                        <div class="video-meta">
                            @if($video->sumber_tipe === 'link')
                                <span class="badge-yt"><i class="fab fa-youtube"></i> YouTube</span>
                            @else
                                <span class="badge-file"><i class="fas fa-file-video"></i> File</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($videos->isEmpty())
            <div style="text-align:center; padding:3rem; background:var(--bg-section); border-radius:var(--radius); border:2px dashed var(--border-color); color:#94a3b8;">
                <i class="fas fa-video-slash" style="font-size:3rem; margin-bottom:1rem; display:block;"></i>
                <h3 style="font-weight:600; margin-bottom:0.5rem;">Belum Ada Video</h3>
                <p>Arsip video belum tersedia saat ini.</p>
            </div>
        @endif

        <div style="margin-top:2rem; display:flex; justify-content:center;">
            {{ $videos->links() }}
        </div>
    </div>
</section>

<style>
    .video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    .video-card {
        background: var(--surface-color);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: var(--transition);
    }
    .video-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: transparent;
    }
    .video-frame {
        position: relative;
        width: 100%;
        padding-top: 56.25%;
        background: var(--header-bg);
    }
    .video-frame iframe, .video-frame video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .video-body {
        padding: 1.25rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .video-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .video-desc {
        font-size: 0.88rem;
        color: #64748b;
        margin-bottom: 1rem;
        line-height: 1.6;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .video-meta {
        padding-top: 0.75rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        font-size: 0.82rem;
    }
    .badge-yt { color: #dc2626; font-weight: 600; }
    .badge-file { color: #059669; font-weight: 600; }
</style>

@endsection