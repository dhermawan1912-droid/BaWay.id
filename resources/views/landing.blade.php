<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di BaWay.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            /* Background gambar dengan overlay gradasi merah */
            background: linear-gradient(135deg, rgba(201, 26, 43, 0.9) 0%, rgba(139, 0, 0, 0.9) 100%), 
                        url('https://images.unsplash.com/photo-1558584859-450f6b3e947c?auto=format&fit=crop&w=1920&q=80') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            overflow: hidden;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 3rem;
            max-width: 600px;
            text-align: center;
            box-shadow: 0 25px 45px rgba(0,0,0,0.2);
        }
        .btn-custom-light {
            background: white; color: #c91a2b; font-weight: bold; border-radius: 50px; padding: 12px 30px; transition: all 0.3s;
        }
        .btn-custom-light:hover { background: #f8f9fa; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .btn-custom-outline {
            border: 2px solid white; color: white; font-weight: bold; border-radius: 50px; padding: 12px 30px; transition: all 0.3s;
        }
        .btn-custom-outline:hover { background: white; color: #c91a2b; transform: translateY(-3px); }
    </style>
</head>
<body>

    <div class="glass-panel">
        <i class="fa-solid fa-plane-arrival fa-4x mb-3 text-white"></i>
        <h1 class="display-4 fw-bold mb-3">BaWay.id</h1>
        <p class="lead mb-4">Solusi cerdas penitipan barang lintas batas Kepulauan Riau, Singapura, dan Malaysia. Aman, terpercaya, dan tanpa ribet.</p>
        
        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
            <a href="/katalog" class="btn btn-custom-light text-decoration-none">Lihat Katalog</a>
            <a href="/login" class="btn btn-custom-outline text-decoration-none">Masuk Sistem</a>
        </div>
        <div class="mt-4 small">
            Belum punya akun? <a href="/register" class="text-white fw-bold">Daftar sekarang</a>
        </div>
    </div>

</body>
</html>