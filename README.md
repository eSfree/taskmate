# TaskMate

Aplikasi pengingat tugas mahasiswa berbasis Laravel dan MySQL.

## Instalasi

1. Pastikan PHP 8.3, Composer, dan MySQL aktif di Laragon.
2. Buat database `taskmate`.
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi database bila perlu.
4. Jalankan:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Aplikasi langsung menampilkan dashboard tanpa login.
