# RENCANA PENGEMBANGAN & STRATEGI TAMPILAN SISTEM (ROADMAP BIMBINGAN)

Dokumen ini berfungsi sebagai pengingat dan panduan strategi pengembangan antarmuka (UI/UX) untuk keperluan tahapan bimbingan Tugas Akhir/Skripsi.

---

## 1. Latar Belakang & Rasional Strategi
Sistem Inventaris Sarana & Prasarana ini telah memiliki desain antarmuka yang sangat modern (tema Cyber-Tech / Glassmorphism, efek neon/glow, transisi dinamis). 

Namun, untuk tahapan **Bimbingan Awal (Tahap 1 - Evaluasi Alur & Logika)**:
- Tampilan yang terlalu canggih/modern di awal berisiko mengalihkan fokus dosen pembimbing dari substansi (analisis kebutuhan, relasi basis data, validasi, hak akses, dan alur proses bisnis).
- Berpotensi menimbulkan kecurigaan atau pertanyaan di luar topik (misal: template instan / beli).
- Perlu memperlihatkan *progress* bertahap agar dosen merasa terlibat dalam proses penyempurnaan sistem dari tahap *prototype* dasar hingga produk akhir yang matang.

---

## 2. Strategi Branching Git (Keamanan Kode)

Untuk menjaga versi desain modern tetap utuh dan aman:

* **Branch `master` (Default / Production Ready)**:
  - Menyimpan desain versi penuh: Ultra-modern, Cyber-Tech, Glassmorphism, Dark/Light reactive theme, visual efek premium.
  - Sudah di-push dan tersimpan aman di remote repository GitHub:  
    `https://github.com/arielfarz/sisteminventaris.git`

* **Branch `versi-bimbingan` (Tahap Evaluasi Akademik)**:
  - Digunakan saat demo bimbingan pertama & berkala ke dosen pembimbing.
  - Mempertahankan **100% logika dan fitur bisnis** yang sama persis (backend MVC, database query, session, validasi, laporan).
  - Tampilan visual disesuaikan menjadi **Clean & Simple Bootstrap Standard** (gaya mirip AdminLTE / SB Admin standar mahasiswa):
    - Tanpa efek neon / glow / glassmorphism transparan.
    - Flat card warna solid putih dengan border abu-abu standar (`#dee2e6`).
    - Sidebar standar flat (misal abu-abu tua / navy klasik).
    - Tipografi standar (Inter / Sans-serif standar).

---

## 3. Cara Berpindah Antar Versi (Quick Command)

Kapan pun ingin demo bimbingan:
```bash
# Pindah ke tampilan sederhana untuk bimbingan
git checkout versi-bimbingan
```

Kapan pun ingin kembali ke tampilan modern asli:
```bash
# Pindah kembali ke tampilan modern (full features & UI)
git checkout master
```

---

## 4. Rencana Tahapan Demo ke Dosen (Milestone)

1. **Bimbingan 1 (Branch `versi-bimbingan`)**:
   - Fokus: Presentasi ERD, validasi input, alur transaksi barang masuk/keluar, peminjaman, serta hak akses (Admin vs Pengguna).
   - Tampilan: Sederhana, fungsional, rapi, bersih.

2. **Bimbingan Lanjutan / Revisi Alur**:
   - Menerapkan masukan dosen mengenai logika atau penambahan kolom/fitur pada branch ini atau sinkronisasi ke branch master.

3. **Bimbingan Pra-Sidang / Sidang Akhir (Kembali ke Branch `master`)**:
   - Menampilkan sistem final yang telah di-polish dengan desain modern terbaik sebagai nilai tambah estetika dan kesiapan implementasi nyata (*ready to deploy*).

---

*Catatan untuk AI Assistant*: Selalu ingat dokumen ini jika ada instruksi penyederhanaan UI atau persiapan bimbingan dosen. Pastikan perubahan tampilan bimbingan dilakukan terisolasi tanpa merusak aset di branch master.
