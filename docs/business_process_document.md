# Dokumen Proses Bisnis
## Platform Manajemen Inovasi Daerah — INOTEKDA

---

**Versi Dokumen:** 1.0  
**Tanggal Terbit:** Juli 2026  
**Klasifikasi:** Internal  
**Platform:** Inotekda — Sistem Manajemen Inovasi Daerah  

---

## Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Arsitektur Teknis Sistem](#2-arsitektur-teknis-sistem)
3. [Peran Pengguna dan Tanggung Jawab](#3-peran-pengguna-dan-tanggung-jawab)
4. [Alur Kerja Manajemen Inovasi](#4-alur-kerja-manajemen-inovasi)
5. [Proses Submission dan Validasi Dokumen](#5-proses-submission-dan-validasi-dokumen)
6. [Mekanisme Penilaian (Scoring)](#6-mekanisme-penilaian-scoring)
7. [Alur Persetujuan dan Notifikasi](#7-alur-persetujuan-dan-notifikasi)
8. [Manajemen Data dan Relasi Entitas](#8-manajemen-data-dan-relasi-entitas)
9. [Progres Bertahap (Tahapan) dan Siklus Hidup](#9-progres-bertahap-tahapan-dan-siklus-hidup)
10. [Pelaporan dan Ekspor Data](#10-pelaporan-dan-ekspor-data)
11. [Keamanan dan Otorisasi](#11-keamanan-dan-otorisasi)
12. [Lampiran](#12-lampiran)

---

## 1. Pendahuluan

### 1.1 Latar Belakang

INOTEKDA (Sistem Manajemen Inovasi Daerah) adalah platform digital yang dikembangkan untuk mengelola proses inovasi di lingkungan pemerintah daerah. Sistem ini memfasilitasi seluruh siklus hidup inovasi — mulai dari pengajuan ide, pengisian data detail, unggah dokumen pendukung, proses penilaian, hingga persetujuan dan publikasi inovasi.

### 1.2 Tujuan Sistem

- Menyediakan platform terpadu untuk pengelolaan inovasi daerah
- Memfasilitasi kolaborasi antara OPD (Organisasi Perangkat Daerah) dan administrator
- Menjamin kelengkapan dokumen melalui validasi otomatis
- Memberikan sistem penilaian yang terstruktur dan transparan
- Mendukung proses pengambilan keputusan melalui laporan dan analitik

### 1.3 Ruang Lingkup

Dokumen ini mencakup seluruh proses bisnis yang berjalan di dalam platform INOTEKDA, termasuk alur kerja pengguna, mekanisme validasi, sistem penilaian, keamanan, dan integrasi antar komponen sistem.

---

## 2. Arsitektur Teknis Sistem

### 2.1 Stack Teknologi

| Layer | Teknologi | Keterangan |
|-------|-----------|------------|
| **Backend** | Laravel 12 (PHP 8.4) | Framework MVC dengan Eloquent ORM |
| **Frontend** | Blade + Tailwind CSS 4 | Templating server-side dengan utility-first CSS |
| **Interaktivitas** | Livewire 3 + Alpine.js | Komponen reaktif tanpa SPA |
| **Database** | SQLite / MySQL | Relational database via Eloquent ORM |
| **File Storage** | Local filesystem (FilePond) | Upload dokumen dengan library FilePond |
| **Autentikasi** | Laravel Auth + SSO Opsional | Login standar dengan opsi SSO |
| **Keamanan Tambahan** | TOTP 2FA (Super Admin) | Google Authenticator untuk super admin |
| **Logging Aktivitas** | Spatie Activity Log | Audit trail untuk semua perubahan data |
| **Export** | PhpSpreadsheet (via Laravel Excel) | Ekspor data ke format XLSX |
| **Deployment** | Docker (Laravel Sail) | Containerized development & production |
| **Build Tool** | Vite | Asset bundling dan hot module replacement |

### 2.2 Diagram Arsitektur

```
┌─────────────────────────────────────────────────────────────┐
│                     Browser (Pengguna)                       │
│              Blade + Tailwind + Alpine.js                    │
└──────────────────────────┬──────────────────────────────────┘
                           │ HTTP Request
                           ▼
┌─────────────────────────────────────────────────────────────┐
│                    Laravel Application                        │
│  ┌──────────┐  ┌──────────────┐  ┌────────────────────┐    │
│  │  Routes   │  │  Controllers │  │  Livewire Components│    │
│  │  (web.php)│  │  (HTTP)      │  │  (Real-time UI)     │    │
│  └─────┬────┘  └──────┬───────┘  └─────────┬──────────┘    │
│        │               │                     │               │
│        ▼               ▼                     ▼               │
│  ┌──────────────────────────────────────────────────────┐   │
│  │              Middleware Layer                          │   │
│  │  (auth, role, verified, session, throttle)            │   │
│  └──────────────────────┬───────────────────────────────┘   │
│                         │                                    │
│  ┌──────────────────────▼───────────────────────────────┐   │
│  │              Eloquent ORM (Models)                     │   │
│  │  Inovasi | User | Opd | DocumentType | SupportDoc     │   │
│  └──────────────────────┬───────────────────────────────┘   │
│                         │                                    │
│  ┌──────────┐  ┌───────▼────────┐  ┌──────────────────┐    │
│  │ FilePond │  │   Database     │  │  Activity Log     │    │
│  │ (Upload) │  │  (SQLite/MySQL)│  │  (Spatie)         │    │
│  └──────────┘  └────────────────┘  └──────────────────┘    │
└─────────────────────────────────────────────────────────────┘
```

### 2.3 Konfigurasi Sistem

Sistem menggunakan file konfigurasi khusus `config/inotekda.php` yang mengatur:

- **Masa berlaku verifikasi email:** 60 menit
- **Ukuran maksimum gambar:** 2 MB (2048 KB)
- **Ukuran maksimum dokumen:** 10 MB (10240 KB)
- **Format gambar yang diterima:** JPG, JPEG, PNG, WebP
- **Format dokumen yang diterima:** PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX
- **Masa berlaku reset password:** 60 menit
- **Batas waktu session:** 120 menit
- **URL SSO:** Dikonfigurasi melalui environment variable
- **Skor kelulusan:** Diatur per kategori penilaian

---

## 3. Peran Pengguna dan Tanggung Jawab

### 3.1 Hierarki Peran

Sistem INOTEKDA memiliki tiga peran utama dengan hierarki sebagai berikut:

```
                    ┌─────────────────┐
                    │   SUPER ADMIN   │
                    │  (Full Access)  │
                    └────────┬────────┘
                             │
              ┌──────────────┼──────────────┐
              │              │              │
              ▼              ▼              ▼
     ┌──────────────┐ ┌──────────┐  ┌──────────────┐
     │ ADMIN (Ops.) │ │  PENILAI │  │   OPD        │
     │  Jika ada    │ │  (Jika   │  │  (Inisiator) │
     └──────────────┘ │  ada)    │  └──────────────┘
                      └──────────┘
```

### 3.2 Super Admin

**Definisi:** Pengguna dengan hak akses tertinggi dalam sistem, bertanggung jawab atas pengelolaan keseluruhan platform.

**Tanggung Jawab:**
- Mengelola seluruh data inovasi dari semua OPD
- Menyetujui atau menolak pengajuan inovasi
- Mengirim catatan revisi kepada inisiator
- Mengelola master data (tipe dokumen, kategori dokumen, OPD)
- Mengelola akun pengguna (create, edit, hapus, reset password)
- Mengakses dashboard dan laporan seluruh daerah
- Melakukan verifikasi manual dokumen inovasi
- Mengatur konfigurasi sistem melalui App Setting

**Autentikasi Khusus:**
- Wajib menggunakan Two-Factor Authentication (2FA) berbasis TOTP
- Menggunakan Google Authenticator untuk menghasilkan kode verifikasi
- Secret key disimpan terenkripsi di database (kolom `two_factor_secret`)
- Hanya peran `super-admin` yang diwajibkan menggunakan 2FA

### 3.3 OPD (Organisasi Perangkat Daerah) — Inisiator Inovasi

**Definisi:** Pengguna yang terdaftar di bawah suatu OPD dan berperan sebagai pengusul/pemrakarsa inovasi.

**Tanggung Jawab:**
- Membuat dan mengisi data inovasi secara lengkap
- Mengunggah dokumen pendukung sesuai kategori yang diwajibkan
- Memperbaiki inovasi berdasarkan catatan revisi dari admin
- Mengirim inovasi untuk review (`submit_for_review`)
- Melihat status inovasi yang telah diajukan
- Mengelola data dukung (supporting documents) inovasi milik sendiri

**Batasan Akses:**
- Hanya dapat melihat dan mengedit inovasi milik sendiri
- Tidak dapat mengakses menu Kelola Pengguna atau Master Dokumen
- Tidak dapat mengakses menu Laporan
- Data terfilter otomatis berdasarkan `opd_id` pengguna

### 3.4 Pengguna Regular (User Biasa)

**Definisi:** Pengguna terautentikasi tanpa peran admin atau OPD tertentu.

**Hak Akses:**
- Akses ke portal publik untuk melihat inovasi yang telah disetujui
- Akses ke halaman profil untuk mengelola data pribadi
- Tidak memiliki akses ke dashboard admin maupun fitur pengelolaan inovasi

### 3.5 Matriks Hak Akses

| Fitur | Super Admin | Admin OPD | User Biasa | Tamu (Publik) |
|-------|:-----------:|:---------:|:----------:|:-------------:|
| Kelola Inovasi (CRUD) | ✅ Semua | ✅ Milik OPD | ❌ | ❌ |
| Approve/Reject Inovasi | ✅ | ❌ | ❌ | ❌ |
| Kelola Pengguna | ✅ | ❌ | ❌ | ❌ |
| Master Dokumen | ✅ | ❌ | ❌ | ❌ |
| Dashboard & Statistik | ✅ | ✅ (terbatas) | ❌ | ❌ |
| Laporan & Ekspor | ✅ | ❌ | ❌ | ❌ |
| App Settings | ✅ | ❌ | ❌ | ❌ |
| Lihat Portal Publik | ✅ | ✅ | ✅ | ✅ |
| Kelola Profil | ✅ | ✅ | ✅ | ❌ |
| 2FA (Wajib) | ✅ | ❌ | ❌ | ❌ |

---

## 4. Alur Kerja Manajemen Inovasi

### 4.1 Diagram Alur Utama

```
┌──────────┐     ┌──────────┐     ┌──────────────┐     ┌───────────┐
│  INISIASI │────▶│ PENGISIAN│────▶│  VALIDASI    │────▶│  SUBMIT   │
│  (Draft)  │     │  Data &  │     │  Dokumen     │     │  FOR      │
│           │     │  Dokumen │     │  Pendukung   │     │  REVIEW   │
└──────────┘     └──────────┘     └──────────────┘     └─────┬─────┘
                                                              │
                                                              ▼
                                                    ┌──────────────────┐
                                                    │  REVIEW BY ADMIN │
                                                    │  (Super Admin)   │
                                                    └────────┬─────────┘
                                                             │
                                          ┌──────────────────┼──────────────────┐
                                          │                  │                  │
                                          ▼                  ▼                  ▼
                                   ┌────────────┐    ┌────────────┐    ┌──────────────┐
                                   │  APPROVED  │    │  REVISION  │    │  REJECTED    │
                                   │  (Disetujui│    │  (Perlu    │    │  (Ditolak)   │
                                   │   & Live)  │    │   Revisi)  │    │              │
                                   └────────────┘    └─────┬──────┘    └──────────────┘
                                                           │
                                                           ▼
                                                    ┌──────────────┐
                                                    │  INISIATOR   │
                                                    │  MEMPERBAIKI │
                                                    │  & RESUBMIT  │
                                                    └──────────────┘
```

### 4.2 Tahap 1 — Inisiasi (Pembuatan Draft)

**Aktor:** OPD Inisiator

**Proses:**
1. Pengguna OPD login ke sistem
2. Mengakses menu "Input Inovasi"
3. Sistem menampilkan formulir pembuatan inovasi baru
4. Pengguna mengisi data dasar inovasi:
   - **Nama inovasi** (wajib, unik dalam sistem)
   - **Nama penanggung jawab** (wajib)
   - **Deskripsi inovasi** (wajib)
5. Sistem menyimpan inovasi dengan status `draft`
6. Inovasi yang baru dibuat memiliki `is_completed = false`

**Aturan Bisnis:**
- Nama inovasi harus unik (divalidasi saat create dan update)
- Setiap OPD dapat membuat lebih dari satu inovasi
- Inovasi berstatus `draft` hanya terlihat oleh pemiliknya

### 4.3 Tahap 2 — Pengisian Data Detail

**Aktor:** OPD Inisiator

**Proses:**
1. Setelah draft tersimpan, pengguna melengkapi data detail inovasi
2. Data yang diisi meliputi:

| Kelompok Data | Field | Status |
|---------------|-------|--------|
| **Identitas** | Nama inovasi | Wajib |
| | Nama penanggung jawab | Wajib |
| | Deskripsi | Wajib |
| **Klasifikasi** | Kategori inovasi (dropdown bertingkat) | Wajib |
| | Jenis inovasi | Wajib |
| | Tipe inovasi | Wajib |
| **Wilayah** | Provinsi | Wajib |
| | Kabupaten/Kota | Wajib |
| | Kecamatan | Wajib |
| | Desa/Kelurahan | Wajib |
| **Inovator** | Nama inovator | Wajib |
| | NIP inovator | Opsional |
| | Nomor telepon inovator | Opsional |
| | Email inovator | Opsional |
| **Implementasi** | Tanggal implementasi | Wajib |
| | URL inovasi | Opsional |
| **Tahapan** | Status tahapan | Wajib |
| **Flag** | Inovasi daerah (is_daerah) | Opsional |

3. Sistem menyimpan perubahan dan memperbarui `is_completed` berdasarkan kelengkapan field wajib

**Dropdown Kategori Bertingkat (Cascading):**
- Kategori inovasi menggunakan sistem dropdown dua tingkat
- Tingkat pertama: Kategori induk (parent)
- Tingkat kedua: Sub-kategori (child) yang secara dinamis dimuat berdasarkan pilihan induk
- Data dimuat secara asynchronous via Livewire saat pengguna memilih kategori induk
- Jika kategori induk berubah, sub-kategori yang dipilih sebelumnya akan direset

### 4.4 Tahap 3 — Upload Dokumen Pendukung

**Aktor:** OPD Inisiator

**Proses:**
1. Pengguna mengakses tab "Data Dukung" pada halaman detail inovasi
2. Sistem menampilkan daftar kategori dokumen yang wajib dilengkapi
3. Untuk setiap kategori, pengguna mengunggah dokumen melalui FilePond
4. Setiap dokumen dikaitkan dengan:
   - **Jenis dokumen** (`document_type_id`) — merujuk ke master tipe dokumen
   - **Kategori dokumen** (`document_category_id`) — merujuk ke master kategori dokumen
5. File disimpan di `storage/app/public/` dengan path terorganisir

**Aturan Bisnis:**
- Setiap kategori dokumen memiliki flag `is_mandatory` — jika `true`, dokumen wajib diunggah sebelum submit
- Ukuran maksimum file: 10 MB (konfigurasi `inotekda.max_upload_document_size`)
- Format yang diterima: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX
- Satu kategori dokumen dapat memiliki lebih dari satu file pendukung

### 4.5 Tahap 4 — Submit untuk Review

**Aktor:** OPD Inisiator

**Proses:**
1. Pengguna menekan tombol "Ajukan Inovasi"
2. Sistem melakukan validasi kelengkapan:
   - Semua field wajib harus terisi (`is_completed = true`)
   - Semua dokumen wajib (mandatory) harus sudah diunggah
3. Jika validasi lulus:
   - Status inovasi berubah dari `draft` menjadi `submitted`
   - Inovasi masuk ke antrian review admin
4. Jika validasi gagal:
   - Sistem menampilkan pesan error yang menjelaskan field/dokumen yang belum lengkap
   - Status tetap `draft`

**Validasi Pre-Submit:**
```
CHECK is_completed == true
CHECK semua document_category dengan is_mandatory = true
      memiliki minimal 1 supporting_document
IF semua valid → status = 'submitted'
ELSE → tampilkan error, tetap 'draft'
```

---

## 5. Proses Submission dan Validasi Dokumen

### 5.1 Manajemen Dokumen Pendukung

**Komponen:** `ManageSupportingDocuments` (Livewire Component)

**Fitur:**
- Upload dokumen via FilePond dengan drag-and-drop
- Tampilan daftar dokumen yang sudah diunggah per kategori
- Hapus dokumen yang sudah tidak diperlukan
- Ganti dokumen yang sudah ada
- Indikator visual untuk kategori yang belum terpenuhi

**Struktur Data Dokumen:**

| Field | Tipe | Keterangan |
|-------|------|------------|
| `id` | UUID | Primary key |
| `inovasi_id` | UUID | FK ke tabel inovasi |
| `document_type_id` | UUID | FK ke master tipe dokumen |
| `document_category_id` | UUID | FK ke master kategori dokumen |
| `file_path` | String | Path file di storage |
| `original_name` | String | Nama file asli saat upload |
| `file_size` | Integer | Ukuran file dalam bytes |
| `mime_type` | String | Tipe MIME file |
| `uploaded_by` | UUID | ID pengguna yang mengunggah |

### 5.2 Master Tipe Dokumen (DocumentType)

Tipe dokumen mendefinisikan jenis-jenis dokumen yang dapat diunggah dalam sistem.

**Field:**
| Field | Tipe | Keterangan |
|-------|------|------------|
| `id` | UUID | Primary key |
| `name` | String | Nama tipe dokumen (unik) |
| `slug` | String | URL-friendly identifier (auto-generated dari name) |
| `description` | Text | Deskripsi tipe dokumen |
| `is_active` | Boolean | Status aktif/nonaktif |
| `sort_order` | Integer | Urutan pengurutan |

**Contoh Tipe Dokumen:**
- Surat Keputusan (SK)
- Laporan Kinerja
- Dokumentasi Foto
- Blueprint Inovasi
- Data Statistik
- Video Inovasi

### 5.3 Master Kategori Dokumen (DocumentCategory)

Kategori dokumen mengelompokkan dokumen berdasarkan fungsinya dalam proses penilaian.

**Field:**
| Field | Tipe | Keterangan |
|-------|------|------------|
| `id` | UUID | Primary key |
| `name` | String | Nama kategori (unik) |
| `slug` | String | URL-friendly identifier |
| `description` | Text | Deskripsi kategori |
| `is_mandatory` | Boolean | Apakah wajib diunggah sebelum submit |
| `is_active` | Boolean | Status aktif/nonaktif |
| `sort_order` | Integer | Urutan pengurutan |

**Validasi Dokumen Wajib:**
- Saat submit review, sistem memeriksa semua kategori dengan `is_mandatory = true`
- Setiap kategori wajib harus memiliki minimal 1 dokumen pendukung
- Jika ada kategori wajib yang kosong, submit ditolak

### 5.4 Validasi Dokumen

**Aturan Validasi:**
1. **Format file:** Hanya ekstensi yang diizinkan (PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX)
2. **Ukuran file:** Maksimal 10 MB per file
3. **Kelengkapan:** Semua kategori wajib harus terpenuhi
4. **Kepemilikan:** Dokumen hanya dapat dikelola oleh pemilik inovasi atau super admin

---

## 6. Mekanisme Penilaian (Scoring)

### 6.1 Struktur Penilaian

Sistem penilaian INOTEKDA menggunakan pendekatan multi-kategori dengan bobot yang dapat dikonfigurasi. Setiap inovasi dinilai berdasarkan beberapa kategori penilaian yang masing-masing memiliki skala dan bobot tersendiri.

**Field Skor pada Inovasi:**

| Field | Tipe | Keterangan |
|-------|------|------------|
| `skor_kreativitas` | Decimal | Skor aspek kreativitas |
| `skor_inovasi` | Decimal | Skor aspek inovasi |
| `skor_manfaat` | Decimal | Skor aspek manfaat |
| `skor_efisiensi` | Decimal | Skor aspek efisiensi |
| `skor_keberlanjutan` | Decimal | Skor aspek keberlanjutan |
| `skor_dampak` | Decimal | Skor aspek dampak |
| `skor_keterlibatan_masyarakat` | Decimal | Skor keterlibatan masyarakat |
| `skor_kemudahan` | Decimal | Skor aspek kemudahan |
| `skor_total` | Decimal | Akumulasi seluruh skor (computed) |
| `skor_kategori` | JSON | Skor per kategori dalam format JSON |
| `status_verifikasi` | String | Status verifikasi dokumen |

### 6.2 Kategori Penilaian

Berdasarkan seeder sistem, kategori penilaian meliputi:

| No | Kategori | Deskripsi |
|----|----------|-----------|
| 1 | **Kreativitas** | Tingkat orisinalitas dan kreativitas ide inovasi |
| 2 | **Inovasi** | Tingkat kebaruan dan diferensiasi dari solusi yang ada |
| 3 | **Manfaat** | Besarnya manfaat yang dihasilkan bagi masyarakat/pemerintah |
| 4 | **Efisiensi** | Peningkatan efisiensi proses, biaya, atau waktu |
| 5 | **Keberlanjutan** | Potensi keberlanjutan inovasi dalam jangka panjang |
| 6 | **Dampak** | Luas dan kedalaman dampak inovasi |
| 7 | **Keterlibatan Masyarakat** | Tingkat partisipasi masyarakat dalam inovasi |
| 8 | **Kemudahan** | Tingkat kemudahan implementasi dan adopsi |

### 6.3 Skala Penilaian

Sistem menggunakan skala penilaian yang bervariasi per kategori:

- **Skala 1-5:** Digunakan untuk beberapa kategori (misalnya kreativitas, kemudahan)
- **Skala 1-10:** Digunakan untuk kategori lain (misalnya manfaat, dampak)
- **Skala 1-100:** Digunakan untuk penilaian komprehensif (misalnya Bimtek Inovasi)

### 6.4 Perhitungan Skor Total

```
skor_total = skor_kreativitas
           + skor_inovasi
           + skor_manfaat
           + skor_efisiensi
           + skor_keberlanjutan
           + skor_dampak
           + skor_keterlibatan_masyarakat
           + skor_kemudahan
```

- `skor_total` dihitung secara otomatis oleh sistem saat admin menyimpan penilaian
- `skor_kategori` disimpan dalam format JSON untuk detail per-kategori
- Skor dapat diubah oleh super admin melalui halaman review

### 6.5 Status Verifikasi

| Status | Keterangan |
|--------|------------|
| `belum_verifikasi` | Dokumen belum diverifikasi oleh admin |
| `terverifikasi` | Dokumen telah diverifikasi dan dinyatakan valid |
| `perlu_revisi` | Dokumen memerlukan perbaikan |

---

## 7. Alur Persetujuan dan Notifikasi

### 7.1 Status Inovasi (State Machine)

Sistem inovasi menggunakan state machine dengan status sebagai berikut:

```
                    ┌─────────────────────────────────────────────────┐
                    │                                                 │
                    ▼                                                 │
┌───────┐    ┌───────────┐    ┌──────────┐    ┌────────────┐    ┌─────────┐
│ DRAFT │───▶│ SUBMITTED │───▶│ APPROVED │    │  REVISION  │    │REJECTED │
│       │    │           │    │  (Live)  │    │            │    │         │
└───────┘    └─────┬─────┘    └──────────┘    └──────┬─────┘    └─────────┘
                   │                                  │
                   │         ┌────────────────────────┘
                   │         │ (Inisiator memperbaiki)
                   │         ▼
                   │    ┌───────────┐
                   └───▶│ RESUBMIT  │
                        │(kembali ke│
                        │ SUBMITTED)│
                        └───────────┘
```

**Detail Status:**

| Status | Kode | Keterangan |
|--------|------|------------|
| Draft | `draft` | Inovasi sedang dalam tahap pembuatan, belum diajukan |
| Submitted | `submitted` | Inovasi telah diajukan dan menunggu review admin |
| Approved | `approved` | Inovasi telah disetujui dan dipublikasikan (live) |
| Revision | `revision` | Inovasi memerlukan perbaikan dari inisiator |
| Rejected | `rejected` | Inovasi ditolak dan tidak dapat diajukan ulang |

### 7.2 Proses Review oleh Admin

**Aktor:** Super Admin

**Proses:**
1. Super admin mengakses daftar inovasi yang berstatus `submitted`
2. Admin meninjau data inovasi dan dokumen pendukung
3. Admin memberikan penilaian (scoring) pada setiap kategori
4. Admin melakukan verifikasi dokumen
5. Admin memilih salah satu tindakan:

**Tindakan yang Tersedia:**

| Tindakan | Efek | Notifikasi |
|----------|------|------------|
| **Setujui (Approve)** | Status → `approved`, `is_live = true` | Email ke inisiator |
| **Minta Revisi** | Status → `revision`, catatan revisi disimpan | Email ke inisiator |
| **Tolak** | Status → `rejected` | Email ke inisiator |

### 7.3 Catatan Revisi (RevisionNote)

Saat admin meminta revisi, sistem membuat catatan revisi yang berisi:

| Field | Tipe | Keterangan |
|-------|------|------------|
| `id` | UUID | Primary key |
| `inovasi_id` | UUID | FK ke inovasi yang direvisi |
| `user_id` | UUID | FK ke admin yang membuat catatan |
| `note` | Text | Isi catatan revisi |
| `created_at` | Timestamp | Waktu pembuatan |

**Proses Pasca-Revisi:**
1. Inisiator menerima notifikasi email berisi catatan revisi
2. Inisiator login dan mengakses inovasi berstatus `revision`
3. Inisiator memperbaiki data/dokumen sesuai catatan
4. Setelah perbaikan, inisiator menekan tombol "Ajukan Kembali"
5. Status berubah kembali ke `submitted`
6. Admin melakukan review ulang

### 7.4 Sistem Notifikasi

**Komponen:** `InovasiApprovedNotification` (Laravel Notification)

**Channel Notifikasi:** Email

**Jenis Notifikasi:**

| Event | Penerima | Isi |
|-------|----------|-----|
| Inovasi Disetujui | Inisiator (email) | Konfirmasi persetujuan, detail inovasi |
| Inovasi Perlu Revisi | Inisiator (email) | Catatan revisi dari admin |
| Inovasi Ditolak | Inisiator (email) | Alasan penolakan |

**Implementasi Teknis:**
- Menggunakan Laravel Notification system
- Notifikasi dikirim secara asynchronous via queue
- Template notifikasi menggunakan Blade template
- Konfigurasi mail driver via environment variable (`MAIL_MAILER`)

---

## 8. Manajemen Data dan Relasi Entitas

### 8.1 Diagram Relasi Entitas (ERD)

```
┌──────────────┐       ┌──────────────────┐       ┌──────────────┐
│     Opd      │      │     Inovasi       │      │     User      │
│──────────────│       │──────────────────│       │──────────────│
│ id (UUID) PK │◄──┐   │ id (UUID) PK     │   ┌──►│ id (UUID) PK │
│ name         │   │   │ name (unique)    │   │   │ name         │
│ slug         │   │   │ slug (unique)    │   │   │ email(unique)│
│ is_active    │   │   │ description      │   │   │ password     │
│ created_at   │   │   │ tahapan          │   │   │ role         │
│ updated_at   │   │   │ status           │   │   │ opd_id    FK │──┐
└──────────────┘   │   │ is_completed     │   │   │ is_active    │  │
                   │   │ is_live          │   │   │ two_factor.. │  │
                   │   │ is_daerah        │   │   └──────────────┘  │
                   │   │ provinsi         │   │                     │
                   │   │ kabupaten        │   │   ┌──────────────┐  │
                   │   │ kecamatan        │   │   │ RevisionNote │  │
                   │   │ desa             │   │   │──────────────│  │
                   │   │ tanggal_implementasi  │   │ id (UUID) PK │  │
                   │   │ url_inovasi      │   │   │ inovasi_id FK│  │
                   │   │ nama_penanggung_jawab │  │ user_id   FK │  │
                   │   │ nama_inovator    │   │   │ note         │  │
                   │   │ nip_inovator     │   │   └──────────────┘  │
                   │   │ telepon_inovator │   │                     │
                   │   │ email_inovator   │   │   ┌──────────────────┐
                   │   │ kategori         │   │   │SupportingDocument│
                   │   │ kategori_nama    │   │   │──────────────────│
                   │   │ jenis_nama       │   │   │ id (UUID) PK     │
                   │   │ tipe_nama        │   │   │ inovasi_id    FK │
                   │   │ opd_id        FK │───┘   │ document_type_id │
                   │   │ created_by    FK │──────►│ document_cat_id  │
                   │   │ skor_* (8 fields)│       │ file_path        │
                   │   │ skor_total       │       │ original_name    │
                   │   │ skor_kategori    │       │ file_size        │
                   │   │ status_verifikasi│       │ mime_type        │
                   │   └──────────────────┘       │ uploaded_by   FK │
                   │                              └──────────────────┘
                   │
                   │   ┌──────────────────┐       ┌──────────────────┐
                   │   │  DocumentType     │       │ DocumentCategory │
                   │   │──────────────────│       │──────────────────│
                   │   │ id (UUID) PK     │       │ id (UUID) PK     │
                   │   │ name (unique)    │       │ name (unique)    │
                   │   │ slug             │       │ slug             │
                   │   │ description      │       │ description      │
                   │   │ is_active        │       │ is_mandatory     │
                   │   │ sort_order       │       │ is_active        │
                   │   └──────────────────┘       │ sort_order       │
                   │                              └──────────────────┘
                   │
                   │   ┌──────────────────┐
                   └───│   AppSetting     │
                       │──────────────────│
                       │ id (UUID) PK     │
                       │ key (unique)     │
                       │ value (JSON)     │
                       └──────────────────┘
```

### 8.2 Relasi Antar Entitas

| Relasi | Tipe | Keterangan |
|--------|------|------------|
| Opd → Inovasi | One-to-Many | Satu OPD memiliki banyak inovasi |
| User → Inovasi | One-to-Many (created_by) | Satu user membuat banyak inovasi |
| Inovasi → SupportingDocument | One-to-Many | Satu inovasi memiliki banyak dokumen pendukung |
| Inovasi → RevisionNote | One-to-Many | Satu inovasi memiliki banyak catatan revisi |
| DocumentType → SupportingDocument | Many-to-One | Banyak dokumen merujuk ke satu tipe |
| DocumentCategory → SupportingDocument | Many-to-One | Banyak dokumen merujuk ke satu kategori |
| User → Opd | Many-to-One | Banyak user dalam satu OPD |

### 8.3 Fitur Model Utama

**Inovasi Model:**
- **Auto-slug:** Menggunakan trait `HasSlug` dari Spatie untuk generate slug otomatis dari nama inovasi
- **Default sorting:** Inovasi diurutkan berdasarkan `created_at` descending (terbaru dulu)
- **Fill protection:** Hanya field yang terdaftar di `$fillable` yang dapat diisi massal
- **Casting:** Field boolean (`is_completed`, `is_live`, `is_daerah`) di-cast ke boolean; `skor_kategori` di-cast ke array (JSON)

**User Model:**
- **Two-Factor:** Mendukung TOTP 2FA dengan secret terenkripsi (`two_factor_secret`)
- **Role-based:** Field `role` menentukan hak akses pengguna
- **OPD binding:** Field `opd_id` mengaitkan user dengan OPD tertentu

### 8.4 Konvensi Penamaan

- **Primary Key:** UUID untuk semua tabel
- **Slug:** Auto-generated dari field `name` menggunakan Spatie HasSlug
- **Timestamp:** Semua tabel menggunakan `created_at` dan `updated_at`
- **Foreign Key:** Dinamai `{nama_tabel}_id` (misal: `opd_id`, `inovasi_id`)

---

## 9. Progres Bertahap (Tahapan) dan Siklus Hidup

### 9.1 Tahapan Inovasi

Setiap inovasi memiliki field `tahapan` yang menunjukkan tahap perkembangan inovasi tersebut. Field ini berbeda dari `status` yang menunjukkan status alur kerja.

**Perbedaan `status` vs `tahapan`:**
- **`status`** = Status alur kerja (draft → submitted → approved/rejected/revision)
- **`tahapan`** = Tahap perkembangan inovasi (ide, pengembangan, implementasi, dll.)

### 9.2 Siklus Hidup Inovasi

```
┌─────────────────────────────────────────────────────────────────────┐
│                    SIKLUS HIDUP INOVASI                             │
├─────────────────────────────────────────────────────────────────────┤
│                                                                     │
│  ┌─────────┐   ┌──────────┐   ┌───────────┐   ┌──────────────┐   │
│  │  IDE    │──▶│ PENGEMB. │──▶│IMPLEMENT. │──▶│  EKSPANSI    │   │
│  │(Konsep) │   │(Rancang) │   │(Operasion.)│   │(Perluasan)   │   │
│  └─────────┘   └──────────┘   └───────────┘   └──────────────┘   │
│                                                                     │
│  is_completed: false ──────────────────────────────► true           │
│  status: draft ──▶ submitted ──▶ approved (is_live: true)          │
│                                                                     │
│  ┌─────────────────────────────────────────────────────────────┐   │
│  │  Setelah approved, inovasi tampil di portal publik          │   │
│  │  dan dapat diakses oleh seluruh pengguna terdaftar          │   │
│  └─────────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────────┘
```

### 9.3 Transisi Status Lengkap

| Dari | Ke | Pemicu | Aktor |
|------|-----|--------|-------|
| — | `draft` | Pembuatan inovasi baru | OPD |
| `draft` | `submitted` | Submit untuk review (setelah data & dokumen lengkap) | OPD |
| `submitted` | `approved` | Admin menyetujui inovasi | Super Admin |
| `submitted` | `revision` | Admin meminta perbaikan | Super Admin |
| `submitted` | `rejected` | Admin menolak inovasi | Super Admin |
| `revision` | `submitted` | OPD mengajukan kembali setelah perbaikan | OPD |
| `approved` | — | Status final (tidak ada transisi keluar) | — |
| `rejected` | — | Status final (tidak dapat diajukan ulang) | — |

### 9.4 Flag `is_live`

- Di-set ke `true` saat status = `approved`
- Menandakan inovasi telah dipublikasikan di portal
- Digunakan sebagai filter untuk menampilkan inovasi di portal publik
- Dapat di-set ke `false` oleh super admin untuk menyembunyikan inovasi

### 9.5 Filter dan Pencarian

**Di Dashboard Admin:**
- Filter berdasarkan status (semua, draft, submitted, approved, revision)
- Filter berdasarkan OPD
- Filter berdasarkan tahapan
- Pencarian berdasarkan nama inovasi

**Di Portal Publik:**
- Hanya menampilkan inovasi dengan `is_live = true`
- Filter berdasarkan kategori
- Pencarian berdasarkan kata kunci

---

## 10. Pelaporan dan Ekspor Data

### 10.1 Fitur Laporan

Sistem menyediakan halaman laporan (`/laporan`) yang dapat diakses oleh super admin untuk melihat rekapitulasi data inovasi.

**Data yang Dilaporkan:**
- Jumlah total inovasi per OPD
- Distribusi status inovasi (draft, submitted, approved, revision, rejected)
- Rekapitulasi skor per kategori
- Daftar inovasi yang telah disetujui (live)

### 10.2 Ekspor Data (Export)

**Komponen:** `InovasiExport` (Laravel Excel / PhpSpreadsheet)

**Format:** XLSX (Microsoft Excel)

**Data yang Diekspor:**

| Kolom | Sumber |
|-------|--------|
| No | Auto increment |
| Nama Inovasi | `inovasi.name` |
| OPD | `opd.name` |
| Status | `inovasi.status` |
| Tahapan | `inovasi.tahapan` |
| Nama Penanggung Jawab | `inovasi.nama_penanggung_jawab` |
| Deskripsi | `inovasi.description` |
| Kategori | `inovasi.kategori_nama` |
| Jenis | `inovasi.jenis_nama` |
| Tipe | `inovasi.tipe_nama` |
| Provinsi | `inovasi.provinsi` |
| Kabupaten | `inovasi.kabupaten` |
| Kecamatan | `inovasi.kecamatan` |
| Desa | `inovasi.desa` |
| Nama Inovator | `inovasi.nama_inovator` |
| NIP Inovator | `inovasi.nip_inovator` |
| Tanggal Implementasi | `inovasi.tanggal_implementasi` |
| Skor Kreativitas | `inovasi.skor_kreativitas` |
| Skor Inovasi | `inovasi.skor_inovasi` |
| Skor Manfaat | `inovasi.skor_manfaat` |
| Skor Efisiensi | `inovasi.skor_efisiensi` |
| Skor Keberlanjutan | `inovasi.skor_keberlanjutan` |
| Skor Dampak | `inovasi.skor_dampak` |
| Skor Keterlibatan Masyarakat | `inovasi.skor_keterlibatan_masyarakat` |
| Skor Kemudahan | `inovasi.skor_kemudahan` |
| Skor Total | `inovasi.skor_total` |

**Akses:** Super admin dapat mengekspor data melalui halaman laporan dengan menekan tombol "Export Excel"

### 10.3 Dashboard dan Statistik

**Komponen:** `DashboardInovasiTable` (Livewire)

**Fitur Dashboard:**
- Tabel inovasi terbaru dengan pagination
- Statistik ringkas jumlah inovasi per status
- Filter dan pencarian real-time
- Tautan cepat ke detail inovasi

---

## 11. Keamanan dan Otorisasi

### 11.1 Autentikasi

**Sistem Autentikasi:**
- Laravel Breeze untuk scaffolding autentikasi dasar
- Session-based authentication dengan database driver
- Verifikasi email wajib untuk semua pengguna
- Masa berlaku verifikasi: 60 menit

**Alur Login:**
```
┌──────────┐     ┌──────────────┐     ┌──────────────┐     ┌───────────┐
│  Input   │────▶│  Validasi    │────▶│  Verifikasi  │────▶│  Redirect │
│  Email & │     │  Kredensial  │     │  Email?      │     │  ke       │
│  Password│     │  (DB Check)  │     │  (Ya→Lanjut) │     │  Dashboard│
└──────────┘     └──────────────┘     └──────────────┘     └───────────┘
```

**SSO (Single Sign-On):**
- Sistem mendukung integrasi SSO melalui konfigurasi `config/sso.php`
- URL SSO dikonfigurasi via environment variable `SSO_URL`
- Jika SSO URL tidak dikonfigurasi, link SSO disembunyikan dari halaman login

### 11.2 Two-Factor Authentication (2FA)

**Hanya untuk Super Admin:**

| Aspek | Detail |
|-------|--------|
| Metode | TOTP (Time-based One-Time Password) |
| Aplikasi | Google Authenticator |
| Penyimpanan Secret | Terenkripsi di kolom `two_factor_secret` |
| Wajib untuk | Role `super-admin` saja |
| Aktivasi | Saat pertama kali login atau melalui pengaturan profil |

**Alur 2FA:**
1. Super admin login dengan email dan password
2. Sistem mendeteksi role `super-admin`
3. Sistem menampilkan form input kode 2FA
4. Pengguna membuka Google Authenticator dan memasukkan kode 6 digit
5. Sistem memverifikasi kode TOTP
6. Jika valid → redirect ke dashboard
7. Jika invalid → tampilkan error, minta kode ulang

### 11.3 Otorisasi Berbasis Peran (RBAC)

**Implementasi:** Laravel Policy

**Policy yang Terdaftar:**

| Policy | Model | Fungsi |
|--------|-------|--------|
| `InovasiPolicy` | Inovasi | Kontrol akses CRUD inovasi |
| `UserPolicy` | User | Kontrol akses manajemen pengguna |
| `OpdPolicy` | Opd | Kontrol akses manajemen OPD |
| `DocumentTypePolicy` | DocumentType | Kontrol akses manajemen tipe dokumen |
| `SupportingDocumentPolicy` | SupportingDocument | Kontrol akses manajemen dokumen |

**Aturan Otorisasi Utama:**

```
// InovasiPolicy
view(user, inovasi):
  IF user.role == 'super-admin' → ALLOW
  IF inovasi.created_by == user.id → ALLOW
  ELSE → DENY

create(user):
  IF user has opd_id → ALLOW
  ELSE → DENY

update(user, inovasi):
  IF user.role == 'super-admin' → ALLOW
  IF inovasi.created_by == user.id AND status == 'draft' → ALLOW
  ELSE → DENY

delete(user, inovasi):
  IF user.role == 'super-admin' → ALLOW
  ELSE → DENY

approve(user, inovasi):
  IF user.role == 'super-admin' → ALLOW
  ELSE → DENY
```

### 11.4 Middleware dan Proteksi Rute

**Middleware yang Digunakan:**

| Middleware | Fungsi |
|-----------|--------|
| `auth` | Wajib login untuk mengakses rute |
| `verified` | Wajib verifikasi email |
| `throttle` | Batasi jumlah request untuk mencegah abuse |
| Role check (di Policy) | Kontrol akses berdasarkan peran |

**Proteksi Rute:**
- Semua rute admin dilindungi oleh middleware `auth` dan `verified`
- Rute kelola pengguna hanya untuk super admin
- Rute kelola inovasi memfilter data berdasarkan `opd_id` untuk non-admin
- Rute laporan hanya untuk super admin

### 11.5 Audit Trail (Activity Log)

**Komponen:** Spatie Activity Log

**Fitur:**
- Mencatat semua perubahan pada model yang dimonitor
- Menyimpan data lama dan baru saat update
- Mencatat siapa yang melakukan perubahan
- Menyimpan timestamp setiap aktivitas
- Dapat ditampilkan di halaman admin untuk keperluan audit

### 11.6 Keamanan File Upload

| Aspek | Implementasi |
|-------|----------------|
| Validasi ekstensi | Hanya format yang diizinkan |
| Validasi ukuran | Maksimal 10 MB per file |
| Storage location | `storage/app/public/` (tidak langsung accessible) |
| Path organization | Terorganisir berdasarkan kategori dan tanggal |
| Access control | Via middleware, bukan direct URL |

### 11.7 Keamanan Session

| Aspek | Konfigurasi |
|-------|---------------|
| Driver | Database (`sessions` table) |
| Lifetime | 120 menit |
| Encryption | Laravel app key encryption |
| HTTP Only | Ya |
| Secure | Ya (production) |
| SameSite | Lax |

---

## 12. Lampiran

### 12.1 Kamus Data

| Istilah | Definisi |
|---------|----------|
| **Inovasi** | Ide, metode, atau teknologi baru yang diterapkan untuk meningkatkan pelayanan atau proses |
| **OPD** | Organisasi Perangkat Daerah — unit kerja di lingkungan pemerintah daerah |
| **Inisiator** | Pengguna OPD yang menginisiasi/mengajukan inovasi |
| **Tahapan** | Tahap perkembangan inovasi (ide, pengembangan, implementasi, ekspansi) |
| **Status** | Status alur kerja inovasi (draft, submitted, approved, revision, rejected) |
| **Dokumen Pendukung** | File yang diunggah sebagai bukti dan pendukung inovasi |
| **Kategori Wajib** | Kategori dokumen yang harus dipenuhi sebelum submit |
| **Skor** | Nilai yang diberikan admin untuk menilai kualitas inovasi |
| **Is Live** | Flag yang menandakan inovasi telah dipublikasikan di portal |
| **2FA** | Two-Factor Authentication — autentikasi dua faktor |
| **TOTP** | Time-based One-Time Password — kode verifikasi berbasis waktu |

### 12.2 Konfigurasi Environment

| Variable | Keterangan | Contoh |
|----------|------------|--------|
| `APP_NAME` | Nama aplikasi | INOTEKDA |
| `APP_ENV` | Environment | local / production |
| `APP_URL` | URL aplikasi | https://inotekda.example.com |
| `DB_CONNECTION` | Driver database | sqlite / mysql |
| `MAIL_MAILER` | Driver email | smtp / log |
| `SSO_URL` | URL SSO (opsional) | https://sso.example.com |
| `FILEPOND_MAX_SIZE` | Maks ukuran upload | 10240 |

### 12.3 Struktur Direktori Utama

```
app/
├── Exports/              # Kelas export data ke Excel
├── Http/
│   ├── Controllers/      # Controller untuk rute web
│   └── Requests/         # Form request validation
├── Livewire/             # Komponen Livewire (UI interaktif)
│   └── Admin/            # Komponen Livewire khusus admin
├── Models/               # Model Eloquent (representasi tabel)
├── Notifications/        # Notifikasi email
├── Policies/             # Policy otorisasi
├── Providers/            # Service providers
└── View/Components/      # Komponen Blade

resources/views/
├── admin/                # Halaman admin
├── inovasi/              # Halaman manajemen inovasi
├── portal/               # Portal publik
├── laporan/              # Halaman laporan
├── layouts/              # Template layout
├── livewire/             # View untuk komponen Livewire
├── partials/             # Partial view (reusable)
└── users/                # Halaman manajemen pengguna
```

### 12.4 Status Code dan Respons

| Kondisi | Respons Sistem |
|---------|----------------|
| Submit berhasil | Redirect ke halaman detail, flash message sukses |
| Submit gagal (data tidak lengkap) | Redirect balik, flash message error dengan detail |
| Approve berhasil | Status berubah, notifikasi email terkirim |
| Revisi berhasil | Status berubah, catatan revisi tersimpan, email terkirim |
| Upload berhasil | File tersimpan, record supporting_document dibuat |
| Upload gagal (ukuran/format) | Error message dengan penjelasan batasan |
| Akses ditolak | HTTP 403 Forbidden |
| Tidak terautentikasi | Redirect ke halaman login |

---

*Dokumen ini disusun berdasarkan analisis kode sumber platform INOTEKDA versi terbaru.  
Untuk pertanyaan atau klarifikasi, silakan menghubungi tim pengembang.*
