@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan data dan akses cepat')

@section('content')

{{-- WELCOME CARD --}}
<div class="relative overflow-hidden bg-gradient-to-r from-brand-600 via-brand-700 to-brand-800 rounded-2xl p-6 lg:p-8 mb-8 text-white">
    {{-- Decorative circles --}}
    <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
    <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-white/5 rounded-full blur-xl"></div>
    
    <div class="relative flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <p class="text-brand-200 text-sm font-medium mb-1">Selamat datang kembali 👋</p>
            <h1 class="text-2xl lg:text-3xl font-bold tracking-tight">{{ Auth::user()->name }}</h1>
            <p class="text-brand-200/80 text-sm mt-1">Kelola konten website BPBD Lampung Barat dari sini.</p>
        </div>
        <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2.5 rounded-xl border border-white/10">
            <i class="far fa-calendar text-brand-200 text-sm"></i>
            <span class="text-sm font-medium">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
        </div>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
    
    {{-- Berita --}}
    <div class="group bg-white rounded-xl p-5 border border-gray-100 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-500/5 transition-all duration-300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-newspaper text-lg"></i>
            </div>
            <span class="text-xs font-medium text-emerald-500 bg-emerald-50 px-2 py-1 rounded-full">Artikel</span>
        </div>
        <h3 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $jumlah_berita ?? 0 }}</h3>
        <p class="text-xs text-gray-400 mt-1 font-medium">Total Berita</p>
    </div>

    {{-- Dokumen --}}
    <div class="group bg-white rounded-xl p-5 border border-gray-100 hover:border-blue-200 hover:shadow-lg hover:shadow-blue-500/5 transition-all duration-300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-file-alt text-lg"></i>
            </div>
            <span class="text-xs font-medium text-blue-500 bg-blue-50 px-2 py-1 rounded-full">Arsip</span>
        </div>
        <h3 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $jumlah_dokumen ?? 0 }}</h3>
        <p class="text-xs text-gray-400 mt-1 font-medium">Total Dokumen</p>
    </div>

    {{-- Pegawai --}}
    <div class="group bg-white rounded-xl p-5 border border-gray-100 hover:border-violet-200 hover:shadow-lg hover:shadow-violet-500/5 transition-all duration-300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-users text-lg"></i>
            </div>
            <span class="text-xs font-medium text-violet-500 bg-violet-50 px-2 py-1 rounded-full">SDM</span>
        </div>
        <h3 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $jumlah_pegawai ?? 0 }}</h3>
        <p class="text-xs text-gray-400 mt-1 font-medium">Total Pegawai</p>
    </div>

    {{-- Galeri --}}
    <div class="group bg-white rounded-xl p-5 border border-gray-100 hover:border-amber-200 hover:shadow-lg hover:shadow-amber-500/5 transition-all duration-300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-images text-lg"></i>
            </div>
            <span class="text-xs font-medium text-amber-500 bg-amber-50 px-2 py-1 rounded-full">Media</span>
        </div>
        <h3 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $jumlah_galeri ?? 0 }}</h3>
        <p class="text-xs text-gray-400 mt-1 font-medium">Total Galeri</p>
    </div>
</div>

{{-- QUICK ACTIONS --}}
<div class="bg-white rounded-xl border border-gray-100 p-6">
    <div class="flex items-center gap-2 mb-5">
        <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center">
            <i class="fas fa-bolt text-gray-400 text-sm"></i>
        </div>
        <h3 class="text-base font-bold text-gray-900">Aksi Cepat</h3>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        
        <a href="{{ route('admin.berita.create') }}" class="group flex items-center gap-3 p-4 rounded-xl bg-gray-50/50 border border-gray-100 hover:border-emerald-200 hover:bg-emerald-50/50 transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-pen-to-square"></i>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800 text-sm">Tulis Berita</h4>
                <p class="text-[11px] text-gray-400">Buat artikel baru</p>
            </div>
        </a>

        <a href="{{ route('admin.dokumen.create') }}" class="group flex items-center gap-3 p-4 rounded-xl bg-gray-50/50 border border-gray-100 hover:border-blue-200 hover:bg-blue-50/50 transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-cloud-arrow-up"></i>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800 text-sm">Upload Dokumen</h4>
                <p class="text-[11px] text-gray-400">Arsip laporan baru</p>
            </div>
        </a>

        <a href="{{ route('admin.gallery.create') }}" class="group flex items-center gap-3 p-4 rounded-xl bg-gray-50/50 border border-gray-100 hover:border-amber-200 hover:bg-amber-50/50 transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-camera"></i>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800 text-sm">Tambah Galeri</h4>
                <p class="text-[11px] text-gray-400">Foto & video kegiatan</p>
            </div>
        </a>

    </div>
</div>

@endsection