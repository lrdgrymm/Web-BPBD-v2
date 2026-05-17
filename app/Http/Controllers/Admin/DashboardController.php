<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\Pegawai; 
use App\Models\Gallery; 

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard admin.
     */
    public function index()
    {
        // 2. HITUNG JUMLAH DATA DARI DATABASE
        $jumlah_berita = Berita::count();
        $jumlah_dokumen = Dokumen::count();
        $jumlah_pegawai = Pegawai::count(); // Hitung total pegawai
        $jumlah_galeri = Gallery::count();   // Hitung total galeri

        // 3. KIRIM SEMUA DATA KE VIEW
        // Fungsi compact() sama saja dengan array ['key' => $val], tapi lebih ringkas
        return view('admin.dashboard', compact(
            'jumlah_berita', 
            'jumlah_dokumen', 
            'jumlah_pegawai', 
            'jumlah_galeri'
        ));
    }
}