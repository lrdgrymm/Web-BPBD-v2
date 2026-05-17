@extends('layouts.admin')
@section('title', 'Edit Pegawai')
@section('subtitle', 'Perbarui data profil pegawai')
@section('content')

<div class="flex items-center justify-between mb-6">
    <a href="{{ route('admin.pegawai.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 transition-colors font-medium"><i class="fas fa-arrow-left text-xs"></i> Kembali</a>
</div>

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 rounded-xl border border-red-100">
        <div class="flex items-center gap-2 text-red-600 font-semibold text-sm mb-2"><i class="fas fa-exclamation-circle"></i> Gagal Menyimpan</div>
        <ul class="list-disc list-inside text-sm text-red-500 space-y-0.5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-100 p-6">
        <form action="{{ route('admin.pegawai.update', $pegawai->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            {{-- Avatar --}}
            <div class="flex flex-col sm:flex-row items-center gap-6 p-5 bg-gray-50 rounded-xl border border-gray-100 mb-6">
                <div class="relative w-20 h-20 flex-shrink-0">
                    <div class="w-full h-full rounded-full border-2 border-gray-200 overflow-hidden bg-white p-0.5">
                        <div class="w-full h-full rounded-full overflow-hidden">
                            @if($pegawai->foto)
                                <img id="avatar-preview" src="{{ asset('storage/' . $pegawai->foto) }}" class="w-full h-full object-cover">
                            @else
                                <img id="avatar-preview" src="https://ui-avatars.com/api/?name={{ urlencode($pegawai->nama) }}&background=ede9fe&color=7c3aed&size=80" class="w-full h-full object-cover">
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex-1 text-center sm:text-left">
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wider">Foto Profil</label>
                    <p class="text-[11px] text-gray-400 mb-3">JPG/PNG, Rasio 1:1. Maks 2MB.</p>
                    <input type="file" name="foto" class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-violet-500 file:text-white hover:file:bg-violet-600 cursor-pointer" accept="image/*" onchange="previewAvatar(this)">
                </div>
            </div>

            <div class="mb-4">
                <label for="nama" class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-300"><i class="fas fa-id-card"></i></span>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $pegawai->nama) }}" required class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 font-semibold focus:outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition-all">
                </div>
            </div>

            <div class="mb-4">
                <label for="nip" class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">NIP</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-300"><i class="fas fa-barcode"></i></span>
                    <input type="text" name="nip" id="nip" value="{{ old('nip', $pegawai->nip) }}" required maxlength="18" pattern="[0-9]{18}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 font-mono tracking-wider focus:outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition-all">
                </div>
                <div class="flex justify-between mt-1.5">
                    <p class="text-[11px] text-gray-400">Wajib 18 digit.</p>
                    <p id="nip-counter" class="text-[11px] font-mono text-violet-500 font-semibold">{{ strlen($pegawai->nip) }}/18</p>
                </div>
            </div>

            <div class="mb-6">
                <label for="jabatan" class="block text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Jabatan</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-300"><i class="fas fa-briefcase"></i></span>
                    <input type="text" name="jabatan" id="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}" required class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition-all">
                </div>
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-violet-500 hover:bg-violet-600 text-white font-semibold rounded-xl shadow-sm shadow-violet-500/25 hover:shadow-md transition-all duration-200 flex items-center justify-center gap-2">
                <i class="fas fa-save text-sm"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewAvatar(input) {
        const preview = document.getElementById('avatar-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) { preview.src = e.target.result; }
            reader.readAsDataURL(input.files[0]);
        }
    }
    const nipInput = document.getElementById('nip');
    const nipCounter = document.getElementById('nip-counter');
    if(nipInput) {
        nipInput.addEventListener('input', function() {
            const len = this.value.length;
            nipCounter.textContent = len + "/18";
            if(len === 18) { nipCounter.classList.add('text-violet-500'); nipCounter.classList.remove('text-red-500'); }
            else { nipCounter.classList.remove('text-violet-500'); }
        });
    }
</script>
@endpush