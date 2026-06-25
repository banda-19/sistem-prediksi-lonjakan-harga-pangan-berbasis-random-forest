<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komoditas;
use App\Models\Provinsi;
use App\Models\HargaPangan;
use App\Models\HasilPrediksi;
use Illuminate\Support\Facades\Http;

class PrediksiController extends Controller
{
   public function index(Request $request)
    {
        $komoditas = Komoditas::orderBy('nama_komoditas', 'asc')->get();
        $provinsi = Provinsi::orderBy('nama_provinsi', 'asc')->get();
        
        $riwayat = HasilPrediksi::with(['komoditas', 'provinsi'])->latest()->limit(10)->get();

        $peringatanDini = HasilPrediksi::with(['komoditas', 'provinsi'])
            ->where('status_lonjakan', 1)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
        
        // Logika penarikan Data Harga dengan fitur Filter
        $queryHarga = HargaPangan::with(['komoditas', 'provinsi']);
        
        if ($request->filled('filter_provinsi')) {
            $queryHarga->where('provinsi_id', $request->filter_provinsi);
        }
        if ($request->filled('filter_komoditas')) {
            $queryHarga->where('komoditas_id', $request->filter_komoditas);
        }
        
        // Kita ambil 30 data terbaru sesuai filter
        $dataTerbaru = $queryHarga->orderBy('tanggal', 'desc')->limit(30)->get();
        
        return view('ews_dashboard', compact('komoditas', 'provinsi', 'riwayat', 'dataTerbaru', 'peringatanDini'));
    }

    // FUNGSI 1: SIMULASI HISTORIS 
    public function cekPrediksi(Request $request)
    {
        $request->validate([
            'komoditas_id' => 'required',
            'provinsi_id' => 'required',
            'tanggal' => 'required|date'
        ]);

        $dataTerakhir = HargaPangan::where('komoditas_id', $request->komoditas_id)
                            ->where('provinsi_id', $request->provinsi_id)
                            ->where('tanggal', '<=', $request->tanggal)
                            ->orderBy('tanggal', 'desc')
                            ->limit(7)->get();

        if ($dataTerakhir->count() < 7) return back()->with('error', 'Data riwayat tidak cukup untuk otomasi AI (minimal 7 hari).');

        return $this->prosesPrediksiKePython($dataTerakhir, $request->komoditas_id, $request->provinsi_id);
    }

    // FUNGSI 2: LIVE INPUT HARIAN 
    public function inputHarian(Request $request)
    {
        $request->validate([
            'komoditas_id' => 'required',
            'provinsi_id' => 'required',
            'tanggal' => 'required|date',
            'harga' => 'required|numeric|min:0'
        ]);

        // 1. Simpan atau Update data harga untuk hari ini
        HargaPangan::updateOrCreate(
            [
                'komoditas_id' => $request->komoditas_id,
                'provinsi_id' => $request->provinsi_id,
                'tanggal' => $request->tanggal,
            ],
            ['harga' => $request->harga]
        );

        // 2. Ambil 7 data terakhir termasuk yang baru saja diinput
        $dataTerakhir = HargaPangan::where('komoditas_id', $request->komoditas_id)
                            ->where('provinsi_id', $request->provinsi_id)
                            ->where('tanggal', '<=', $request->tanggal)
                            ->orderBy('tanggal', 'desc')
                            ->limit(7)->get();

        if ($dataTerakhir->count() < 7) {
            return back()->with('success_only', 'Harga berhasil diintegrasikan! Namun prediksi AI belum bisa berjalan karena total riwayat komoditas ini kurang dari 7 hari.');
        }

        // 3. Lanjutkan ke proses prediksi
        return $this->prosesPrediksiKePython($dataTerakhir, $request->komoditas_id, $request->provinsi_id);
    }

