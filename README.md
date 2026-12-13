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

## Input Tugas
<img width="1553" height="823" alt="image" src="https://github.com/user-attachments/assets/e36c41a5-a27e-45dd-83e6-958d9ac0febe" />

## Berhasil Ditambahkan
<img width="1553" height="1224" alt="image" src="https://github.com/user-attachments/assets/833c79c4-024d-463c-b420-ebbe4f241734" />
