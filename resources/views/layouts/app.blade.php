<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BaWay.id - Jastip Lintas Negara</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --main-red: #c91a2b;
        }
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top" style="background-color: var(--main-red);">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="{{ route('landing') }}">
                <i class="fa-solid fa-plane-departure me-2"></i>BaWay.id
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('katalog') }}">Katalog Jastip</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('pelacakan') }}">Lacak Pesanan</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-light text-danger fw-bold rounded-pill px-4" href="{{ route('dashboard') }}">
                            <i class="fa-solid fa-chart-line me-2"></i>Admin Panel
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <div class="toast-container position-fixed bottom-0 end-0 p-4">
        <div id="liveToast" class="toast align-items-center text-bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-bold" id="toastMessage">
                    </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fungsi untuk memunculkan Toast
        function showToast(message) {
            document.getElementById('toastMessage').innerText = message;
            var toastLiveExample = document.getElementById('liveToast');
            var toast = new bootstrap.Toast(toastLiveExample);
            toast.show();
        }

        // Pemicu otomatis jika ada pesan 'success' dari Controller (seperti saat order/update status)
        @if(session('success'))
            window.onload = function() {
                showToast("{{ session('success') }}");
            };
        @endif
    </script>
</body>
</html>