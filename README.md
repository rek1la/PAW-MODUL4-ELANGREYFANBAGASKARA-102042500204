# Sistem Peminjaman Buku - Modul 4 (Laravel Lanjutan)

Project ini telah dilengkapi untuk fitur Modul 4: autentikasi multi-role, upload sampul buku, pencarian, filter, sorting, pagination, dan proteksi rute admin.

## Persiapan
1. Ekstrak project ke folder `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL. Buat database `db_peminjamanbuku` di phpMyAdmin.
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database.
4. Jalankan perintah berikut dari direktori project:

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan db:seed --class=AdminSeeder
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun pengujian
- Admin: `admin@telkomlibrary.ac.id` / `admin123`
- Mahasiswa: `mahasiswa@telkomlibrary.ac.id` / `mahasiswa123`

Ganti password akun contoh sebelum aplikasi digunakan di lingkungan nyata.

## Fitur yang dilengkapi
- Role `admin` dan `mahasiswa`, serta middleware `role`.
- Upload cover JPG/JPEG/PNG maksimal 2 MB, preview, dan penghapusan file lama.
- Pencarian judul, penulis, dan penerbit; filter penerbit dan stok; sorting.
- Pagination katalog publik dan admin sebanyak 5 data per halaman, mempertahankan query string.
- Route CRUD buku, anggota, dan transaksi hanya untuk admin.

## Catatan skema
Pada starter project, tabel `peminjaman` terhubung ke `anggota` melalui `anggota_id`, bukan ke `users`. Karena tidak ada foreign key antara `users` dan `anggota`, relasi langsung `User::peminjaman()` tidak dibuat agar tidak menghasilkan relasi Eloquent yang keliru. Fitur tanggal jatuh tempo dan denda juga belum menjadi bagian dari implementasi starter controller transaksi.
