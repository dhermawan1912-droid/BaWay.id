@extends('layouts.app')

@section('content')
<style>
    .card-interactive { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .card-interactive:hover { transform: translateY(-8px); box-shadow: 0 15px 25px rgba(0,0,0,0.1) !important; border-color: var(--main-red); }
    [data-bs-theme="dark"] .card-interactive:hover { box-shadow: 0 15px 25px rgba(201, 26, 43, 0.2) !important; }
    .btn-main-red { background-color: var(--main-red); color: white; }
    .btn-main-red:hover { background-color: #a01522; color: white; }
</style>

<section class="text-center text-white py-5 shadow-sm" style="background: linear-gradient(135deg, #c91a2b 0%, #8b0000 100%); border-bottom-left-radius: 40px; border-bottom-right-radius: 40px;">
    <div class="container py-5">
        <h1 class="display-4 fw-bold mb-3">Jastip Aman Lintas Negara</h1>
        <p class="lead mb-4">Batam &bull; Singapura &bull; Malaysia</p>
        
        <div class="card p-2 mx-auto shadow-lg text-dark" style="max-width: 800px; border-radius: 50px;">
            <form action="#" method="GET" class="d-flex align-items-center px-3">
                <i class="fa-solid fa-magnifying-glass text-muted me-2"></i>
                <input type="text" class="form-control border-0 shadow-none" placeholder="Cari barang, kategori, atau traveler...">
                <button type="submit" class="btn btn-main-red rounded-pill px-4 fw-bold ms-2">Cari</button>
            </form>
        </div>
    </div>
</section>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold border-bottom border-danger border-3 pb-2">Rekomendasi Hari Ini</h3>
    </div>
    
    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card card-interactive h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                <div style="height: 180px; background: url('https://via.placeholder.com/300x200/c91a2b/ffffff?text={{ $product->origin_country }}') center/cover;"></div>
                <div class="card-body">
                    @if($product->origin_country == 'Singapura')
                        <span class="badge bg-danger rounded-pill mb-2"><i class="fa-solid fa-location-dot me-1"></i> Singapura</span>
                    @else
                        <span class="badge bg-warning text-dark rounded-pill mb-2"><i class="fa-solid fa-location-dot me-1"></i> Malaysia</span>
                    @endif
                    
                    <h5 class="card-title fw-bold text-truncate" title="{{ $product->name }}">{{ $product->name }}</h5>
                    <p class="text-muted small mb-0"><i class="fa-solid fa-suitcase me-1"></i> Traveler: {{ $product->traveler->name }}</p>
                    <p class="text-muted small mb-0"><i class="fa-solid fa-circle-info me-1"></i> Fee: Rp {{ number_format($product->jastip_fee, 0, ',', '.') }}</p>
                    
                    <h5 class="text-danger fw-bold mt-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h5>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3 pt-0">
                    <form action="{{ route('order.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn btn-main-red w-100 rounded-pill fw-bold">
                            <i class="fa-solid fa-cart-plus me-2"></i>Titip Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fa-solid fa-box-open fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Belum ada barang jastip yang tersedia saat ini.</h5>
        </div>
        @endforelse
    </div>
</div>
@endsection