# RUNOTEK

*"Tempat di mana pengetahuan lama dan inovasi baru saling bersatu."*

RUNOTEK adalah aplikasi web internal yang dikembangkan untuk **BAPPERIDA Kabupaten Kotabaru**. Aplikasi ini berfungsi sebagai pusat data untuk menghimpun, mengelola, dan memonitor seluruh data inovasi yang diusulkan oleh berbagai Organisasi Perangkat Daerah (OPD).

-----

## Fitur Utama

Aplikasi ini memiliki dua peran utama dengan hak akses yang berbeda:

### Super Admin

  * Melihat dashboard utama yang berisi **grafik sebaran inovasi** dan **tabel statistik OPD**.
  * Mengelola seluruh data inovasi, termasuk **Approve**, **Edit**, dan **Delete**.
  * Melakukan **filter** data inovasi berdasarkan OPD dan Status.
  * Melakukan **pencarian** inovasi atau inisiator dengan cepat menggunakan *Full-Text Search*.
  * Mengelola akun pengguna (CRUD Pengguna).
  * Beralih antara tema **Light & Dark Mode**.

### User Biasa

  * **Menginput data inovasi** baru untuk OPD-nya.
  * Melihat daftar semua inovasi yang sudah masuk.
  * Hanya bisa **mengedit** data inovasi yang ia input sendiri.
  * Melihat **status persetujuan** dari inovasi yang diinput.
  * Beralih antara tema **Light & Dark Mode**.

-----

## Teknologi yang Digunakan

  * **Backend**: Laravel 11
  * **Frontend**: Blade, Tailwind CSS, Alpine.js
  * **Database**: MySQL (untuk mendukung Full-Text Search)
  * **Peta**: Mapbox GL JS (untuk pencarian lokasi yang akurat)
  * **Grafik**: Chart.js
  * **Server Lokal**: Laragon

-----

## Panduan Instalasi

Berikut adalah langkah-langkah untuk menjalankan proyek ini di lingkungan lokal.

1.  **Clone Repository**

    ```bash
    git clone https://github.com/username-anda/runotek-app.git
    cd runotek-app
    ```

2.  **Instal Dependensi PHP**

    ```bash
    composer install
    ```

3.  **Persiapan File `.env`**
    Salin file contoh dan buat *application key*.

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Konfigurasi `.env`**
    Buka file `.env` dan sesuaikan konfigurasi database serta tambahkan Mapbox Token Anda.

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=runotek
    DB_USERNAME=root
    DB_PASSWORD=

    MAPBOX_TOKEN=pk.xxxxxxxxxxxxxxxxxxxx
    ```

5.  **Instal Dependensi JavaScript**

    ```bash
    npm install
    ```

6.  **Jalankan Build Aset**
    Jalankan perintah ini dan biarkan tetap aktif di satu terminal.

    ```bash
    npm run dev
    ```

7.  **Jalankan Migrasi & Seeder**
    Perintah ini akan membuat semua tabel di database `runotek` dan mengisi data awal (akun admin & user).

    ```bash
    php artisan migrate:fresh --seed
    ```

8.  **Buat Storage Link**
    Penting agar file proposal yang di-upload bisa diakses.

    ```bash
    php artisan storage:link
    ```

9.  **Jalankan Aplikasi**
    Buka terminal baru dan jalankan server pengembangan Laravel.

    ```bash
    php artisan serve
    ```

    Aplikasi Anda sekarang bisa diakses di **[http://127.0.0.1:8000](https://www.google.com/search?q=http://127.0.0.1:8000)**.

-----

## Akun Demo

Anda bisa login menggunakan akun yang sudah dibuat oleh *seeder*:

  * **Role**: Super Admin

      * **Email**: `superadmin@sipisa.loc`
      * **Password**: `password`

  * **Role**: User Biasa

      * **Email**: `user@sipisa.loc`
      * **Password**: `password`

-----

## Copyright & Lisensi

Copyright © 2025 - RUNOTEK by [REZKY MAULANA](https://www.linkedin.com/in/rezky-maulana/)
