Markdown
# 🗺️ Web SIG Pemetaan Lokasi Laundry Sekitar POLMED & USU

Aplikasi Web Sistem Informasi Geografis (SIG) ini dikembangkan untuk memetakan, mencari, dan memberikan rekomendasi lokasi tempat laundry di sekitar area kampus Politeknik Negeri Medan (POLMED) dan Universitas Sumatera Utara (USU). Projek ini dibuat untuk memenuhi tugas mata kuliah Sistem Informasi Geografis.

---

## 👤 Identitas Pengembang
* **Nama:** Brema Perwiranta Sembiring
* **NIM:** 2305181039
* **Kelas:** TRPL 6C
* **Program Studi:** Teknologi Rekayasa Perangkat Lunak (TRPL)
* **Institusi:** Politeknik Negeri Medan

---

## 🚀 Fitur Utama

### 🌍 Sisi Pengunjung (Public)
* **Peta Interaktif (Leaflet.js):** Visualisasi penyebaran titik lokasi laundry di sekitar area POLMED & USU menggunakan base-map OpenStreetMap.
* **Master Filter Dinamis:** Fitur pencarian lokasi secara *real-time* berdasarkan pencarian Nama Laundry, batas Tarif Maksimal per Kg, dan Rating Minimal.
* **Side-Panel Detail:** Menampilkan informasi ringkas (deskripsi, alamat, harga) serta daftar ulasan tanpa perlu memuat ulang halaman.
* **Grid Daftar Laundry:** Tampilan list berbentuk kartu kisi (box grid) yang menyajikan nama dan foto laundry di bawah menu filter.
* **Sistem Ulasan & Rating:** Pengunjung dapat memberikan rating bintang dan komentar langsung pada laundry terkait.
* **Rute Google Maps:** Integrasi tombol navigasi penunjuk arah langsung yang membuka koordinat di Google Maps.

### 🔒 Sisi Admin
* **Sistem Otentikasi:** Fitur login aman untuk masuk ke panel manajemen.
* **Dashboard Statistik:** Menampilkan total laundry terdaftar, rata-rata rating keseluruhan, dan harga terendah dari database secara otomatis.
* **Manajemen Data (CRUD):** Fitur lengkap untuk menambah, melihat, mengedit, dan menghapus lokasi laundry serta mengunggah gambar.

---

## 🛠️ Teknologi yang Digunakan

* **Framework PHP:** CodeIgniter 4.6.3
* **Database:** PostgreSQL
* **Mapping Library:** Leaflet.js
* **Frontend UI:** HTML5, CSS3, Vanilla JavaScript, FontAwesome 6

---

## 💻 Cara Menjalankan Projek di Lokal

### 1. Prasyarat
Pastikan komputer Anda sudah terinstal:
* PHP >= 8.1
* Composer
* PostgreSQL (atau ekstensi pgsql di XAMPP sudah aktif)

### 2. Kloning Repositori
```bash
git clone [https://github.com/USERNAME_KAMU/sig-pemetaan-laundry-polmed-usu.git](https://github.com/USERNAME_KAMU/sig-pemetaan-laundry-polmed-usu.git)
cd sig-pemetaan-laundry-polmed-usu
