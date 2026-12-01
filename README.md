# WARCADE

Website pemasaran gim studio kelompok (gim 3D **Maze Escape**) lengkap dengan basis data dan panel pengelola.

- Gim di itch.io: https://juanpraba.itch.io/maze-escape
- Desain Figma: https://www.figma.com/design/aLA0ZSkHIXikbCakVFamLB
- Diagram draw.io (Use Case, Flowchart, ERD): https://drive.google.com/file/d/16Ga8BpPL4gQhd4a94VGjQyZABbDvLoeF/view?usp=sharing
- Repositori gim kelompok (GitHub): https://github.com/juanPB00/Escape-Maze-6

## Teknologi
- Laravel 11 (PHP 8.2+) dan Blade
- MySQL / MariaDB (XAMPP) lewat migration + seeder
- Tailwind CSS via CDN (tanpa npm)

## Fitur dan hak akses
| Fitur | Admin | Pengunjung/User |
|---|:-:|:-:|
| Login / Logout | ✓ | ✓ |
| Registrasi | | ✓ |
| Tambah / Ubah / Hapus Produk (+ upload gambar) | ✓ | |
| Kelola Kategori | ✓ | |
| Cari produk | ✓ | ✓ |
| Buka link itch.io / GitHub | | ✓ |
| Kirim Laporan | | ✓ |
| Kelola status Laporan | ✓ | |

Halaman Beranda, Katalog, dan Detail dapat dibuka tanpa login.

## Cara menjalankan
Prasyarat: Git, PHP 8.2+, Composer, XAMPP (Apache + MySQL aktif).

1. Ambil kode dan pasang dependensi:
   ```
   git clone https://github.com/USERNAME_ANDA/NAMA_REPO.git
   cd NAMA_REPO
   composer install
   ```
2. Salin pengaturan lingkungan, lalu buat database kosong `pusat_rilis` di phpMyAdmin:
   ```
   copy .env.example .env
   ```
   Pastikan `.env` berisi:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pusat_rilis
   DB_USERNAME=root
   DB_PASSWORD=
   DB_COLLATION=utf8mb4_unicode_ci
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
   (`DB_COLLATION` wajib di XAMPP/MariaDB agar tidak muncul error "Unknown collation utf8mb4_0900_ai_ci".)
3. Buat tabel dan data contoh, lalu jalankan:
   ```
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```
4. Buka http://127.0.0.1:8000

Alternatif tanpa migration: impor `database/dump.sql` ke database `pusat_rilis` lewat phpMyAdmin
(tabel `migrations` sudah terisi), lalu tetap jalankan `php artisan key:generate` dan `php artisan storage:link`.

Jika muncul "could not find driver": aktifkan `extension=pdo_mysql` di `php.ini` XAMPP dan pastikan MySQL menyala.

## Akun uji
| Role | Email | Password |
|---|---|---|
| Admin | admin@pusatrilis.test | admin12345 |
| User | user@pusatrilis.test | user12345 |

## Catatan
- Halaman membutuhkan internet untuk memuat Tailwind CDN dan font.
- Upload gambar (thumbnail dan screenshot): JPG/PNG/WEBP, maksimal 5 MB per file.
  Gambar disimpan di `storage/app/public` dan tidak ikut di repositori; unggah ulang lewat panel Admin.
- Struktur database sesuai ERD: users, categories, games, game_screenshots, reports.
