<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    /**
     * Menangani download file untuk publik (Guest).
     * Mengambil file dari disk 'public' (storage/app/public/dokumen/)
     */
    public function downloadPublic($id)
    {
        // 1. Cari data dokumen
        $dokumen = Dokumen::findOrFail($id);

        // 2. Cek apakah file ada di disk public
        if (Storage::disk('public')->exists($dokumen->file_path)) {
            // Download file dengan nama dokumen asli
            $extension = pathinfo($dokumen->file_path, PATHINFO_EXTENSION);
            $downloadName = $dokumen->nama_dokumen . '.' . $extension;
            return Storage::disk('public')->download($dokumen->file_path, $downloadName);
        }

        // 3. Jika file tidak ditemukan
        return back()->with('error', 'Maaf, file fisik tidak ditemukan di server.');
    }
}