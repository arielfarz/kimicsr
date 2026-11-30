# Sistem Informasi Inventaris Barang CSR - PT Budi Indah Inti Perkasa

Sistem Informasi Inventaris Barang CSR adalah aplikasi berbasis web yang dirancang untuk membantu pengelolaan inventarisasi barang pada PT Budi Indah Inti Perkasa secara akurat, aman, dan efisien. Aplikasi ini dibangun menggunakan arsitektur **MVC (Model-View-Controller) Sederhana** dengan **PHP Native** tanpa framework eksternal, **MySQL**, **Bootstrap 5**, **JavaScript**, **DataTables**, **SweetAlert2**, dan **Chart.js**.

---

## Fitur Utama

1. **Role-Based Access Control (RBAC):**
   - **Admin:** Memiliki kontrol penuh atas data barang, kategori, pengguna (users), transaksi barang masuk/keluar, monitoring stok, serta ekspor laporan.
   - **Petugas Inventaris:** Dapat mencatat transaksi barang masuk dan keluar, melihat katalog barang, serta memantau tingkat stok (monitoring stok).
   - **Pimpinan:** Dapat memantau dasbor analitik grafik, melihat laporan barang masuk, keluar, dan persediaan stok, serta mencetak dokumen/PDF.
2. **Dasbor Analitik & Statistik:**
   - Ringkasan metrik (Total Barang, Kategori, Unit Masuk, Unit Keluar, Akun Pengguna, Stok Menipis, Stok Habis).
   - Grafik interaktif pergerakan Barang Masuk dan Keluar per Bulan menggunakan Chart.js.
   - Daftar riwayat transaksi teranyar.
3. **Pencatatan Otomatis & Validasi Stok:**
   - **Generate Kode Barang Otomatis:** Sistem mendeteksi nomor urutan barang terakhir untuk menghasilkan kode berformat `BRG-XXXX`.
   - **Barang Masuk:** Otomatis menambahkan jumlah stok barang yang dipilih.
   - **Barang Keluar:** Otomatis mengurangi jumlah stok barang yang dipilih, dilengkapi validasi database transaksi (`FOR UPDATE` locking) untuk mencegah nilai stok jatuh di bawah nol (negatif).
4. **Monitoring Persediaan Stok:**
   - Klasifikasi visual tingkat persediaan menggunakan warna badge: **Hijau (Aman)**, **Kuning (Menipis/Mencapai Batas Minimum)**, dan **Merah (Habis/Bernilai 0)**.
   - Tab filter interaktif untuk memilah persediaan berdasarkan status kesehatan stok.
5. **Manajemen Dokumen & Laporan:**
   - Laporan terbagi menjadi: Stok Persediaan, Transaksi Masuk, dan Transaksi Keluar.
   - Penyaringan laporan berdasarkan periodisasi: Harian, Bulanan, dan Tahunan.
   - **Export PDF / Cetak:** Layout khusus media cetak (`@media print`) yang menghilangkan elemen navigasi UI (sidebar/header) dan merender dokumen formal lengkap dengan kolom tanda tangan pimpinan/petugas.
6. **Keamanan Aplikasi:**
   - **Password Hashing:** Menggunakan algoritma enkripsi satu arah BCrypt (`password_hash`).
   - **Session Authentication:** Proteksi rute halaman dari akses tidak sah.
   - **Cross-Site Request Forgery (CSRF) Protection:** Menggunakan token acak pada setiap form POST.
   - **Input Sanitization & Prepared Statements:** Mencegah celah keamanan SQL Injection dan Cross-Site Scripting (XSS).

---

## Persyaratan Sistem

- **XAMPP** (disarankan versi terbaru dengan PHP 8.0 atau di atasnya).
- **Apache Web Server** dengan modul `mod_rewrite` aktif (aktif secara default pada XAMPP).
- **MySQL Database Server**.

---

## Panduan Instalasi (Sangat Mudah!)

Sistem ini dirancang dengan fitur **Self-Installer Database**. Anda tidak perlu melakukan import database secara manual melalui phpMyAdmin.

1. **Salin Folder Project:**
   Salin atau letakkan folder `kpkimi` ini ke dalam direktori root server lokal Anda:
   - XAMPP Windows: `C:\xampp\htdocs\kpkimi`
2. **Aktifkan XAMPP:**
   Buka XAMPP Control Panel, lalu jalankan modul **Apache** dan **MySQL**.
3. **Jalankan Aplikasi:**
   Buka peramban (browser) Anda, lalu akses URL berikut:
   ```text
   http://localhost/kpkimi
   ```
4. **Database Terbuat Otomatis:**
   Saat pertama kali halaman diakses, sistem akan mendeteksi database `db_inventaris_bii`. Jika belum ada, sistem akan otomatis membuat database, merancang tabel-tabel relasional, dan melakukan pengisian (seeding) akun demo default beserta contoh barang.

---

## Akun Demo Default

Anda dapat mencoba ketiga role dengan kredensial berikut:

| No | Username | Password | Role | Hak Akses |
|----|----------|----------|------|-----------|
| 1 | `admin` | `password123` | **Admin** | Akses Penuh (termasuk akses Petugas & Pimpinan, Kelola User, Kategori, Barang) |
| 2 | `petugas` | `password123` | **Petugas** | Lihat Barang, Transaksi Masuk/Keluar, Monitoring Stok |
| 3 | `pimpinan` | `password123` | **Pimpinan** | Dasbor, Lihat & Cetak Laporan |

> Jika memakai file `db/db_inventaris_bii.sql` (lihat bagian Impor Database), password ketiga akun adalah `password123`. Segera ganti password sebelum dipakai sungguhan.

---

## Impor Database Manual (Opsional)

Selain installer otomatis, database lengkap beserta data contoh tersedia di `db/db_inventaris_bii.sql`:

1. Jalankan Apache dan MySQL di XAMPP, lalu buka `http://localhost/phpmyadmin`.
2. Buat database baru bernama `db_inventaris_bii` (collation `utf8mb4_general_ci`).
3. Pilih database tersebut, buka tab **Impor**, pilih file `db/db_inventaris_bii.sql`, lalu klik **Kirim**.
4. Di phpMyAdmin, database ini tampil di dalam folder `db` pada panel kiri karena pengelompokan awalan nama.

---

## Struktur Direktori Project

```text
kpkimi/
├── app/
│   ├── config/
│   │   ├── config.php          # Kredensial DB & Base URL dinamis
│   │   └── database.php        # Placeholder (koneksi dipusatkan di core)
│   ├── core/
│   │   ├── App.php             # Routing front controller utama
│   │   ├── Controller.php      # Base controller rendering views
│   │   ├── Database.php        # Wrapper PDO + Fitur Auto-Installer DB
│   │   └── Helper.php          # Sanitasi, CSRF, Session, RBAC, SweetAlert
│   ├── controllers/            # Controller per modul
│   ├── models/                 # Model database query per entitas
│   └── views/                  # UI view files & layout templates
├── db/
│   └── db_inventaris_bii.sql   # Skema DDL awal SQL
├── public/                     # Folder aset publik terisolasi
│   ├── css/
│   │   └── style.css           # Tema biru-putih korporat & print CSS
│   ├── js/
│   │   └── main.js             # Inisialisasi grafik & modal konfirmasi
│   ├── uploads/                # Direktori penyimpanan foto barang
│   └── index.php               # Titik masuk aplikasi (entry point)
├── .htaccess                   # Rewrite engine tingkat root
└── README.md                   # Dokumentasi instalasi ini
```
