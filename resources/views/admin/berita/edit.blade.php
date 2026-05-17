@extends('layouts.admin')
@section('title', 'Edit Berita')
@section('subtitle', 'Perbarui konten artikel')
@section('content')

<div class="flex items-center justify-between mb-6">
    <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 transition-colors font-medium">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>
</div>

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 rounded-xl border border-red-100">
        <div class="flex items-center gap-2 text-red-600 font-semibold text-sm mb-2"><i class="fas fa-exclamation-circle"></i> Terjadi Kesalahan</div>
        <ul class="list-disc list-inside text-sm text-red-500 space-y-0.5">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <div class="mb-5">
                    <label for="judul" class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Judul Berita</label>
                    <input type="text" name="judul" id="judul" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 text-base font-semibold focus:outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100 transition-all" value="{{ old('judul', $berita->judul) }}" required>
                </div>
                <div>
                    <label for="isi_berita" class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Konten Berita</label>
                    <textarea name="isi_berita" id="isi_berita" rows="14" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 leading-relaxed focus:outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100 transition-all">{{ old('isi_berita', $berita->isi_berita) }}</textarea>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <h3 class="text-xs font-semibold text-gray-500 mb-3 uppercase tracking-wider flex items-center gap-2"><i class="fas fa-link text-gray-300"></i> Referensi Luar</h3>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-300"><i class="fas fa-globe"></i></span>
                    <input type="url" name="external_link" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 text-sm focus:outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100 transition-all" value="{{ old('external_link', $berita->external_link) }}">
                </div>
            </div>
        </div>
        <div class="lg:col-span-1 space-y-5">
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <h3 class="text-xs font-semibold text-gray-500 mb-4 uppercase tracking-wider">Atur Publikasi</h3>
                <div class="mb-4">
                    <label class="block text-xs font-medium text-gray-500 mb-1.5">Tanggal</label>
                    <input type="date" name="tanggal_publikasi" class="w-full px-3 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 text-sm focus:outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100 transition-all" value="{{ old('tanggal_publikasi', $berita->tanggal_publikasi) }}">
                </div>
                <div class="mb-5">
                    <label class="block text-xs font-medium text-gray-500 mb-1.5">Penulis</label>
                    <input type="text" name="penulis" class="w-full px-3 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 text-sm focus:outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100 transition-all" value="{{ old('penulis', $berita->penulis) }}">
                </div>
                <button type="submit" class="w-full py-3 px-4 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold rounded-xl shadow-sm shadow-emerald-500/25 hover:shadow-md transition-all duration-200 flex items-center justify-center gap-2">
                    <i class="fas fa-save text-sm"></i> Simpan Perubahan
                </button>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <h3 class="text-xs font-semibold text-gray-500 mb-3 uppercase tracking-wider">Gambar Saat Ini</h3>
                <div class="rounded-xl overflow-hidden border border-gray-100 mb-4">
                    <img src="{{ asset('storage/berita/' . $berita->gambar) }}" alt="Current" class="w-full h-auto object-cover">
                </div>
                <h3 class="text-xs font-semibold text-gray-500 mb-3 uppercase tracking-wider">Ganti Gambar (Opsional)</h3>
                <div class="relative w-full h-32 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 hover:bg-gray-100 hover:border-brand-300 transition-all group flex items-center justify-center cursor-pointer overflow-hidden">
                    <input type="file" name="gambar" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewImage(this)" accept="image/*">
                    <div id="upload-placeholder" class="text-center"><div class="w-10 h-10 rounded-lg bg-gray-200/70 text-gray-400 flex items-center justify-center mx-auto mb-2 group-hover:bg-brand-100 group-hover:text-brand-500 transition-colors"><i class="fas fa-camera"></i></div><p class="text-xs text-gray-400">Klik untuk ganti</p></div>
                    <img id="image-preview" src="#" alt="Preview" class="absolute inset-0 w-full h-full object-cover hidden rounded-xl">
                </div>
            </div>
        </div>
    </div>
</form>
<script>
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('upload-placeholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) { preview.src = e.target.result; preview.classList.remove('hidden'); placeholder.classList.add('hidden'); }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection