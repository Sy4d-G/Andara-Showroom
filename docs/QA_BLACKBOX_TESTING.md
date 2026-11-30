# Laporan Pengujian Black-Box (QA) — Website Andara Motor

- **Tanggal Pengujian:** 27 November 2026
- **Lingkungan Uji:** Laravel 13, PHP 8.3, MySQL (`andara_motor`), Vite + Tailwind CSS v4
- **Acuan:** PRD Website Andara Motor v1.1 (Bab 16 — Skenario Black-Box)

---

## 1. Hasil Pengujian 15 Skenario Utama PRD

| No | Skenario Uji | Langkah Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|:---:|---|---|---|---|:---:|
| 1 | Login valid | Kirim `POST /api/login` / isi form `/login` dengan email atau username & password benar (`admin@andaramotor.com` / `admin123`) | Token Sanctum diterbitkan, diarahkan ke `/admin` (Dashboard) | HTTP 200, token tersimpan di `localStorage`, redirect ke `/admin` | **LULUS** |
| 2 | Login tidak valid | Isi password salah pada `/login` atau `POST /api/login` | Muncul pesan error kredensial tidak valid, tetap di halaman login | HTTP 401 dengan pesan *"Kredensial login tidak valid"*, tidak redirect | **LULUS** |
| 3 | Guest akses panel | Akses `/api/me` atau `/api/admin/*` tanpa Bearer token; buka `/admin` tanpa sesi | API tolak dengan 401; browser diarahkan ke `/login` oleh `ensureAdminAuthenticated()` | `/api/me` mengembalikan HTTP 401; halaman `/admin` redirect ke `/login` | **LULUS** |
| 4 | Guest akses registrasi | Buka `GET /register` | Halaman tidak ditemukan (`404`) agar Guest tidak bisa mendaftar akun | HTTP 404 Not Found | **LULUS** |
| 5 | Tambah unit tanpa field wajib | Submit form `/admin/motor/create` / `POST /api/admin/motor` dengan `harga_jual` kosong | Validasi menolak (HTTP 422) dan menampilkan pesan error validasi | Validasi HTML5 + FormRequest `StoreMotorRequest` mengembalikan HTTP 422 | **LULUS** |
| 6 | Tambah unit valid | Isi seluruh field wajib + foto utama/galeri di `/admin/motor/create` | Unit tersimpan (HTTP 201) dan tampil di katalog publik `/motor` | Tersimpan di tabel `motors` & `motor_photos`, tampil di katalog | **LULUS** |
| 7 | Filter katalog | Pilih filter `merk=Honda` dan `tipe_motor=Matic` di `/motor` | Hanya menampilkan unit Honda Matic yang tersedia | `/api/motor?merk=Honda&tipe_motor=Matic` mengembalikan 4 unit Honda Matic | **LULUS** |
| 8 | Tombol Tanya via WhatsApp | Klik tombol "Tanya via WhatsApp" pada halaman detail `/motor/{id}` | Membuka link `https://wa.me/...` dengan pesan otomatis berisi nama motor, tahun, dan harga | Link `wa.me` terbentuk dengan template pesan otomatis dari `showroom_settings` | **LULUS** |
| 9 | Catat transaksi penjualan | Buka `/admin/transaksi/create`, pilih unit tersedia, isi harga deal & data pembeli, klik simpan | Transaksi tersimpan, kode transaksi terbit, keuntungan terhitung otomatis, status unit menjadi `terjual` | HTTP 201, keuntungan = `harga_jual - harga_beli`, status motor berubah jadi `terjual`, redirect ke halaman nota | **LULUS** |
| 10 | Unit terjual tidak tampil di katalog | Buka katalog `/motor` (`GET /api/motor`) setelah unit berstatus `terjual` | Unit yang sudah terjual tidak muncul di daftar katalog default | Terverifikasi unit berstatus `terjual` tidak ada dalam daftar katalog default | **LULUS** |
| 11 | Link lama unit terjual | Buka URL `/motor/{id}` milik unit yang berstatus `terjual` | Tampil banner **"UNIT INI SUDAH TERJUAL"** dan rekomendasi unit lain yang tersedia | Banner merah status terjual tampil, tombol WA disembunyikan, rekomendasi unit serupa tampil | **LULUS** |
| 12 | Hapus unit terjual | Klik hapus pada unit berstatus `terjual` (`DELETE /api/admin/motor/{id}`) | Ditolak dengan pesan error (`BR-07`) | **Catatan QA:** `AdminMotorController::destroy()` saat ini belum memblokir penghapusan unit berstatus `terjual` (direkomendasikan untuk ditambahkan pada branch inventori/backend) | **CATATAN** |
| 13 | Batalkan transaksi | Owner membatalkan transaksi + isi alasan (`FR-66` / `BR-04`) | Transaksi di-soft delete dan status unit kembali `tersedia` | **Catatan QA:** Fitur pembatalan transaksi & `SoftDeletes` belum diimplementasikan di backend (masuk kategori Should Have / iterasi berikutnya) | **BELUM ADA** |
| 14 | Ekspor laporan keuangan | Buka `/admin/laporan`, pilih periode, klik Unduh Excel / CSV / Cetak PDF | File `.xlsx`/`.csv` terunduh dan tampilan cetak PDF berkop Andara Motor siap disimpan | Endpoint `rekap` berjalan normal di MySQL (2 transaksi, omset Rp 37.200.000, laba Rp 6.400.000, rata-rata Rp 3.200.000), tombol Excel/CSV & Cetak PDF berkop berfungsi | **LULUS** |
| 15 | Harga beli tidak bocor ke publik | Periksa respons JSON `/api/motor` & `/api/motor/{id}` serta HTML halaman publik | Field `harga_beli` tidak pernah dikirim ke publik (`BR-06`) | Terverifikasi `harga_beli` tidak ada pada payload JSON publik maupun HTML halaman detail | **LULUS** |

