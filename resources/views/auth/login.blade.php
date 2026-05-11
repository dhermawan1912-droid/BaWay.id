@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 450px; width: 100%; overflow: hidden;">
        <div class="p-4 text-center text-white" style="background-color: var(--main-red);">
            <h3 class="fw-bold mb-0">Selamat Datang Kembali</h3>
            <p class="small mb-0">Silakan masuk ke akun BaWay.id Anda</p>
        </div>
        
        <div class="card-body p-4 p-sm-5 bg-white text-dark">
            <form method="POST" action="#">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-envelope"></i></span>
                        <input id="email" class="form-control bg-light" type="email" name="email" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-bold">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-lock"></i></span>
                        <input id="password" class="form-control bg-light" type="password" name="password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                        <label class="form-check-label small" for="remember_me">Ingat Saya</label>
                    </div>
                    <a href="#" class="small text-danger text-decoration-none fw-bold">Lupa Sandi?</a>
                </div>

                <div class="d-grid">
                    <button type="button" class="btn rounded-pill fw-bold py-2 text-white" style="background-color: var(--main-red);" onclick="showToast('Fitur login sedang dihubungkan ke database!')">Masuk</button>
                </div>
                
                <div class="text-center mt-4 small">
                    Baru di BaWay.id? <a href="/register" class="text-danger fw-bold text-decoration-none">Buat Akun</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection