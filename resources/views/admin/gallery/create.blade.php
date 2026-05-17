@extends('layouts.admin')
@section('title', 'Tambah Galeri')
@section('subtitle', 'Upload foto atau video dokumentasi')
@section('content')

<div class="flex items-center justify-between mb-6">
    <a href="{{ route('admin.gallery.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 transition-colors font-medium"><i class="fas fa-arrow-left text-xs"></i> Kembali</a>
</div>

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 rounded-xl border border-red-100">
        <div class="flex items-center gap-2 text-red-600 font-semibold text-sm mb-2"><i class="fas fa-exclamation-circle"></i> Gagal Menyimpan</div>
        <ul class="list-disc list-inside text-sm text-red-500 space-y-0.5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="max-w-3xl mx-auto">
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="bg-white rounded-xl border border-gray-100 p-6">

            {{-- Title & Description --}}
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Judul / Caption</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition-all placeholder-gray-300" placeholder="Contoh: Evakuasi Korban Banjir...">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Keterangan (Opsional)</label>
                    <textarea name="keterangan" rows="2" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition-all placeholder-gray-300" placeholder="Deskripsi singkat...">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <hr class="border-gray-100 mb-6">

            {{-- Media Type --}}
            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-500 mb-3 uppercase tracking-wider">Tipe Media</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="tipe" value="foto" class="peer sr-only" {{ old('tipe', 'foto') == 'foto' ? 'checked' : '' }} onchange="toggleMediaType()">
                        <div class="p-3 rounded-xl border border-gray-200 bg-gray-50 peer-checked:border-amber-400 peer-checked:bg-amber-50 hover:bg-gray-100 transition-all text-center flex items-center justify-center gap-2">
                            <i class="fas fa-camera text-gray-400 peer-checked:text-amber-500"></i>
                            <span class="text-sm font-semibold text-gray-600">Foto</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="tipe" value="video" class="peer sr-only" {{ old('tipe') == 'video' ? 'checked' : '' }} onchange="toggleMediaType()">
                        <div class="p-3 rounded-xl border border-gray-200 bg-gray-50 peer-checked:border-amber-400 peer-checked:bg-amber-50 hover:bg-gray-100 transition-all text-center flex items-center justify-center gap-2">
                            <i class="fas fa-video text-gray-400 peer-checked:text-amber-500"></i>
                            <span class="text-sm font-semibold text-gray-600">Video</span>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Source Type --}}
            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-500 mb-3 uppercase tracking-wider">Sumber Media</label>
                <div class="flex rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                    <label class="flex-1 cursor-pointer border-r border-gray-200">
                        <input type="radio" name="sumber_tipe" value="upload" class="peer sr-only" {{ old('sumber_tipe', 'upload') == 'upload' ? 'checked' : '' }} onchange="toggleSourceType()">
                        <div class="px-4 py-2.5 text-sm font-semibold text-gray-500 peer-checked:bg-white peer-checked:text-gray-800 peer-checked:shadow-sm transition-all text-center"><i class="fas fa-cloud-arrow-up mr-1.5 text-xs"></i>Upload File</div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="sumber_tipe" value="link" class="peer sr-only" {{ old('sumber_tipe') == 'link' ? 'checked' : '' }} onchange="toggleSourceType()">
                        <div class="px-4 py-2.5 text-sm font-semibold text-gray-500 peer-checked:bg-white peer-checked:text-gray-800 peer-checked:shadow-sm transition-all text-center"><i class="fas fa-link mr-1.5 text-xs"></i>Link Eksternal</div>
                    </label>
                </div>
            </div>

            {{-- Upload Area --}}
            <div id="input-upload" class="mb-6">
                <div class="relative w-full h-48 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 hover:bg-gray-100 hover:border-amber-300 transition-all group flex flex-col items-center justify-center text-center cursor-pointer overflow-hidden">
                    <input type="file" name="file_upload" id="file-input-accept" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" onchange="previewFile(this)">
                    <div id="upload-placeholder" class="z-10 pointer-events-none p-4">
                        <div class="w-12 h-12 rounded-xl bg-gray-200/70 text-gray-400 flex items-center justify-center mx-auto mb-3 group-hover:bg-amber-100 group-hover:text-amber-500 transition-colors"><i class="fas fa-plus text-xl"></i></div>
                        <h4 class="font-medium text-gray-500 text-sm">Klik untuk memilih file</h4>
                        <p class="text-[11px] text-gray-400 mt-1" id="format-text">JPG, PNG (Maks. 5MB)</p>
                    </div>
                    <div id="file-preview-box" class="hidden absolute inset-0 z-10 w-full h-full bg-gray-100 flex items-center justify-center rounded-xl"></div>
                </div>
            </div>

            {{-- Link Area --}}
            <div id="input-link" class="hidden mb-6">
                <label class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">URL Media</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-300"><i class="fas fa-globe"></i></span>
                    <input type="url" name="link_url" value="{{ old('link_url') }}" class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition-all placeholder-gray-300" placeholder="https://youtube.com/watch?v=...">
                </div>
                <p class="text-[11px] text-gray-400 mt-1.5">Mendukung link YouTube atau direct link media.</p>
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl shadow-sm shadow-amber-500/25 hover:shadow-md transition-all duration-200 flex items-center justify-center gap-2">
                <i class="fas fa-save text-sm"></i> Simpan ke Galeri
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const fileInput = document.getElementById('file-input-accept');
    const inputUploadSection = document.getElementById('input-upload');
    const inputLinkSection = document.getElementById('input-link');
    const formatText = document.getElementById('format-text');
    const uploadPlaceholder = document.getElementById('upload-placeholder');
    const previewBox = document.getElementById('file-preview-box');

    function toggleMediaType() {
        const type = document.querySelector('input[name="tipe"]:checked').value;
        fileInput.value = ''; previewBox.innerHTML = ''; previewBox.classList.add('hidden'); uploadPlaceholder.classList.remove('hidden');
        if (type === 'foto') { fileInput.accept = 'image/jpeg,image/png,image/gif,image/webp'; formatText.textContent = 'JPG, PNG, WEBP (Maks. 5MB)'; }
        else { fileInput.accept = 'video/mp4,video/quicktime,video/x-msvideo'; formatText.textContent = 'MP4, AVI (Maks. 20MB)'; }
    }

    function toggleSourceType() {
        const source = document.querySelector('input[name="sumber_tipe"]:checked').value;
        if (source === 'upload') { inputUploadSection.classList.remove('hidden'); inputLinkSection.classList.add('hidden'); }
        else { inputUploadSection.classList.add('hidden'); inputLinkSection.classList.remove('hidden'); }
    }

    function previewFile(input) {
        const file = input.files[0]; if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            previewBox.innerHTML = ''; previewBox.classList.remove('hidden'); uploadPlaceholder.classList.add('hidden');
            const resetBtn = document.createElement('div');
            resetBtn.className = 'absolute top-2 right-2 w-7 h-7 bg-white rounded-lg border border-gray-200 hover:bg-red-50 text-gray-400 hover:text-red-500 flex items-center justify-center cursor-pointer z-50 shadow-sm transition-colors';
            resetBtn.innerHTML = '<i class="fas fa-times text-xs"></i>';
            resetBtn.onclick = function(ev) { ev.preventDefault(); fileInput.value = ''; previewBox.classList.add('hidden'); uploadPlaceholder.classList.remove('hidden'); };
            previewBox.appendChild(resetBtn);
            if (file.type.startsWith('image/')) { const img = document.createElement('img'); img.src = e.target.result; img.className = 'w-full h-full object-contain rounded-xl'; previewBox.appendChild(img); }
            else if (file.type.startsWith('video/')) { const video = document.createElement('video'); video.src = e.target.result; video.controls = true; video.className = 'w-full h-full object-contain rounded-xl'; previewBox.appendChild(video); }
        }
        reader.readAsDataURL(file);
    }

    document.addEventListener('DOMContentLoaded', () => { toggleMediaType(); toggleSourceType(); });
</script>
@endpush