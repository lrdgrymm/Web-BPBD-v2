@extends('layouts.app')
@section('title', 'Rehabilitasi & Rekonstruksi')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-2.jpg') }}');">
    <div class="container">
        <h1>Bidang Rehabilitasi & Rekonstruksi</h1>
        <p>Membangun kembali lebih baik dan lebih aman pasca bencana.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container page-content-grid">
        <article class="main-content animate-on-scroll">
            <h2><i class="fas fa-tools" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Membangun Kembali Lebih Baik & Aman</h2>
            <p>Fase pasca-bencana adalah tahap krusial untuk memulihkan kehidupan masyarakat dan membangun kembali lingkungan yang terdampak. Bidang Rehabilitasi dan Rekonstruksi (RR) bertugas merencanakan dan melaksanakan program pemulihan secara terukur dan berkelanjutan.</p>

            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--border-color);">

            <h2><i class="fas fa-hard-hat" style="color:var(--accent-orange);margin-right:0.5rem;"></i>Lingkup Tugas</h2>

            <div class="animate-on-scroll" style="margin-bottom: 1.25rem; padding: 1.25rem; border-left: 4px solid #059669; background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">Rehabilitasi</h3>
                <p style="font-size:0.9rem; color:#64748b;">Upaya pemulihan yang berfokus pada perbaikan layanan publik dan pengembalian kondisi sosial-ekonomi masyarakat, mencakup perbaikan sarana dasar, pemulihan psikologis, dan peningkatan fungsi pelayanan publik.</p>
            </div>

            <div class="animate-on-scroll" style="margin-bottom: 1.25rem; padding: 1.25rem; border-left: 4px solid var(--accent-blue); background: var(--bg-light); border-radius: 0 12px 12px 0;">
                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom:0.4rem;">Rekonstruksi</h3>
                <p style="font-size:0.9rem; color:#64748b;">Pembangunan kembali semua prasarana dan sarana secara permanen dengan menerapkan prinsip "Build Back Better and Safer", memastikan infrastruktur baru lebih tangguh terhadap bencana di masa depan.</p>
            </div>
        </article>

        <x-news-sidebar />
    </div>
</section>

@endsection