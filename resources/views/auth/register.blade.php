@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center py-5">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 500px; width: 100%; overflow: hidden;">
        <div class="p-4 text-center text-white" style="background-color: var(--main-red);">
            <h3 class="fw-bold mb-0">Bergabung dengan BaWay.id</h3>
            <p class="small mb-0">Mulai transaksi lintas batas pertamamu</p>
        </div>
        
        <div class="card-body p-4 p-sm-5 bg-white text-dark">
            <form method="POST" action="#">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Nama Lengkap</label>
                    <input id="name" class="form-control bg-light" type="text" name="name" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Alamat Email</label>
                    <input id="email" class="form-control bg-light" type="email" name="email" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-bold">Kata Sandi</label>
                    <input id="password" class="form-control bg-light" type="password" name="password" required>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-bold">Konfirmasi Sandi</label>
                    <input id="password_confirmation" class="form-control bg-light" type="password" name="password_confirmation" required>
                </div>

                <div class="d-grid">
                    <button type="button" class="btn rounded-pill fw-bold py-2 text-white" style="background-color: var(--main-red);" onclick="showToast('Fitur pendaftaran sedang disiapkan!')">Daftar Akun</button>
                </div>
                
                <div class="text-center mt-4 small">
                    Sudah punya akun? <a href="/login" class="text-danger fw-bold text-decoration-none">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection