# Sistem Informasi Manajemen Unit Kegiatan Mahasiswa (SIM-UKM / SIMMAWA)
### Universitas Siliwangi

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Tests](https://img.shields.io/badge/Tests-66%20Passed-success?style=for-the-badge&logo=phpunit&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-blue?style=for-the-badge)

Sistem Informasi Manajemen dan Profiling Unit Kegiatan Mahasiswa (**SIM-UKM**) Universitas Siliwangi adalah platform terpadu berbasis web yang dirancang untuk memfasilitasi tata kelola ormawa/UKM secara transparan, akuntabel, dan efisien. Sistem ini mencakup direktori publik 33 UKM, siklus birokrasi persetujuan proposal dana bertingkat (hingga Wakil Rektor III), pemantauan LPJ anggaran, manajemen program kerja & galeri kegiatan, serta modul peminjaman fasilitas/sarpras kampus dengan deteksi jadwal bentrok otomatis.

---

## Daftar Isi
- [Fitur Utama](#-fitur-utama)
- [Arsitektur Peran & Hak Akses (RBAC)](#-arsitektur-peran--hak-akses-rbac)
- [Akun Demo & Kredensial Pengujian](#-akun-demo--kredensial-pengujian)
- [Alur Proses Sistem (Workflow)](#-alur-proses-sistem-workflow)
  - [1. Alur Pengajuan & Pencairan Proposal Dana](#1-alur-pengajuan--pencairan-proposal-dana)
  - [2. Alur Peminjaman Fasilitas & Pencegahan Bentrok](#2-alur-peminjaman-fasilitas--pencegahan-bentrok)
- [Prasyarat Sistem](#-prasyarat-sistem)
- [Panduan Instalasi & Menjalankan Aplikasi](#-panduan-instalasi--menjalankan-aplikasi)
- [Struktur Direktori Utama](#-struktur-direktori-utama)
- [Pengujian Otomatis & Kualitas Kode](#-pengujian-otomatis--kualitas-kode)
- [Perintah Artisan Bermanfaat](#-perintah-artisan-bermanfaat)
- [Lisensi](#-lisensi)

---

## 🚀 Fitur Utama

### 1. Portal Publik Terbuka
- **Direktori 33 UKM Lengkap**: Filter berdasarkan kategori (*Penalaran*, *Seni*, *Olahraga*, *Khusus*, *Keagamaan*), pencarian nama UKM, deskripsi, visi-misi, susunan pengurus, dan tautan sosial media.
- **Agenda Kegiatan Terpadu**: Kalender kegiatan mahasiswa yang dipublikasikan secara transparan.
- **Jadwal Pemakaian Fasilitas Kampus**: Kalender agenda sarana & prasarana kampus yang dapat dipantau umum untuk melihat ruangan yang sedang aktif digunakan.

### 2. Tata Kelola Organisasi & Pengurus Modular
- **Dukungan Multi-Dosen Pembina**: Satu UKM dapat dibina oleh lebih dari satu dosen pembina.
- **Hak Akses Modular untuk Anggota**: Pengurus dapat mendelegasikan hak upload berkas secara spesifik ke anggota (izin dokumen, izin dokumentasi kegiatan, atau izin keuangan) tanpa harus memberikan hak akses ketua umum.
- **Program Kerja & Galeri Multi-Foto**: Manajemen timeline proker dan upload galeri multi-foto dokumentasi kegiatan dengan caption.
- **Arsip Dokumen Digital**: Penyimpanan terpusat untuk SK Kepengurusan, AD/ART, sertifikat prestasi, dan dokumen resmi lainnya.

### 3. Siklus Pengajuan Dana & LPJ (Hierarki Kampus 5 Level)
- **Stepper Status Interaktif**: Visualisasi tahap review proposal dari pengajuan hingga pencairan.
- **Rincian Rencana Anggaran Biaya (RAB)**: Input pos-pos anggaran terstruktur beserta dokumen lampiran.
- **Verifikasi Bertingkat**:
  1. Telaah & Rekomendasi Dosen Pembina UKM.
  2. Verifikasi Berkas & Administrasi oleh Katim Kemahasiswaan.
  3. Persetujuan Final & Penetapan Nominal oleh Wakil Rektor III.
- **Pencairan Dana oleh Bendahara Universitas**: Upload bukti transfer pencairan langsung ke rekening resmi UKM.
- **Pelaporan LPJ & Realisasi RAB**: Upload berkas LPJ kegiatan dan kuitansi realisasi belanja.
- **Export & Cetak Laporan Resmi**: Cetak lembar pengesahan dana dan rekapitulasi serapan anggaran tahunan/periode.

### 4. Peminjaman Fasilitas & Sarpras Kampus (Anti-Bentrok Otomatis)
- **Katalog Fasilitas**: Inventaris ruangan (auditorium, gedung PKM, ruang rapat) dan peralatan (sound system, proyektor, tenda).
- **Deteksi Bentrok Otomatis**: Sistem otomatis memvalidasi jadwal yang diajukan dan menolak permintaan yang bertabrakan waktu dengan peminjaman lain yang telah disetujui atau sedang diproses.
- **Double-Check Approval**: Verifikasi bentrok ulang saat admin menyetujui guna mencegah *race condition*.
- **Slip Izin Resmi Berkode QR**: Halaman cetak surat izin peminjaman ruangan A4 siap cetak dengan penanda verifikasi QR Code untuk izin pos satpam dan staf sarpras.

### 5. Notifikasi In-App Real-Time
- Pemberitahuan internal otomatis saat ada pengajuan proposal baru, catatan revisi pembina, persetujuan pimpinan, bukti transfer dana diunggah, maupun persetujuan jadwal fasilitas.

---

## 👥 Arsitektur Peran & Hak Akses (RBAC)

Aplikasi memiliki 8 peran pengguna dengan batasan akses masing-masing:

| Peran (`role`) | Deskripsi & Wewenang | Dashboard Utama |
|---|---|---|
| `admin` | **Administrator Kemahasiswaan**: Mengelola seluruh UKM, pengguna, master fasilitas, verifikasi proposal, peminjaman sarpras, dan rekapitulasi laporan universitas. | `/admin/dashboard` |
| `operator` | **Staf Operasional Sarpras/Kemahasiswaan**: Mengelola data fasilitas, inventaris alat, dan review peminjaman ruangan. | `/admin/dashboard` |
| `katim_kemahasiswaan` | **Ketua Tim Kerja Kemahasiswaan**: Verifikasi administratif proposal kegiatan dan memberikan rekomendasi kelayakan ke Wakil Rektor III. | `/admin/funding` |
| `wr_3` | **Wakil Rektor III**: Persetujuan akhir alokasi anggaran kegiatan mahasiswa dan penetapan nominal pagu dana. | `/admin/funding` |
| `bendahara_univ` | **Bendahara Universitas**: Memproses pencairan dana proposal yang telah disetujui WR III dan mengunggah bukti transfer. | `/admin/funding` |
| `dosen` / `pembina` | **Dosen Pembina UKM**: Meninjau proposal kegiatan dari UKM binaannya, memberi catatan revisi, dan menyetujui sebelum diajukan ke biro kemahasiswaan. | `/dosen/dashboard` |
| `mahasiswa` | **Pengurus & Anggota UKM**: Mengelola data UKM, struktur organisasi, galeri kegiatan, mengajukan proposal dana & LPJ, serta mengajukan pinjam fasilitas. | `/mahasiswa/dashboard` |

---

## 🔑 Akun Demo & Kredensial Pengujian

Setelah menjalankan database seeder (`php artisan migrate --seed`), Anda dapat masuk menggunakan akun demo berikut (semua akun menggunakan password: `password`):

| Peran | Nama Pengguna | Email Login | Password |
|---|---|---|---|
| **Admin** | Administrator Kemahasiswaan | `admin@ukm.ac.id` | `password` |
| **Operator** | Operator Kemahasiswaan | `operator@ukm.ac.id` | `password` |
| **Katim** | Drs. H. Maman Suherman, M.Pd. | `katim@ukm.ac.id` | `password` |
| **WR III** | Prof. Dr. Ir. H. Asep Hidayat, M.Si. | `wr3@ukm.ac.id` | `password` |
| **Bendahara Univ**| Hj. Endah Sulistiyowati, S.E., M.M.| `bendahara@ukm.ac.id` | `password` |
| **Dosen Pembina** | Dr. Ir. Budi Santoso, M.Kom. | `dosen@ukm.ac.id` | `password` |
| **Dosen Pembina 2**| Dr. Ratna Dewi, M.Sn. | `dosen2@ukm.ac.id` | `password` |
| **Mahasiswa (Ketua)** | Ahmad Farhan (UKM Olahraga) | `mahasiswa@ukm.ac.id` | `password` |
| **Mahasiswa 2** | Siti Nurhaliza (UKM Teater 28) | `mahasiswa2@ukm.ac.id` | `password` |

---

## 🔄 Alur Proses Sistem (Workflow)

### 1. Alur Pengajuan & Pencairan Proposal Dana

```mermaid
flowchart TD
    A["Pengurus UKM Mengajukan Proposal & RAB"] --> B["Dosen Pembina Melakukan Telaah"]
    B -- "Revisi / Ditolak" --> A
    B -- "Disetujui Pembina" --> C["Katim Kemahasiswaan Verifikasi Berkas"]
    C -- "Revisi Administrasi" --> A
    C -- "Direkomendasikan" --> D["Wakil Rektor 3 Menyetujui Nominal"]
    D -- "Ditolak / Ditunda" --> A
    D -- "Persetujuan Final" --> E["Bendahara Universitas Mencairkan Dana"]
    E --> F["Upload Bukti Transfer Dana"]
    F --> G["Kegiatan Terlaksana"]
    G --> H["UKM Mengunggah Berkas LPJ & Realisasi Nota"]
    H --> I["Laporan Serapan Anggaran Selesai"]
```

### 2. Alur Peminjaman Fasilitas & Pencegahan Bentrok

```mermaid
flowchart TD
    Req["Pengurus UKM Mengisi Form Pinjam Ruang / Alat"] --> Check1{"Deteksi Bentrok Jadwal Otomatis"}
    Check1 -- "Jadwal Bertabrakan" --> Fail["Ditolak Sistem: Jadwal Sudah Terisi"]
    Check1 -- "Jadwal Bersih" --> Pending["Status: Menunggu Konfirmasi Staf/Admin"]
    Pending --> AdminCheck{"Review Staf Sarpras"}
    AdminCheck -- "Tolak" --> Rej["Status: Ditolak + Catatan"]
    AdminCheck -- "Setujui" --> DoubleCheck{"Validasi Anti Race-Condition"}
    DoubleCheck -- "Bentrok Detik Terakhir" --> Rej
    DoubleCheck -- "Lolos" --> Appr["Status: Disetujui"]
    Appr --> Print["Cetak Slip Izin Resmi dengan QR Code"]
    Appr --> Pub["Tampil di Kalender Jadwal Publik"]
    Print --> Exec["Pelaksanaan Acara & Selesai"]
```

---

## 💻 Prasyarat Sistem

Pastikan lingkungan server lokal atau *hosting* Anda telah memenuhi spesifikasi berikut:
- **PHP**: Versi `8.3` atau lebih tinggi (disarankan `8.4` / `8.5`)
- **Ekstensi PHP Wajib**: `BCMath`, `Ctype`, `cURL`, `DOM`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PCRE`, `PDO`, `Tokenizer`, `XML`, `GD` / `Imagick`
- **Composer**: Versi `2.x`
- **Node.js**: Versi `18.x` / `20.x` & **NPM**
- **Basis Data**: MySQL `8.0+`, MariaDB `10.4+`, atau SQLite `3.35+`

---

## 🛠️ Panduan Instalasi & Menjalankan Aplikasi

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal:

### 1. Klon Repositori
```bash
git clone https://github.com/username/ukmunsil.git
cd ukmunsil
```

### 2. Pasang Dependensi Backend & Frontend
```bash
# Pasang paket PHP via Composer
composer install

# Pasang paket JavaScript via NPM
npm install
```

### 3. Konfigurasi Lingkungan (`.env`)
Salin file konfigurasi contoh dan buat *Application Key*:
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan pengaturan basis data pada file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ukm_unsil
DB_USERNAME=root
DB_PASSWORD=
```
*(Catatan: Anda juga dapat menggunakan SQLite dengan mengatur `DB_CONNECTION=sqlite`)*

### 4. Migrasi Basis Data & Seeder Lengkap
Jalankan migrasi skema tabel dan isi data awal (33 UKM, akun multi-role, dan fasilitas kampus):
```bash
php artisan migrate --seed
```

### 5. Hubungkan Direktori Berkas Publik
Buat *symbolic link* agar berkas foto, dokumen, dan logo UKM dapat diakses oleh browser:
```bash
php artisan storage:link
```

### 6. Kompilasi Aset Frontend
```bash
# Mode pengembangan (live reload):
npm run dev

# ATAU kompilasi untuk produksi:
npm run build
```

### 7. Jalankan Server Lokal
Buka terminal baru dan jalankan:
```bash
php artisan serve
```
Aplikasi sekarang dapat diakses melalui browser di: **`http://localhost:8000`** atau URL yang ditampilkan terminal.

---

## 📂 Struktur Direktori Utama

```
UKMv2/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                  # Panel Admin, Pengguna, Fasilitas & Penganggaran
│   │   │   │   ├── FacilityManagementController.php
│   │   │   │   ├── FundingController.php
│   │   │   │   ├── ReportController.php
│   │   │   │   ├── UkmController.php
│   │   │   │   └── UserController.php
│   │   │   ├── Dosen/                  # Panel Dosen Pembina (Review Proposal)
│   │   │   │   └── ReviewController.php
│   │   │   ├── Mahasiswa/              # Panel Pengurus UKM
│   │   │   │   ├── ActivityController.php
│   │   │   │   ├── ApplicantController.php
│   │   │   │   ├── DocumentController.php
│   │   │   │   ├── FacilityBookingController.php
│   │   │   │   ├── FundingController.php
│   │   │   │   └── StructureController.php
│   │   │   ├── AuthController.php      # Login, Logout, Register
│   │   │   └── PublicController.php    # Landing Page, Direktori UKM, Jadwal Sarpras
│   │   └── Middleware/
│   │       └── RoleMiddleware.php      # Proteksi akses berbasis peran
│   └── Models/                         # Eloquent Models (Ukm, Facility, Booking, dll.)
├── database/
│   ├── migrations/                     # Skema tabel basis data
│   └── seeders/                        # Data seeder UKM, Akun, & Fasilitas
├── resources/
│   └── views/                          # Blade Templates UI
│       ├── admin/                      # Tampilan Dashboard Admin & Pimpinan
│       ├── components/                 # Komponen Blade (status-stepper, card, modal)
│       ├── dosen/                      # Tampilan Dashboard Dosen Pembina
│       ├── layouts/                    # Layout induk (dashboard & public)
│       ├── mahasiswa/                  # Tampilan Dashboard Pengurus UKM
│       └── public/                     # Tampilan Portal Publik
├── routes/
│   └── web.php                         # Definisi seluruh rute sistem
└── tests/
    └── Feature/                        # 66 Automated Feature Tests
```

---

## 🧪 Pengujian Otomatis & Kualitas Kode

Sistem dilengkapi dengan rangkaian pengujian fitur otomatis (*Feature Tests*) menggunakan PHPUnit 12 yang mencakup seluruh alur kerja kritis sistem.

### Menjalankan Test Suite
Untuk menjalankan seluruh 66 tes otomatis:
```bash
php artisan test
```

Untuk menjalankan tes modul tertentu (misalnya alur peminjaman fasilitas):
```bash
php artisan test tests/Feature/FacilityBookingWorkflowTest.php
```

### Standar Penulisan Kode (Laravel Pint)
Format kode mengikuti standar PSR-12 dan konvensi Laravel resmi menggunakan **Laravel Pint**:
```bash
vendor/bin/pint --format agent
```

---

## ⚡ Perintah Artisan Bermanfaat

- **Membersihkan & Memperbarui Cache Aplikasi**:
  ```bash
  php artisan optimize:clear
  ```
- **Melihat Daftar Rute Aktif**:
  ```bash
  php artisan route:list
  ```
- **Membuat Akun / Data Ulang dari Awal**:
  ```bash
  php artisan migrate:fresh --seed
  ```

---

## 📄 Lisensi

Aplikasi ini dikembangkan dan dirilis di bawah lisensi terbuka [MIT License](LICENSE).
Dikembangkan untuk mendukung digitalisasi dan transparansi kemahasiswaan Universitas Siliwangi.
