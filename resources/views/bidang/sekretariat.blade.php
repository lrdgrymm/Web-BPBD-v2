@extends('layouts.app')
@section('title', 'Sekretariat')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/bg-sejarah.jpg') }}');">
    <div class="container">
        <h1>Sekretariat</h1>
        <p>Motor penggerak administrasi dan tata kelola organisasi BPBD.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container page-content-grid">
        <article class="main-content animate-on-scroll">
            <h2><i class="fas fa-building" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Motor Penggerak Organisasi</h2>
            <p>Sekretariat merupakan unit kerja yang berfungsi sebagai pusat administrasi dan pendukung utama bagi seluruh bidang di lingkungan BPBD Kabupaten Lampung Barat. Peran kami adalah memastikan kelancaran operasional organisasi dan tata kelola administrasi yang baik.</p>

            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--border-color);">

            <h2><i class="fas fa-clipboard-list" style="color:var(--accent-orange);margin-right:0.5rem;"></i>Lingkup Tugas</h2>

            <div class="animate-on-scroll" style="margin-bottom: 1.25rem; padding: 1.25rem; border-left: 4px solid var(--accent-orange); background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">Perencanaan, Evaluasi, dan Pelaporan</h3>
                <p style="font-size:0.9rem; color:#64748b;">Menyusun rencana program dan anggaran, melakukan evaluasi kinerja, serta menyusun laporan kegiatan dan keuangan secara berkala.</p>
            </div>

            <div class="animate-on-scroll" style="margin-bottom: 1.25rem; padding: 1.25rem; border-left: 4px solid var(--accent-blue); background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">Administrasi Umum dan Kepegawaian</h3>
                <p style="font-size:0.9rem; color:#64748b;">Melaksanakan urusan ketatausahaan, surat-menyurat, kearsipan, serta pengelolaan administrasi kepegawaian.</p>
            </div>

            <div class="animate-on-scroll" style="margin-bottom: 1.25rem; padding: 1.25rem; border-left: 4px solid #059669; background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">Pengelolaan Keuangan dan Aset</h3>
                <p style="font-size:0.9rem; color:#64748b;">Melaksanakan seluruh proses administrasi keuangan dan bertanggung jawab atas inventarisasi serta pengelolaan aset milik BPBD.</p>
            </div>
        </article>

        <x-news-sidebar />
    </div>
</section>

@endsection