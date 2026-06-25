@extends('layouts.app')

@section('title', 'Dasbor Prediksi & Integrasi Digital EWS')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        @if(session('pesan_ews'))
            <div class="alert alert-{{ session('tipe_ews') }} bg-white border-0 border-start border-{{ session('tipe_ews') == 'danger' ? 'danger' : 'success' }} border-5 shadow-sm d-flex align-items-center p-4 rounded-4 mb-4" role="alert">
                <i class="fa-solid {{ session('tipe_ews') == 'danger' ? 'fa-triangle-exclamation fa-beat text-danger' : 'fa-circle-check text-success' }} fa-3x me-4"></i>
                <div>
                    <h5 class="alert-heading fw-bold mb-1 text-dark">Hasil Analisis Otomatisasi AI:</h5>
                    <p class="mb-0 fs-6 text-secondary">{{ session('pesan_ews') }}</p>
                </div>
            </div>
        @endif

        @if(session('success_only'))
            <div class="alert bg-white border-0 border-start border-success border-5 shadow-sm d-flex align-items-center p-3 rounded-4 mb-4">
                <i class="fa-solid fa-check-double fa-2x text-success me-3"></i>
                <p class="mb-0 fw-medium text-dark">{{ session('success_only') }}</p>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert bg-white border-0 border-start border-danger border-5 shadow-sm d-flex align-items-center p-3 rounded-4 mb-4">
                <i class="fa-solid fa-triangle-exclamation fa-2x text-danger me-3"></i>
                <p class="mb-0 fw-medium text-dark">{{ session('error') }}</p>
            </div>
        @endif

        @if(isset($peringatanDini) && $peringatanDini->count() > 0)
        <div class="card border-0 shadow-sm rounded-4 mb-4 border-start border-danger border-5 bg-white">
            <div class="card-body p-4">
                <h5 class="fw-bold text-danger mb-3">
                    <i class="fa-solid fa-bell fa-shake me-2"></i> Peringatan Dini Lonjakan Harga
                </h5>
                <p class="text-secondary small mb-3">Sistem deteksi cerdas menemukan potensi pergerakan harga yang signifikan pada komoditas berikut berdasarkan analisis data historis terintegrasi:</p>
                <div class="row g-3">
                    @foreach($peringatanDini as $alert)
                    <div class="col-md-4">
                        <div class="p-3 bg-danger bg-opacity-10 rounded-3 border border-danger border-opacity-25">
                            <div class="fw-bold text-dark">{{ $alert->komoditas->nama_komoditas }}</div>
                            <div class="text-secondary small mb-1"><i class="fa-solid fa-location-dot me-1"></i> {{ $alert->provinsi->nama_provinsi }}</div>
                            <div class="fw-bold text-danger small"><i class="fa-solid fa-arrow-trend-up me-1"></i> Status: Waspada Lonjakan</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        
        <div class="card shadow-sm border-0 rounded-4 mb-4 bg-white">
            <div class="card-header bg-white py-3 border-0 rounded-top-4 pt-4 px-4">
                <h6 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-satellite-dish text-success me-2"></i>Otomatisasi Input Harga (Live)</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="/ews/input-harian" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control form-control-sm bg-light border-0" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control form-control-sm bg-light border-0" placeholder="Cth: 15000" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Wilayah Provinsi</label>
                        <select name="provinsi_id" class="form-select form-select-sm bg-light border-0" required>
                            <option value="" selected disabled>-- Pilih Provinsi --</option>
                            @foreach($provinsi as $p) 
                                <option value="{{ $p->id }}">{{ $p->nama_provinsi }}</option> 
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Komoditas Pangan</label>
                        <select name="komoditas_id" class="form-select form-select-sm bg-light border-0" required>
                            <option value="" selected disabled>-- Pilih Komoditas --</option>
                            @foreach($komoditas as $k) 
                                <option value="{{ $k->id }}">{{ $k->nama_komoditas }}</option> 
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100 fw-bold shadow-sm rounded-3 py-2">
                        <i class="fa-solid fa-microchip me-1"></i> Proses & Prediksi
                    </button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 bg-white">
            <div class="card-header bg-white py-3 border-0 rounded-top-4 pt-4 px-4">
                <h6 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Prediksi Historis</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="/ews/predict" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Tanggal Acuan Historis</label>
                        <input type="date" name="tanggal" class="form-control form-control-sm bg-light border-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Wilayah Provinsi</label>
                        <select name="provinsi_id" class="form-select form-select-sm bg-light border-0" required>
                            <option value="" selected disabled>-- Pilih Provinsi --</option>
                            @foreach($provinsi as $p) 
                                <option value="{{ $p->id }}">{{ $p->nama_provinsi }}</option> 
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Komoditas Pangan</label>
                        <select name="komoditas_id" class="form-select form-select-sm bg-light border-0" required>
                            <option value="" selected disabled>-- Pilih Komoditas --</option>
                            @foreach($komoditas as $k) 
                                <option value="{{ $k->id }}">{{ $k->nama_komoditas }}</option> 
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold shadow-sm rounded-3 py-2">
                        <i class="fa-solid fa-magnifying-glass-chart me-1"></i> Jalankan Integrasi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 h-100 bg-white">
            <div class="card-header bg-white py-4 border-0 rounded-top-4 px-4">
                <h6 class="mb-3 fw-bold text-dark"><i class="fa-solid fa-list-ul text-primary me-2"></i>Integrasi Data Harga Terkini</h6>
                
                <form action="/ews" method="GET" class="row g-2">
                    <div class="col-md-5">
                        <select name="filter_provinsi" class="form-select form-select-sm border-0 bg-light py-2">
                            <option value="">Semua Wilayah Provinsi</option>
                            @foreach($provinsi as $p)
                                <option value="{{ $p->id }}" {{ request('filter_provinsi') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_provinsi }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <select name="filter_komoditas" class="form-select form-select-sm border-0 bg-light py-2">
                            <option value="">Semua Jenis Komoditas</option>
                            @foreach($komoditas as $k)
                                <option value="{{ $k->id }}" {{ request('filter_komoditas') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_komoditas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100 h-100 fw-bold rounded-3">
                            <i class="fa-solid fa-filter me-1"></i> Saring
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary small sticky-top">
                            <tr>
                                <th class="px-4 py-3 border-0">Tanggal</th>
                                <th class="py-3 border-0">Komoditas</th>
                                <th class="py-3 border-0">Provinsi</th>
                                <th class="px-4 py-3 border-0 text-end">Harga Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($dataTerbaru as $data)
                            <tr>
                                <td class="px-4 py-3 text-secondary small">{{ date('d M Y', strtotime($data->tanggal)) }}</td>
                                <td class="py-3 fw-medium text-dark">{{ $data->komoditas->nama_komoditas }}</td>
                                <td class="py-3 text-secondary small">{{ $data->provinsi->nama_provinsi }}</td>
                                <td class="px-4 py-3 text-end fw-bold text-primary">Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-secondary">
                                    <i class="fa-solid fa-database fa-2x mb-3 text-light"></i><br>
                                    Tidak ada rekam data yang sesuai dengan filter tersebut.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-4 mb-4 bg-white">
            <div class="card-header bg-white py-4 border-0 rounded-top-4 px-4 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Riwayat Evaluasi Algoritma</h6>
                <form action="/ews/hapus-riwayat" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan seluruh riwayat komputasi?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold">
                        <i class="fa-solid fa-trash-can me-1"></i> Bersihkan Log
                    </button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="bg-light text-secondary small">
                            <tr>
                                <th class="px-4 py-3 border-0 rounded-top-start-4">Tgl Prediksi</th>
                                <th class="py-3 border-0">Entitas Komoditas</th>
                                <th class="py-3 border-0">Lokasi Analisis</th>
                                <th class="py-3 border-0 text-end">Harga Saat Ini</th>
                                <th class="py-3 border-0 text-end">Harga Besok (Aktual)</th>
                                <th class="text-center py-3 px-4 border-0 rounded-top-end-4">Kesimpulan Sistem</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($riwayat as $r)
                            @php
                                // Otomatisasi pemindaian data harga esok hari langsung dari pangkalan data
                                $hargaBesok = \App\Models\HargaPangan::where('komoditas_id', $r->komoditas_id)
                                    ->where('provinsi_id', $r->provinsi_id)
                                    ->where('tanggal', $r->tanggal_prediksi)
                                    ->value('harga');
                            @endphp
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark">{{ date('d M Y', strtotime($r->tanggal_prediksi)) }}</div>
                                    <div class="text-secondary" style="font-size: 11px;">Eksekusi: {{ $r->created_at->format('d M Y H:i') }}</div>
                                </td>
                                <td class="py-3 fw-bold text-dark">{{ $r->komoditas->nama_komoditas }}</td>
                                <td class="py-3 text-muted">{{ $r->provinsi->nama_provinsi }}</td>
                                <td class="py-3 text-end fw-bold text-dark">
                                    Rp {{ number_format($r->harga_aktual, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-end fw-bold {{ $hargaBesok ? 'text-primary' : 'text-muted' }}">
                                    @if($hargaBesok)
                                        Rp {{ number_format($hargaBesok, 0, ',', '.') }}
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary fw-medium rounded-pill">Menunggu Data</span>
                                    @endif
                                </td>
                                <td class="text-center py-3 pe-4">
                                    @if($r->status_lonjakan == 1)
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-2">
                                            <i class="fa-solid fa-bolt me-1"></i> LONJAKAN
                                        </span>
                                    @else
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2">
                                            <i class="fa-solid fa-shield me-1"></i> AMAN
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open fa-3x mb-3 text-light"></i><br>
                                    Belum ada catatan simulasi AI yang dieksekusi.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection