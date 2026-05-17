@extends('layouts.admin')

@section('title', 'Manajemen Berita')
@section('subtitle', 'Kelola semua publikasi dan artikel')

@section('content')

{{-- HEADER --}}
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
            <span class="w-2 h-6 bg-emerald-500 rounded-full"></span>
            Daftar Berita
        </h2>
        <p class="text-sm text-gray-400 mt-1">{{ $semua_berita->total() ?? 0 }} artikel tersedia</p>
    </div>
    <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold rounded-xl shadow-sm shadow-emerald-500/25 hover:shadow-md hover:shadow-emerald-500/30 transition-all duration-200">
        <i class="fas fa-plus text-xs"></i>
        Tambah Berita
    </a>
</div>

{{-- TABLE --}}
<div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Berita</th>
                    <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider w-36">Tanggal</th>
                    <th class="text-center px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($semua_berita as $berita)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-10 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                    <img src="{{ asset('storage/berita/' . $berita->gambar) }}" alt="" class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-800 truncate max-w-md">{{ $berita->judul }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[11px] text-gray-400">
                                            <i class="fas fa-user mr-1"></i>{{ $berita->penulis ?? 'Admin' }}
                                        </span>
                                        @if($berita->external_link)
                                            <span class="text-[11px] text-blue-500 bg-blue-50 px-1.5 py-0.5 rounded-md font-medium">
                                                <i class="fas fa-link text-[9px]"></i> Eksternal
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-sm text-gray-400 font-medium">
                            {{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->format('d M Y') }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.berita.edit', $berita->id) }}" 
                                   class="w-8 h-8 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-500 flex items-center justify-center transition-colors" title="Edit">
                                    <i class="fas fa-pen text-xs"></i>
                                </a>
                                <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus berita ini?')"
                                            class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-100 text-red-400 hover:text-red-500 flex items-center justify-center transition-colors" title="Hapus">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-5 py-16 text-center">
                            <div class="text-gray-300 mb-3"><i class="far fa-newspaper text-4xl"></i></div>
                            <p class="text-sm font-semibold text-gray-400">Belum ada berita</p>
                            <p class="text-xs text-gray-300 mt-1">Klik tombol "Tambah Berita" untuk memulai.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($semua_berita, 'links') && $semua_berita->hasPages())
        <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/50">
            {{ $semua_berita->links() }}
        </div>
    @endif
</div>

@endsection