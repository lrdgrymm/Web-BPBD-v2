@extends('layouts.app')
@section('title', 'Data Pegawai')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-3.jpg') }}');">
    <div class="container">
        <h1>Data Pegawai</h1>
        <p>Daftar Aparatur Sipil Negara (ASN) dan Tenaga Kontrak di Lingkungan BPBD Kabupaten Lampung Barat.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container page-content-grid">
        <article class="main-content animate-on-scroll">
            <h2><i class="fas fa-users" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Daftar Pegawai</h2>
            <p style="color:#64748b; margin-bottom:1rem;">Berikut adalah daftar pegawai yang bertugas di BPBD Kabupaten Lampung Barat.</p>

            <div style="overflow-x:auto;">
                <table class="pegawai-table">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 12%;">Foto</th>
                            <th>NIP</th>
                            <th>Nama Lengkap</th>
                            <th>Jabatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pegawais as $pegawai)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($pegawai->foto)
                                        <img src="{{ asset('storage/' . $pegawai->foto) }}" alt="{{ $pegawai->nama }}" class="pegawai-foto">
                                    @else
                                        <div class="pegawai-foto" style="background:linear-gradient(135deg,var(--accent-blue),var(--accent-blue-light));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:1rem;">
                                            {{ strtoupper(substr($pegawai->nama, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td style="font-size:0.85rem; color:#64748b;">{{ $pegawai->nip }}</td>
                                <td style="font-weight:500;">{{ $pegawai->nama }}</td>
                                <td><span style="padding:0.25rem 0.6rem; background:var(--bg-section); border-radius:6px; font-size:0.82rem; font-weight:500;">{{ $pegawai->jabatan }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 2rem; color:#94a3b8;">
                                    <i class="fas fa-users-slash" style="font-size:2rem; display:block; margin-bottom:0.5rem;"></i>
                                    Belum ada data pegawai untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <x-news-sidebar />
    </div>
</section>

@endsection