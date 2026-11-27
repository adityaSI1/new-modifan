# Indonesia Neuroscience Institute (INI) - Web Portal & Member Management System

Portal resmi berbasis web untuk **Indonesia Neuroscience Institute (INI)** yang mengintegrasikan profil organisasi, publikasi ilmiah neurosains, sistem keanggotaan profesi dokter/peneliti saraf, penerbitan sertifikat & KTA digital dengan QR Code, LMS pelatihan kedokteran, serta payment gateway terpadu.

---

## 📌 Daftar Isi
- [Gambaran Umum](#-gambaran-umum)
- [Teknologi & Arsitektur](#-teknologi--arsitektur)
- [Fitur Utama](#-fitur-utama)
- [Struktur Direktori](#-struktur-direktori)
- [Akun Pengujian (Default Accounts)](#-akun-pengujian-default-accounts)
- [Kebutuhan Sistem (Prerequisites)](#-kebutuhan-sistem-prerequisites)
- [Panduan Instalasi Lokal](#-panduan-instalasi-lokal)
- [Konfigurasi Database & Layanan](#-konfigurasi-database--layanan)
- [Keamanan](#-keamanan)
- [Lisensi](#-lisensi)

---

## 🔬 Gambaran Umum

Indonesia Neuroscience Institute (INI) adalah asosiasi dan lembaga riset neurosains di Indonesia yang mewadahi dokter spesialis saraf, dokter spesialis bedah saraf, akademisi, serta peneliti ilmiah. Portal ini dirancang untuk:
1. Menyajikan publikasi, riset, dan agenda ilmiah berskala nasional maupun internasional.
2. Mengelola proses pendaftaran, verifikasi berkas profesi, hingga persetujuan keanggotaan berjenjang (*Professional, Student, Associate, International*).
3. Menerbitkan **Kartu Tanda Anggota (KTA) Digital** dan **e-Sertifikat** dengan QR Code terenkripsi yang dapat diverifikasi keasliannya secara publik.
4. Menyediakan modul edukasi berkelanjutan (CME / LMS) bagi anggota resmi.
5. Mendukung sistem iuran dan donasi keanggotaan terintegrasi payment gateway (Midtrans).

---

## 🛠 Teknologi & Arsitektur

* **Backend**: PHP 8.x (Native PSR-4 MVC Architecture)
* **Database**: MySQL / MariaDB via PDO (Prepared Statements)
* **Frontend**: Vanilla HTML5, CSS3 kustom (BEM & utility classes), Modern JavaScript (ES6+)
* **Editor WYSIWYG**: TinyMCE
* **Payment Gateway**: Midtrans Snap API & Webhook (QRIS, Virtual Account, Kartu Kredit)
* **Mailing Service**: SMTP Mailer Service (PHPMailer compatible)
* **Security**: Token CSRF, BCrypt Password Hashing, Session Security (`HttpOnly`, `SameSite`), XSS sanitization, PDO parameterized queries.
* **Multilingual**: Dukungan dwibahasa (Bahasa Indonesia & English) via `includes/lang.php`.

---

## ✨ Fitur Utama

### 1. Front-End Publik (Landing & Info Ilmiah)
* **Beranda Interaktif**: Hero section interaktif, statistik keanggotaan, sorotan riset, dan mitra institusi (RSCM, FKUI, BRIN, Kemenkes, dsb.).
* **Tentang INI**: Visi, misi, sejarah, struktur komite, dan bidang fokus neurosains.
* **Kepemimpinan (Leadership)**: Profil dewan pengurus, dewan pakar, dan penasihat ilmiah.
* **Sains & Edukasi**: Arsip jurnal, artikel klinis, ringkasan riset, dan materi edukasi saraf.
* **Agenda & Konferensi**: Jadwal symposium, workshop klinis, webinar ber-SKP, dan formulir registrasi kegiatan.
* **Berita & Media**: Siaran pers, liputan kegiatan ilmiah, dan galeri media dokumentasi.
* **Verifikasi Publik (Verify System)**: Halaman verifikasi keaslian KTA dan e-Sertifikat melalui kode unik / pemindaian QR Code.

### 2. Portal Anggota (Member Area - `/member/`)
* **Dashboard Anggota**: Ringkasan status keaktifan keanggotaan, masa berlaku, dan pemberitahuan penting.
* **Kartu Tanda Anggota (KTA) Digital**: Tampilan kartu resmi ber-QR Code dengan opsi unduh PDF/Gambar.
* **Modul Sertifikat**: Daftar e-sertifikat kegiatan/CME yang diikuti, lengkap dengan fitur pratinjau dan cetak.
* **Learning Management System (LMS / Courses)**: Akses materi kursus ilmiah, modul video pembelajaran, dan unduh transkrip nilai.
* **Surat Resmi (Official Letters)**: Akses surat keputusan (SK), surat rekomendasi, dan surat keterangan aktif organisasi.
* **Direktori Anggota**: Pencarian rekan sejawat sesama anggota berdasarkan spesialisasi dan institusi.
* **Riwayat Pembayaran**: Riwayat invoice, pembayaran iuran tahunan, dan unduh kuitansi resmi.

### 3. Alur Pendaftaran & Verifikasi Anggota
1. **Registrasi Akun**: Calon anggota memilih tipe keanggotaan (*Professional, Student, Associate, International*).
2. **Kelengkapan Profil**: Pengisian nomor STR/SIP dokter, asal institusi/universitas, dan unggah berkas pendukung.
3. **Verifikasi Sekretariat**: Pemeriksaan keabsahan dokumen oleh tim verifikator sekretariat pusat.
4. **Pembayaran & Approval**: Pembayaran iuran anggota dan penerbitan nomor registrasi anggota INI resmi.

### 4. Panel Administrasi (Admin & Sekretariat - `/admin/`)
* **Manajemen Konten (CMS)**: Kelola artikel berita, jurnal, halaman statis, menu navigasi, dan galeri media.
* **Verifikasi Keanggotaan**: Antrean persetujuan/penolakan calon anggota beserta catatan verifikasi.
* **Penerbitan Surat & Sertifikat**: Generator penomoran otomatis surat resmi dan sertifikat ber-QR Code.
* **Manajemen LMS**: Pembuatan silabus kursus, unggah modul materi, dan pengaturan kuis/kelulusan.
* **Manajemen Event**: Publikasi jadwal kegiatan ilmiah, kuota peserta, dan rekap pendaftar.
* **Transaksi & Keuangan**: Monitoring status pembayaran Midtrans (Settlement, Pending, Expired).
* **Manajemen Pengguna (RBAC)**: Pengaturan hak akses peran (*Super Admin, Sekretaris, Anggota, Publik*).

---

## 📂 Struktur Direktori

```text
ini-sf/
├── admin/                     # Dashboard & modul panel administrasi (Admin & Sekretariat)
│   ├── index.php              # Dashboard utama admin
│   ├── articles.php           # Kelola artikel & berita
│   ├── categories.php         # Kategori publikasi & konten
│   ├── certificates.php       # Penerbitan sertifikat
│   ├── courses.php            # Manajemen materi kursus / LMS
│   ├── events.php             # Manajemen event & seminar
│   ├── letters.php            # Penerbitan surat resmi (SK/Rekomendasi)
│   ├── media.php              # Media library (gambar/dokumen)
│   ├── memberships.php        # Verifikasi & data keanggotaan
│   ├── menus.php              # Pengaturan menu navigasi
│   ├── payments.php           # Log transaksi & pembayaran
│   ├── settings.php           # Pengaturan umum sistem
│   └── users.php              # Manajemen akun & hak akses
│
├── api/                       # Endpoint integrasi API & Webhook
│   ├── midtrans-snap-token.php
│   ├── midtrans-webhook.php
│   └── notifications.php
│
├── app/                       # Arsitektur Aplikasi Utama (MVC)
│   ├── Controllers/           # Controller routing & bisnis logika
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   ├── EventController.php
│   │   ├── HomeController.php
│   │   ├── MemberController.php
│   │   ├── NewsController.php
│   │   ├── PaymentController.php
│   │   └── VerifyController.php
│   ├── Core/                  # Base Controller, Model, dan Database bootstrap
│   ├── Models/                # Entitas data (User, Member, Certificate, Course, Event, dsb.)
│   ├── Services/              # Layanan eksternal (MidtransService, MailService, SeoHelper)
│   ├── Views/                 # Template antarmuka (Auth, Landing pages, Member views)
│   └── bootstrap.php          # PSR-4 Autoloader & inisialisasi sesi
│
├── assets/                    # Asset statis frontend
│   ├── css/                   # Style sheet (style.css, admin.css, member.css, edx-lms.css)
│   ├── js/                    # Skrip JavaScript interaktif
│   └── images/                # Logo, avatar, ilustrasi, banner, dan logo mitra
│
├── includes/                  # Konfigurasi sistem & utilitas global
│   ├── config.php             # Koneksi database, base URL, dan konstanta global
│   ├── db_auto.php            # Helper auto-repair database
│   ├── header.php             # Header global publik
│   ├── footer.php             # Footer global publik
│   └── lang.php               # Modul translasi dwibahasa (ID/EN)
│
├── member/                    # Portal khusus anggota aktif
│   ├── index.php              # Dashboard anggota
│   ├── kta-download.php       # Generator unduh KTA digital
│   ├── certificates.php       # Daftar e-sertifikat anggota
│   ├── courses.php            # LMS kursus kedokteran
│   ├── directory.php          # Direktori pencarian anggota
│   ├── letters.php            # Surat resmi anggota
│   └── payments.php           # Riwayat iuran & kuitansi
│
├── uploads/                   # Direktori berkas dinamis (avatar, dokumen, kartu, sertifikat)
├── database.sql               # Skrip skema database & data awal (seeds)
├── .gitignore                 # Konfigurasi proteksi berkas sensitif dari Git
└── README.md                  # Dokumentasi resmi project
```

---

## 👤 Akun Pengujian (Default Accounts)

Sistem telah dilengkapi dengan 4 aktor peran pengujian bawaan di file `database.sql`:

| No | Peran / Aktor | Nama Akun | Email Login | Kata Sandi | Lingkup Akses |
|---|---|---|---|---|---|
| 1 | **Super Administrator** | Administrator INI | `admin@ini.or.id` | `admin123` | Akses penuh seluruh master data, pengaturan sistem, dan modul admin di `/admin/`. |
| 2 | **Sekretaris** | Sekretaris INI (dr. Farhan Malik) | `sekretaris@ini.or.id` | `sekretaris123` | Verifikasi berkas anggota, penerbitan sertifikat/surat, dan kelola artikel. |
| 3 | **Anggota Resmi (Member)** | Dr. Sari Wulandari, Sp.N | `sari.wulandari@ini.or.id` | `member123` | Akses penuh portal anggota di `/member/`, KTA digital, sertifikat, dan kursus LMS. |
| 4 | **Pengguna Publik (Non-Member)** | Budi Santoso, S.Ked | `budi.santoso@gmail.com` | `user123` | Alur pendaftaran keanggotaan baru, kelengkapan berkas, dan pembayaran biaya pendaftaran. |

> **Catatan Autentikasi**: Halaman login utama dapat diakses melalui `http://localhost/ini-sf/login.php`. Sistem akan secara otomatis mengarahkan peran Admin/Sekretaris ke `/admin/` dan Member ke `/member/`.

---

## ⚙ Kebutuhan Sistem (Prerequisites)

* **Web Server**: Apache 2.4+ (dengan modul `mod_rewrite` aktif) atau Nginx
* **PHP**: Versi **7.4**, **8.0**, **8.1**, atau **8.2+**
* **Ekstensi PHP Wajib**:
  * `pdo_mysql`
  * `mbstring`
  * `curl`
  * `openssl`
  * `gd` (untuk manipulasi avatar / render gambar KTA & sertifikat)
  * `json`
* **Database**: MySQL 5.7+ atau MariaDB 10.3+

---

## 🚀 Panduan Instalasi Lokal

### 1. Clone Repositori
Clone project ke dalam direktori web server (contoh pada XAMPP di `htdocs`):
```bash
cd C:\xampp\htdocs
git clone https://github.com/mnurwegiono/ini-sf.git
```

### 2. Impor Database
1. Buka antarmuka manajemen database seperti **phpMyAdmin** (`http://localhost/phpmyadmin`) atau MySQL CLI.
2. Buat database baru bernama `ini_website` (atau `cufgloip_iniwebsite`).
3. Impor file skrip database yang telah disediakan:
   ```bash
   mysql -u root -p ini_website < C:\xampp\htdocs\ini-sf\database.sql
   ```

### 3. Konfigurasi Koneksi Database
Buka file `includes/config.php` dan sesuaikan kredensial database lokal Anda:
```php
// includes/config.php (Baris 43-46)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Sesuaikan dengan user MySQL lokal Anda
define('DB_PASS', '');              // Password MySQL Anda (kosong jika default XAMPP)
define('DB_NAME', 'ini_website');   // Nama database yang diimpor
```

### 4. Konfigurasi Base URL (Otomatis)
Aplikasi telah dilengkapi deteksi path otomatis di `includes/config.php`. Apabila project diletakkan di subfolder `http://localhost/ini-sf/`, `BASE_URL` akan menyesuaikan secara dinamis.

### 5. Jalankan Web Server
Pastikan modul **Apache** dan **MySQL** pada control panel XAMPP berstatus aktif (Running). Akses project di browser melalui:
```text
http://localhost/ini-sf/
```

---

## 🔐 Keamanan

* **Proteksi Kredensial Git**: Kredensial server cPanel FTP ([.vscode/sftp.json](.vscode/sftp.json)), file konfigurasi environment (`.env`), folder dependensi (`node_modules`), dan file pengujian sementara telah dimasukkan ke `.gitignore`.
* **Parameterize SQL**: Seluruh interaksi database pada model menggunakan PDO Prepared Statements untuk mencegah *SQL Injection*.
* **CSRF Token Validation**: Formulir otentikasi login, registrasi, dan perubahan data anggota memvalidasi token CSRF per-sesi.
* **Password Hashing**: Kata sandi disimpan menggunakan fungsi `password_hash()` standar industri dengan algoritma BCrypt.

---

## 📄 Lisensi

Hak Cipta © 2026 **Indonesia Neuroscience Institute (INI)**. Seluruh hak cipta dilindungi undang-undang.
Project ini dikembangkan untuk kebutuhan operasional resmi portal riset dan keanggotaan institusi.
