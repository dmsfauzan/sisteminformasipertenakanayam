# Sistem Informasi Peternakan Ayam

Aplikasi Laravel untuk mengelola kelompok ternak ayam, jadwal pakan, imunisasi, laporan cetak, serta pengguna berdasarkan peran.

## Persyaratan

- PHP 8.3+
- Composer 2+
- Node.js 20+
- MySQL 8+ atau MariaDB

## Database lokal

Nyalakan MySQL Laragon lalu buat database:

```sql
CREATE DATABASE sistem_informasi_peternakan_ayam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Konfigurasi `.env`

```bash
copy .env.example .env
php artisan key:generate
```

Atur koneksi lokal berikut pada `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_informasi_peternakan_ayam
DB_USERNAME=root
DB_PASSWORD=
```

Jangan masukkan kredensial produksi ke repository.

## Instalasi dan menjalankan aplikasi

```bash
composer install
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Untuk pengembangan aset:

```bash
npm run dev
```

## Akun demo lokal

| Peran | Email | Password |
|---|---|---|
| Super Admin | `superadmin@peternakan.test` | `password` |
| Admin | `admin@peternakan.test` | `password` |

Kredensial ini hanya untuk lingkungan lokal. Ganti password sebelum penggunaan selain development.

## Fitur selesai

- Login/logout, CSRF, hashing password, pembatasan backend Admin/Super Admin.
- Manajemen kelompok ternak, umur otomatis, arsip aman melalui soft delete.
- Jadwal pakan, filter, realisasi pakan.
- Jadwal imunisasi, validasi duplikasi, filter, realisasi imunisasi.
- Dashboard ringkasan.
- Laporan filter, cetak, ekspor CSV.
- Manajemen pengguna oleh Super Admin, termasuk perlindungan Super Admin terakhir.

## Belum tersedia

- Ekspor PDF. Gunakan cetak browser atau CSV.
