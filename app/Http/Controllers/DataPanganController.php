<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komoditas;
use App\Models\Provinsi;
use App\Models\HargaPangan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class DataPanganController extends Controller
{
    // Halaman Dasbor Utama Admin
    public function dashboard()
    {
        $totalData = HargaPangan::count();
        $totalKomoditas = Komoditas::count();
        $totalProvinsi = Provinsi::count();

        return view('admin_dashboard', compact('totalData', 'totalKomoditas', 'totalProvinsi'));
    }

    // TUGAS 1: Kelola Data Harga
   public function kelolaData(\Illuminate\Http\Request $request)
    {
        $komoditas = \App\Models\Komoditas::orderBy('nama_komoditas', 'asc')->get();
        $provinsi = \App\Models\Provinsi::orderBy('nama_provinsi', 'asc')->get();

        $query = \App\Models\HargaPangan::with(['komoditas', 'provinsi']);

        // Logika Penyaringan Data Cerdas
        if ($request->filled('filter_provinsi')) {
            $query->where('provinsi_id', $request->filter_provinsi);
        }
        if ($request->filled('filter_komoditas')) {
            $query->where('komoditas_id', $request->filter_komoditas);
        }

        // Paginasi diatur agar tetap mengingat filter saat berpindah halaman
        $dataPangan = $query->orderBy('tanggal', 'desc')->paginate(15);
        $dataPangan->appends($request->all()); 

        return view('admin_kelola', compact('dataPangan', 'komoditas', 'provinsi'));
    }

    public function tambahData(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'komoditas_id' => 'required',
            'provinsi_id' => 'required',
            'tanggal' => 'required|date',
            'harga' => 'required|numeric'
        ]);

        \App\Models\HargaPangan::create($request->all());
        return back()->with('success', 'Integrasi data baru berhasil ditambahkan ke dalam sistem.');
    }

    public function ubahData(\Illuminate\Http\Request $request, $id)
    {
        $request->validate([
            'komoditas_id' => 'required',
            'provinsi_id' => 'required',
            'tanggal' => 'required|date',
            'harga' => 'required|numeric'
        ]);

        \App\Models\HargaPangan::findOrFail($id)->update($request->all());
        return back()->with('success', 'Pembaruan rekaman data berhasil disimpan.');
    }

    public function hapusData($id)
    {
        \App\Models\HargaPangan::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus dari basis data.');
    }

    public function hapusMassal(\Illuminate\Http\Request $request)
    {
        if ($request->ids) {
            \App\Models\HargaPangan::whereIn('id', $request->ids)->delete();
            return back()->with('success', 'Otomatisasi penghapusan data massal berhasil dieksekusi.');
        }
        return back()->with('error', 'Tidak ada baris data yang ditandai untuk dihapus.');
    }

    // TUGAS 2: Halaman Upload Dataset CSV
    public function index()
    {
        $totalData = HargaPangan::count();
        return view('upload_csv', compact('totalData'));
    }

   public function import(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'file_csv' => 'required|mimes:csv,txt'
        ]);

        // Cheat Code 1: Jangan batasi waktu eksekusi PHP (Biar file jutaan baris pun tembus)
        set_time_limit(0); 

        $berkas = $request->file('file_csv');
        $bukaBerkas = fopen($berkas->getPathname(), "r");
        
        fgetcsv($bukaBerkas, 1000, ","); // Lewati header

        $jumlahBerhasil = 0;
        $jumlahGagal = 0;
        $detailError = [];
        $barisKe = 1;

        // Muat relasi ke memori
        $petaKomoditas = \App\Models\Komoditas::pluck('id', 'nama_komoditas')->toArray();
        $petaProvinsi = \App\Models\Provinsi::pluck('id', 'nama_provinsi')->toArray();

        $tampunganData = [];
        $waktuSekarang = now();

        // Cheat Code 2: Matikan auto-commit MySQL, kumpulkan semua proses di RAM dulu
        \Illuminate\Support\Facades\DB::beginTransaction(); 

        try {
            while (($baris = fgetcsv($bukaBerkas, 1000, ",")) !== FALSE) {
                $barisKe++;
                
                if(count($baris) >= 7) {
                    $tanggalRaw = trim($baris[1]);
                    $namaKomoditas = trim($baris[3]);
                    $namaProvinsi = trim($baris[5]);
                    
                    $hargaRaw = explode('.', $baris[6])[0];
                    $hargaNominal = preg_replace('/[^0-9]/', '', $hargaRaw);

                    // Validasi cepat
                    if (empty($tanggalRaw) || empty($namaKomoditas) || empty($namaProvinsi) || !is_numeric($hargaNominal)) {
                        $jumlahGagal++;
                        continue; // Lewati aja errornya biar memori nggak penuh nyatet error
                    }

                    if (!isset($petaKomoditas[$namaKomoditas])) {
                        $komoditasBaru = \App\Models\Komoditas::firstOrCreate(['nama_komoditas' => $namaKomoditas]);
                        $petaKomoditas[$namaKomoditas] = $komoditasBaru->id;
                    }
                    
                    if (!isset($petaProvinsi[$namaProvinsi])) {
                        $provinsiBaru = \App\Models\Provinsi::firstOrCreate(['nama_provinsi' => $namaProvinsi]);
                        $petaProvinsi[$namaProvinsi] = $provinsiBaru->id;
                    }

                    $tampunganData[] = [
                        'tanggal' => date('Y-m-d', strtotime($tanggalRaw)),
                        'komoditas_id' => $petaKomoditas[$namaKomoditas],
                        'provinsi_id' => $petaProvinsi[$namaProvinsi],
                        'harga' => $hargaNominal,
                        'created_at' => $waktuSekarang,
                        'updated_at' => $waktuSekarang,
                    ];

                    // Tembak per 5000 baris (Dinaikkan dari 1000 biar lebih ngacir)
                    if (count($tampunganData) >= 5000) {
                        \App\Models\HargaPangan::insert($tampunganData);
                        $jumlahBerhasil += count($tampunganData);
                        $tampunganData = []; 
                    }
                } else {
                    $jumlahGagal++;
                }
            }
            
            // Eksekusi sisa data terakhir
            if (count($tampunganData) > 0) {
                \App\Models\HargaPangan::insert($tampunganData);
                $jumlahBerhasil += count($tampunganData);
            }

            // Kunci jawaban: Tulis semua yang ada di RAM ke Hard Disk SEKALIGUS!
            \Illuminate\Support\Facades\DB::commit(); 

        } catch (\Exception $e) {
            // Kalau di tengah jalan ada error fatal, BATALKAN SEMUA biar data nggak korup
            \Illuminate\Support\Facades\DB::rollBack(); 
            
            if ($request->ajax()) {
                return response()->json(['success' => false, 'errors' => ["Gagal memproses database: " . $e->getMessage()]], 500);
            }
            return back()->with('error', "Gagal memproses: " . $e->getMessage());
        }

        fclose($bukaBerkas);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'berhasil' => $jumlahBerhasil,
                'gagal' => $jumlahGagal,
                'errors' => $detailError // Kosong aja biar respon JSON-nya enteng
            ]);
        }

        return back()->with('success', "Upload selesai diproses.");
    }
    // TUGAS 3: Halaman Training Model
  public function streamTraining()
    {
        return response()->stream(function () {
            // Mematikan penampungan data sementara agar teks langsung terkirim ke layar
            if (ob_get_level() > 0) {
                ob_end_clean();
            }

            $scriptPath = base_path('ai_engine/train_model.py');

            // Memastikan lingkungan sistem Windows terbawa ke Python
            $process = new \Symfony\Component\Process\Process(
                ['python', $scriptPath], 
                null, 
                [
                    'SystemRoot' => getenv('SystemRoot') ?: 'C:\Windows',
                    'PATH' => getenv('PATH'),
                    'USERPROFILE' => getenv('USERPROFILE')
                ]
            );
            $process->setTimeout(300);
            $process->start();

            // Membaca teks progres dari Python baris demi baris secara langsung
            foreach ($process as $type => $data) {
                $lines = explode("\n", $data);
                foreach ($lines as $line) {
                    $teks = trim($line);
                    if ($teks !== '') {
                        echo "data: " . json_encode(['message' => $teks]) . "\n\n";
                        flush();
                    }
                }
            }

            // Memberikan sinyal ke layar jika komputasi telah rampung
            if ($process->isSuccessful()) {
                echo "data: " . json_encode(['status' => 'success']) . "\n\n";
            } else {
                echo "data: " . json_encode(['status' => 'error']) . "\n\n";
            }
            flush();
            
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive'
        ]);
    }

    public function simpanHasil(\Illuminate\Http\Request $request)
    {
        $hasil = $request->all();
        if (!empty($hasil) && isset($hasil['accuracy'])) {
            session(['hasil_evaluasi' => $hasil]);
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 400);
    }
    public function evaluasiModel(\Illuminate\Http\Request $request)
    {
        $riwayat = \Illuminate\Support\Facades\DB::table('riwayat_pelatihan')
            ->orderBy('waktu_pelatihan', 'desc')
            ->get();

        $evaluasiDipilih = null;

        if ($request->filled('id_riwayat')) {
            $evaluasiDipilih = \Illuminate\Support\Facades\DB::table('riwayat_pelatihan')
                ->where('id', $request->id_riwayat)
                ->first();
        } else if ($riwayat->isNotEmpty()) {
            $evaluasiDipilih = $riwayat->first();
        }

        return view('admin_evaluasi', compact('riwayat', 'evaluasiDipilih'));
    }
    public function trainingModel()
    {
        // Mengambil seluruh data riwayat pelatihan yang diurutkan dari yang paling baru
        $riwayat = \Illuminate\Support\Facades\DB::table('riwayat_pelatihan')
            ->orderBy('waktu_pelatihan', 'desc')
            ->get();

        return view('admin_training', compact('riwayat'));
    }
    public function hapusDuplikat()
    {
        $jumlahAwal = \Illuminate\Support\Facades\DB::table('harga_pangan')->count();

        // Langkah 1: Buat tabel sementara di memori untuk mengamankan ID orisinal (paling cepat)
        \Illuminate\Support\Facades\DB::statement("
            CREATE TEMPORARY TABLE data_orisinal AS 
            SELECT MIN(id) as id 
            FROM harga_pangan 
            GROUP BY tanggal, komoditas_id, provinsi_id
        ");

        // Langkah 2: Berikan indeks (Primary Key) pada tabel sementara agar pencocokan secepat kilat
        \Illuminate\Support\Facades\DB::statement("
            ALTER TABLE data_orisinal ADD PRIMARY KEY (id)
        ");

        // Langkah 3: Eksekusi sapu bersih menggunakan LEFT JOIN (Cheat code tanpa freeze)
        \Illuminate\Support\Facades\DB::statement("
            DELETE hp FROM harga_pangan hp
            LEFT JOIN data_orisinal do ON hp.id = do.id
            WHERE do.id IS NULL
        ");

        // Langkah 4: Hancurkan tabel sementara untuk melegakan RAM
        \Illuminate\Support\Facades\DB::statement("
            DROP TEMPORARY TABLE data_orisinal
        ");

        $jumlahAkhir = \Illuminate\Support\Facades\DB::table('harga_pangan')->count();
        $jumlahDihapus = $jumlahAwal - $jumlahAkhir;

        if ($jumlahDihapus > 0) {
            return back()->with('success', "Teknik Temporary Table berhasil! Sebanyak {$jumlahDihapus} data ganda musnah seketika tanpa membuat sistem hang.");
        }

        return back()->with('success', "Integritas basis data terjaga. Tidak ada data ganda yang ditemukan.");
    }
    public function bersihkanRiwayat()
    {
        \Illuminate\Support\Facades\DB::table('riwayat_pelatihan')->truncate();
        return back()->with('success', 'Otomatisasi pembersihan berhasil. Seluruh data riwayat komputasi telah dikosongkan.');
    }
    public function hapusRiwayat($id)
    {
        \Illuminate\Support\Facades\DB::table('riwayat_pelatihan')->where('id', $id)->delete();
        return back()->with('success', 'Data riwayat evaluasi berhasil dihapus secara spesifik.');
    }
}