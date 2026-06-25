@extends('layouts.admin')
@section('title', 'Upload Dataset')
@section('content')

<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1">Upload Dataset</h4>
    <p class="text-secondary small mb-0">Pembaruan basis data massal melalui format CSV.</p>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white h-100 d-flex flex-column justify-content-center">
            <div class="bg-primary bg-opacity-10 text-primary d-inline-flex justify-content-center align-items-center rounded-circle mb-4 mx-auto" style="width: 80px; height: 80px;">
                <i class="fa-solid fa-cloud-arrow-up fa-2x"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Pilih Berkas CSV</h4>
            <p class="text-secondary small mb-4 mx-auto" style="max-width: 400px;">
                Sistem akan membaca isi dokumen dan melakukan pencocokan relasi secara otomatis. Pantau indikator pergerakan di bawah ini saat proses berlangsung.
            </p>
            
            <form id="form-upload" action="/admin/upload-csv" method="POST" enctype="multipart/form-data" class="mx-auto w-100" style="max-width: 500px;">
                @csrf
                <input class="form-control bg-light border-0 py-3 mb-4 rounded-3" type="file" name="file_csv" id="file_csv" required accept=".csv">
                <button type="submit" id="btn-upload" class="btn btn-primary w-100 py-3 fw-bold rounded-pill shadow-sm transition-all">
                    <i class="fa-solid fa-server me-2"></i> Mulai Integrasi Data
                </button>
            </form>

            <div id="progress-container" class="d-none mt-4 mx-auto w-100" style="max-width: 500px;">
                <p class="text-secondary small fw-bold mb-2 text-start" id="progress-text">Mengunggah dan Memproses: 0%</p>
                <div class="progress" style="height: 12px; border-radius: 10px;">
                    <div id="upload-progress" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%;"></div>
                </div>
            </div>

            <div id="success-container" class="alert alert-success mt-4 d-none text-start shadow-sm border-0 border-start border-success border-5 mx-auto w-100" style="max-width: 500px;">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-check-double me-2"></i><span id="success-text"></span></h6>
            </div>

            <div id="error-container" class="alert alert-danger mt-4 d-none text-start shadow-sm border-0 border-start border-danger border-5 mx-auto w-100" style="max-width: 500px;">
                <h6 class="fw-bold mb-2"><i class="fa-solid fa-triangle-exclamation me-2"></i>Rincian Kendala Integrasi:</h6>
                <p class="small mb-2" id="error-summary"></p>
                <ul id="error-list" class="mb-0 small font-monospace bg-white p-3 rounded border border-danger border-opacity-25" style="max-height: 150px; overflow-y: auto;"></ul>
            </div>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
            <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="fa-solid fa-circle-info text-info me-2"></i>Panduan Struktur Dataset
            </h6>
            <p class="text-secondary small mb-3">
                Berkas CSV wajib memuat baris tajuk pada urutan pertama. Kolom harus dipisahkan oleh tanda koma dengan urutan entitas yang persis seperti ilustrasi di bawah ini.
            </p>
            
            <div class="table-responsive rounded-3 border">
                <table class="table table-bordered table-sm text-center mb-0" style="font-size: 0.75rem;">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th>Date_Scraped</th>
                            <th>Date_Param</th>
                            <th>Cmdty_ID</th>
                            <th>Cmdty_Name</th>
                            <th>Prov_ID</th>
                            <th>Prov_Name</th>
                            <th>Price</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody class="text-secondary font-monospace">
                        <tr>
                            <td>2026-02-12</td>
                            <td class="text-primary fw-bold">2022-01-01</td>
                            <td>4</td>
                            <td class="text-primary fw-bold">Telur Ayam</td>
                            <td>1</td>
                            <td class="text-primary fw-bold">Aceh</td>
                            <td class="text-primary fw-bold">30050.0</td>
                            <td>1</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-muted mt-3 mb-0" style="font-size: 0.8rem;">
                * Perhatikan letak kolom tanggal, nama komoditas, wilayah provinsi, dan nilai harga yang ditandai dengan warna biru.
            </p>
        </div>
    </div>
</div>

<script>
document.getElementById('form-upload').addEventListener('submit', function(e) {
    e.preventDefault();
    
    let fileInput = document.getElementById('file_csv');
    if (fileInput.files.length === 0) return;

    let formData = new FormData(this);
    let btn = document.getElementById('btn-upload');
    let progressContainer = document.getElementById('progress-container');
    let progressBar = document.getElementById('upload-progress');
    let progressText = document.getElementById('progress-text');
    let errorContainer = document.getElementById('error-container');
    let errorList = document.getElementById('error-list');
    let errorSummary = document.getElementById('error-summary');
    let successContainer = document.getElementById('success-container');
    let successText = document.getElementById('success-text');

    // Mengunci area dan menyiapkan visualisasi proses
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Sedang Melakukan Sinkronisasi...';
    progressContainer.classList.remove('d-none');
    errorContainer.classList.add('d-none');
    successContainer.classList.add('d-none');
    progressBar.style.width = '0%';
    errorList.innerHTML = '';

    let xhr = new XMLHttpRequest();
    xhr.open('POST', '/admin/upload-csv', true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

    // Melacak progres perpindahan berkas secara waktu nyata
    xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
            let percentComplete = Math.round((e.loaded / e.total) * 100);
            progressBar.style.width = percentComplete + '%';
            
            if (percentComplete === 100) {
                progressText.innerText = 'Transmisi berkas selesai. Memvalidasi baris data di server...';
            } else {
                progressText.innerText = 'Pergerakan Transmisi: ' + percentComplete + '%';
            }
        }
    });

    // Merespons kembalian data dari server
    xhr.onload = function() {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-server me-2"></i> Mulai Integrasi Data';
        progressContainer.classList.add('d-none');

        if (xhr.status === 200) {
            let response = JSON.parse(xhr.responseText);
            
            successContainer.classList.remove('d-none');
            successText.innerText = 'Otomatisasi sukses. Sebanyak ' + response.berhasil + ' baris data terintegrasi.';

            if (response.gagal > 0 && response.errors.length > 0) {
                errorContainer.classList.remove('d-none');
                errorSummary.innerText = 'Terdapat ' + response.gagal + ' baris data yang ditolak oleh sistem pengamanan:';
                response.errors.forEach(function(err) {
                    let li = document.createElement('li');
                    li.className = 'mb-1 pb-1 border-bottom border-danger border-opacity-10';
                    li.innerText = err;
                    errorList.appendChild(li);
                });
            }
            
            fileInput.value = '';
        } else {
            errorContainer.classList.remove('d-none');
            errorSummary.innerText = 'Kegagalan komputasi sistem:';
            errorList.innerHTML = '<li>Status server merespons kode: ' + xhr.status + '</li>';
        }
    };

    xhr.onerror = function() {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-server me-2"></i> Mulai Upload Data';
        progressContainer.classList.add('d-none');
        
        errorContainer.classList.remove('d-none');
        errorSummary.innerText = 'Kendala Jaringan:';
        errorList.innerHTML = '<li>Koneksi menuju server terputus di tengah proses transmisi.</li>';
    };

    xhr.send(formData);
});
</script>
@endsection