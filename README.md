# Sistem Informasi Peternakan Ayam

Aplikasi web Laravel untuk mengelola kelompok ternak ayam, menghitung umur ternak secara otomatis, menjadwalkan dan mencatat pakan, menjadwalkan imunisasi, serta menyusun laporan yang dapat dicetak.

Aplikasi berjalan penuh melalui backend Laravel dan database MySQL/MariaDB. Data tidak disimpan di browser.

---

## Daftar Isi

- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Peran pengguna](#peran-pengguna)
- [Fitur](#fitur)
- [Struktur database](#struktur-database)
- [Instalasi lokal](#instalasi-lokal)
- [Menjalankan aplikasi](#menjalankan-aplikasi)
- [Akun demo](#akun-demo)
- [Pengujian](#pengujian)
- [Catatan keamanan](#catatan-keamanan)
- [Pemecahan masalah](#pemecahan-masalah)
- [Batasan versi ini](#batasan-versi-ini)

---

## Teknologi

| Komponen | Versi yang diuji |
|---|---|
| PHP | 8.3.32 |
| Laravel | 13.46 |
| Composer | 2.10.3 |
| Node.js | 24.17.0 |
| npm | 11.13.0 |
| MySQL | 8.0.30 |
| Tailwind CSS | 4 |
| Vite | 8 |

Tidak ada paket pihak ketiga untuk autentikasi, laporan, atau PDF. Autentikasi, otorisasi, dan ekspor CSV dibuat dengan fitur bawaan Laravel.

---

## Persyaratan

### Perangkat lunak

- PHP 8.3 atau lebih baru
- Composer 2
- Node.js 20 atau lebih baru
- npm
- MySQL 8 atau MariaDB

### Ekstensi PHP

Pastikan ekstensi berikut aktif:

```text
openssl, pdo, pdo_mysql, mbstring, tokenizer, xml, ctype, json, bcmath, fileinfo
```

Di Laragon, ekstensi biasanya sudah aktif.

---

## Peran pengguna

| Kemampuan | Super Admin | Admin |
|---|---:|---:|
| Login dan logout | Ya | Ya |
| Dashboard | Ya | Ya |
| Kelola data ternak | Ya | Ya |
| Kelola jadwal dan realisasi pakan | Ya | Ya |
| Kelola jadwal dan realisasi imunisasi | Ya | Ya |
| Melihat dan mencetak laporan | Ya | Ya |
| Ekspor CSV | Ya | Ya |
| Membuka menu Pengguna | Ya | Tidak |
| Membuat/mengubah/menghapus akun | Ya | Tidak |
| Mengubah peran atau status akun | Ya | Tidak |

Pembatasan dilakukan di backend menggunakan middleware `role:super_admin`. Admin yang mengetik URL `/users` secara langsung akan menerima respons `403 Forbidden`. Menyembunyikan menu saja tidak digunakan sebagai mekanisme keamanan.

Akun yang dinonaktifkan tidak dapat login dan sesi aktifnya diputus oleh middleware `active`.

---

## Fitur

### 1. Login dan akun

- Login dan logout dengan proteksi CSRF.
- Password disimpan dengan hashing bawaan Laravel.
- Throttle percobaan login: 6 percobaan per menit.
- Akun nonaktif tidak dapat masuk.
- Seeder akun demo khusus lokal.
- Super Admin dapat membuat, mengubah, menonaktifkan, dan menghapus akun.
- Super Admin aktif terakhir tidak dapat dinonaktifkan, diturunkan perannya, atau dihapus.
- Akun sendiri tidak dapat dihapus dari halaman manajemen pengguna.

### 2. Dashboard

- Total populasi ayam dari kelompok aktif.
- Jumlah kelompok aktif.
- Jumlah jadwal pakan hari ini yang selesai dan belum selesai.
- Jadwal imunisasi dalam 7 hari ke depan atau yang terlambat.
- Daftar kegiatan terbaru.
- Ringkasan kelompok ternak beserta umur dalam hari.

### 3. Data ternak

- CRUD kelompok ternak.
- Kode kelompok unik.
- Jenis ayam: Broiler, Layer, Ayam Kampung.
- Jumlah ayam wajib lebih dari nol.
- Tanggal mulai tidak boleh di masa depan.
- Umur dihitung otomatis dari tanggal mulai setiap kali ditampilkan.
- Status aktif atau selesai.
- Pencarian kode/nama, filter status, dan pagination.
- Penghapusan menggunakan soft delete sehingga riwayat pakan dan imunisasi tetap aman. Data yang dihapus juga ditandai selesai.

### 4. Jadwal dan realisasi pakan

- CRUD jadwal pakan.
- Kolom: kelompok, tanggal, waktu, jenis pakan, jumlah, satuan, catatan, status.
- Jumlah pakan harus lebih dari nol.
- Status: Terjadwal, Selesai, Terlewat.
- Tandai selesai menyimpan waktu realisasi dan pengguna yang mencatat.
- Filter tanggal, kelompok, jenis pakan, dan status.
- Jadwal berstatus terjadwal yang tanggalnya sudah lewat otomatis ditandai terlewat saat daftar dibuka.

### 5. Jadwal dan realisasi imunisasi

- CRUD jadwal imunisasi.
- Kolom: kelompok, nama vaksin, tanggal, metode, catatan, status, tanggal berikutnya.
- Status: Terjadwal, Selesai, Terlewat, Dibatalkan.
- Tandai selesai menyimpan waktu realisasi dan pengguna yang mencatat.
- Filter periode, kelompok, vaksin, dan status.
- Kombinasi kelompok + vaksin + tanggal yang sama ditolak, baik di validasi aplikasi maupun unique index database.
- Jadwal terjadwal yang tanggalnya sudah lewat otomatis ditandai terlewat saat daftar dibuka.

### 6. Laporan

- Data kelompok ternak beserta umur.
- Rekap pakan dan realisasinya.
- Rekap imunisasi dan realisasinya.
- Filter tanggal, kelompok, dan status.
- Tampilan cetak menyembunyikan sidebar, navigasi, tombol, dan filter.
- Ekspor CSV berisi data pakan dan imunisasi sesuai filter tanggal, kelompok, dan status.
- CSV memakai BOM UTF-8 agar karakter Indonesia terbaca di Excel, serta mencegah formula injection.

### 7. Manajemen pengguna

Khusus Super Admin:

- Daftar pengguna dengan pencarian dan filter peran/status.
- Tambah akun Admin atau Super Admin.
- Ubah nama, email, peran, dan status.
- Reset password dengan konfirmasi password.
- Nonaktifkan akun tanpa menghapus data.
- Pagination.

---

## Struktur database

### `users`

| Kolom | Keterangan |
|---|---|
| `id` | Primary key |
| `name` | Nama pengguna |
| `email` | Unik |
| `password` | Hash password |
| `role` | `super_admin` atau `admin` |
| `is_active` | Status akun |
| `timestamps` | Waktu dibuat/diubah |

### `flocks`

| Kolom | Keterangan |
|---|---|
| `code` | Kode kelompok, unik |
| `name` | Nama kelompok |
| `chicken_type` | Broiler, Layer, Ayam Kampung |
| `quantity` | Jumlah ayam |
| `started_at` | Tanggal menetas/mulai pemeliharaan |
| `coop` | Nama/nomor kandang |
| `status` | `aktif` atau `selesai` |
| `notes` | Catatan |
| `created_by`, `updated_by` | Pengguna pembuat/terakhir mengubah |
| `deleted_at` | Soft delete |
| `timestamps` | Waktu dibuat/diubah |

### `feed_schedules`

| Kolom | Keterangan |
|---|---|
| `flock_id` | Foreign key ke `flocks`, `restrictOnDelete` |
| `feed_date`, `feed_time` | Jadwal pemberian |
| `feed_type` | Jenis pakan |
| `quantity`, `unit` | Jumlah dan satuan |
| `status` | `terjadwal`, `selesai`, `terlewat` |
| `completed_at`, `completed_by` | Realisasi |
| `created_by`, `updated_by` | Jejak pengguna |
| `timestamps` | Waktu dibuat/diubah |

### `vaccination_schedules`

| Kolom | Keterangan |
|---|---|
| `flock_id` | Foreign key ke `flocks`, `restrictOnDelete` |
| `vaccine_name` | Nama/jenis vaksin |
| `scheduled_date` | Tanggal imunisasi |
| `method` | Metode pemberian |
| `status` | `terjadwal`, `selesai`, `terlewat`, `dibatalkan` |
| `next_date` | Tanggal imunisasi berikutnya |
| `completed_at`, `completed_by` | Realisasi |
| `created_by`, `updated_by` | Jejak pengguna |
| `timestamps` | Waktu dibuat/diubah |

Unique index: `flock_id + vaccine_name + scheduled_date`.

Seeder membuat 4 kelompok contoh, jadwal pakan hari ini dan sebelumnya, serta jadwal imunisasi terjadwal dan selesai.

---

## Instalasi lokal

### 1. Clone repository

```bash
git clone https://github.com/dmsfauzan/sisteminformasipertenakanayam.git
cd sisteminformasipertenakanayam
```

### 2. Buat database

Nyalakan MySQL, lalu jalankan:

```sql
CREATE DATABASE sistem_informasi_peternakan_ayam
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

### 3. Siapkan `.env`

Windows PowerShell:

```powershell
copy .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

Sesuaikan bagian database:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_informasi_peternakan_ayam
DB_USERNAME=root
DB_PASSWORD=
```

`DB_PASSWORD` disesuaikan dengan konfigurasi MySQL lokal. Jangan commit `.env` atau kredensial produksi.

### 4. Instal dependensi

```bash
composer install
npm install
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Jalankan migration dan seeder

```bash
php artisan migrate --seed
```

Untuk mengulang dari awal beserta seluruh data demo:

```bash
php artisan migrate:fresh --seed
```

Peringatan: `migrate:fresh` menghapus semua tabel dan data pada database yang dikonfigurasi.

### 7. Build aset frontend

```bash
npm run build
```

Untuk pengembangan:

```bash
npm run dev
```

---

## Menjalankan aplikasi

```bash
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000
```

Ringkasan perintah:

```bash
composer install
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

---

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Super Admin | `superadmin@peternakan.test` | `password` |
| Admin | `admin@peternakan.test` | `password` |

Akun ini hanya untuk development lokal. Segera ganti password sebelum aplikasi dipakai di luar lingkungan lokal.

---

## Pengujian

Jalankan seluruh test:

```bash
php artisan test
```

Hasil terakhir:

```text
18 tests passed
65 assertions
```

Cakupan test:

- Login valid, login gagal, login akun nonaktif, logout.
- Admin tidak dapat membuka atau memakai route khusus Super Admin.
- Tamu diarahkan ke halaman login.
- Halaman dashboard, ternak, pakan, imunisasi, laporan, dan pengguna dapat dirender.
- Pembuatan ternak dan perhitungan umur otomatis.
- Validasi jumlah ayam nol dan tanggal masa depan.
- Realisasi pakan menyimpan pengguna.
- Super Admin aktif terakhir tidak dapat dinonaktifkan.
- Ekspor CSV.

Pemeriksaan format kode:

```bash
vendor/bin/pint --format agent
```

Pemeriksaan route:

```bash
php artisan route:list --except-vendor
```

---

## Catatan keamanan

- Semua route utama memakai middleware `auth`.
- Route pengguna memakai middleware `role:super_admin`.
- Akun nonaktif diputus melalui middleware `active`.
- Semua form memakai CSRF token.
- Output Blade di-escape secara default.
- Password di-hash oleh cast `hashed` milik Laravel.
- Validasi input dilakukan di Form Request.
- Tidak ada data otorisasi yang diambil dari browser.
- Foreign key mencegah penghapusan permanen kelompok yang masih memiliki riwayat.
- Soft delete menjaga riwayat data ternak.

Untuk produksi:

```dotenv
APP_ENV=production
APP_DEBUG=false
```

Lalu:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Ganti password akun demo dan pastikan `.env` tidak masuk repository.

---

## Pemecahan masalah

### `SQLSTATE[HY000] [2002] Connection refused`

MySQL belum berjalan atau port salah. Nyalakan MySQL Laragon dan periksa `DB_HOST`/`DB_PORT`.

### `SQLSTATE[HY000] [1045] Access denied`

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` pada `.env`.

### `Unknown database 'sistem_informasi_peternakan_ayam'`

Buat database terlebih dahulu seperti pada langkah [Buat database](#2-buat-database).

### `Unable to locate file in Vite manifest`

Aset belum dibangun. Jalankan:

```bash
npm run build
```

atau untuk development:

```bash
npm run dev
```

### Perubahan `.env` tidak terasa

Bersihkan cache konfigurasi:

```bash
php artisan config:clear
```

### Halaman tampil tanpa CSS

Pastikan `npm run build` berhasil dan folder `public/build` ada.

---

## Batasan versi ini

- Ekspor PDF belum tersedia. Gunakan cetak browser (`Ctrl+P`) untuk laporan, atau ekspor CSV.
- Belum ada notifikasi otomatis melalui email/WhatsApp.
- Belum ada pencatatan stok pakan, produksi telur, panen, atau kematian ternak.
- Belum ada audit log terpisah; jejak terbatas pada kolom `created_by`, `updated_by`, `completed_by`, dan `timestamps`.
- Aplikasi dirancang untuk satu peternakan; belum multi-tenant.

---

## Lisensi

Proyek ini menggunakan lisensi MIT mengikuti kerangka Laravel.
