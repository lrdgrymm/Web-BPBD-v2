@extends('layouts.admin')
@section('title', 'Manajemen Dokumen')
@section('subtitle', 'Kelola arsip dan regulasi publik')
@section('content')

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
            <span class="w-2 h-6 bg-blue-500 rounded-full"></span>
            Arsip Dokumen
        </h2>
        <p class="text-sm text-gray-400 mt-1">{{ $dokumens->total() ?? 0 }} dokumen tersedia</p>
    </div>
    <a href="{{ route('admin.dokumen.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold rounded-xl shadow-sm shadow-blue-500/25 hover:shadow-md hover:shadow-blue-500/30 transition-all duration-200">
        <i class="fas fa-cloud-arrow-up text-xs"></i> Upload Baru
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Dokumen</th>
                    <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider w-40">Kategori</th>
                    <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider w-32">Tanggal</th>
                    <th class="text-center px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($dokumens as $dokumen)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-400 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-file-lines text-base"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-800 truncate max-w-sm">{{ $dokumen->nama_dokumen }}</p>
                                    <p class="text-[11px] text-gray-400 font-mono truncate max-w-[200px]">{{ basename($dokumen->file_path) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-block px-2.5 py-1 rounded-lg bg-gray-50 text-xs font-medium text-gray-500 border border-gray-100">{{ $dokumen->kategori }}</span>
                        </td>
                        <td class="px-5 py-4 text-sm text-gray-400 font-medium">{{ $dokumen->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.dokumen.download', $dokumen) }}" class="w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-500 flex items-center justify-center transition-colors" title="Download">
                                    <i class="fas fa-download text-xs"></i>
                                </a>
                                <a href="{{ route('admin.dokumen.edit', $dokumen) }}" class="w-8 h-8 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-500 flex items-center justify-center transition-colors" title="Edit">
                                    <i class="fas fa-pen text-xs"></i>
                                </a>
                                <form action="{{ route('admin.dokumen.destroy', $dokumen->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus dokumen ini?')" class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-100 text-red-400 hover:text-red-500 flex items-center justify-center transition-colors" title="Hapus">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-16 text-center">
                            <div class="text-gray-300 mb-3"><i class="far fa-folder-open text-4xl"></i></div>
                            <p class="text-sm font-semibold text-gray-400">Arsip kosong</p>
                            <p class="text-xs text-gray-300 mt-1">Upload dokumen pertama Anda.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($dokumens->hasPages())
        <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/50">{{ $dokumens->links() }}</div>
    @endif
</div>
@endsection