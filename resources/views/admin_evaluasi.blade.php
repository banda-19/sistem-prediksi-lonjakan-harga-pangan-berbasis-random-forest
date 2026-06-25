@extends('layouts.admin')
@section('title', 'Evaluasi Model AI')
@section('content')

<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1">Evaluasi Kinerja Model</h4>
    <p class="text-secondary small mb-0">Tinjauan historis akurasi prediksi algoritma Random Forest.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white mb-4 p-4">
    <form action="/admin/evaluasi" method="GET" class="row align-items-center">
        <div class="col-md-8 col-lg-6">
            <label class="form-label small fw-bold text-secondary">Pilih Riwayat Pelatihan</label>
            <select name="id_riwayat" class="form-select bg-light border-0" onchange="this.form.submit()">
                @if($riwayat->isEmpty())
                    <option value="">Belum ada riwayat pelatihan</option>
                @else
                    @foreach($riwayat as $r)
                        <option value="{{ $r->id }}" {{ ($evaluasiDipilih && $evaluasiDipilih->id == $r->id) ? 'selected' : '' }}>
                            Pelatihan: {{ date('d M Y - H:i:s', strtotime($r->waktu_pelatihan)) }} (Akurasi: {{ $r->akurasi }}%)
                        </option>
                    @endforeach
                @endif
            </select>
        </div>
    </form>
</div>

@if($evaluasiDipilih)
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 border-start border-primary border-4">
            <h6 class="text-secondary small fw-bold mb-3">Tingkat Akurasi (Accuracy)</h6>
            <h2 class="fw-bold text-primary mb-0">{{ $evaluasiDipilih->akurasi }}%</h2>
            <p class="small text-muted mt-2 mb-0">Proporsi keseluruhan prediksi mesin yang sesuai dengan data aktual di lapangan.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 border-start border-success border-4">
            <h6 class="text-secondary small fw-bold mb-3">Tingkat Presisi (Precision)</h6>
            <h2 class="fw-bold text-success mb-0">{{ $evaluasiDipilih->presisi }}%</h2>
            <p class="small text-muted mt-2 mb-0">Tingkat ketepatan saat sistem membunyikan peringatan lonjakan harga guna meminimalisir alarm palsu.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 border-start border-info border-4">
            <h6 class="text-secondary small fw-bold mb-3">Tingkat Sensitivitas (Recall)</h6>
            <h2 class="fw-bold text-info mb-0">{{ $evaluasiDipilih->recall }}%</h2>
            <p class="small text-muted mt-2 mb-0">Kemampuan mesin dalam menangkap dan mengidentifikasi seluruh kejadian lonjakan harga sebenarnya.</p>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white mt-4 p-4">
    <h6 class="fw-bold text-dark mb-4 border-bottom pb-2">Visualisasi Confusion Matrix</h6>
    <div class="text-center">
        @if(file_exists(public_path('images/' . $evaluasiDipilih->file_gambar)))
            <img src="{{ asset('images/' . $evaluasiDipilih->file_gambar) }}" class="img-fluid rounded shadow-sm" alt="Confusion Matrix" style="max-height: 500px;">
        @else
            <div class="alert alert-warning d-inline-block">Gambar visualisasi tidak ditemukan di dalam direktori sistem.</div>
        @endif
    </div>
</div>
@else
<div class="alert alert-info border-0 shadow-sm rounded-3">
    Silakan jalankan proses pelatihan model di halaman komputasi untuk menghasilkan riwayat evaluasi pertama.
</div>
@endif

@endsection