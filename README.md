# UD Generasi Fiber Glass - Sistem Manajemen

## Deskripsi Proyek
Sistem Manajemen UD Generasi Fiber Glass adalah aplikasi web yang dirancang untuk mengelola produk, kategori, dan pemesanan produk fiberglass. Aplikasi ini dibangun dengan Laravel dan menyediakan antarmuka admin yang lengkap untuk manajemen konten.

## Fitur Utama

### Admin Panel
- Manajemen Produk
  - Tambah, edit, hapus, dan lihat daftar produk
  - Upload gambar produk dengan preview
  - Kelola spesifikasi produk
- Manajemen Kategori
  - Kelola kategori produk
  - Relasi many-to-many antara produk dan kategori
- Manajemen Pengguna
  - Sistem autentikasi admin
  - Manajemen profil pengguna

### Frontend
- Tampilan katalog produk
- Pencarian dan filter produk
- Halaman detail produk
- Form pemesanan

## Persyaratan Sistem
- PHP 8.0 atau lebih baru
- Composer
- MySQL 5.7+ atau MariaDB 10.2+
- Node.js & NPM
- Web server (Apache/Nginx)

## Instalasi

1. Clone repository ini
   ```bash
   git clone [repo-url]
   cd UD-Generasi
   ```

2. Install dependensi PHP
   ```bash
   composer install
   ```

3. Install dependensi JavaScript
   ```bash
   npm install
   ```

4. Salin file .env.example ke .env
   ```bash
   cp .env.example .env
   ```

5. Generate key aplikasi
   ```bash
   php artisan key:generate
   ```

6. Konfigurasi koneksi database di file .env
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=username
   DB_PASSWORD=password
   ```

7. Jalankan migrasi dan seeder
   ```bash
   php artisan migrate --seed
   ```

8. Buat symbolic link untuk penyimpanan
   ```bash
   php artisan storage:link
   ```

9. Jalankan server development
   ```bash
   php artisan serve
   ```

## Struktur Proyek

```
UD-Generasi/
├── app/                 # Kode aplikasi Laravel
├── bootstrap/           # File bootstrap aplikasi
├── config/              # File konfigurasi
├── database/            # Migrasi, seeder, dan factory
├── public/              # File yang diakses publik
├── resources/           # View dan asset
├── routes/              # Definisi route
├── storage/             # File yang diunggah dan cache
└── tests/               # File pengujian
```

## Kontribusi
1. Fork repository
2. Buat branch fitur (`git checkout -b fitur/namafitur`)
3. Commit perubahan (`git commit -am 'Menambahkan fitur'`)
4. Push ke branch (`git push origin fitur/namafitur`)
5. Buat Pull Request

## Lisensi
Proyek ini dilisensikan di bawah [MIT License](LICENSE).