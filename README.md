# Aplikasi Inovasi Daerah (Inotekda) Kotabaru

**"Inovasi Bersatu, Membangun Bumi Sa-ijaan"**

Aplikasi Inotekda Kotabaru adalah platform web terpadu yang dirancang untuk BAPPERIDA Kabupaten Kotabaru. Aplikasi ini memiliki dua fungsi utama:
1.  **Sistem Manajemen Internal**: Sebagai alat bantu bagi Super Admin (BAPPERIDA) dan User OPD untuk menginput, mengelola, memvalidasi, dan memonitor data inovasi daerah.
2.  **Portal Publik**: Sebagai etalase publik untuk memamerkan inovasi-inovasi yang telah disetujui kepada masyarakat.

Aplikasi ini dibangun dengan fokus pada performa, *user experience* modern, dan kemandirian admin.

---

## Tumpukan Teknologi (Tech Stack)

Aplikasi ini dibangun menggunakan tumpukan teknologi modern yang berpusat pada ekosistem Laravel.

### Backend (Sisi Server)
* **Framework**: Laravel 12
* **Bahasa**: PHP 8.4
* **Komponen Interaktif**: **Livewire 3** (digunakan untuk semua filter, pencarian, dan tabel dinamis tanpa *refresh* halaman).
* **Database**: MySQL (dikonfigurasi dengan *Full-Text Search*).
* **Manipulasi Gambar**: `Intervention/Image` (untuk membuat *thumbnail* 1600x900px dan 400x300px secara otomatis).
* **Paket Utama**:
    * `spatie/laravel-activitylog`: Untuk fitur Audit Trail (Log Aktivitas).
    * `spatie/laravel-sluggable`: Untuk URL yang ramah di Portal Publik.
    * `maatwebsite/excel`: Untuk ekspor data ke Excel.
    * `barryvdh/laravel-dompdf`: Untuk ekspor data ke PDF.

### Frontend (Sisi Klien)
* **CSS Framework**: Tailwind CSS (dengan mode Terang/Gelap).
* **JavaScript**: Alpine.js (untuk interaksi UI ringan seperti modal, *dropdown*, dan *pop-up*).
* **Build Tool**: Vite (untuk kompilasi aset CSS/JS).
* **Layanan API**:
    * **Google Maps API**: Digunakan untuk input koordinat (dengan *autocomplete*) dan Peta Sebaran Inovasi di portal.
    * **Swiper.js**: Untuk *carousel* "Inovasi Unggulan" di halaman utama.

---

## Fitur Utama

### 1. Portal Publik (Frontend)
* **Hero Section Dinamis**: Menampilkan *carousel* inovasi yang ditandai sebagai "Unggulan" oleh admin.
* **Pencarian & Filter Livewire**: Pencarian *real-time* (saat mengetik) yang mencakup Nama Inovasi dan Inisiator. Filter juga bersifat dinamis tanpa *refresh* halaman.
* **Galeri Inovasi**: Tampilan galeri modern dengan 12 inovasi per halaman.
* **Optimasi Gambar**:
    * Kartu galeri memuat *thumbnail* **400x300px** (`object-contain`) agar ringan dan tidak terpotong.
    * Semua gambar galeri menggunakan `loading="lazy"` untuk mempercepat *load* awal halaman.
* **Peta Sebaran Inovasi**: Peta Google Maps interaktif yang menampilkan semua lokasi inovasi.
    * **Info Window Kustom**: Menampilkan foto, nama, OPD, dan link detail saat pin diklik.
    * **Spiderfier**: Mengatasi masalah pin yang tumpang tindih (lokasi sama) dengan melebarkannya saat diklik.
* **Halaman Detail Inovasi**: Halaman detail untuk setiap inovasi, lengkap dengan gambar sampul (versi besar **1600x900px**), deskripsi, daftar dokumen, dan peta lokasi.
* **Desain Responsif**: Sepenuhnya dapat diakses di perangkat *mobile*.

### 2. Dashboard & Alur Kerja Internal (Backend)
* **Sistem Peran (RBAC)**:
    * **Super Admin**: Kontrol penuh, dapat melihat semua data dan mengelola sistem.
    * **User OPD**: Hanya dapat melihat inovasi dari OPD-nya sendiri (melalui menu "Inovasi Saya") dan menginput inovasi baru.
