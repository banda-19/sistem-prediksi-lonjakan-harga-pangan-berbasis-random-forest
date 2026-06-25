<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Komoditas;
use App\Models\Provinsi;
use App\Models\HargaPangan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ImportDataPangan extends Command
{
    // Ini nama perintah yang akan kita ketik di terminal nanti
    protected $signature = 'import:pangan';
    protected $description = 'Import semua file CSV harga pangan sekaligus dengan Bulk Insert';

    public function handle()
    {
        $folderPath = storage_path('app/csv');

        // Cek apakah folder csv ada
        if (!File::exists($folderPath)) {
            $this->error("Folder {$folderPath} tidak ditemukan! Buat foldernya dan masukkan file CSV ke sana.");
            return;
        }

        $files = File::files($folderPath);

        if (count($files) === 0) {
            $this->warn("Tidak ada file CSV di dalam folder {$folderPath}.");
            return;
        }

        $this->info("Menyiapkan memori referensi Komoditas dan Provinsi...");
        // Trik Cepat: Tarik semua komoditas & provinsi ke memori agar tidak perlu bolak-balik nanya ke database
        $komoditasCache = Komoditas::pluck('id', 'nama_komoditas')->toArray();
        $provinsiCache = Provinsi::pluck('id', 'nama_provinsi')->toArray();

        foreach ($files as $file) {
            if ($file->getExtension() !== 'csv') continue;

            $this->info("Memproses file: " . $file->getFilename() . " ...");
            
            $handle = fopen($file->getRealPath(), 'r');
            fgetcsv($handle); // Lewati baris pertama (header CSV)

            $dataToInsert = [];
            $count = 0;

            DB::beginTransaction();
            try {
                while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                    $tanggal = $data[1];
                    $nama_komoditas = $data[3];
                    $nama_provinsi = $data[5];
                    $harga = $data[6];

                    // Cek atau buat komoditas baru di memori
                    if (!isset($komoditasCache[$nama_komoditas])) {
                        $newKomoditas = Komoditas::create(['nama_komoditas' => $nama_komoditas]);
                        $komoditasCache[$nama_komoditas] = $newKomoditas->id;
                    }
                    $komoditas_id = $komoditasCache[$nama_komoditas];

                    // Cek atau buat provinsi baru di memori
                    if (!isset($provinsiCache[$nama_provinsi])) {
                        $newProvinsi = Provinsi::create(['nama_provinsi' => $nama_provinsi]);
                        $provinsiCache[$nama_provinsi] = $newProvinsi->id;
                    }
                    $provinsi_id = $provinsiCache[$nama_provinsi];

                    // Siapkan antrean data
                    $dataToInsert[] = [
                        'komoditas_id' => $komoditas_id,
                        'provinsi_id'  => $provinsi_id,
                        'tanggal'      => $tanggal,
                        'harga'        => $harga,
                        // Jika menggunakan Laravel 11/timestamp, uncomment dua baris di bawah:
                        // 'created_at'   => now(),
                        // 'updated_at'   => now(),
                    ];

                    $count++;

                    // Trik Cepat ke-2: Insert borongan setiap 1.000 baris, lalu kosongkan antrean
                    if (count($dataToInsert) >= 1000) {
                        HargaPangan::insert($dataToInsert);
                        $dataToInsert = []; 
                    }
                }
                
                // Masukkan sisa data yang kurang dari 1.000 baris
                if (count($dataToInsert) > 0) {
                    HargaPangan::insert($dataToInsert);
                }

                DB::commit();
                $this->line("<info>✓ Berhasil import</info> {$count} baris.");
            } catch (\Exception $e) {
                DB::rollback();
                $this->error("\nError pada file " . $file->getFilename() . ": " . $e->getMessage());
            }
            
            fclose($handle);
        }

        $this->newLine();
        $this->info("🎉 SEMUA FILE CSV BERHASIL DIPROSES!");
    }
}