---

## 2. Pengujian Tambahan Fitur Modul Pengaturan, Profil & Halaman Publik

| No | Skenario Uji | Langkah Pengujian | Hasil yang Diharapkan | Status |
|:---:|---|---|---|:---:|
| 16 | Rate limit login (`FR-25`) | Lakukan 6 kali percobaan login gagal berturut-turut ke `POST /api/login` dalam 1 menit | Percobaan ke-6 ditolak dengan HTTP `429 Too Many Requests` (`throttle:5,1`) | **LULUS** |
| 17 | Ubah profil Owner (`FR-22`) | Buka `/admin/profil`, ubah nama/username/email lalu simpan (`PUT /api/me`) | Profil tersimpan, nama & email di sidebar langsung terbarui | **LULUS** |
| 18 | Ubah password Owner (`FR-22`) | Isi password lama salah (harus 422), lalu isi password lama benar + password baru & konfirmasi (`PUT /api/me/password`) | Password lama salah ditolak (422); password valid berhasil diperbarui (200) | **LULUS** |
| 19 | Pengaturan showroom (`FR-80`–`FR-83`) | Buka `/admin/pengaturan`, perbarui nama showroom, tagline, WA, template WA, URL embed Google Maps & medsos (`PUT /api/admin/pengaturan`) | Data tersimpan dan otomatis muncul di `/api/kontak`, halaman Tentang, & halaman Kontak | **LULUS** |
| 20 | Halaman Tentang & Kontak (`FR-12`) | Akses `GET /tentang` dan `GET /kontak` sebagai Guest tanpa login | Kedua halaman merespons HTTP 200, memuat data showroom live, embed Google Maps, dan CTA WhatsApp | **LULUS** |
| 21 | Tombol Bagikan & Lightbox Galeri (`FR-07`, `FR-09`) | Buka `/motor/{id}`, klik foto utama untuk perbesar (lightbox), uji tombol Bagikan WA/FB/Salin Link | Dialog lightbox terbuka dengan navigasi Next/Prev & keyboard; tombol Salin Link menyalin URL unit ke clipboard | **LULUS** |

---

## 3. Catatan Environment Pengujian Otomatis (PHPUnit)
- Seluruh test otomatis sudah ditulis lengkap di `tests/Feature/AuthApiTest.php`, `tests/Feature/ShowroomSettingApiTest.php`, dan `tests/Feature/SalesTransactionApiTest.php`.
- Untuk menjalankan `php artisan test` di Windows Laragon, pastikan ekstensi `extension=pdo_sqlite` aktif di `php.ini` karena `phpunit.xml` menggunakan `DB_CONNECTION=sqlite` (`:memory:`).