    // FUNGSI BANTUAN: Logika Integrasi ke API Python
    private function prosesPrediksiKePython($dataTerakhir, $komoditas_id, $provinsi_id)
    {
        $harga_hari_ini = $dataTerakhir[0]->harga;
        $harga_kemarin = $dataTerakhir[1]->harga;
        $selisih_harga = $harga_hari_ini - $harga_kemarin;
        $persentase_perubahan = ($harga_kemarin != 0) ? ($selisih_harga / $harga_kemarin) * 100 : 0;
        $ma_7 = $dataTerakhir->avg('harga');

        try {
            $response = Http::post('http://127.0.0.1:5000/predict', [
                'harga' => $harga_hari_ini,
                'harga_kemarin' => $harga_kemarin,
                'selisih_harga' => $selisih_harga,
                'persentase_perubahan' => $persentase_perubahan,
                'ma_7' => $ma_7
            ]);

            if ($response->successful()) {
                $status_lonjakan = $response->json()['prediksi_lonjakan'];
                $tanggal_prediksi = date('Y-m-d', strtotime($dataTerakhir[0]->tanggal . ' +1 day'));

                HasilPrediksi::create([
                    'komoditas_id' => $komoditas_id,
                    'provinsi_id' => $provinsi_id,
                    'tanggal_prediksi' => $tanggal_prediksi,
                    'harga_aktual' => $harga_hari_ini,
                    'persentase_perubahan' => $persentase_perubahan,
                    'status_lonjakan' => $status_lonjakan
                ]);

                $pesan = $status_lonjakan == 1 
                    ? "🚨 PERINGATAN DINI: Diprediksi MENGALAMI LONJAKAN pada " . date('d M Y', strtotime($tanggal_prediksi)) 
                    : "✅ AMAN: Harga diprediksi STABIL pada " . date('d M Y', strtotime($tanggal_prediksi));
                
                return back()->with('pesan_ews', $pesan)->with('tipe_ews', $status_lonjakan == 1 ? 'danger' : 'success');
            }
            return back()->with('error', 'API Python menolak intervensi sistem.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghubungkan integrasi ke API Python.');
        }
    }

    // FUNGSI 3: Menampilkan Halaman Grafik
    public function halamanGrafik()
    {
        $komoditas = Komoditas::orderBy('nama_komoditas', 'asc')->get();
        $provinsi = Provinsi::orderBy('nama_provinsi', 'asc')->get();
        
        return view('ews_grafik', compact('komoditas', 'provinsi'));
    }

    // FUNGSI 4: Mengambil Data JSON untuk Chart.js (Dengan Rentang Waktu)
    public function getDataGrafik(Request $request)
    {
        $request->validate([
            'komoditas_id' => 'required',
            'provinsi_id' => 'required',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai'
        ]);

        $query = HargaPangan::where('komoditas_id', $request->komoditas_id)
                            ->where('provinsi_id', $request->provinsi_id);

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_akhir])
                  ->orderBy('tanggal', 'asc');
            $data = $query->get();
        } else {
            $data = $query->orderBy('tanggal', 'desc')
                          ->limit(30)
                          ->get()
                          ->reverse() 
                          ->values();
        }

        $tanggal = $data->pluck('tanggal')->map(function($date) use ($request) {
            if ($request->filled('tanggal_mulai')) {
                return date('d M Y', strtotime($date));
            }
            return date('d M', strtotime($date));
        });
        
        $harga = $data->pluck('harga');

        return response()->json([
            'tanggal' => $tanggal,
            'harga' => $harga
        ]);
    }

    // FUNGSI 5: Pembersihan Otomatis (Hapus Riwayat)
    public function hapusRiwayat()
    {
        HasilPrediksi::truncate();
        return back()->with('success_only', 'Seluruh rekam jejak riwayat pemantauan berhasil dibersihkan.');
    }
    // FUNGSI BARU: Halaman Depan Publik (Welcome)
    public function halamanDepan()
    {
        // 1. Ambil 20 data harga terbaru untuk tabel publik
        $dataTerbaru = HargaPangan::with(['komoditas', 'provinsi'])
            ->orderBy('tanggal', 'desc')
            ->limit(20)
            ->get();

        // 2. Ambil data dari riwayat prediksi AI yang statusnya LONJAKAN (1) untuk peringatan dini
        $peringatanDini = HasilPrediksi::with(['komoditas', 'provinsi'])
            ->where('status_lonjakan', 1)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('welcome', compact('dataTerbaru', 'peringatanDini'));
    }
}