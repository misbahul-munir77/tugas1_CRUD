## Misbahul munir(240180066)
## NAMA PROJECT CRUD Produk Mobil dan Motor

jadi project ini kita bisa menambah, mengedit, menghapus, dan menampilkan produk produk motor dan mobil

## teknologi yang digunakan
- laragon untuk menjalankan server
- laravel
- php
- mysql
- css


## Cara Menjalankan Project

Project ini dapat dijalankan dengan langkah-langkah berikut:

1. Pastikan perangkat sudah terinstall:

   * PHP
   * Composer
   * Database (MySQL)

2. Buka folder project dengan nama **tugas** menggunakan terminal atau command prompt.

3. Install semua kebutuhan project dengan perintah:

   ```bash
   composer install
   ```

4. Salin file konfigurasi environment:

   ```bash
   cp .env.example .env
   ```

   Perintah ini digunakan untuk menyalin file `.env.example` menjadi `.env` sebagai file konfigurasi utama aplikasi.

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Buat database baru, kemudian sesuaikan konfigurasi database pada file `.env`.

7. Jalankan migrasi database:

   ```bash
   php artisan migrate
   ```

8. Jalankan server Laravel:

   ```bash
   php artisan serve
   ```

9. Buka browser dan akses:

   ```
   http://127.0.0.1:8000
   ```

10. di url nya tulis "/read" 
    untuk menampilkan project nya

## jika mau lihat dimana letak folder/file-file yang saya kerjakan
## letak file project
1. logika
    di app/http/controllers

2. database
    pembuatan tabel ada di database/migrations

    kemudian isi dari tabel database nya ada di database/seeders
    untuk menambahkan data data untuk tabel produk

3. css dan img(icon)
    css ada di public/css/style.css
    img ada di public/img

4. view
    tampilan nya ada di resource/view

5. route
    routes/web.php