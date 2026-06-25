@extends('layouts.admin')
@section('title', 'Pelatihan Model AI')
@section('content')

@if(session('success')) 
<div class="alert alert-success border-0 border-start border-success border-4 shadow-sm rounded-3 mb-4 d-flex align-items-center">
    <i class="fa-solid fa-check-circle me-2"></i> 
    <span class="small fw-medium">{{ session('success') }}</span>
</div> 
@endif

<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1">Otomatisasi Pelatihan Algoritma</h4>
    <p class="text-secondary small mb-0">Pembaruan kecerdasan buatan dengan data historis terbaru.</p>
</div>

<div class="row g-4 mt-2">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white h-100">
            <div class="bg-warning bg-opacity-10 text-warning d-inline-flex justify-content-center align-items-center rounded-circle mb-4 mx-auto" style="width: 80px; height: 80px;">
                <i class="fa-solid fa-brain fa-2x"></i>
            </div>
            <h3 class="fw-bold text-dark mb-3">Eksekusi Random Forest</h3>
            <p class="text-secondary mx-auto mb-5" style="max-width: 600px;">
                Eksekusi ini akan melatih ulang model cerdas menggunakan seluruh kumpulan data terbaru yang telah diintegrasikan. Progres komputasi akan ditampilkan secara waktu nyata di bawah ini.
            </p>
            
            <button id="btn-train" class="btn btn-primary btn-lg fw-bold px-5 py-3 rounded-pill shadow-sm transition-all mx-auto">
                <i class="fa-solid fa-microchip me-2"></i> Mulai Otomatisasi Pelatihan
            </button>

            <div id="log-box" class="card border-0 bg-light rounded-4 p-4 mt-5 text-start d-none w-100" style="max-height: 350px; overflow-y: auto;">
                <h6 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="fa-solid fa-terminal text-primary me-2"></i>Log Integrasi Digital</h6>
                <div id="log-content"></div>
            </div>

            <div id="summary-box" class="mt-4 d-none w-100">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-4 border rounded-4 bg-white shadow-sm h-100 d-flex flex-column justify-content-center">
                            <div class="small text-secondary fw-bold mb-1">Akurasi</div>
                            <h2 class="fw-bold text-success mb-0" id="acc-val">0%</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4 border rounded-4 bg-white shadow-sm h-100 d-flex flex-column justify-content-center">
                            <div class="small text-secondary fw-bold mb-1">Presisi</div>
                            <h2 class="fw-bold text-primary mb-0" id="prec-val">0%</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4 border rounded-4 bg-white shadow-sm h-100 d-flex flex-column justify-content-center">
                            <div class="small text-secondary fw-bold mb-1">Sensitivitas</div>
                            <h2 class="fw-bold text-info mb-0" id="rec-val">0%</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div id="eval-link-container" class="mt-5 d-none">
                <a href="/admin/evaluasi" class="btn btn-success btn-lg fw-bold px-5 py-3 rounded-pill shadow-sm">
                    Lihat Detail Visualisasi Matriks <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-clock-rotate-left text-info me-2"></i>Riwayat Komputasi
                </h6>
                <div class="d-flex gap-2">
                    @if(isset($riwayat) && $riwayat->isNotEmpty())
                    <form action="/admin/training/bersihkan" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membersihkan seluruh riwayat pelatihan? Aksi ini tidak dapat dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger fw-bold rounded-pill px-3 shadow-sm" title="Bersihkan Semua">
                            <i class="fa-solid fa-trash-can"></i> Semua
                        </button>
                    </form>
                    @endif
                    <a href="/admin/evaluasi" class="btn btn-sm btn-light border text-primary fw-bold rounded-pill px-3 shadow-sm">
                        Visualisasi Lengkap
                    </a>
                </div>
            </div>
            
            <div class="table-responsive rounded-3">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="py-3 px-3 border-0 rounded-start">Detail Waktu</th>
                            <th class="py-3 px-3 border-0 text-center">Data Uji</th>
                            <th class="py-3 px-3 border-0 text-center">Akurasi</th>
                            <th class="py-3 px-2 border-0 text-center rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @if(isset($riwayat) && $riwayat->isNotEmpty())
                            @foreach($riwayat as $r)
                            <tr>
                                <td class="py-3 px-3 text-secondary border-bottom">
                                    <div class="fw-bold text-dark">{{ date('d M Y', strtotime($r->waktu_pelatihan)) }}</div>
                                    <small><i class="fa-regular fa-clock me-1"></i> {{ date('H:i:s', strtotime($r->waktu_pelatihan)) }}</small>
                                </td>
                                <td class="py-3 px-3 text-center border-bottom text-secondary fw-medium">
                                    {{ isset($r->jumlah_data_uji) ? number_format($r->jumlah_data_uji, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3 px-3 text-center border-bottom">
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-bold" style="font-size: 0.85rem;">
                                        {{ $r->akurasi }}%
                                    </span>
                                </td>
                                <td class="py-3 px-2 text-center border-bottom">
                                    <form action="/admin/training/hapus/{{ $r->id }}" method="POST" onsubmit="return confirm('Hapus data riwayat ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light text-danger rounded-circle shadow-sm" style="width: 32px; height: 32px; padding: 0;" title="Hapus Riwayat">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-5 border-bottom">
                                    <i class="fa-solid fa-folder-open fa-2x mb-2 text-light"></i><br>
                                    Belum ada catatan otomatisasi yang tersimpan.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btn-train').addEventListener('click', function(e) {
    e.preventDefault();

    let btn = document.getElementById('btn-train');
    let logBox = document.getElementById('log-box');
    let logContent = document.getElementById('log-content');
    let evalContainer = document.getElementById('eval-link-container');
    let summaryBox = document.getElementById('summary-box');

    btn.disabled = true;
    btn.classList.remove('btn-success', 'btn-danger');
    btn.classList.add('btn-primary');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Sedang Melatih Algoritma...';
    
    logBox.classList.remove('d-none');
    evalContainer.classList.add('d-none');
    summaryBox.classList.add('d-none');
    logContent.innerHTML = '';

    let eventSource = new EventSource('/admin/training/stream');
    let finalResult = null;
    let isError = false;

    eventSource.onmessage = function(event) {
        let data = JSON.parse(event.data);

        if (data.message) {
            if (data.message === '###HASIL_EVALUASI###') {
                // Penanda terdeteksi, bersiap menerima JSON metrik
            } else if (data.message.includes('status') && data.message.startsWith('{')) {
                finalResult = data.message;
            } else if (data.message.includes('accuracy') && data.message.startsWith('{')) {
                finalResult = data.message;
            } else {
                let p = document.createElement('div');
                p.className = 'text-secondary small font-monospace mb-2 pb-1';
                
                if(data.message.toLowerCase().includes('error') || data.message.toLowerCase().includes('traceback') || data.message.toLowerCase().includes('interupsi')) {
                    p.className = 'text-danger small font-monospace fw-bold mb-2';
                    isError = true;
                }
                
                p.innerHTML = '<i class="fa-solid fa-angle-right me-2 text-primary" style="font-size:10px;"></i> ' + data.message;
                logContent.appendChild(p);
                logContent.scrollTop = logContent.scrollHeight;
            }
        }

        if (data.status === 'success' && !isError) {
            eventSource.close();
            
            btn.disabled = false;
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-success');
            btn.innerHTML = '<i class="fa-solid fa-rotate-right me-2"></i> Mulai Ulang Pelatihan';

            let p = document.createElement('div');
            p.className = 'text-success small font-monospace fw-bold mt-3 mb-2';
            p.innerHTML = '<i class="fa-solid fa-check me-2"></i> Integrasi digital berhasil diselesaikan! Hasil evaluasi telah direkam ke dalam sistem.';
            logContent.appendChild(p);
            logContent.scrollTop = logContent.scrollHeight;
            
            if(finalResult) {
                try {
                    let parsedData = JSON.parse(finalResult);
                    document.getElementById('acc-val').innerText = parsedData.accuracy + '%';
                    document.getElementById('prec-val').innerText = parsedData.precision + '%';
                    document.getElementById('rec-val').innerText = parsedData.recall + '%';
                    summaryBox.classList.remove('d-none');
                } catch(e) {}
            }

            evalContainer.classList.remove('d-none');
        } 
        else if (data.status === 'error' || isError) {
            eventSource.close();
            
            btn.disabled = false;
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-danger');
            btn.innerHTML = '<i class="fa-solid fa-rotate-right me-2"></i> Ulangi Pelatihan';

            let err = document.createElement('div');
            err.className = 'text-danger small font-monospace fw-bold mt-3 p-3 bg-danger bg-opacity-10 rounded-3';
            err.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i> Sistem mendeteksi adanya gangguan pada komputasi Python.';
            logContent.appendChild(err);
            logContent.scrollTop = logContent.scrollHeight;
        }
    };

    eventSource.onerror = function(err) {
        eventSource.close();
        
        btn.disabled = false;
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-danger');
        btn.innerHTML = '<i class="fa-solid fa-rotate-right me-2"></i> Ulangi Pelatihan';
    };
});
</script>
@endsection