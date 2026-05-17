<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Dokumen;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class FixDokumenPaths extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'dokumen:fix-paths {--dry-run : Preview perubahan tanpa mengeksekusi}';

    /**
     * The console command description.
     */
    protected $description = 'Perbaiki path file dokumen yang tersimpan hanya sebagai basename menjadi full relative path, dan pindahkan file dari lokasi lama jika perlu.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        
        if ($isDryRun) {
            $this->warn('🔍 MODE DRY-RUN: Tidak ada perubahan yang akan disimpan.');
            $this->newLine();
        }

        $dokumens = Dokumen::all();
        
        if ($dokumens->isEmpty()) {
            $this->info('✅ Tidak ada data dokumen di database. Tidak ada yang perlu diperbaiki.');
            return 0;
        }

        $this->info("📋 Ditemukan {$dokumens->count()} dokumen di database.");
        $this->newLine();

        $fixed = 0;
        $alreadyOk = 0;
        $fileMoved = 0;
        $errors = 0;

        foreach ($dokumens as $dokumen) {
            $currentPath = $dokumen->file_path;
            
            // Jika path sudah dimulai dengan 'dokumen/', artinya sudah benar
            if (str_starts_with($currentPath, 'dokumen/')) {
                // Cek apakah file ada di disk public
                if (Storage::disk('public')->exists($currentPath)) {
                    $alreadyOk++;
                    $this->line("  ✅ #{$dokumen->id} [{$dokumen->nama_dokumen}] — Path sudah benar: {$currentPath}");
                } else {
                    $this->error("  ❌ #{$dokumen->id} [{$dokumen->nama_dokumen}] — Path benar tapi FILE TIDAK DITEMUKAN: {$currentPath}");
                    $errors++;
                }
                continue;
            }

            // Path lama: hanya basename (contoh: abc123.pdf)
            // Target path baru: dokumen/abc123.pdf
            $newPath = 'dokumen/' . $currentPath;
            $this->warn("  🔧 #{$dokumen->id} [{$dokumen->nama_dokumen}]");
            $this->line("     Path lama : {$currentPath}");
            $this->line("     Path baru : {$newPath}");

            // Cek lokasi file yang mungkin
            $fileFound = false;

            // Lokasi 1: storage/app/public/dokumen/filename (dari store('public/dokumen'))
            $oldLocalPath = 'public/dokumen/' . $currentPath;
            // Lokasi 2: sudah di disk public (storage/app/public/dokumen/filename)
            $publicDiskPath = 'dokumen/' . $currentPath;

            if (Storage::disk('public')->exists($publicDiskPath)) {
                // File sudah ada di lokasi yang benar, hanya perlu update DB
                $this->info("     📁 File ditemukan di disk public. Update DB saja.");
                $fileFound = true;
            } elseif (Storage::disk('local')->exists($oldLocalPath)) {
                // File ada di disk local (storage/app/public/dokumen/) via store('public/dokumen')
                $this->info("     📁 File ditemukan di disk local. Akan dipindahkan ke disk public.");
                
                if (!$isDryRun) {
                    // Pindahkan file: baca dari local, tulis ke public disk
                    $content = Storage::disk('local')->get($oldLocalPath);
                    Storage::disk('public')->put($publicDiskPath, $content);
                    // Hapus file lama
                    Storage::disk('local')->delete($oldLocalPath);
                    $fileMoved++;
                }
                $fileFound = true;
            }

            if (!$fileFound) {
                $this->error("     ❌ FILE TIDAK DITEMUKAN di lokasi manapun!");
                $errors++;
                continue;
            }

            // Update path di database
            if (!$isDryRun) {
                $dokumen->update(['file_path' => $newPath]);
                $fixed++;
                $this->info("     ✅ Database diperbarui.");
            } else {
                $fixed++;
                $this->comment("     [DRY-RUN] Akan diperbarui ke: {$newPath}");
            }

            $this->newLine();
        }

        // Summary
        $this->newLine();
        $this->info('═══════════════════════════════════════');
        $this->info('📊 RINGKASAN:');
        $this->info("   Sudah benar  : {$alreadyOk}");
        $this->info("   Diperbaiki   : {$fixed}");
        $this->info("   File dipindah: {$fileMoved}");
        if ($errors > 0) {
            $this->error("   Error        : {$errors}");
        }
        $this->info('═══════════════════════════════════════');

        if ($isDryRun && $fixed > 0) {
            $this->newLine();
            $this->warn('💡 Jalankan tanpa --dry-run untuk menerapkan perubahan:');
            $this->line('   php artisan dokumen:fix-paths');
        }

        return 0;
    }
}