* **Dashboard Analitik**: Menampilkan ringkasan (Total, Approved, Pending), *Doughnut Chart* (Sebaran OPD), dan *Line Chart* (Tren Inovasi).
* **Tabel Inovasi Livewire**: Filter dan pencarian di dashboard juga bersifat *real-time* tanpa *refresh* halaman.
* **Paginasi Mulus**: Paginasi di Livewire tidak "melompat ke atas" (`scrollTo: false`), memberikan pengalaman *scrolling* yang lancar.
* **Manajemen Input Inovasi**:
    * Form input dengan peta Google Maps (Places Autocomplete).
    * Logika *auto-resize* gambar saat diunggah (membuat versi 1600x900px dan 400x300px).
* **Manajemen Data Dukung (Full Livewire)**:
    * Seluruh halaman (upload, hapus) dikelola oleh Livewire tanpa *refresh* halaman.
    * **Input Dinamis**: Form input otomatis berubah menjadi **Input File** atau **Input URL** berdasarkan tipe dokumen (Dokumen, Gambar, Video).
    * **Validasi Real-time**: Menampilkan *pop-up* error modal jika file terlalu besar atau format salah, lengkap dengan tombol untuk situs kompresi.

### 3. Panel Admin (Manajemen Master Data)
* **Manajemen Akun**: CRUD penuh untuk akun pengguna.
* **Manajemen Master OPD**: CRUD penuh untuk daftar OPD.
* **Manajemen Master Dokumen**:
    * CRUD penuh untuk 20+ tipe dokumen pendukung.
    * Admin dapat mengatur **Nama Dokumun**, **Status Wajib**, **Nilai (Score)**, **Tipe Unggahan** (Dokumen/Gambar/Video), dan **Batas Ukuran File** (dalam KB).

### 4. Fitur Profesional & Keamanan
* **Laporan & Ekspor**: Mengunduh data yang sudah terfilter di dashboard sebagai file **Excel** atau **PDF** (interaktif dengan *hyperlink* ke portal).
* **Audit Trail**: Halaman "Log Aktivitas" yang mencatat semua aksi penting (Create, Update, Delete, Approve) di seluruh aplikasi.
* **Notifikasi Email**: Sistem mengirim email ke pengguna saat inovasi mereka disetujui (dikonfigurasi dengan SMTP server).

---

## Panduan Instalasi Lokal (Menggunakan Laragon)

1.  **Instal Prasyarat**:
    * Laragon (Full)
    * Node.js (LTS)
    * Composer
    * Git

2.  **Clone Proyek**:
    * Buka terminal Laragon, masuk ke folder `www` (`cd C:\laragon\www`).
    * Jalankan: `git clone [URL_GITHUB_ANDA] inotekda-app`
    * Masuk ke folder: `cd inotekda-app`

3.  **Setup Backend**:
    * `composer install`
    * `copy .env.example .env`
    * `php artisan key:generate`
    * Buat database baru di Laragon (misal: `inotekda_db`).
    * Atur file `.env` Anda dengan kredensial database (username `root`, password kosong) dan **Google Maps API Key**.
    * Atur `APP_URL=http://inotekda-app.test`

4.  **Setup Frontend**:
    * `npm install`
    * `npm run build` (atau `npm run dev` untuk pengembangan)

5.  **Finalisasi Database & Storage**:
    * **Siapkan Gambar Dummy**: Buat folder `storage/app/public/covers/dummy/` dan isi dengan 5 gambar (`1.jpg`, `2.jpg`, dst.).
    * **Jalankan Migrasi & Seeder**:
        ```bash
        php artisan migrate:fresh --seed
        ```
    * **Buat Symbolic Link (Wajib untuk Gambar)**:
        ```bash
        php artisan storage:link
        ```
        *(Jika gagal, jalankan terminal sebagai Administrator, hapus `public/storage` jika ada, lalu jalankan lagi).*

6.  **Akses Aplikasi**:
    * Pastikan Laragon berjalan.
    * Akses "Pretty URL" Anda di browser: **`http://inotekda-app.test`**

---

## Akun Demo (Lokal)

* **Super Admin**:
    * Email: `admin@gmail.com`
    * Password: `1`
* **User OPD**:
    * Email: `1@inotekda.loc`
    * Password: `kotabaru`
