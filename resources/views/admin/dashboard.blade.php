@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-chart-line text-danger me-2"></i>Dashboard Manajemen</h2>
        <button class="btn btn-outline-secondary rounded-pill"><i class="fa-solid fa-download me-2"></i>Unduh Laporan PDF</button>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4 h-100 border-start border-danger border-4">
                <div class="card-body">
                    <p class="text-muted mb-1 fw-bold">Total Pengguna</p>
                    <h3 class="fw-bold mb-0">{{ $totalUsers }} <span class="fs-6 text-secondary fw-normal">Akun</span></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4 h-100 border-start border-warning border-4">
                <div class="card-body">
                    <p class="text-muted mb-1 fw-bold">Katalog Aktif</p>
                    <h3 class="fw-bold mb-0">{{ $totalProducts }} <span class="fs-6 text-secondary fw-normal">Barang</span></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4 h-100 border-start border-info border-4">
                <div class="card-body">
                    <p class="text-muted mb-1 fw-bold">Pesanan Masuk</p>
                    <h3 class="fw-bold mb-0">{{ $totalOrders }} <span class="fs-6 text-secondary fw-normal">Transaksi</span></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4 h-100 border-start border-success border-4 bg-light">
                <div class="card-body">
                    <p class="text-muted mb-1 fw-bold">Potensi Omzet Fee</p>
                    <h3 class="fw-bold text-success mb-0">Rp {{ number_format($potensiOmzet, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold">Aktivitas Pengguna Terbaru</h5>
        </div>
        <div class="card-body p-0 mt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Aksi Sistem</th>
                            <th>Status Modul</th>
                            <th class="text-end pe-4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">1</td>
                            <td><i class="fa-solid fa-database text-success me-2"></i>Sinkronisasi Database</td>
                            <td><span class="badge bg-success">Berhasil</span></td>
                            <td class="text-end pe-4 text-muted small">Menunggu pesanan baru...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection