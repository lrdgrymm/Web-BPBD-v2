@extends('layouts.app')
@section('title', 'Peringatan Dini')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-3.jpg') }}');">
    <div class="container">
        <h1>Peringatan Dini Bencana</h1>
        <p>Informasi peringatan dini cuaca dan potensi bencana di wilayah Lampung Barat.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container">
        <article class="main-content animate-on-scroll" style="width: 100%;">
            <h2><i class="fas fa-satellite-dish" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Sistem Peringatan Dini</h2>
            <p>Sistem Peringatan Dini (EWS) adalah serangkaian sistem komunikasi untuk memberitahukan akan timbulnya kejadian alam. Informasi ini disebarluaskan secara cepat dan akurat agar dapat diambil tindakan antisipasi untuk mengurangi risiko.</p>

            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--border-color);">

            {{-- Alert Box --}}
            <div class="animate-on-scroll" style="border: 2px solid #f59e0b; border-radius: 12px; padding: 1.5rem; background: linear-gradient(135deg, #fffbeb, #fef3c7); margin-bottom:2rem;">
                <h3 style="color: #b45309; margin-bottom: 0.75rem; display:flex; align-items:center; gap:0.5rem;">
                    <span style="width:36px;height:36px;border-radius:8px;background:#f59e0b;display:inline-flex;align-items:center;justify-content:center;color:white;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </span>
                    Peringatan Dini Aktif
                </h3>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.75rem; margin-top:1rem;">
                    <div style="padding:0.75rem; background:white; border-radius:8px;">
                        <strong style="font-size:0.8rem; text-transform:uppercase; color:#92400e;">Jenis</strong>
                        <p style="font-size:0.9rem; margin-top:0.25rem;">Potensi Hujan Lebat & Angin Kencang</p>
                    </div>
                    <div style="padding:0.75rem; background:white; border-radius:8px;">
                        <strong style="font-size:0.8rem; text-transform:uppercase; color:#92400e;">Wilayah</strong>
                        <p style="font-size:0.9rem; margin-top:0.25rem;">Sebagian besar Kabupaten Lampung Barat</p>
                    </div>
                    <div style="padding:0.75rem; background:white; border-radius:8px;">
                        <strong style="font-size:0.8rem; text-transform:uppercase; color:#92400e;">Waktu Berlaku</strong>
                        <p style="font-size:0.9rem; margin-top:0.25rem;">Data real-time dari BMKG</p>
                    </div>
                    <div style="padding:0.75rem; background:white; border-radius:8px;">
                        <strong style="font-size:0.8rem; text-transform:uppercase; color:#92400e;">Himbauan</strong>
                        <p style="font-size:0.9rem; margin-top:0.25rem;">Waspada banjir, longsor & pohon tumbang</p>
                    </div>
                </div>
            </div>

            {{-- Tips Section --}}
            <h2><i class="fas fa-shield-alt" style="color:var(--accent-orange);margin-right:0.5rem;"></i>Langkah Kesiapsiagaan</h2>
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1rem; margin-top:1rem;">
                @php
                $tips = [
                    ['icon'=>'fas fa-box-open','title'=>'Siapkan Tas Darurat','desc'=>'Siapkan tas berisi dokumen penting, obat-obatan, air minum, dan makanan kering.'],
                    ['icon'=>'fas fa-route','title'=>'Kenali Jalur Evakuasi','desc'=>'Pahami rute evakuasi dan titik kumpul terdekat dari lokasi Anda.'],
                    ['icon'=>'fas fa-broadcast-tower','title'=>'Pantau Info Resmi','desc'=>'Ikuti informasi dari BPBD dan BMKG, hindari berita hoax.'],
                    ['icon'=>'fas fa-users','title'=>'Koordinasi Keluarga','desc'=>'Tentukan titik pertemuan keluarga jika terpisah saat bencana.'],
                ];
                @endphp
                @foreach($tips as $tip)
                <div class="animate-on-scroll" style="padding:1.25rem; border:1px solid var(--border-color); border-radius:12px; text-align:center; transition:all 0.3s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.transform='none';this.style.boxShadow='none'">
                    <div style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,var(--accent-blue),var(--accent-blue-light));display:flex;align-items:center;justify-content:center;color:white;margin:0 auto 0.75rem;font-size:1.1rem;">
                        <i class="{{ $tip['icon'] }}"></i>
                    </div>
                    <h4 style="font-size:0.95rem;font-weight:600;margin-bottom:0.4rem;">{{ $tip['title'] }}</h4>
                    <p style="font-size:0.85rem;color:#64748b;">{{ $tip['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </article>
    </div>
</section>

@endsection