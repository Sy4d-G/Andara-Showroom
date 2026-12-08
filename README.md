# Sistem Informasi Showroom Motor Bekas — Andara Motor

Aplikasi web full-stack berbasis **Laravel 13 Blade MVC**, **Session Authentication + CSRF**, **Tailwind CSS v4 (Vite)**, dan **PhpSpreadsheet** untuk manajemen showroom motor bekas **Andara Motor**.

---

## Daftar Peran Pengguna & Hak Akses (W2, W3, W8)

Aplikasi menerapkan 3 peran internal yang terisolasi melalui middleware (`auth`, `active`, `role:...`) dan Laravel Policies, ditambah akses katalog publik untuk pengunjung:

| Peran | Dashboard | Hak Akses Utama | Pembatasan URL (403 Forbidden) |
|---|---|---|---|
| **Administrator (`admin`)** | `/admin/dashboard` | Kelola akun pengguna (tambah, edit, ganti peran, aktif/nonaktifkan akun — W3), CRUD master unit motor & foto WebP, dan pengaturan informasi showroom. | Tidak dapat membuka rute `/kasir/*` maupun `/owner/*` secara langsung. |
| **Kasir Penjualan (`kasir`)** | `/kasir/dashboard` | Pencatatan transaksi penjualan, cetak nota pembeli, pencarian/filter/paginasi daftar transaksi (W7), dan ubah status unit `Tersedia` ↔ `Booking`. Informasi harga modal (`harga_beli`) & laba disembunyikan dari kasir. | Tidak dapat membuka rute `/admin/*` maupun `/owner/*` secara langsung. |
| **Owner Showroom (`owner`)** | `/owner/dashboard` | Dashboard kinerja laba & omset, laporan keuangan per periode (cetak PDF & unduh `.xlsx`), serta pemantauan transaksi & valuasi aset motor (Read-Only). | Tidak dapat membuka rute `/admin/*` maupun `/kasir/*` secara langsung. |
| **Pengunjung (Publik)** | `/` | Melihat beranda, mencari/memfilter katalog motor bekas (`/motor`), melihat detail unit (`/motor/{id}`), halaman Tentang Kami (`/tentang`), Kontak (`/kontak`), serta menghubungi showroom via WhatsApp. | Rute panel mengarah ke `/login`. |

---

## Panduan Instalasi & Menjalankan Aplikasi (W12)

### 1. Prasyarat
- PHP >= 8.3 (ekstensi `gd`, `exif`, `pdo_sqlite`/`pdo_mysql`, `zip`)
- Composer
- Node.js & npm (untuk build aset Tailwind/Vite)

### 2. Langkah Instalasi
```bash
# 1. Clone repositori dan masuk ke direktori project
git clone https://github.com/Sy4d-G/Andara-Showroom.git
cd Andara-Showroom

# 2. Install dependensi PHP & frontend, lalu build aset Vite
composer install
npm install
npm run build

# 3. Salin file environment dari .env.example ke .env
# Linux / macOS:
cp .env.example .env
# Windows (CMD / PowerShell):
# copy .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Siapkan database SQLite (default di .env.example) atau sesuaikan DB_* untuk MySQL
# Linux / macOS: touch database/database.sqlite
# Windows PowerShell: New-Item -ItemType File -Force database/database.sqlite

# 6. Buat symlink storage agar foto motor dapat diakses publik
php artisan storage:link

# 7. Jalankan migrasi dan seeder data awal + 3 akun peran
php artisan migrate --seed
```

### 3. Jalankan Server Lokal
```bash
php artisan serve
```
- **Halaman Web Publik:** `http://127.0.0.1:8000`
- **Halaman Login Staf:** `http://127.0.0.1:8000/login`

---

## Akun Uji (3 Peran)

| Peran | Email | Username | Password | Dashboard |
|---|---|---|---|---|
| **Administrator** | `admin@andaramotor.com` | `admin` | `admin123` | `/admin/dashboard` |
| **Kasir Penjualan** | `kasir@andaramotor.com` | `kasir` | `kasir123` | `/kasir/dashboard` |
| **Owner Showroom** | `owner@andaramotor.com` | `owner` | `owner123` | `/owner/dashboard` |

*Catatan:*
- *Semua peran dapat masuk menggunakan **email** maupun **username** pada `/login`, serta mengubah profil dan kata sandi melalui `/profil` (W1).*
- *Untuk menguji penegakan role (W2), login sebagai **Kasir** lalu coba akses URL `/admin/pengguna` atau `/owner/laporan` secara langsung — sistem akan menampilkan halaman `403 Forbidden`.*

---

## Peta Rute Web

| Path | Halaman | Akses |
|---|---|---|
| `/` | Beranda showroom & 6 unit pilihan | Publik |
| `/motor`, `/motor/{motor}` | Katalog motor bekas (filter, sort, paginasi) & detail unit | Publik |
| `/tentang`, `/kontak` | Profil showroom, peta lokasi, & kontak WhatsApp | Publik |
| `/login`, `/logout` | Login sesi & keluar akun | Guest / Auth |
| `/profil` | Edit profil & ubah kata sandi akun aktif | Semua Role Login |
| `/admin/dashboard` | Dashboard ringkasan pengguna & inventori | `admin` |
| `/admin/pengguna/*` | Kelola pengguna (tambah, edit, peran, aktif/nonaktif) | `admin` |
| `/admin/motor/*` | Master CRUD motor & upload foto WebP | `admin` |
| `/admin/pengaturan` | Pengaturan informasi showroom, WA, Maps, medsos | `admin` |
| `/kasir/dashboard` | Dashboard operasional transaksi & stok harian | `kasir` |
| `/kasir/transaksi/*` | Daftar transaksi (cari, filter, paginasi), input penjualan, nota | `kasir` |
| `/kasir/motor/*` | Daftar stok & ubah status `Tersedia` ↔ `Booking` | `kasir` |
| `/owner/dashboard` | Dashboard finansial laba, omset, aset, & grafik bulanan | `owner` |
| `/owner/laporan`, `/owner/laporan/export-excel` | Laporan keuangan periode, cetak PDF, & unduh `.xlsx` | `owner` |
| `/owner/transaksi/*` | Pemantauan riwayat transaksi & detail margin (Read-Only) | `owner` |
| `/owner/motor` | Pemantauan valuasi aset & potensi laba unit (Read-Only) | `owner` |

---

## Menjalankan Pengujian Otomatis

```bash
php artisan test --compact
```
