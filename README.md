# Sistem Informasi Manajemen Unit Kegiatan Mahasiswa (SIM-UKM / SIMMAWA)
### Universitas Siliwangi

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Tests](https://img.shields.io/badge/Tests-96%20Passed-success?style=for-the-badge&logo=phpunit&logoColor=white)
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
  - [3. Alur Kerja Khusus Dosen Pembina (Panduan Lengkap Workflow Dosen)](#3-alur-kerja-khusus-dosen-pembina-panduan-lengkap-workflow-dosen)
  - [4. Alur Rekrutmen Terbuka (Open Recruitment)](#4-alur-rekrutmen-terbuka-open-recruitment)
  - [5. Alur Pengelolaan Kas & Iuran Internal](#5-alur-pengelolaan-kas--iuran-internal)
  - [6. Alur Notifikasi Multi-Channel](#6-alur-notifikasi-multi-channel)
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

### 5. Portal Rekrutmen Terbuka (Open Recruitment / Oprec UKM Terpadu)
- **Portal Terpusat Kampus (`/oprec`)**: Direktori seluruh gelombang pendaftaran yang sedang dibuka oleh UKM, dilengkapi kuota divisi, batas akhir pendaftaran, dan syarat berkas.
- **Formulir Pendaftaran & Berkas Digital**: Pengisian data akademik calon anggota, pilihan divisi minat, alasan bergabung, serta upload foto KTM dan berkas CV/portofolio.
- **Tahapan Seleksi Bertingkat**: Pengurus UKM dapat menyeleksi berkas (`pending`), menjadwalkan sesi wawancara/audisi (`interview`), hingga menetapkan kelulusan final (`accepted`).
- **Pelacakan Status Mandiri Berbasis NIM (`/oprec/cek-status`)**: Calon pendaftar dapat mengecek status kelolosan berkas, jadwal wawancara (jam & lokasi/ruang meeting), dan pengumuman tanpa harus login.
- **Promosi Otomatis ke Struktur Pengurus**: Calon yang dinyatakan lolos dapat langsung dimasukkan ke bagan struktur kepengurusan periode aktif dengan jabatan yang ditentukan.

### 6. Buku Kas & Iuran Internal UKM (Manajemen Keuangan Bendahara Organisasi)
- **Buku Kas Umum Digital**: Pencatatan arus kas internal mandiri (*cash flow*) terpisah dari bantuan dana universitas, mencakup kategori Pemasukan (Iuran, Sponsorship, Penjualan Tiket/Event, Merchandise, Donasi) dan Pengeluaran (Konsumsi Rapat, ATK, Logistik, Transportasi).
- **Penagihan Iuran Pengurus & Anggota**: Penerbitan tagihan iuran berkala secara perorangan maupun serentak/massal ke seluruh pengurus aktif dalam satu klik.
- **Konfirmasi Pembayaran Multi-Metode**: Konfirmasi pelunasan iuran via Tunai, Transfer Bank, atau QRIS dengan bukti transfer, serta opsi otomatis memasukkan pembayaran ke pos pemasukan buku kas.
- **Cetak Laporan Keuangan Resmi (A4)**: Cetak lembar buku kas umum dan rekapitulasi arus kas lengkap dengan tanggal filter, rincian per transaksi, serta kolom pengesahan Ketua Umum & Bendahara Umum UKM.

### 7. Notifikasi Multi-Channel Terpadu (In-App, Email HTML, & WhatsApp)
- **In-App Database Notification**: Lonceng notifikasi interaktif di dashboard dengan penanda belum dibaca (*unread counter*), filter status, dan penanda sudah dibaca massal.
- **Email Notification (HTML Mailable)**: Pengiriman email transaksional responsif menggunakan template Blade kustom dengan branding universitas, rincian aktivitas, tombol *Call-to-Action* (CTA) langsung ke modul terkait, dan pesan penutup resmi.
- **WhatsApp Gateway Integration**: Pengiriman notifikasi pesan singkat ke nomor seluler pengurus/mahasiswa dengan normalisasi format nomor Indonesia (`+62` / `08`), pemformatan teks WhatsApp (bold/italic/bullet), serta dukungan gateway API pihak ketiga (Fonnte, Wablas, Twilio) dengan mekanisme *graceful fallback* / *dry-run logging*.
- **Pemberitahuan Otomatis Lintas Event**: Terpicu secara otomatis saat pengajuan proposal dana, telaah & revisi Dosen Pembina, persetujuan pimpinan (Katim/WR III), pencairan bendahara univ, penerbitan jadwal wawancara oprec, tagihan iuran kas baru, serta konfirmasi pinjam fasilitas sarpras.

### 8. Tata Kelola Status & Keaktifan Ormawa (Super Admin / Admin Kemahasiswaan)
- **Ringkasan Metrik Operasional Real-Time**: Kartu statistik cerdas yang menampilkan total ormawa terdaftar, UKM aktif/tayang publik, UKM non-aktif/dibekukan, dan status menunggu validasi dengan integrasi filter sekali klik.
- **Pengaturan Cepat Status Aktif/Non-Aktif (*Quick Toggle*)**: Super Admin dapat membekukan sementara operasional UKM atau mengaktifkannya kembali langsung dari tabel daftar UKM.
- **Penetapan Status Komprehensif (*Status Assignment Modal*)**: Super Admin dapat menetapkan status UKM secara bebas (`published`, `inactive`, `approved_by_lecturer`, `revision_required`, `submitted_to_lecturer`, `draft`) dilengkapi kolom input catatan evaluasi resmi (`admin_notes`).
- **Jejak Audit & Notifikasi Otomatis**: Setiap perubahan status tercatat lengkap pada `ApprovalLog` (*audit trail*) dan memicu notifikasi instan kepada Ketua Perwakilan Mahasiswa dan seluruh Dosen Pembina UKM terkait.
- **Isolasi Akses Publik Cerdas**: UKM yang berstatus non-aktif (`inactive`) atau dalam status pengajuan otomatis disembunyikan dari direktori publik (`/ukm`), pendaftaran anggota (`/oprec`), dan kalender agenda kegiatan kampus.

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

### 3. Alur Kerja Khusus Dosen Pembina (Panduan Lengkap Workflow Dosen)

Dosen Pembina memegang peran sentral sebagai **gerbang verifikasi pertama (*first-line validator*)** sebelum data UKM atau proposal anggaran diteruskan ke tingkat birokrasi universitas.

```mermaid
flowchart TD
    subgraph S1["1. Penugasan Pembina oleh Admin Kampus"]
        AdmAssign["Admin Kemahasiswaan Menugaskan Dosen ke UKM (Bisa Multi-Pembina)"]
    end

    subgraph S2["2. Workflow A: Validasi Profil & Struktur Organisasi"]
        MhsSubmit["Pengurus UKM Ajukan Profil & Pengurus"] --> DosenReviewProfile{"Dosen Pembina Tinjau di /dosen/ukm/{id}"}
        DosenReviewProfile -- "Minta Revisi + Catatan" --> MhsRevise["Status: revision_required (Mahasiswa Memperbaiki)"]
        MhsRevise --> MhsSubmit
        DosenReviewProfile -- "Setujui" --> ForwardAdmin["Status: approved_by_lecturer (Diteruskan ke Admin untuk Validasi Akhir & Tayang)"]
    end

    subgraph S3["3. Workflow B: Telaah Proposal Kegiatan & RAB Anggaran"]
        MhsProp["UKM Ajukan Proposal & RAB Kegiatan"] --> DosenReviewRAB{"Dosen Pembina Tinjau di /dosen/funding/{id}"}
        DosenReviewRAB -- "Tolak / Revisi RAB" --> MhsFixRAB["Status: rejected_by_pembina (Pengurus Merevisi Rincian Biaya)"]
        MhsFixRAB --> MhsProp
        DosenReviewRAB -- "Setujui RAB" --> ForwardKatim["Status: reviewed_by_lecturer (Diteruskan ke Ketua Kemahasiswaan & WR 3)"]
    end

    subgraph S4["4. Monitoring Berkelanjutan"]
        Monitor["Dashboard Pembina: Pantau Realisasi Proker, Pencairan Dana, dan Unggahan LPJ"]
    end

    S1 --> S2
    S1 --> S3
    S2 --> S4
    S3 --> S4
```

#### Rincian Tugas & Tombol Tindakan Dosen Pembina:

1. **Dashboard Khusus Pembina (`/dosen/dashboard`)**:
   - Menampilkan metrik ringkas: Total UKM binaan, jumlah pengajuan profil menunggu review, dan antrean usulan RAB yang masuk.
   - Kotak darurat **"Persetujuan Anggaran Diperlukan"** dan **"Pengajuan Masuk Memerlukan Peninjauan Anda"** memprioritaskan tugas mendesak.

2. **Tinjauan Profil & Kepengurusan UKM (`/dosen/ukm/{ukm}`)**:
   - Memeriksa kesesuaian Visi, Misi, Deskripsi, AD/ART, dan logo organisasi.
   - Memeriksa susunan pengurus (Ketua, Wakil, Sekretaris, Bendahara, Divisi) dan program kerja tahunan.
   - **Tombol "Setujui & Teruskan ke Admin"**: Menambahkan catatan telaah pembina, memindahkan status UKM ke `approved_by_lecturer`, dan mengirim notifikasi otomatis ke Admin Kemahasiswaan untuk verifikasi akhir.
   - **Tombol "Minta Revisi ke Mahasiswa"**: Memberikan catatan koreksi wajib (minimal 5 karakter), memindahkan status ke `revision_required`, dan mengirim notifikasi revisi ke Ketua UKM.

3. **Tinjauan Proposal Bantuan Dana / RAB (`/dosen/funding/{proposal}`)**:
   - Memeriksa keterkaitan acara dengan Program Kerja (Proker) resmi yang telah disetujui sebelumnya.
   - Meneliti rincian pos-pos belanja (RAB), nominal yang diminta, waktu pelaksanaan, dan dokumen proposal kegiatan (PDF).
   - **Tombol "Setujui RAB & Teruskan ke Ketua Kemahasiswaan"**: Memindahkan status proposal ke `reviewed_by_lecturer`, mencatat tanggal & catatan pembina, serta mengirim notifikasi ke Ketua Tim (Katim) Kemahasiswaan dan Operator.
   - **Tombol "Tolak / Minta Revisi RAB"**: Mengembalikan usulan ke mahasiswa dengan status `rejected_by_pembina` beserta catatan perbaikan yang harus dipenuhi.

4. **Transparansi & Riwayat Audit (*Audit Trail*)**:
   - Seluruh tindakan dosen pembina otomatis tercatat dalam tabel riwayat `approval_logs` (waktu, nama dosen, tindakan, dan catatan evaluasi), sehingga proses pembinaan tercatat transparan dan akuntabel.

---

### 4. Alur Rekrutmen Terbuka (Open Recruitment)

```mermaid
sequenceDiagram
    autonumber
    actor Mhs as Calon Anggota (Mahasiswa)
    participant Pub as Portal Publik (/oprec)
    actor Pengurus as Pengurus / BPH UKM
    participant Sys as Sistem SIM-UKM

    Pengurus->>Sys: Buka Gelombang Oprec (Set kuota, deadline, syarat berkas)
    Pub-->>Mhs: Menampilkan UKM yang membuka pendaftaran
    Mhs->>Sys: Mengisi Formulir & Upload KTM + CV/Portofolio
    Sys-->>Mhs: Memberikan Bukti Pendaftaran (Status Awal: Pending)
    Pengurus->>Sys: Review Berkas Pendaftar & Tentukan Jadwal Wawancara
    Sys-->>Mhs: Notifikasi Jadwal Wawancara (Cek via NIM di /oprec/cek-status)
    Pengurus->>Sys: Masukkan Nilai & Tetapkan Kelulusan (Accepted / Rejected)
    opt Jika Dinyatakan Diterima (Accepted)
        Pengurus->>Sys: Klik Promosikan ke Struktur Pengurus
        Sys->>Sys: Buat Data Anggota Aktif (OrganizationMember) Periode Berjalan
    end
```

---

### 5. Alur Pengelolaan Kas & Iuran Internal

```mermaid
flowchart TD
    subgraph Bendahara ["Bendahara UKM"]
        B1["Input Transaksi Kas (Pemasukan / Pengeluaran)"]
        B2["Terbitkan Tagihan Iuran (Massal / Perorangan)"]
        B3["Verifikasi Bukti Bayar Iuran Anggota"]
        B4["Cetak Laporan Buku Kas A4"]
    end

    subgraph Kasbook ["Buku Kas Umum Digital"]
        K1[("Tabel Transaksi Kas & Saldo Real-time")]
    end

    subgraph Anggota ["Pengurus & Anggota"]
        A1["Menerima Tagihan & Notifikasi"]
        A2["Bayar (Tunai / Transfer Bank / QRIS)"]
    end

    B1 --> K1
    B2 --> A1
    A1 --> A2
    A2 --> B3
    B3 -- "Tandai Lunas & Catat Otomatis" --> K1
    K1 --> B4
```

---

### 6. Alur Notifikasi Multi-Channel

```mermaid
flowchart LR
    E[Event Sistem<br/>Proposal, Revisi, Oprec, Iuran, Sarpras] --> D[Dispatcher Notifikasi]
    D --> DB[Database In-App<br/>Lonceng & Dashboard]
    D --> EM[Email Mailable HTML<br/>SMTP / SES / Mailgun]
    D --> WA[WhatsApp Gateway<br/>Format +62 / Provider API]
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
│   │   │   │   ├── FinanceController.php   # Buku Kas Umum & Iuran Anggota
│   │   │   │   ├── FundingController.php
│   │   │   │   └── StructureController.php
│   │   │   ├── AuthController.php      # Login, Logout, Register
│   │   │   ├── NotificationController.php # Pusat Notifikasi Multi-Channel
│   │   │   └── PublicController.php    # Landing Page, Direktori UKM, Portal Oprec, Jadwal Sarpras
│   │   └── Middleware/
│   │       └── RoleMiddleware.php      # Proteksi akses berbasis peran
│   ├── Mail/                           # Mailable Classes (AppNotificationMail)
│   ├── Models/                         # Eloquent Models (Ukm, Facility, Booking, Finance, dll.)
│   └── Services/                       # Service Layer (WhatsAppNotificationService)
├── database/
│   ├── migrations/                     # Skema tabel basis data
│   └── seeders/                        # Data seeder UKM, Akun, Fasilitas, Kas, & Oprec
├── resources/
│   └── views/                          # Blade Templates UI
│       ├── admin/                      # Tampilan Dashboard Admin & Pimpinan
│       ├── components/                 # Komponen Blade (status-stepper, card, modal)
│       ├── dosen/                      # Tampilan Dashboard Dosen Pembina
│       ├── emails/                     # Template Email Transaksional HTML
│       ├── layouts/                    # Layout induk (dashboard & public)
│       ├── mahasiswa/                  # Tampilan Dashboard Pengurus UKM (Kas, Proker, Oprec)
│       └── public/                     # Tampilan Portal Publik (Direktori UKM & Oprec)
├── routes/
│   └── web.php                         # Definisi seluruh rute sistem
└── tests/
    └── Feature/                        # 91 Automated Feature Tests
```

---

## 🧪 Pengujian Otomatis & Kualitas Kode

Sistem dilengkapi dengan rangkaian pengujian fitur otomatis (*Feature Tests*) menggunakan PHPUnit 12 yang mencakup seluruh alur kerja kritis sistem.

### Menjalankan Test Suite
Untuk menjalankan seluruh 91 tes otomatis:
```bash
php artisan test
```

Untuk menjalankan tes modul tertentu (misalnya notifikasi multi-channel):
```bash
php artisan test tests/Feature/MultiChannelNotificationWorkflowTest.php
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
