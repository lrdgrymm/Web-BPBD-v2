@extends('layouts.app')
@section('title', 'Dokumen Publik')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/bg-sejarah.jpg') }}');">
    <div class="container">
        <h1>Pusat Dokumen</h1>
        <p>Unduh dokumen publik, laporan, dan materi sosialisasi resmi dari BPBD Lampung Barat.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container">
        <article class="main-content animate-on-scroll" style="width: 100%;">
            <h2><i class="fas fa-folder-open" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Dokumen Publik</h2>
            <p style="color:#64748b; margin-bottom:1.5rem;">Berikut adalah dokumen yang dapat diakses dan diunduh oleh publik.</p>

            <div style="overflow-x:auto;">
                <table class="pegawai-table">
                    <thead>
                        <tr>
                            <th style="width:5%;">No</th>
                            <th>Nama Dokumen</th>
                            <th>Kategori</th>
                            <th style="text-align:center; width:15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dokumens as $dokumen)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:0.75rem;">
                                        <div style="width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,#dc2626,#ef4444);display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0;font-size:0.85rem;">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                        <span style="font-weight:500;">{{ $dokumen->nama_dokumen }}</span>
                                    </div>
                                </td>
                                <td><span style="padding:0.3rem 0.75rem; background:var(--bg-section); border-radius:20px; font-size:0.82rem; font-weight:500; color:#475569;">{{ $dokumen->kategori }}</span></td>
                                <td style="text-align: center;">
                                    <a href="{{ route('dokumen.public.download', $dokumen->id) }}" 
                                       style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.5rem 1rem; background:linear-gradient(135deg, #059669, #10b981); color:white; border-radius:8px; font-size:0.82rem; font-weight:600; transition:all 0.3s;" onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                                        <i class="fas fa-download"></i> Unduh
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 2rem; color:#94a3b8;">
                                    <i class="fas fa-folder-open" style="font-size:2rem; margin-bottom:0.5rem; display:block;"></i>
                                    Belum ada dokumen untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 2rem;">
                {{ $dokumens->links() }}
            </div>
        </article>
    </div>
</section>

@endsection