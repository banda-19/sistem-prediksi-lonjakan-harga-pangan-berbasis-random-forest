@extends('layouts.admin')
@section('title', 'Kelola Data Harga')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Daftar Rekam Harga</h4>
        <p class="text-secondary small mb-0">Integrasi digital seluruh basis data komoditas.</p>
    </div>
    <div class="d-flex gap-2">
        <form action="/admin/kelola-data/hapus-duplikat" method="POST" onsubmit="return confirm('Sistem akan memindai dan membersihkan seluruh data kembar secara otomatis. Lanjutkan?');">
            @csrf
            <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4 text-dark shadow-sm">
                <i class="fa-solid fa-broom me-2"></i> Pembersihan Otomatis
            </button>
        </form>
        <button class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="fa-solid fa-plus me-2"></i> Tambah Data
        </button>
    </div>
</div>

@if(session('success')) 
    <div class="alert alert-success fw-bold rounded-3 shadow-sm border-0 border-start border-success border-5 mb-4 p-3">
        <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
    </div> 
@endif
@if(session('error')) 
    <div class="alert alert-danger fw-bold rounded-3 shadow-sm border-0 border-start border-danger border-5 mb-4 p-3">
        <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
    </div> 
@endif

<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
    <div class="card-body p-4">
        <form action="/admin/kelola-data" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-secondary">Wilayah Provinsi</label>
                <select name="filter_provinsi" class="form-select bg-light border-0">
                    <option value="">Semua Provinsi</option>
                    @foreach($provinsi as $p)
                        <option value="{{ $p->id }}" {{ request('filter_provinsi') == $p->id ? 'selected' : '' }}>{{ $p->nama_provinsi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-secondary">Komoditas</label>
                <select name="filter_komoditas" class="form-select bg-light border-0">
                    <option value="">Semua Komoditas</option>
                    @foreach($komoditas as $k)
                        <option value="{{ $k->id }}" {{ request('filter_komoditas') == $k->id ? 'selected' : '' }}>{{ $k->nama_komoditas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-dark px-4 fw-bold rounded-3 flex-grow-1"><i class="fa-solid fa-filter me-2"></i> Saring Data</button>
                <a href="/admin/kelola-data" class="btn btn-light border px-3 rounded-3"><i class="fa-solid fa-rotate-right"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white">
    <form action="/admin/kelola-data/hapus-massal" method="POST" id="formHapusMassal">
        @csrf
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center rounded-top-4">
            <h6 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-table text-primary me-2"></i> Basis Data Harga</h6>
            <button type="button" onclick="konfirmasiHapusMassal()" class="btn btn-outline-danger btn-sm fw-bold rounded-pill px-3">
                <i class="fa-solid fa-trash-can me-1"></i> Hapus Terpilih
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary small">
                        <tr>
                            <th class="px-4 py-3 border-0" style="width: 50px;">
                                <input class="form-check-input" type="checkbox" id="checkAll">
                            </th>
                            <th class="py-3 border-0">Tanggal</th>
                            <th class="py-3 border-0">Komoditas</th>
                            <th class="py-3 border-0">Provinsi</th>
                            <th class="py-3 border-0 text-end">Harga</th>
                            <th class="px-4 py-3 border-0 text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($dataPangan as $data)
                        <tr>
                            <td class="px-4 py-3">
                                <input class="form-check-input check-item" type="checkbox" name="ids[]" value="{{ $data->id }}">
                            </td>
                            <td class="py-3 text-secondary">{{ date('d M Y', strtotime($data->tanggal)) }}</td>
                            <td class="py-3 fw-medium text-dark">{{ $data->komoditas->nama_komoditas }}</td>
                            <td class="py-3 text-secondary">{{ $data->provinsi->nama_provinsi }}</td>
                            <td class="py-3 text-end fw-bold text-primary">Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="btn-group shadow-sm">
                                    <button type="button" class="btn btn-light btn-sm border text-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $data->id }}" title="Ubah Data">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <button type="button" onclick="hapusSatuan({{ $data->id }})" class="btn btn-light btn-sm border text-danger" title="Hapus Data">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $data->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold">Penyesuaian Data Pangan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <form action="/admin/kelola-data/{{ $data->id }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-secondary">Tanggal</label>
                                                <input type="date" name="tanggal" class="form-control bg-light border-0" value="{{ $data->tanggal }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-secondary">Komoditas</label>
                                                <select name="komoditas_id" class="form-select bg-light border-0" required>
                                                    @foreach($komoditas as $k)
                                                        <option value="{{ $k->id }}" {{ $data->komoditas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_komoditas }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-secondary">Provinsi</label>
                                                <select name="provinsi_id" class="form-select bg-light border-0" required>
                                                    @foreach($provinsi as $p)
                                                        <option value="{{ $p->id }}" {{ $data->provinsi_id == $p->id ? 'selected' : '' }}>{{ $p->nama_provinsi }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-4">
                                                <label class="form-label small fw-bold text-secondary">Harga (Rp)</label>
                                                <input type="number" name="harga" class="form-control bg-light border-0" value="{{ $data->harga }}" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary w-100 fw-bold rounded-pill py-2">Simpan Pembaruan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">Belum ada integrasi data yang sesuai.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </form>
    <div class="card-footer bg-white border-0 p-4 rounded-bottom-4 d-flex justify-content-center">
        {{ $dataPangan->links() }}
    </div>
</div>

<div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Integrasi Data Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="/admin/kelola-data" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control bg-light border-0" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Komoditas</label>
                        <select name="komoditas_id" class="form-select bg-light border-0" required>
                            <option value="">Pilih Komoditas</option>
                            @foreach($komoditas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_komoditas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Provinsi</label>
                        <select name="provinsi_id" class="form-select bg-light border-0" required>
                            <option value="">Pilih Provinsi</option>
                            @foreach($provinsi as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_provinsi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control bg-light border-0" placeholder="Masukkan angka tanpa titik" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold rounded-pill py-2">Rekam Data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<form id="formHapusSatuan" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
    document.getElementById('checkAll').addEventListener('change', function() {
        let checkboxes = document.querySelectorAll('.check-item');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    function hapusSatuan(id) {
        if(confirm('Tindakan ini akan menghapus rekaman secara permanen. Lanjutkan?')) {
            let form = document.getElementById('formHapusSatuan');
            form.action = '/admin/kelola-data/' + id;
            form.submit();
        }
    }

    function konfirmasiHapusMassal() {
        let selected = document.querySelectorAll('.check-item:checked');
        if(selected.length === 0) {
            alert('Harap tandai minimal satu baris data terlebih dahulu.');
            return;
        }
        if(confirm(`Anda akan menghapus ${selected.length} baris data sekaligus. Lanjutkan?`)) {
            document.getElementById('formHapusMassal').submit();
        }
    }
</script>
@endsection