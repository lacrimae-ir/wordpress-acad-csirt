# ACAD-CSIRT – Academic Computer Security Incident Response Team
### WordPress Platform & Deployment Package

Repository ini berisi kode sumber lengkap, tema kustom (*Child Theme*), plugin inti, ekspor basis data (*database SQL*), dan berkas persiapan produksi untuk situs resmi **ACAD-CSIRT (Academic Computer Security Incident Response Team)** berbasis tema WordPress **Inotek**.

---

## 📌 Ringkasan Proyek

Website ACAD-CSIRT dirancang sebagai pusat kolaborasi kesiapsiagaan dan penanganan insiden keamanan siber di lingkungan perguruan tinggi dan institusi akademik di Indonesia.

- **URL Lokal**: `http://localhost/inotek`
- **Frontend Utama**: Beranda interaktif dengan *hero section*, identitas CSIRT pendidikan tinggi, mitra universitas (UI, ITB, UGM, UMY, Maranatha, Atma Jaya, Unram, dll.), dokumentasi kegiatan unggulan, dan alur gabung *Join ACAD-CSIRT Network*.
- **Halaman Khusus**:
  - `front-page.php`: Beranda kustom ACAD-CSIRT responsif.
  - `template-history.php`: Linimasa sejarah pembentukan ACAD-CSIRT dari 2017 hingga 2026+.
  - `inc/join-now-modal.php`: Modal pendaftaran keanggotaan institusi akademik.
  - `assets/`: Kumpulan gaya CSS (`acadcsirt-home.css`, `acadcsirt-history.css`), script interaktif, dan logo universitas/foto kegiatan resmi.

---

## 📂 Struktur Repositori

```text
├── inotek-child/                  # Folder Child Theme kustom ACAD-CSIRT (Live & Edit)
│   ├── assets/                    # CSS, JS, dan Aset Gambar (logo universitas & kegiatan)
│   ├── inc/                       # Komponen PHP modular (join-now-modal, dsb.)
│   ├── front-page.php             # Template halaman beranda utama ACAD-CSIRT
│   ├── template-history.php       # Template linimasa sejarah ACAD-CSIRT
│   ├── functions.php              # Hook dan enqueues child theme
│   ├── style.css                  # Definisi stylesheet & metadata child theme
│   └── screenshot.png             # Thumbnail tampilan tema di WP Admin
│
├── cpanel-deployment/             # Paket siap rilis ke cPanel / Live Production
│   ├── cpanel_migration_helper.php# Skrip bantu migrasi URL & serialized data Elementor
│   ├── inotek.zip                 # Paket zip tema induk
│   ├── inotek-child.zip           # Paket zip child theme ACAD-CSIRT terbaru
│   ├── inotek-toolkit.zip         # Paket zip plugin Inotek Toolkit
│   ├── inotek_database_export.sql # Dump database SQL lengkap & mutakhir
│   └── PANDUAN_DEPLOY_CPANEL.md   # Panduan teknis langkah-demi-langkah deploy cPanel
│
├── required-plugins/              # Plugin wajib dari tema
│   └── inotek-toolkit.zip
│
├── demo-data/                     # Berkas data demo awal tema Inotek
│   ├── contents.xml
│   ├── customizer.dat
│   ├── options.json
│   └── widgets.wie
│
├── Documentation/                 # Dokumentasi bawaan tema Inotek
├── inotek.zip                     # Master zip parent theme Inotek
├── inotek-child.zip               # Master zip child theme terkompresi
├── inotek_database_export.sql     # Backup database SQL terbaru
├── start_inotek_local.bat         # Runner otomatis start server lokal
├── stop_inotek_local.bat          # Runner otomatis stop server lokal
└── README.md                      # Dokumentasi repositori ini
```

---

## 💻 Cara Menjalankan di Lingkungan Lokal (Laragon / XAMPP)

### Prasyarat
- **PHP**: 8.1 / 8.2 (dengan ekstensi `gd`, `zip`, `intl`, `curl`, `pdo_mysql` aktif)
- **MySQL**: 8.0+ atau **MariaDB**: 10.4+
- **Web Server**: Apache 2.4+ (dengan `mod_rewrite` aktif)

### Langkah Instalasi Cepat:
1. **Clone Repositori**:
   ```bash
   git clone https://github.com/lacrimae-ir/wordpress-acad-csirt.git
   ```
2. **Setup Folder Web Server**:
   - Pindahkan / letakkan folder project atau setup virtual host di Laragon (`C:\laragon\www\inotek`) atau XAMPP (`htdocs\inotek`).
   - Pastikan tema induk (`inotek`) dan child theme (`inotek-child`) berada di `wp-content/themes/`.
3. **Import Database**:
   - Buat database baru di MySQL dengan nama `inotek_db`.
   - Import berkas `inotek_database_export.sql` melalui phpMyAdmin atau MySQL CLI:
     ```bash
     mysql -u root inotek_db < inotek_database_export.sql
     ```
4. **Jalankan Web Server**:
   - Buka browser ke: `http://localhost/inotek/`
   - Kredensial Administrator Default:
     - **URL Login**: `http://localhost/inotek/wp-admin`
     - **Username**: `admin`
     - **Password**: `InotekAdmin2026!`

---

## 🚀 Panduan Deployment ke cPanel Hosting

Untuk melakukan migrasi dari lokal ke server hosting live:
1. Buka panduan lengkap di: [`cpanel-deployment/PANDUAN_DEPLOY_CPANEL.md`](cpanel-deployment/PANDUAN_DEPLOY_CPANEL.md).
2. Unggah `inotek.zip` dan `inotek-child.zip` ke WordPress di cPanel melalui menu **Appearance > Themes**.
3. Unggah `inotek-toolkit.zip` ke menu **Plugins > Add New**.
4. Import database `inotek_database_export.sql` ke database hosting Anda via phpMyAdmin cPanel.
5. Jalankan `cpanel_migration_helper.php` untuk memperbarui alamat URL `http://localhost/inotek` menjadi domain resmi (misal: `https://acad-csirt.id`).

---

## 📖 Dokumentasi Lengkap
Untuk panduan arsitektur mendalam, spesifikasi modul PHP, integrasi anti-bot, sistem ticketing form, serta daftar skrip otomasi, silakan baca:
👉 [`DOKUMENTASI_PROYEK.md`](DOKUMENTASI_PROYEK.md)

---

## 🛡️ Lisensi & Hak Cipta
- Tema dasar oleh ThemeVally (Inotek Theme).
- Penyesuaian, desain tata letak, dan konten spesifik dikembangkan untuk **ACAD-CSIRT Indonesia**.

