# BlueBank Credit Scoring - Decision Support System (DSS)

Sistem Pendukung Keputusan berbasis web yang dirancang khusus untuk memprediksi kelayakan pengajuan kartu kredit nasabah secara cerdas menggunakan analisis data finansial dan riwayat kredit nasabah. Proyek ini dikembangkan sebagai tugas akhir kelompok untuk memenuhi Ujian Akhir Semester (UAS) mata kuliah **Business Intelligence (BI)**.

---

## Anggota Kelompok (Kelompok 10)

Berikut adalah daftar anggota kelompok pengembang proyek ini, diurutkan berdasarkan Nomor Induk Mahasiswa (NIM):

* **2409116008** - Angela Caroline Budiman
* **2409116017** - Muhammad Fachri
* **2409116037** - Yardan Raditya Rafi' Widyadhana

---

## Deskripsi Proyek

**BlueBank DSS** adalah platform inovatif yang menerapkan konsep *Decision Support System* (DSS) untuk mempermudah instansi perbankan dalam memproses, mengevaluasi, dan memutuskan kelayakan pemberian kartu kredit kepada nasabah. 

Sistem ini mengevaluasi berbagai atribut finansial nasabah, seperti total pendapatan bulanan (*monthly income*), pengeluaran bulanan (*monthly expense*), rasio utang (*debt ratio*), lama bekerja, serta riwayat kredit masa lalu untuk menghasilkan skor kredit (*credit score*) prediktif. Dengan platform ini, pengambil keputusan dapat menghemat waktu analisis manual, meminimalkan risiko kredit macet (NPL), dan meningkatkan efisiensi operasional.

---

## Fitur Utama

Sistem BlueBank DSS dilengkapi dengan berbagai modul mutakhir, antara lain:

1. **Dashboard Analytics & Business Intelligence**:
   * Visualisasi real-time metrik-metrik krusial seperti tingkat kelayakan kredit (*approval rate*), jumlah pengajuan kredit, nasabah aktif, serta nasabah berisiko tinggi (*high-risk*).
   * Grafik visual interaktif untuk *Credit Score Distribution* dan *Monthly Application Trend*.

2. **Formulir Pengajuan Kartu Kredit Interaktif**:
   * Memudahkan nasabah menginput profil dan data finansial secara online.
   * Menghitung nilai skor kredit secara instan menggunakan kalkulator algoritma DSS bawaan.

3. **Simulasi Kelayakan Kredit (What-If Analysis)**:
   * Fitur simulasi dinamis bagi admin maupun nasabah untuk menguji skenario perubahan parameter finansial (misal: penambahan pendapatan atau pengurangan pengeluaran) dan melihat dampaknya langsung terhadap skor kredit.

4. **Manajemen Dataset & Impor CSV**:
   * Modul khusus bagi admin untuk mengimpor file data histori nasabah berformat CSV secara dinamis ke dalam tabel database.
   * Dilengkapi fitur paginasi tabel dataset untuk menavigasi ribuan data dengan mudah.

5. **Decision Support System (DSS) Auto-Labeling**:
   * Algoritma internal untuk secara otomatis melabeli nasabah ke dalam kategori *Good Customer* (nasabah layak) atau *Bad Customer* (nasabah berisiko) berdasarkan riwayat pembayaran historis mereka.

6. **Manajemen Pengguna & CRM Kampanye**:
   * Admin dapat memantau profil lengkap nasabah serta mengirimkan kampanye/penawaran kartu kredit yang dipersonalisasi berdasarkan kategori kelayakan mereka.
   * Manajemen log aktivitas untuk memantau perubahan status pengajuan kartu kredit nasabah (*Pending, Approved, Rejected*).

7. **Ekspor Laporan Multi-Format**:
   * Ekspor data transaksi pengajuan kartu kredit dan dataset nasabah ke format `.csv` atau `.xls` (Microsoft Excel) untuk kebutuhan analisis lanjutan.

---

## Arsitektur & Teknologi

Aplikasi ini dirancang menggunakan arsitektur modern yang ringan dan mandiri tanpa ketergantungan framework berat:

* **Bahasa Pemrograman**: PHP 8.3.29
* **Arsitektur Software**: Custom MVC Framework (sistem Router, Controller, Model, dan View yang dikembangkan secara mandiri).
* **Basis Data**: MySQL / MariaDB (Database Driver menggunakan MySQLi dengan Object-Oriented paradigm).
* **Antarmuka Pengguna (UI)**: Vanilla CSS3 modern dengan paduan desain HSL harmonis, Glassmorphism, layout grid/flexbox yang responsif, serta efek mikro-animasi.

---

## Struktur Direktori Proyek

```text
BlueBank/
├── app/
│   ├── controllers/       # Mengatur alur logika bisnis (Admin, Auth, Application, dll.)
│   ├── core/              # Kelas inti framework kustom (Bootstrap, Router)
│   ├── models/            # Berinteraksi dengan tabel-tabel database (User, Application, Dataset)
│   └── views/             # Berisi file visual HTML/PHP (Admin, Home, Auth, Layouts)
├── config/
│   └── database.php       # Konfigurasi koneksi database & BASE_URL
├── database/
│   └── bluebank_dss.sql   # File SQL skema database & data awal (dump)
├── public/
│   ├── css/               # Kumpulan stylesheet CSS modern
│   ├── js/                # Logika JavaScript frontend & visualisasi grafik
│   ├── index.php          # Entry point utama aplikasi (front controller)
│   └── .htaccess          # Konfigurasi URL rewriting Apache
├── routes/
│   └── web.php            # Konfigurasi perutean URL aplikasi
└── README.md              # Dokumentasi proyek (file ini)
