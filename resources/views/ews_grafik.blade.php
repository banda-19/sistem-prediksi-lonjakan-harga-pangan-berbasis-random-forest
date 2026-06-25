@extends('layouts.app')

@section('title', 'Integrasi Visualisasi Tren Harga Pangan')

@section('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            position: relative;
            height: 60vh;
            width: 100%;
        }
        .form-select:focus, .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
    </style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        
        <div class="card shadow-sm mb-4 border-0 rounded-4">
            <div class="card-header bg-white py-4 border-0 rounded-top-4 px-4">
                <h6 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-filter text-primary me-2"></i>Parameter Analisis Visual (Rentang Waktu)</h6>
            </div>
            <div class="card-body px-4 pb-4 pt-0">
                <form id="formGrafik" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Wilayah Provinsi</label>
                        <select name="provinsi_id" id="provinsi_id" class="form-select bg-light border-0 py-2 text-dark" required>
                            <option value="" selected disabled>-- Pilih Wilayah --</option>
                            @foreach($provinsi as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_provinsi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Komoditas Pangan</label>
                        <select name="komoditas_id" id="komoditas_id" class="form-select bg-light border-0 py-2 text-dark" required>
                            <option value="" selected disabled>-- Pilih Komoditas --</option>
                            @foreach($komoditas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_komoditas }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-secondary">Periode Awal</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control bg-light border-0 py-2 text-dark" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-secondary">Periode Akhir</label>
                        <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control bg-light border-0 py-2 text-dark" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm rounded-3 py-2">
                            <i class="fa-solid fa-chart-line me-1"></i> Render Grafik
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                
                <div id="welcomeMessage" class="text-center py-5 my-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-4" style="width: 100px; height: 100px;">
                        <i class="fa-solid fa-layer-group fa-3x text-secondary opacity-50"></i>
                    </div>
                    <h5 class="text-dark fw-bold mb-2">Menunggu Parameter Data</h5>
                    <p class="text-secondary mb-0">Silakan tentukan wilayah, komoditas, dan rentang waktu<br>untuk memicu otomatisasi visualisasi pergerakan historis.</p>
                </div>
                
                <div id="chartWrapper" style="display: none;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold text-dark mb-0" id="judulGrafik"></h5>
                        <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill"><i class="fa-solid fa-circle-check text-success me-1"></i> Data Tersinkronisasi</span>
                    </div>
                    
                    <div class="chart-container">
                        <canvas id="hargaChart"></canvas>
                    </div>

                    <div class="mt-4 p-4 bg-light rounded-3 border-start border-primary border-4">
                        <div class="d-flex align-items-start">
                            <i class="fa-solid fa-robot text-primary mt-1 me-3 fs-5"></i>
                            <p class="mb-0 text-secondary" id="teksKesimpulan" style="line-height: 1.6;"></p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let myChart = null;

    document.getElementById('formGrafik').addEventListener('submit', function(e) {
        e.preventDefault();

        const provId = document.getElementById('provinsi_id').value;
        const komoId = document.getElementById('komoditas_id').value;
        const tglMulai = document.getElementById('tanggal_mulai').value;
        const tglAkhir = document.getElementById('tanggal_akhir').value;
        
        const provNama = document.getElementById('provinsi_id').options[document.getElementById('provinsi_id').selectedIndex].text;
        const komoNama = document.getElementById('komoditas_id').options[document.getElementById('komoditas_id').selectedIndex].text;
        const token = document.querySelector('input[name="_token"]').value;

        if (new Date(tglMulai) > new Date(tglAkhir)) {
            alert('Kesalahan logika: Periode Awal tidak boleh melewati Periode Akhir.');
            return;
        }

        document.getElementById('welcomeMessage').style.display = 'none';
        document.getElementById('chartWrapper').style.display = 'block';

        fetch('/ews/grafik-data', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ 
                provinsi_id: provId, 
                komoditas_id: komoId,
                tanggal_mulai: tglMulai,
                tanggal_akhir: tglAkhir
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.tanggal.length === 0) {
                alert('Tidak ada rekam jejak data historis untuk rentang waktu dan parameter tersebut.');
                document.getElementById('welcomeMessage').style.display = 'block';
                document.getElementById('chartWrapper').style.display = 'none';
                return;
            }

            document.getElementById('judulGrafik').innerHTML = `Pergerakan Harga <span class="text-primary">${komoNama}</span> &mdash; Wilayah ${provNama}`;

            if (myChart !== null) {
                myChart.destroy();
            }

            const ctx = document.getElementById('hargaChart').getContext('2d');
            
            let gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(13, 110, 253, 0.25)');
            gradient.addColorStop(1, 'rgba(13, 110, 253, 0.0)');

            myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.tanggal,
                    datasets: [{
                        label: 'Harga Aktual (Rp)',
                        data: data.harga,
                        borderColor: '#0d6efd',
                        backgroundColor: gradient,
                        borderWidth: 2,
                        fill: true,
                        tension: 0.2, 
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#0d6efd',
                        pointBorderWidth: 2,
                        hitRadius: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleFont: { size: 13, family: "'Inter', sans-serif" },
                            bodyFont: { size: 14, weight: 'bold', family: "'Inter', sans-serif" },
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            grid: { color: '#f1f5f9', drawBorder: false },
                            ticks: {
                                color: '#64748b',
                                font: { family: "'Inter', sans-serif" },
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: {
                                color: '#64748b',
                                font: { family: "'Inter', sans-serif" },
                                maxTicksLimit: 12 
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });

            // -------------------------------------------------------------
            // OTOMATISASI SMART TEXT SUMMARY (Logika Teks Cerdas)
            // -------------------------------------------------------------
            const maxPrice = Math.max(...data.harga);
            const minPrice = Math.min(...data.harga);
            const startPrice = data.harga[0];
            const endPrice = data.harga[data.harga.length - 1];

            let trend = "<span class='text-secondary fw-bold'>STABIL</span>";
            if (endPrice > startPrice) {
                trend = "<span class='text-danger fw-bold'>KENAIKAN</span>";
            } else if (endPrice < startPrice) {
                trend = "<span class='text-success fw-bold'>PENURUNAN</span>";
            }

            const summaryText = `Melalui proses integrasi digital pada rentang waktu yang dipilih, pergerakan harga <strong>${komoNama}</strong> di wilayah <strong>${provNama}</strong> menunjukkan tren ${trend}. Titik volatilitas tertinggi menyentuh angka <strong>Rp ${maxPrice.toLocaleString('id-ID')}</strong>, sementara titik harga terendah berada pada <strong>Rp ${minPrice.toLocaleString('id-ID')}</strong>. Pemantauan ini dihasilkan sepenuhnya melalui otomatisasi komputasi data.`;

            document.getElementById('teksKesimpulan').innerHTML = summaryText;

        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kendala saat melakukan sinkronisasi data dengan server.');
        });
    });
</script>
@endsection