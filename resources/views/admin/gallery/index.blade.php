@extends('layouts.admin')
@section('title', 'Galeri Media')
@section('subtitle', 'Kelola foto dan video dokumentasi')
@section('content')

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
            <span class="w-2 h-6 bg-amber-500 rounded-full"></span>
            Galeri Media
        </h2>
        <p class="text-sm text-gray-400 mt-1">{{ $galleries->total() ?? 0 }} item media</p>
    </div>
    <a href="{{ route('admin.gallery.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-xl shadow-sm shadow-amber-500/25 hover:shadow-md hover:shadow-amber-500/30 transition-all duration-200">
        <i class="fas fa-plus text-xs"></i> Tambah Galeri
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($galleries as $gallery)
        <div class="group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg hover:shadow-gray-200/50 transition-all duration-300">
            <div class="relative aspect-video bg-gray-100 overflow-hidden">
                {{-- Badge --}}
                <div class="absolute top-3 left-3 z-10">
                    @if($gallery->tipe == 'foto')
                        <span class="px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur-sm text-xs font-semibold text-amber-600 flex items-center gap-1 shadow-sm">
                            <i class="fas fa-camera text-[10px]"></i> Foto
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur-sm text-xs font-semibold text-red-500 flex items-center gap-1 shadow-sm">
                            <i class="fas fa-video text-[10px]"></i> Video
                        </span>
                    @endif
                </div>

                {{-- Delete --}}
                <form action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST" class="absolute top-3 right-3 z-10">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus item galeri ini?')" class="w-8 h-8 rounded-lg bg-white/90 backdrop-blur-sm hover:bg-red-50 text-gray-400 hover:text-red-500 flex items-center justify-center transition-all shadow-sm">
                        <i class="fas fa-trash text-xs"></i>
                    </button>
                </form>

                @php $src = $gallery->sumber_tipe == 'upload' ? asset('storage/' . $gallery->path) : $gallery->path; @endphp

                @if($gallery->tipe == 'foto')
                    <img src="{{ $src }}" alt="{{ $gallery->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @elseif($gallery->sumber_tipe == 'link' && str_contains($gallery->path, 'youtube.com/embed'))
                    <iframe src="{{ $gallery->path }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                @else
                    <video class="w-full h-full object-cover" controls preload="metadata"><source src="{{ $src }}" type="video/mp4"></video>
                @endif
            </div>

            <div class="p-4">
                <h3 class="text-sm font-semibold text-gray-800 truncate mb-1">{{ $gallery->judul }}</h3>
                <p class="text-[11px] text-gray-400 line-clamp-1 mb-3">{{ $gallery->keterangan ?? 'Tidak ada keterangan' }}</p>
                <div class="flex items-center justify-between text-[11px] text-gray-400 pt-3 border-t border-gray-50">
                    <span><i class="far fa-calendar mr-1"></i>{{ $gallery->created_at->format('d M Y') }}</span>
                    <span class="flex items-center gap-1">
                        @if($gallery->sumber_tipe == 'upload')
                            <i class="fas fa-hard-drive text-gray-300"></i> Upload
                        @else
                            <i class="fas fa-link text-blue-400"></i> Eksternal
                        @endif
                    </span>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full py-16 text-center bg-white rounded-xl border border-gray-100">
            <div class="text-gray-300 mb-3"><i class="far fa-images text-4xl"></i></div>
            <p class="text-sm font-semibold text-gray-400">Galeri kosong</p>
            <p class="text-xs text-gray-300 mt-1 mb-4">Tambahkan foto atau video kegiatan.</p>
            <a href="{{ route('admin.gallery.create') }}" class="text-xs font-semibold text-amber-500 hover:text-amber-600">Tambah Galeri Baru →</a>
        </div>
    @endforelse
</div>

@if($galleries->hasPages())
    <div class="mt-6 px-5 py-3 bg-white border border-gray-100 rounded-xl">{{ $galleries->links() }}</div>
@endif
@endsection