# BaWay.id - Platform Jastip Lintas Negara (MVP)

## Deskripsi Singkat
BaWay.id adalah sebuah prototipe aplikasi web (Minimum Viable Product) yang memfasilitasi layanan Jasa Titip (Jastip) barang melintasi wilayah Batam, Singapura, dan Malaysia. Aplikasi ini dibangun untuk memenuhi kriteria evaluasi Ujian Tengah Semester (UTS) mata kuliah Pemrograman Web Framework. Fungsionalitas utama mencakup tampilan katalog dinamis, sistem pemesanan dengan *generate* nomor resi otomatis, pelacakan status pesanan secara real-time*, dan *dashboard* manajemen untuk Admin.

## Fitur Utama
1. **Katalog Dinamis:** Menampilkan daftar barang jastip (tersedia dari Singapura & Malaysia) yang ditarik langsung dari *database*.
2. **Otomasi Pemesanan:** *Customer* dapat melakukan penitipan barang dengan satu klik, yang secara otomatis akan membuat Nomor Resi (*Tracking Number*) unik.
3. **Pelacakan Resi (Customer Dashboard):** Memungkinkan *customer* memantau pergerakan status barang mereka melalui *progress bar* dinamis.
4. **Admin Dashboard:** Panel khusus untuk melihat statistik omzet dan mengelola/memperbarui status pergerakan pesanan.

## Teknologi yang Digunakan
* **Framework:** Laravel 
* **Bahasa:** PHP, HTML, CSS, JavaScript
* **Database:** SQLite (untuk kemudahan *development* dan demonstrasi)
* **Styling:** Bootstrap 5 & FontAwesome (Glassmorphism UI)

## Cara Instalasi & Menjalankan Aplikasi Lokal
Bagi penguji atau pengguna yang ingin menjalankan aplikasi ini di mesin lokal, silakan ikuti langkah berikut:

1. *Clone* repositori ini: `git clone [URL_GITHUB_KAMU]`
2. Masuk ke direktori proyek: `cd utspro45`
3. Install dependensi Composer: `composer install`
4. Salin file environment: `cp .env.example .env`
5. *Generate application key*: `php artisan key:generate`
6. Jalankan migrasi dan *seeder* untuk mengisi data *dummy*: `php artisan migrate:fresh --seed`
7. Jalankan *local development server*: `php artisan serve`
8. Buka `http://127.0.0.1:8000` di *browser*.