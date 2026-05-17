@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')

{{-- Header Page --}}
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800 uppercase tracking-wide flex items-center gap-2">
            <i class="fas fa-pen-square text-gray-500"></i> Tambah Berita Baru
        </h2>
        <p class="text-sm text-gray-600">Buat postingan informasi atau kegiatan terbaru.</p>
    </div>
    <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 border border-gray-400 text-gray-700 rounded hover:bg-gray-300 transition-colors text-sm font-bold">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- KOLOM KIRI: KONTEN UTAMA (Lebar 2/3) --}}
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Card: Editor -->
            <div class="bg-white border border-gray-300 rounded shadow-sm p-6">
                
                <!-- Input Judul -->
                <div class="mb-6">
                    <label for="judul" class="block text-sm font-bold text-gray-700 mb-2 uppercase">Judul Berita</label>
                    <input type="text" name="judul" id="judul" 
                        class="w-full px-3 py-2 rounded bg-white border border-gray-400 text-gray-900 text-lg font-semibold focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors placeholder-gray-400"
                        placeholder="Contoh: BPBD Salurkan Bantuan Logistik..." required>
                </div>

                <!-- Input Isi Berita -->
                <div>
                    <label for="isi_berita" class="block text-sm font-bold text-gray-700 mb-2 uppercase">Konten Berita</label>
                    <div class="relative">
                        <textarea name="isi_berita" id="isi_berita" rows="15" 
                            class="w-full px-3 py-2 rounded bg-white border border-gray-400 text-gray-900 leading-relaxed focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors placeholder-gray-400"
                            placeholder="Tuliskan detail berita disini..."></textarea>
                        
                        <!-- Hint kecil -->
                        <div class="mt-1 text-right">
                            <span class="text-xs text-gray-500 bg-gray-100 border border-gray-300 px-2 py-1 rounded">
                                Tip: Gunakan Enter untuk paragraf baru
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Card: Link External (Opsional) -->
            <div class="bg-white border border-gray-300 rounded shadow-sm p-6">
                <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2 uppercase border-b border-gray-200 pb-2">
                    <i class="fas fa-link text-gray-500"></i> Referensi / Sumber Luar
                </h3>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">External Link (Opsional)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-gray-500"><i class="fas fa-globe"></i></span>
                        <input type="url" name="external_link" 
                            class="w-full pl-9 pr-3 py-2 rounded bg-white border border-gray-400 text-gray-900 text-sm focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                            placeholder="https://...">
                    </div>
                    <p class="text-xs text-gray-500 mt-1 italic">Isi jika berita ini mengarah ke website lain (misal: berita nasional).</p>
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN: METADATA & PUBLISH (Lebar 1/3) --}}
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Card: Publish Action -->
            <div class="bg-white border border-gray-300 rounded shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-4 uppercase border-b border-gray-200 pb-2">Terbitkan</h3>
                
                <!-- Input Tanggal -->
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-600 mb-1">TANGGAL PUBLIKASI</label>
                    <input type="date" name="tanggal_publikasi" 
                        class="w-full px-3 py-2 rounded bg-white border border-gray-400 text-gray-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                        value="{{ date('Y-m-d') }}">
                </div>

                <!-- Input Penulis -->
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-600 mb-1">PENULIS</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-gray-500"><i class="fas fa-user"></i></span>
                        <input type="text" name="penulis" 
                            class="w-full pl-9 pr-3 py-2 rounded bg-white border border-gray-400 text-gray-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-colors"
                            value="{{ Auth::user()->name ?? 'Admin' }}"> 
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <button type="submit" class="w-full py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded border border-emerald-800 shadow-sm transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> Simpan & Terbitkan
                    </button>
                </div>
            </div>

            <!-- Card: Upload Gambar -->
            <div class="bg-white border border-gray-300 rounded shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-4 uppercase border-b border-gray-200 pb-2">Gambar Utama</h3>
                
                <div class="relative w-full h-56 rounded border-2 border-dashed border-gray-400 bg-gray-50 hover:bg-gray-100 transition-colors group flex flex-col items-center justify-center text-center cursor-pointer overflow-hidden">
                    
                    <!-- Input File Hidden -->
                    <input type="file" name="gambar" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewImage(this)">
                    
                    <!-- Placeholder Content -->
                    <div id="upload-placeholder" class="p-4">
                        <div class="w-12 h-12 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center mx-auto mb-3 border border-gray-300">
                            <i class="fas fa-cloud-upload-alt text-xl"></i>
                        </div>
                        <p class="text-sm font-bold text-gray-600">Pilih File Gambar</p>
                        <p class="text-xs text-gray-500 mt-1">JPG, PNG (Max. 2MB)</p>
                    </div>

                    <!-- Preview Image Container -->
                    <img id="image-preview" src="#" alt="Preview" class="absolute inset-0 w-full h-full object-cover hidden">
                </div>
            </div>

        </div>
    </div>

</form>

{{-- Script Sederhana untuk Preview Gambar --}}
<script>
    function previewImage(input) {
        const preview = document.getElementById('image-preview');
        const placeholder = document.getElementById('upload-placeholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('opacity-0'); 
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@endsection