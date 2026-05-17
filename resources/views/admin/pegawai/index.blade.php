@extends('layouts.admin')
@section('title', 'Direktori Pegawai')
@section('subtitle', 'Kelola data ASN dan tenaga kontrak')
@section('content')

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
            <span class="w-2 h-6 bg-violet-500 rounded-full"></span>
            Direktori Pegawai
        </h2>
        <p class="text-sm text-gray-400 mt-1">{{ $pegawais->count() ?? 0 }} pegawai terdaftar</p>
    </div>
    <a href="{{ route('admin.pegawai.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-violet-500 hover:bg-violet-600 text-white text-sm font-semibold rounded-xl shadow-sm shadow-violet-500/25 hover:shadow-md hover:shadow-violet-500/30 transition-all duration-200">
        <i class="fas fa-user-plus text-xs"></i> Tambah Pegawai
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Profil</th>
                    <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider w-48">Jabatan</th>
                    <th class="text-center px-5 py-3.5 text-[11px] font-semibold text-gray-400 uppercase tracking-wider w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($pegawais as $pegawai)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full overflow-hidden bg-gray-100 border border-gray-200">
                                    @if($pegawai->foto)
                                        <img src="{{ asset('storage/' . $pegawai->foto) }}" alt="{{ $pegawai->nama }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($pegawai->nama) }}&background=ede9fe&color=7c3aed&size=40" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-800">{{ $pegawai->nama }}</p>
                                    <p class="text-[11px] text-gray-400 font-mono"><i class="fas fa-id-badge mr-1 text-gray-300"></i>{{ $pegawai->nip }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-block px-2.5 py-1 rounded-lg bg-violet-50 text-xs font-medium text-violet-600 border border-violet-100">{{ $pegawai->jabatan }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.pegawai.edit', $pegawai) }}" class="w-8 h-8 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-500 flex items-center justify-center transition-colors" title="Edit">
                                    <i class="fas fa-pen text-xs"></i>
                                </a>
                                <form action="{{ route('admin.pegawai.destroy', $pegawai->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus pegawai ini?\n\nNama: {{ $pegawai->nama }}')" class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-100 text-red-400 hover:text-red-500 flex items-center justify-center transition-colors" title="Hapus">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-5 py-16 text-center">
                            <div class="text-gray-300 mb-3"><i class="fas fa-user-slash text-4xl"></i></div>
                            <p class="text-sm font-semibold text-gray-400">Belum ada data pegawai</p>
                            <p class="text-xs text-gray-300 mt-1">Klik "Tambah Pegawai" untuk memulai.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection