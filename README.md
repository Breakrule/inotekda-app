# Inotekda Kotabaru

**"Inovasi Bersatu, Membangun Bumi Sa-ijaan"**

Inotekda Kotabaru adalah aplikasi web internal yang dirancang khusus untuk **BAPPERIDA Kabupaten Kotabaru**. Aplikasi ini berfungsi sebagai platform digital terpusat untuk menghimpun, mengelola, memvalidasi, dan memonitor seluruh data inovasi dari berbagai Organisasi Perangkat Daerah (OPD) di lingkungan pemerintah daerah.

Tujuan utamanya adalah untuk menstandarisasi proses, meningkatkan transparansi, dan menyediakan data yang akurat bagi pimpinan dalam mengambil keputusan terkait pengembangan inovasi daerah.



---

## Fitur Utama

Aplikasi ini dibangun dengan fungsionalitas yang kaya dan dirancang untuk alur kerja yang efisien antara pengguna OPD dan Super Admin.

### 1. Dashboard Monitoring Interaktif
Dashboard utama adalah pusat informasi yang memberikan gambaran lengkap secara visual dan data tabel.
- **Kartu Statistik Utama**: Menampilkan data kunci secara menonjol, seperti Total Inovasi, Jumlah Disetujui, dan Jumlah Menunggu Persetujuan.
- **Panel Aksi Cepat**: Notifikasi khusus untuk Super Admin yang menampilkan jumlah inovasi yang memerlukan persetujuan.
- **Grafik Tren Inovasi**: Grafik garis (*line chart*) yang menampilkan tren inovasi yang diinput selama 12 bulan terakhir.
- **Grafik Sebaran OPD**: Grafik lingkaran (*doughnut chart*) interaktif yang menunjukkan persentase kontribusi inovasi dari setiap OPD.
- **Tabel Statistik OPD**: Daftar peringkat OPD berdasarkan jumlah total inovasi dan jumlah yang telah disetujui.
- **Filter & Pencarian Lanjutan**: Pengguna dapat memfilter data inovasi berdasarkan **OPD** dan **Status**, serta melakukan pencarian *server-side* yang cepat berdasarkan **Nama Inovasi** atau **Nama Inisiator**.

### 2. Manajemen Inovasi & Data Dukung
Alur kerja inti dari aplikasi ini, mulai dari pengajuan hingga persetujuan.
- **Input Inovasi Terikat OPD**: Pengguna biasa hanya dapat menginput inovasi untuk OPD tempat mereka terdaftar, memastikan integritas data.
- **Checklist Data Dukung**: Setiap inovasi memiliki halaman khusus untuk mengelola 20 jenis dokumen pendukung yang spesifik, yang dibedakan antara **Wajib** dan Opsional.
- **Logika Persetujuan Cerdas**: Super Admin tidak dapat menyetujui sebuah inovasi jika **seluruh dokumen wajib belum terpenuhi**.
- **Sistem Catatan Revisi**: Super Admin dapat meninggalkan catatan atau feedback di halaman data dukung untuk memberikan arahan perbaikan kepada pengguna OPD.

### 3. Sistem Peran & Hak Akses (RBAC)
Aplikasi ini memiliki dua tingkat otorisasi yang jelas:
- **Super Admin**:
  - Akses penuh ke semua fitur dan data.
  - Kewenangan untuk **menyetujui (approve)**, mengedit, dan menghapus semua inovasi.
  - Dapat **mengelola akun pengguna** (membuat, mengedit, menghapus user untuk setiap OPD).
- **User Biasa (Perwakilan OPD)**:
  - Hanya dapat melihat dan mengelola inovasi yang diinput olehnya.
  - Dapat mengunggah dan mengelola data dukung untuk inovasinya.

### 4. Fitur Profesional & Jangka Panjang
Fitur tambahan yang membuat aplikasi ini matang dan siap untuk penggunaan jangka panjang.
- **Laporan & Ekspor Data**: Super Admin dapat mengekspor data inovasi (yang sudah terfilter) ke format **Excel** dan **PDF**.
- **Manajemen Akun**: Antarmuka CRUD (Create, Read, Update, Delete) penuh bagi Super Admin untuk mengelola akun pengguna.
- **Notifikasi Email**: Sistem secara otomatis mengirim email kepada pengguna saat inovasinya disetujui.
- **Tema Terang & Gelap**: Pengguna dapat memilih tema tampilan yang nyaman, dan preferensi ini akan tersimpan.

