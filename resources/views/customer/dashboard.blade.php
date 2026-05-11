@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="fa-solid fa-box-tracking text-danger me-2"></i>Lacak Pesanan Anda</h2>
    
    @forelse($orders as $order)
    <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
            <div>
                <h5 class="fw-bold text-danger mb-0">No. Resi: {{ $order->tracking_number }}</h5>
                <small class="text-muted">Dipesan pada: {{ $order->created_at->format('d M Y, H:i') }}</small>
            </div>
            
            @if($order->status == 'pending')
                <span class="badge bg-secondary px-3 py-2">Menunggu Proses</span>
            @elseif($order->status == 'purchased')
                <span class="badge bg-info text-dark px-3 py-2">Telah Dibeli</span>
            @elseif($order->status == 'arrived_in_batam')
                <span class="badge bg-warning text-dark px-3 py-2">Tiba di Batam</span>
            @elseif($order->status == 'completed')
                <span class="badge bg-success px-3 py-2">Selesai</span>
            @endif
        </div>
        
        <p class="mb-4"><strong>Barang:</strong> {{ $order->quantity }}x {{ $order->product_name }} (Total: Rp {{ number_format($order->total_price, 0, ',', '.') }})</p>

        @php
            $progress = 25; // Default pending
            if($order->status == 'purchased') $progress = 50;
            if($order->status == 'arrived_in_batam') $progress = 75;
            if($order->status == 'completed') $progress = 100;
        @endphp

        <div class="position-relative m-4 pb-4">
            <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $progress }}%;"></div>
            </div>
            
            <div class="d-flex justify-content-between position-absolute top-0 w-100" style="margin-top: -12px;">
                <div class="text-center">
                    <span class="bg-danger text-white rounded-circle d-inline-block shadow" style="width: 30px; height: 30px; line-height: 30px;"><i class="fa-solid fa-clipboard-list"></i></span>
                    <p class="small mt-2 fw-bold">Dibuat</p>
                </div>
                <div class="text-center">
                    <span class="{{ $progress >= 50 ? 'bg-danger text-white' : 'bg-light text-muted' }} border rounded-circle d-inline-block shadow-sm" style="width: 30px; height: 30px; line-height: 30px;"><i class="fa-solid fa-cart-shopping"></i></span>
                    <p class="small mt-2 {{ $progress >= 50 ? 'fw-bold' : '' }}">Dibeli</p>
                </div>
                <div class="text-center">
                    <span class="{{ $progress >= 75 ? 'bg-danger text-white' : 'bg-light text-muted' }} border rounded-circle d-inline-block shadow-sm" style="width: 30px; height: 30px; line-height: 30px;"><i class="fa-solid fa-ship"></i></span>
                    <p class="small mt-2 {{ $progress >= 75 ? 'fw-bold' : '' }}">Tiba (Batam)</p>
                </div>
                <div class="text-center">
                    <span class="{{ $progress >= 100 ? 'bg-success text-white' : 'bg-light text-muted' }} border rounded-circle d-inline-block shadow-sm" style="width: 30px; height: 30px; line-height: 30px;"><i class="fa-solid fa-house-chimney"></i></span>
                    <p class="small mt-2 {{ $progress >= 100 ? 'fw-bold text-success' : '' }}">Selesai</p>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="alert alert-light text-center py-5 border-0 shadow-sm rounded-4">
        <i class="fa-solid fa-receipt fa-3x text-muted mb-3"></i>
        <h5>Anda belum memiliki pesanan.</h5>
        <a href="/katalog" class="btn btn-danger rounded-pill mt-3">Mulai Titip Barang</a>
    </div>
    @endforelse
</div>
@endsection