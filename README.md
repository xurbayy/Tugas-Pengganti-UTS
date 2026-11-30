# Perpustakaan Mini

Aplikasi web sederhana untuk mengelola data perpustakaan kampus, dibuat dengan Laravel.
Petugas mencatat buku, anggota, dan peminjaman. Admin menambah akun pengguna selain
mengelola data yang sama.

## Deskripsi

Banyak perpustakaan masih mencatat peminjaman di buku besar, sehingga sulit mengetahui
buku mana yang sedang dipinjam dan siapa peminjamnya. Aplikasi ini menyimpan data
tersebut di database, mencatat peminjaman dan pengembalian, serta mengurangi stok buku
secara otomatis saat buku dipinjam.

## Fitur Utama

- Login dan logout memakai email dan password. Halaman lain hanya bisa dibuka setelah login.
- Dua jenis pengguna: admin dan petugas.
- Kelola akun pengguna, hanya bisa diakses admin lewat middleware role.
- CRUD kategori buku.
- CRUD buku, lengkap dengan filter kategori dan pencarian judul.
- CRUD anggota perpustakaan.
- CRUD peminjaman: catat pinjam, ubah menjadi dikembalikan, dan stok buku menyesuaikan.
- Pencarian dan pagination di setiap halaman daftar.
- Validasi form: wajib isi, format email, data unik, batas panjang teks, dan angka.
- Proteksi CSRF pada semua form.

## Teknologi

- Laravel 12 dengan PHP 8.3
- MySQL atau MariaDB dari XAMPP
- Bootstrap 5.3 dari CDN, tanpa build tool
- Blade Template untuk tampilan
- Eloquent ORM untuk relasi antar tabel

## Struktur Database

- `users`: akun pengguna, punya kolom `role` berisi admin atau petugas
- `kategori`: kategori buku, satu kategori punya banyak buku
- `buku`: data buku, terhubung ke kategori
- `anggota`: data anggota perpustakaan
- `peminjaman`: mencatat buku yang dipinjam anggota, terhubung ke buku dan anggota
- `cache`, `jobs`, `sessions`: tabel bawaan Laravel

Relasi: kategori ke buku satu banding banyak, anggota ke peminjaman satu banding banyak,
buku ke peminjaman satu banding banyak.

## Cara Menjalankan

1. Pastikan PHP 8.3 atau lebih baru dan MySQL dari XAMPP sudah jalan.
2. Buat database baru bernama `perpustakaan` di phpMyAdmin.
3. Salin file konfigurasi, lalu sesuaikan bagian database.

```bash
cp .env.example .env
```

4. Pasang dependensi dan buat kunci aplikasi.

```bash
composer install
php artisan key:generate
```

5. Jalankan migration dan isi data contoh.

```bash
php artisan migrate --seed
```

6. Jalankan aplikasi.

```bash
php artisan serve
```

7. Buka `http://127.0.0.1:8000` lalu login.

Akun contoh dari seeder:
- Admin: `admin@perpustakaan.test` dengan password `admin123`
- Petugas: `petugas@perpustakaan.test` dengan password `petugas123`

## Pengujian

```bash
php artisan test
```

Test mencakup login, pembatasan akses admin, validasi form, dan CRUD.

## Anggota Kelompok

- Akbar Karunia Putra (10124035), backend
- M Fahriza Pratama (10124033), frontend

## Catatan

File `.env` tidak diunggah ke GitHub karena berisi konfigurasi dan kredensial lokal.
Gunakan `.env.example` sebagai contoh.