---

## Teknologi yang Digunakan
- **Backend**: Laravel 12
- **Frontend**: Blade, Tailwind CSS, Alpine.js
- **Database**: MySQL
- **Pustaka Eksternal**:
  - **Chart.js**: Untuk semua visualisasi data grafik.
  - **Mapbox GL JS**: Untuk input koordinat dengan pencarian lokasi.
  - **Maatwebsite/Excel**: Untuk fungsionalitas ekspor ke Excel.
  - **Barryvdh/laravel-dompdf**: Untuk fungsionalitas ekspor ke PDF.

---

## Panduan Instalasi & Penggunaan

Berikut adalah langkah-langkah lengkap untuk menjalankan proyek ini dari awal di lingkungan pengembangan lokal (direkomendasikan menggunakan **Laragon** di Windows).

### A. Prasyarat
Pastikan perangkat lunak berikut sudah terinstal di komputer Anda:
1.  **Laragon**: Unduh edisi Full dari [laragon.org](https://laragon.org/download/).
2.  **Git**: Unduh dari [git-scm.com](https://git-scm.com/download/win).
3.  **Node.js (LTS)**: Unduh versi LTS dari [nodejs.org](https://nodejs.org/).
4.  **Composer**: Unduh dari [getcomposer.org](https://getcomposer.org/download/).

### B. Langkah-langkah Instalasi
1.  **Clone Repository**
    Buka terminal (rekomendasi: Terminal bawaan Laragon), masuk ke direktori `www`, lalu jalankan:
    ```bash
    git clone [URL_REPOSITORY_GITHUB_ANDA]
    cd [NAMA_FOLDER_PROYEK]
    ```

2.  **Instal Dependensi**
    Jalankan perintah berikut untuk menginstal semua package yang dibutuhkan.
    ```bash
    composer install
    npm install
    ```

3.  **Konfigurasi Lingkungan (`.env`)**
    ```bash
    # Salin file contoh
    copy .env.example .env

    # Generate kunci aplikasi unik
    php artisan key:generate
    ```

4.  **Atur File `.env`**
    Buka file `.env` dan sesuaikan baris-baris berikut:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=inotekda  # Pastikan nama database ini sudah Anda buat di Laragon
    DB_USERNAME=root
    DB_PASSWORD=

    # Jangan lupa isi Mapbox Token Anda!
    MAPBOX_TOKEN=pk.xxxxxxxxxxxxxxxxxxxx

    # Konfigurasi Mailtrap untuk notifikasi email
    MAIL_MAILER=smtp
    MAIL_HOST=sandbox.smtp.mailtrap.io
    MAIL_PORT=2525
    MAIL_USERNAME=...
    MAIL_PASSWORD=...
    ```

5.  **Migrasi & Seeding Database**
    Perintah ini akan membuat semua tabel dan mengisi data awal (akun admin, akun OPD, dan 10 inovasi dummy).
    ```bash
    php artisan migrate:fresh --seed
    ```

6.  **Buat Symbolic Link**
    Penting agar file proposal dan data dukung bisa diakses.
    ```bash
    php artisan storage:link
    ```

### C. Menjalankan Aplikasi
1.  **Jalankan Aset Frontend**: Buka satu terminal dan jalankan perintah ini (biarkan tetap berjalan).
    ```bash
    npm run dev
    ```

2.  **Jalankan Server Backend**: Buka terminal **baru** dan jalankan server Laravel.
    ```bash
    php artisan serve
    ```
    Aplikasi Anda kini siap diakses di **http://127.0.0.1:8000**.

---

## Akun Demo
Gunakan akun berikut untuk login dan menguji fungsionalitas:

* **Role**: Super Admin
    * **Email**: `admin@gmail.com`
    * **Password**: `1`

* **Role**: User Biasa (Contoh)
    * **Email**: `1@inotekda.loc` (atau `2@inotekda.loc`, dst.)
    * **Password**: `kotabaru`

---

**Copyright © 2025 - Inotekda Kotabaru**
