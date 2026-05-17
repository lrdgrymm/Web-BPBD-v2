@extends('layouts.app')
@section('title', 'Galeri Foto')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-1.jpg') }}');">
    <div class="container">
        <h1>Galeri Foto</h1>
        <p>Dokumentasi visual kegiatan dan program BPBD Lampung Barat.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container">
        <div class="gallery-grid">
            @forelse($fotos as $foto)
                <a href="{{ $foto->sumber_tipe == 'upload' ? asset('storage/' . $foto->path) : $foto->path }}"
                   class="gallery-item animate-on-scroll"
                   data-fancybox="gallery"
                   data-caption="{{ $foto->judul }}">
                    <img src="{{ $foto->sumber_tipe == 'upload' ? asset('storage/' . $foto->path) : $foto->path }}" alt="{{ $foto->judul }}">
                    <div class="gallery-overlay"><span>{{ $foto->judul }}</span></div>
                </a>
            @empty
                <div style="grid-column:1/-1; text-align:center; padding:3rem; color:#94a3b8;">
                    <i class="fas fa-images" style="font-size:3rem; margin-bottom:1rem; display:block;"></i>
                    <p>Belum ada foto untuk ditampilkan.</p>
                </div>
            @endforelse
        </div>

        <div style="margin-top: 2rem; display:flex; justify-content:center;">
            {{ $fotos->links() }}
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
  Fancybox.bind("[data-fancybox]", {});
</script>
@endpush