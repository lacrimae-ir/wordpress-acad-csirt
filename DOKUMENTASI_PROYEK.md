# 📚 Dokumentasi Teknis & Panduan Sistem: ACAD-CSIRT WordPress Platform

**Academic Computer Security Incident Response Team (ACAD-CSIRT) Indonesia**  
*Portal Kolaborasi, Kesiapsiagaan, dan Tanggap Insiden Siber Lingkungan Perguruan Tinggi*

---

## 📑 Daftar Isi

1. [Ringkasan Eksekutif & Identitas Proyek](#1-ringkasan-eksekutif--identitas-proyek)
2. [Spesifikasi Lingkungan & Tech Stack](#2-spesifikasi-lingkungan--tech-stack)
3. [Struktur Repositori & File Proyek](#3-struktur-repositori--file-proyek)
4. [Arsitektur Tema & Komponen Inti](#4-arsitektur-tema--komponen-inti)
5. [Daftar Halaman & Template Khusus (Page Templates)](#5-daftar-halaman--template-khusus-page-templates)
6. [Modul Komponen Modular (`inc/`)](#6-modul-komponen-modular-inc)
7. [Fitur Unggulan Frontend](#7-fitur-unggulan-frontend)
8. [Backend & Pengolahan Formulir (`acadcsirt-form-handlers.php`)](#8-backend--pengolahan-formulir-acadcsirt-form-handlersphp)
9. [Optimasi Kinerja & SEO](#9-optimasi-kinerja--seo)
10. [Panduan Pengembangan Lokal (Laragon / XAMPP)](#10-panduan-pengembangan-lokal-laragon--xampp)
11. [Alur Distribusi & Deployment ke cPanel Production](#11-alur-distribusi--deployment-ke-cpanel-production)
12. [Daftar Skrip Otomasi & Helper Utility](#12-daftar-skrip-otomasi--helper-utility)
13. [Kredensial & Konfigurasi Standar](#13-kredensial--konfigurasi-standar)

---

## 1. Ringkasan Eksekutif & Identitas Proyek

Website **ACAD-CSIRT (Academic Computer Security Incident Response Team)** dirancang khusus sebagai platform terintegrasi untuk memperkuat koordinasi kesiapsiagaan, pertukaran informasi ancaman siber (*threat intelligence*), edukasi, dan penanganan insiden keamanan siber bagi seluruh perguruan tinggi dan institusi pendidikan tinggi di Indonesia.

- **Organisasi / Payung Asosiasi**: ACAD-CSIRT Indonesia (didukung jejaring perguruan tinggi nasional dan ADIGSI).
- **Tokoh Pengarah / Pembina**: Prof. Richardus Eko Indrajit.
- **Standar Operasional**: Mengacu pada format standar RFC 2350 (CSIRT Description).
- **Domain Resmi Produksi**: `https://acad-csirt.org/`
- **Lingkungan Lokal**: `http://localhost/inotek` atau `http://localhost/infoguard`
- **Email Koordinasi Resmi**: `info@acad-csirt.org`

---

## 2. Spesifikasi Lingkungan & Tech Stack

| Komponen | Spesifikasi / Teknologi | Catatan Kebutuhan |
| :--- | :--- | :--- |
| **CMS** | WordPress 6.x | Inti Content Management System |
| **Parent Theme** | Inotek IT Solution (ThemeForest) | Base layout & UI scaffolding |
| **Child Theme** | `inotek-child` | Seluruh kustomisasi tema, template, dan logika ACAD-CSIRT |
| **Bahasa Pemrograman** | PHP 8.1 / 8.2 / 8.3 | Minimum PHP 8.1 dengan ekstensi `gd`, `zip`, `intl`, `curl`, `pdo_mysql` |
| **Basis Data** | MySQL 8.0+ / MariaDB 10.4+ | Storage engine InnoDB, `utf8mb4_unicode_ci` |
| **Frontend Styling** | Custom Modular CSS (Vanilla + PostCSS) | `acadcsirt-home.css`, `acadcsirt-blog.css`, `acadcsirt-history.css` |
| **Frontend Scripting** | Vanilla JS + jQuery + GSAP ScrollTrigger | Ringan, bebas *overhead*, performa tinggi |
| **Vektor & Grafis** | SVG Interaktif | Peta konstelasi radar Indonesia (`hero_indonesia_constellation_map.svg`) |
| **Server Web** | Apache 2.4+ / Nginx | Wajib modul `mod_rewrite` aktif untuk permalink bersih |

---

## 3. Struktur Repositori & File Proyek

```text
├── inotek-child/                             # Folder Child Theme aktif (Pusat Pengembangan)
│   ├── assets/                               # Direktori aset statis
│   │   ├── css/
│   │   │   ├── acadcsirt-home.css            # Styling beranda, direktori, layanan, learning
│   │   │   ├── acadcsirt-blog.css            # Styling warta siber, arsip, detail pos
│   │   │   └── acadcsirt-history.css         # Styling linimasa sejarah interaktif
│   │   ├── js/
│   │   │   ├── acadcsirt-home.js             # Logika interaksi beranda & peta
│   │   │   ├── acadcsirt-lang.js             # Bilingual switcher engine (ID/EN)
│   │   │   ├── acadcsirt-antibot.js          # Proteksi form anti-bot human-check
│   │   │   ├── acadcsirt-device-detect.js    # Adaptive UI (deteksi device & Dark Mode)
│   │   │   ├── acadcsirt-ui-fingerprint.js   # Client auto-correction engine
│   │   │   ├── acadcsirt-blog.js             # Logika interaktif artikel & riset
│   │   │   └── acadcsirt-history.js          # Navigasi linimasa & slider sejarah
│   │   └── images/                           # Logo kampus, SVG peta, & media bawaan
│   ├── inc/                                  # Komponen modular PHP
│   │   ├── acadcsirt-form-handlers.php       # AJAX handler formulir, CPT, anti-bot, email
│   │   ├── acadcsirt-head-engine.php         # Script awal inisialisasi tema di <head>
│   │   ├── acadcsirt-skeleton-loader.php     # Sistem preloader skeleton anti-stuck
│   │   ├── island-navbar.php                 # Floating Dynamic Island Navbar
│   │   ├── services-megamenu.php             # Mega menu dropdown untuk 4 pilar layanan
│   │   ├── acadcsirt-footer.php              # Footer komprehensif RFC 2350
│   │   ├── why-campus-csirt.php              # Komponen showcase urgensi & strategi CSIRT kampus
│   │   ├── join-now-modal.php                # Modal pendaftaran keanggotaan universitas
│   │   └── learning-modal.php                # Modal silabus & registrasi Learn ACAD-CSIRT
│   ├── front-page.php                        # Template Beranda utama ACAD-CSIRT
│   ├── template-services.php                 # Template Halaman 4 Pilar Layanan Unggulan
│   ├── template-directory.php                # Template Direktori Jejaring CSIRT Kampus
│   ├── template-incident-report.php          # Template Formulir Lapor Insiden Siber
│   ├── template-learning.php                 # Template Platform Learn ACAD-CSIRT
│   ├── template-leadership.php               # Template Sambutan Pimpinan & Dokumen Acuan
│   ├── template-history.php                  # Template Linimasa Sejarah ACAD-CSIRT
│   ├── template-research.php                 # Template Portal Riset Keamanan Siber
│   ├── home.php                              # Template Indeks Berita & Warta Siber
│   ├── single.php                            # Template Halaman Detail Artikel Berita
│   ├── archive.php                           # Template Arsip Kategori/Tag Berita
│   ├── search.php                            # Template Hasil Pencarian
│   ├── functions.php                         # Hook utama WordPress, enqueues, dan router
│   ├── style.css                             # Deklarasi CSS child theme & variabel brand
│   └── screenshot.png                        # Preview tampilan child theme di dashboard
│
├── cpanel-deployment/                        # Paket Bundel Siap Deploy ke Server Hosting
│   ├── inotek.zip                            # Master parent theme Inotek
│   ├── inotek-child.zip                      # Master child theme terkompresi mutakhir
│   ├── inotek-toolkit.zip                    # Plugin inti pendukung Inotek
│   ├── inotek_database_export.sql            # Dump database MySQL siap pakai
│   ├── cpanel_migration_helper.php           # Script otomatis update URL & serialized data
│   └── PANDUAN_DEPLOY_CPANEL.md              # Panduan teknis rilis cPanel langkah demi langkah
│
├── required-plugins/                         # Berkas installer plugin wajib
│   └── inotek-toolkit.zip
│
├── demo-data/                                # Berkas demo bawaan tema Inotek
├── sync_files.py                             # Skrip sinkronisasi otomatis lokal <-> repo
├── start_inotek_local.bat                    # Script otomatis start web server lokal
├── stop_inotek_local.bat                     # Script otomatis stop web server lokal
└── README.md                                 # Ringkasan cepat proyek repositori
```

---

## 4. Arsitektur Tema & Komponen Inti

### 4.1. Pola Hubungan Parent & Child Theme
- **Parent Theme (`inotek`)**: Menyediakan kerangka dasar tema komersial ThemeVally.
- **Child Theme (`inotek-child`)**: Mengambil alih (*override*) seluruh tampilan utama portal melalui template khusus, stylesheet mandiri, dan menonaktifkan fitur parent theme yang tidak diperlukan.

### 4.2. Dequeue Performa Aset Berat
Pada [`functions.php`](file:///c:/Users/bunga/Downloads/themeforest-93W52bdh-inotek-it-solution-wordpress-theme/inotek-it-solution-wordpress-theme/inotek-child/functions.php#L89-L126), child theme melakukan *deregister* dan *dequeue* otomatis terhadap script berat bawaan tema induk yang tidak relevan:
- **Three.js WebGL (~600 KB)**: Dihapus untuk mencegah konsumsi GPU berlebih.
- **Lenis Scroll-hijacking**: Dihapus untuk mengembalikan *native scrolling* yang responsif.
- **Vendor Sliders yang tidak terpakai**: Owl Carousel, Swiper, Isotope, Fancybox, Vanilla Tilt.

### 4.3. Isolasi Header Footer Elementor (HFE)
Untuk memastikan desain responsif ACAD-CSIRT tetap presisi dan bebas galat CSS Elementor:
- Template Header dan Footer Elementor dinonaktifkan pada halaman-halaman utama portal melalui filter `enable_hfe_render_header` dan `enable_hfe_render_footer`.
- Tampilan navigasi digantikan oleh `inc/island-navbar.php` dan bagian bawah oleh `inc/acadcsirt-footer.php`.

---

## 5. Daftar Halaman & Template Khusus (Page Templates)

### 5.1. Beranda Utama (`front-page.php`)
- **Peta Konstelasi Siber Indonesia**: Menampilkan peta SVG kepulauan Indonesia (`hero_indonesia_constellation_map.svg`) dengan efek radar dan node universitas terafiliasi.
- **Statistik & Metrik Siber**: Data agregat penanganan insiden, perguruan tinggi anggota, dan advisori keamanan siber.
- **4 Pilar Utama**: Preview ringkas ASOC, Koordinasi & Respons, Advisori Siber, dan Penilaian Keamanan.
- **Jejaring Kampus**: Menampilkan logo-logo institusi anggota terkemuka (UI, ITB, UGM, UMY, Maranatha, Unram, dll.).
- **Banner Acara Mendatang (Upcoming Event)**: Menyorot agenda resmi akbar terdekat (*MUNAS III ACAD CSIRT 2026 Jakarta*, 30 November 2026 di Mabes TNI Cilangkap) dengan date badge interaktif dan modal detail lengkap.
- **Warta & Artikel Terkini**: Postingan warta siber dan dokumentasi kegiatan (termasuk *Partisipasi ACAD-CSIRT dalam Munas APTIKOM 2026*, Indosat Gathering, MoU BSSN Infoguard, dan edukasi keamanan siber) dengan pembaca layar penuh (*fullscreen reader*).
- **Call-to-Action Pendaftaran**: Bagian pendaftaran jejaring kampus secara langsung.

### 5.2. Layanan & 4 Pilar CSIRT (`/#services` & `template-services.php`)
- **Navigasi Utama & Redirect (HTTP 301)**:
  - Setiap akses ke `/service`, `/service/`, `/layanan`, `/layanan/`, atau legacy Page ID 974 secara otomatis diarahkan (*301 Permanent Redirect*) ke seksi 4 Pilar di beranda utama (`https://acad-csirt.org/#services`).
  - Menu navigasi WordPress (`wp_nav_menu_objects`) secara otomatis menulis ulang link menu legacy `service` menjadi `/#services`.
  - Seksi 4 Pilar Beranda dilengkapi `scroll-margin-top: 100px` dan ScrollSpy navbar dinamis dengan *pill* aktif "Services" / "Layanan".
- **Detail Rinci 4 Pilar (`template-services.php`)**:
  - Dapat diakses melalui tombol *Discover More* di beranda (`/services/?view=detail`).
  - Menjabarkan detail 4 pilar utama layanan berstandar CSIRT akademik:
    1. **ASOC (Academic Security Operations Center)**: Monitoring lalu lintas siber, deteksi anomali 24/7, dan sensor honeynet.
    2. **Coordinating & Incident Response**: Penanganan tanggap darurat, isolasi subnet, mediasi insiden antar-kampus, dan koordinasi BSSN.
    3. **Advisories & Threat Intelligence**: Peringatan dini kerentanan (CVE), threat feed MISP, buletin zero-day, dan SOP keamanan.
    4. **Security Assessment & Auditing**: Uji penetrasi (Pen-test), audit keamanan sistem informasi kampus, dan evaluasi kepatuhan.
  - Dilengkapi sistem *Interactive Expandable Accordion Stack* untuk eksplorasi rincian SLA, spesifikasi, dan alur kerja tiap pilar.

### 5.3. Direktori Jejaring Kampus (`template-directory.php`)
- Slug URL: `/direktori-kampus`
- Menampilkan direktori universitas di Indonesia yang telah memiliki CSIRT internal maupun yang tergabung dalam jejaring ACAD-CSIRT.
- Dilengkapi filter pencarian cepat, pengelompokan berdasarkan provinsi/wilayah, serta status keaktifan tim.

### 5.4. Formulir Pelaporan Insiden Siber (`template-incident-report.php`)
- Slug URL: `/lapor-insiden`
- Formulir khusus penanganan insiden keamanan kampus berstandar operasional:
  - **Tingkat Urgensi**: Kritis (Critical), Tinggi (High), Sedang (Medium), Rendah (Low).
  - **Kategori Insiden**: Ransomware, Web Defacement, Kebocoran Data (Data Breach), DDoS, Phishing/Social Engineering, Malware/Unauthorized Access.
  - **Informasi Aset Terdampak**: URL target, alamat IP, waktu terdeteksi, deskripsi kronologi.
  - **Kontak Resmi Pelapor**: Identitas pimpinan IT / personil CSIRT universitas pelapor.
- Terhubung langsung ke handler AJAX dengan sistem tiket otomatis.

### 5.5. Platform Belajar Kampus (`template-learning.php`)
- Slug URL: `/learning` atau `/learn` (mewakili subdomain `https://learn.acad-csirt.org/`).
- Menampilkan modul pelatihan siber untuk dosen, mahasiswa, dan staf teknis IT kampus:
  - Fundamental Cyber Hygiene & Security Awareness.
  - Incident Handling & Digital Forensics untuk Tim IT Kampus.
  - Web Application Security & Secure Coding.
  - Virtual Cyber Range & Simulasi Pertahanan Siber.
- Terintegrasi dengan modal pendaftaran silabus (`inc/learning-modal.php`).

### 5.6. Linimasa Sejarah ACAD-CSIRT (`template-history.php`)
- Slug URL: `/sejarah`
- Menampilkan sejarah perjalanan pembentukan ACAD-CSIRT dari inisiasi awal 2017, deklarasi nasional, pendirian jejaring, hingga agenda transformasi 2026+.

### 5.7. Kepemimpinan & Dokumen Acuan (`template-leadership.php`)
- Sambutan dan visi kebijakan dari Prof. Richardus Eko Indrajit.
- Akses dan referensi dokumen standar operasional CSIRT (RFC 2350, Kode Etik Penanganan Insiden, Panduan Koordinasi Kerentanan).

### 5.8. Portal Riset & Publikasi (`template-research.php`)
- Slug URL: `/riset`
- Publikasi hasil kajian keamanan siber perguruan tinggi, whitepaper, dan analisis insiden tematik.

---

## 6. Modul Komponen Modular (`inc/`)

1. **`island-navbar.php` (Dynamic Island Navbar)**
   - Desain mengambang (*floating pill bar*) dengan efek kaca transparan (*glassmorphism*).
   - Indikator menu aktif otomatis, tombol toggle tema (Dark/Light), tombol bilingual (ID/EN), tombol Lapor Insiden, serta drawer menu responsif di layar ponsel.
2. **`services-megamenu.php` (Mega Menu Layanan)**
   - Menu dropdown kaya visual untuk navigasi instan ke sub-kategori 4 pilar layanan CSIRT.
3. **`acadcsirt-footer.php` (Footer Resmi)**
   - Format footer profesional dengan logo ACAD-CSIRT, ringkasan RFC 2350, navigasi cepat, tautan direktori kampus, kontak darurat (*emergency contact*), dan hak cipta.
4. **`join-now-modal.php` (Modal Pendaftaran Jejaring)**
   - Tombol mengambang (*floating badge*) di pojok layar + modal formulir pendaftaran kampus secara instan tanpa perlu reload halaman.
5. **`learning-modal.php` (Modal Silabus Edukasi)**
   - Modal interaktif untuk pendaftaran program pelatihan dan download silabus Learn ACAD-CSIRT.
6. **`acadcsirt-form-handlers.php` (Mesin Pemroses Formulir)**
   - Backend controller terpusat untuk seluruh formulir submission (Membership & Incident Report).
7. **why-campus-csirt.php (Komponen Rationale Urgensi CSIRT Kampus)**
   - Blok editorial bilingual (ID/EN) yang memaparkan alasan strategis pembentukan CSIRT perguruan tinggi selaras regulasi BSSN No. 10/2020 dan RFC 2350, lengkap dengan judul terpusat (center-aligned).
8. **`acadcsirt-head-engine.php` & `acadcsirt-skeleton-loader.php`**
   - Inisialisasi awal tema di bagian `<head>` untuk mencegah *Flash of Unstyled Content* (FOUC) dan skeleton preloader cerdas yang tidak memblokir render browser.

---

## 7. Fitur Unggulan Frontend

### 7.1. Dynamic Client-Side Bilingual Engine (`acadcsirt-lang.js`)
- Sistem alih bahasa instan (Bahasa Indonesia & English) tanpa ketergantungan pada plugin berat seperti WPML atau Polylang.
- Menggunakan dictionary JSON terstruktur untuk mentranslasikan teks antarmuka, heading, tombol, dan form label secara seketika (*zero page refresh*).
- Status bahasa tersimpan di `localStorage` peramban pengunjung.

### 7.2. Zero-Flicker Dark/Light Adaptive UI (`acadcsirt-device-detect.js`)
- Mendukung mode gelap (*Dark Mode*) dan terang (*Light Mode*) dengan transisi warna harmonis berbasis CSS Custom Properties (`--theme-color`, `--dark-color`, dll.).
- Memeriksa preferensi sistem pengguna (`prefers-color-scheme`) secara otomatis dan memungkinkan peralihan manual pengguna dengan memori sesi lokal.

### 7.3. Anti-Bot Behavioral Engine Tanpa CAPTCHA Rumit (`acadcsirt-antibot.js`)
- Menjaga kenyamanan pengguna tanpa CAPTCHA gambar yang menjengkelkan.
- Bekerja secara pasif di latar belakang melalui:
  1. **Honeypot field**: Input tersembunyi yang hanya diisi oleh bot perayap otomatis.
  2. **Timing verification**: Mengukur waktu interaksi pengguna (penyerahan < 4 detik ditolak karena indikasi bot).
  3. **Client-side salt hash**: Pembuatan token dinamis yang diverifikasi oleh backend PHP.

---

## 8. Backend & Pengolahan Formulir (`acadcsirt-form-handlers.php`)

### 8.1. Alur Kerja Submission Formulir

```mermaid
sequenceDiagram
    autonumber
    actor User as Pengunjung / Kampus
    participant Browser as Frontend JS (AJAX)
    participant AntiBot as acadcsirt-antibot.js
    participant Server as WordPress Handler (PHP)
    participant DB as Basis Data (CPT)
    participant Mail as Server Email (wp_mail)

    User->>Browser: Mengisi Formulir (Membership / Lapor Insiden)
    Browser->>AntiBot: Meminta Validasi Waktu & Generate Token
    AntiBot-->>Browser: Token & Behavioral Payload
    Browser->>Server: Kirim AJAX POST (Nonce + AntiBot Token + Data Form)
    Server->>Server: Verifikasi Nonce & Validasi Anti-Bot Token
    Server->>Server: Sanitasi Input (sanitize_text_field, sanitize_email)
    Server->>DB: Buat Post Baru CPT 'acad_submission' (Simpan Data & Tiket)
    Server->>Mail: Kirim Email Notifikasi HTML ke info@acad-csirt.org
    Server-->>Browser: Respon JSON {success: true, ticket_id: "ACAD-..."}
    Browser->>User: Tampilkan Modal Konfirmasi Sukses & Nomor Tiket
```

### 8.2. Custom Post Type: `acad_submission`
- Setiap pengajuan formulir tidak hanya dikirim lewat email, tetapi **disimpan permanen di database WordPress** agar tidak pernah hilang.
- Menu dashboard: **WP-Admin > Form Submissions**.
- Kolom tabel admin menampilkan:
  - *Submission Title / Ticket ID*
  - *Type* (🚨 Lapor Insiden / 🤝 Membership)
  - *Organization / University*
  - *Contact Person & Email*
  - *Severity / Category*
  - *Date Submitted*
- Detail submission dilengkapi *Meta Box* rapi yang menampilkan seluruh data kronologi insiden atau spesifikasi pendaftaran kampus.

---

## 9. Optimasi Kinerja & SEO

### 9.1. Redirection Otomatis (301 Permanent Redirects)
Untuk mencegah link mati (*broken link*) dan membersihkan jejak halaman demo bawaan tema:
- URL `/contact` atau `/contact-us` diarahkan langsung ke `#registration-form`.
- URL `/about` diarahkan ke seksi Profil Beranda.
- URL `/gallery` diarahkan ke seksi Dokumentasi Kegiatan.
- Seluruh taksonomi dan tipe pos demo yang tidak terpakai (`project-category`, `service-category`, `product`, `cart`, `checkout`) otomatis mengembalikan status `404 Not Found` resmi agar tidak terindeks oleh mesin pencari Google.

### 9.2. Metadata Open Graph & Social Cards
- Dilengkapi berkas gambar thumbnail resmi: `og-acadcsirt-logo.jpg` dan `og-default.jpg`.
- Mendukung pratinjau tautan (*link preview*) yang elegan saat dibagikan ke WhatsApp, Telegram, LinkedIn, dan Twitter/X.

---

## 10. Panduan Pengembangan Lokal (Laragon / XAMPP)

### Prasyarat
- **Laragon** (disarankan) atau **XAMPP** dengan PHP 8.1+ dan MySQL 8.0+.
- Path lokal Laragon standar: `C:\laragon\www\inotek\`

### Langkah Memulai Server Lokal:
1. Jalankan script batch yang tersedia di root folder:
   - **Start**: Dobel klik [`start_inotek_local.bat`](file:///c:/Users/bunga/Downloads/themeforest-93W52bdh-inotek-it-solution-wordpress-theme/inotek-it-solution-wordpress-theme/start_inotek_local.bat)
   - **Stop**: Dobel klik [`stop_inotek_local.bat`](file:///c:/Users/bunga/Downloads/themeforest-93W52bdh-inotek-it-solution-wordpress-theme/inotek-it-solution-wordpress-theme/stop_inotek_local.bat)
2. Impor basis data lokal:
   ```bash
   mysql -u root -p inotek_db < inotek_database_export.sql
   ```
3. Buka browser: `http://localhost/inotek/`

### Sinkronisasi File Otomatis (`sync_files.py`):
Jika Anda melakukan perubahan kode di folder repositori ini dan ingin langsung menyinkronkannya ke folder instalasi web server Laragon serta paket zip cPanel:
```bash
python sync_files.py
```
Skrip ini akan secara otomatis menyalin semua file template, styling CSS, skrip JS, dan komponen `inc/` yang diperbarui ke folder Laragon secara instan.

---

## 11. Alur Distribusi & Deployment ke cPanel Production

Seluruh berkas siap produksi dikelompokkan di dalam folder [`cpanel-deployment/`](file:///c:/Users/bunga/Downloads/themeforest-93W52bdh-inotek-it-solution-wordpress-theme/inotek-it-solution-wordpress-theme/cpanel-deployment).

### Langkah Ringkas Deployment:
1. **Pasang WordPress Bersih**: Install WordPress via Softaculous di cPanel pada domain target (misal: `https://acad-csirt.org/`).
2. **Unggah Tema**:
   - Unggah dan aktifkan `cpanel-deployment/inotek.zip` (Parent Theme).
   - Unggah dan aktifkan `cpanel-deployment/inotek-child.zip` (Child Theme).
3. **Unggah Plugin**: Unggah dan aktifkan `cpanel-deployment/inotek-toolkit.zip`.
4. **Unggah Berkas Media**: Ekstrak `cpanel-deployment/uploads.zip` ke `wp-content/uploads/` via File Manager cPanel.
5. **Impor Basis Data**: Masuk ke phpMyAdmin cPanel, bersihkan tabel lama, dan impor `cpanel-deployment/inotek_database_export.sql`.
6. **Migrasi URL Domain**: Jalankan `cpanel-deployment/cpanel_migration_helper.php` di browser untuk memastikan seluruh data Elementor dan konfigurasi URL tersinkronisasi sempurna tanpa galat data serial.

*(Panduan langkah demi langkah yang sangat mendalam dapat dibaca pada [`PANDUAN_DEPLOY_CPANEL.md`](file:///c:/Users/bunga/Downloads/themeforest-93W52bdh-inotek-it-solution-wordpress-theme/inotek-it-solution-wordpress-theme/PANDUAN_DEPLOY_CPANEL.md)).*

---

## 12. Daftar Skrip Otomasi & Helper Utility

Di dalam repositori ini tersedia sejumlah skrip pembantu (*helper utility scripts*) berbasis Python untuk mempermudah pemeliharaan sistem:

| Nama Berkas Skrip | Bahasa | Fungsi Utama |
| :--- | :---: | :--- |
| `sync_files.py` | Python | Sinkronisasi dua arah berkas tema antara workspace, Laragon, dan cPanel |
| `build_hero_constellation_map.py` | Python | Generator pembuatan peta SVG konstelasi radar Indonesia |
| `update_bilingual_news.py` | Python | Pembaruan artikel warta siber dengan terjemahan bilingual otomatis |
| `patch_all_news.py` | Python | Perbaikan format metadata dan struktur berita siber |
| `align_navbars.py` | Python | Standardisasi dan penyelarasan navigasi di seluruh berkas template |
| `diagnose_media.py` | Python | Diagnostik keterkaitan berkas gambar media uploads dan database |
| `cpanel_migration_helper.php` | PHP | Migrasi serialized URL database dari localhost ke live domain cPanel |

---

## 13. Kredensial & Konfigurasi Standar

### Kredensial Lingkungan Lokal (Pengembangan):
- **URL Admin**: `http://localhost/inotek/wp-admin`
- **Username Default**: `admin`
- **Password Default**: `InotekAdmin2026!`

### Email Sistem & Notifikasi:
- **Email Administrator / Notifikasi Formulir**: `info@acad-csirt.org`
- **Sender Default**: `ACAD-CSIRT Security Operations Center`

---

*Dokumentasi ini disusun sebagai standar operasional dan referensi teknis pengembang untuk pemeliharaan portal resmi **ACAD-CSIRT Indonesia**.*
