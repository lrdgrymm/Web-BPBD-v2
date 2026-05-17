@extends('layouts.admin')
@section('title', 'Upload Dokumen')
@section('subtitle', 'Tambahkan arsip regulasi atau laporan')
@section('content')

<div class="flex items-center justify-between mb-6">
    <a href="{{ route('admin.dokumen.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 transition-colors font-medium"><i class="fas fa-arrow-left text-xs"></i> Kembali</a>
</div>

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 rounded-xl border border-red-100">
        <div class="flex items-center gap-2 text-red-600 font-semibold text-sm mb-2"><i class="fas fa-exclamation-circle"></i> Gagal Mengupload</div>
        <ul class="list-disc list-inside text-sm text-red-500 space-y-0.5">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-100 p-6">
        <form action="{{ route('admin.dokumen.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-5">
                <label for="nama_dokumen" class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Nama Dokumen</label>
                <input type="text" id="nama_dokumen" name="nama_dokumen" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100 transition-all placeholder-gray-300" value="{{ old('nama_dokumen') }}" placeholder="Contoh: Laporan Kinerja 2025" required>
            </div>

            <div class="mb-6">
                <label for="kategori" class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Kategori</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-300"><i class="fas fa-tag"></i></span>
                    <input type="text" id="kategori" name="kategori" class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100 transition-all placeholder-gray-300" value="{{ old('kategori') }}" placeholder="Contoh: Perencanaan, Regulasi, Laporan" required>
                </div>
                <p class="text-[11px] text-gray-400 mt-1.5">Gunakan kategori umum agar mudah dicari.</p>
            </div>

            <hr class="border-gray-100 my-6">

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">File Dokumen</label>
                <div class="relative w-full h-44 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 hover:bg-gray-100 hover:border-brand-300 transition-all duration-200 group flex flex-col items-center justify-center text-center cursor-pointer overflow-hidden">
                    <input type="file" id="file" name="file" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" onchange="updateFileName(this)">
                    <div id="file-placeholder" class="z-10">
                        <div class="w-12 h-12 rounded-xl bg-gray-200/70 text-gray-400 flex items-center justify-center mx-auto mb-3 group-hover:bg-brand-100 group-hover:text-brand-500 transition-colors"><i class="fas fa-cloud-arrow-up text-xl"></i></div>
                        <h4 class="font-medium text-gray-500 text-sm">Klik atau seret file kesini</h4>
                        <p class="text-[11px] text-gray-400 mt-1">PDF, DOCX, XLSX (Maks. 5MB)</p>
                    </div>
                    <div id="file-info" class="hidden z-10 absolute inset-0 bg-blue-50 flex flex-col items-center justify-center w-full h-full rounded-xl">
                        <i class="fas fa-file-circle-check text-3xl text-blue-500 mb-2"></i>
                        <p id="filename-display" class="font-semibold text-gray-700 px-4 truncate max-w-full text-sm">file.pdf</p>
                        <p class="text-[11px] text-blue-500 font-medium mt-1">Siap diupload</p>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-xl shadow-sm shadow-blue-500/25 hover:shadow-md transition-all duration-200 flex items-center justify-center gap-2">
                <i class="fas fa-cloud-arrow-up text-sm"></i> Upload Dokumen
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