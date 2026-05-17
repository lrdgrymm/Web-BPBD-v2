<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    /**
     * Menampilkan daftar semua dokumen.
     */
    public function index()
    {
        $dokumens = Dokumen::latest()->paginate(10);
        return view('admin.dokumen.index', compact('dokumens'));
    }

    /**
     * Menampilkan form untuk menambah dokumen baru.
     */
    public function create()
    {
        return view('admin.dokumen.create');
    }

    /**
     * Menyimpan dokumen baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        // Upload file ke storage/app/public/dokumen (disk 'public')
        $path = $request->file('file')->store('dokumen', 'public');

        Dokumen::create([
            'nama_dokumen' => $request->nama_dokumen,
            'kategori' => $request->kategori,
            'file_path' => $path, // Simpan full relative path: dokumen/namafile.pdf
        ]);

        return redirect()->route('admin.dokumen.index')->with('success', 'Dokumen berhasil di-upload.');
    }

    /**
     * Menampilkan form untuk mengedit dokumen.
     */
    public function edit(Dokumen $dokumen)
    {
        return view('admin.dokumen.edit', compact('dokumen'));
    }

    /**
     * Memperbarui data dokumen di database.
     */
    public function update(Request $request, Dokumen $dokumen)
    {
        $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        $filePath = $dokumen->file_path;
        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
                Storage::disk('public')->delete($dokumen->file_path);
            }
            // Upload file baru
            $filePath = $request->file('file')->store('dokumen', 'public');
        }

        $dokumen->update([
            'nama_dokumen' => $request->nama_dokumen,
            'kategori' => $request->kategori,
            'file_path' => $filePath,
        ]);

        return redirect()->route('admin.dokumen.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    /**
     * Menghapus dokumen dari database.
     */
    public function destroy($id)
    {
        $dokumen = Dokumen::find($id);

        if (!$dokumen) {
            return redirect()->route('admin.dokumen.index')
                ->with('error', 'Dokumen tidak ditemukan di database.');
        }

        // hapus file dari disk public
        if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
        }

        // hapus data
        $dokumen->delete();

        return redirect()->route('admin.dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }

    /**
     * Download dokumen (untuk admin).
     */
    public function download(Dokumen $dokumen)
    {
        if (Storage::disk('public')->exists($dokumen->file_path)) {
            return Storage::disk('public')->download($dokumen->file_path, $dokumen->nama_dokumen);
        }

        return redirect()->back()->with('error', 'File tidak ditemukan.');
    }
}
