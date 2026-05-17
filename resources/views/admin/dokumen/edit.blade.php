@extends('layouts.admin')
@section('title', 'Edit Dokumen')
@section('subtitle', 'Perbarui informasi dokumen')
@section('content')

<div class="flex items-center justify-between mb-6">
    <a href="{{ route('admin.dokumen.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 transition-colors font-medium"><i class="fas fa-arrow-left text-xs"></i> Kembali</a>
</div>

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 rounded-xl border border-red-100">
        <div class="flex items-center gap-2 text-red-600 font-semibold text-sm mb-2"><i class="fas fa-exclamation-circle"></i> Gagal Menyimpan</div>
        <ul class="list-disc list-inside text-sm text-red-500 space-y-0.5">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-100 p-6">
        <form action="{{ route('admin.dokumen.update', $dokumen) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-5">
                <label for="nama_dokumen" class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Nama Dokumen</label>
                <input type="text" id="nama_dokumen" name="nama_dokumen" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100 transition-all" value="{{ old('nama_dokumen', $dokumen->nama_dokumen) }}" required>
            </div>

            <div class="mb-6">
                <label for="kategori" class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Kategori</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-300"><i class="fas fa-tag"></i></span>
                    <input type="text" id="kategori" name="kategori" class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100 transition-all" value="{{ old('kategori', $dokumen->kategori) }}" required>
                </div>
            </div>

            <hr class="border-gray-100 my-6">

            {{-- Current file info --}}
            <div class="mb-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-400 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-file-lines"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-700">File saat ini</p>
                        <p class="text-xs text-gray-400 font-mono truncate">{{ basename($dokumen->file_path) }}</p>
                    </div>
                    <a href="{{ route('admin.dokumen.download', $dokumen) }}" class="ml-auto text-xs text-blue-500 hover:text-blue-600 font-medium flex items-center gap-1">
                        <i class="fas fa-download text-[10px]"></i> Download
                    </a>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Ganti File (Opsional)</label>
                <div class="relative w-full h-36 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 hover:bg-gray-100 hover:border-brand-300 transition-all duration-200 group flex flex-col items-center justify-center text-center cursor-pointer overflow-hidden">
                    <input type="file" name="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" onchange="updateFileName(this)">
                    <div id="file-placeholder" class="z-10">
                        <div class="w-10 h-10 rounded-lg bg-gray-200/70 text-gray-400 flex items-center justify-center mx-auto mb-2 group-hover:bg-brand-100 group-hover:text-brand-500 transition-colors"><i class="fas fa-arrows-rotate"></i></div>
                        <p class="text-xs text-gray-400">Klik untuk mengganti file</p>
                    </div>
                    <div id="file-info" class="hidden z-10 absolute inset-0 bg-blue-50 flex flex-col items-center justify-center w-full h-full rounded-xl">
                        <i class="fas fa-file-circle-check text-2xl text-blue-500 mb-2"></i>
                        <p id="filename-display" class="font-semibold text-gray-700 px-4 truncate max-w-full text-sm">file.pdf</p>
                        <p class="text-[11px] text-blue-500 font-medium mt-1">File baru dipilih</p>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-xl shadow-sm shadow-blue-500/25 hover:shadow-md transition-all duration-200 flex items-center justify-center gap-2">
                <i class="fas fa-save text-sm"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<script>
function updateFileName(input) {
    const placeholder = document.getElementById('file-placeholder');
    const fileInfo = document.getElementById('file-info');
    const filenameDisplay = document.getElementById('filename-display');
    if (input.files && input.files[0]) {
        filenameDisplay.textContent = input.files[0].name;
        placeholder.classList.add('hidden');
        fileInfo.classList.remove('hidden');
        fileInfo.classList.add('flex');
    }
}
</script>
@endsection
