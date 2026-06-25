@extends('layouts.admin')
@section('title', 'Ruang Kendali')
@section('content')

<div class="mb-5">
    <h3 class="fw-bold text-dark mb-1">Dasbor Administrator</h3>
    <p class="text-secondary">Pusat kendali integrasi digital dan pemantauan sistem cerdas EWS.</p>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 border-start border-primary border-5">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary fw-bold small mb-1">Total Rekam Harga</p>
                    <h2 class="fw-bold text-dark mb-0">{{ number_format($totalData, 0, ',', '.') }}</h2>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-database fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 border-start border-success border-5">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary fw-bold small mb-1">Komoditas Terintegrasi</p>
                    <h2 class="fw-bold text-dark mb-0">{{ $totalKomoditas }}</h2>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-wheat-awn fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 border-start border-info border-5">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary fw-bold small mb-1">Cakupan Provinsi</p>
                    <h2 class="fw-bold text-dark mb-0">{{ $totalProvinsi }}</h2>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-map-location-dot fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-bolt text-warning me-2"></i>Akses Cepat Otomatisasi</h5>
            <div class="d-grid gap-3">
                <a href="/admin/upload-csv" class="btn btn-light text-start p-3 rounded-3 border fw-medium d-flex align-items-center justify-content-between transition-all hover-shadow">
                    <span><i class="fa-solid fa-file-csv text-primary me-3"></i>Integrasi Dataset Baru</span>
                    <i class="fa-solid fa-chevron-right text-secondary"></i>
                </a>
                <a href="/admin/training" class="btn btn-light text-start p-3 rounded-3 border fw-medium d-flex align-items-center justify-content-between transition-all hover-shadow">
                    <span><i class="fa-solid fa-brain text-success me-3"></i>Mulai Pelatihan AI</span>
                    <i class="fa-solid fa-chevron-right text-secondary"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-5 h-100 text-white" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-shield-halved me-2"></i>Status Ekosistem</h5>
            <p class="mb-4" style="opacity: 0.9; line-height: 1.8;">
                Sistem prediksi saat ini beroperasi dengan normal. Seluruh otomatisasi deteksi dan integrasi data berjalan optimal tanpa memerlukan rekapitulasi administratif yang berulang.
            </p>
            <div class="mt-auto">
                <a href="/admin/evaluasi" class="btn btn-light fw-bold text-primary rounded-pill px-4 py-2 shadow-sm">
                    Lihat Laporan Evaluasi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection