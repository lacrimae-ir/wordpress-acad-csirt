# Panduan Lengkap: Menjalankan Theme Inotek di Lokal & Deployment ke cPanel WordPress

Dokumen ini berisi panduan lengkap penggunaan tema **Inotek - IT Solutions & Business Technology WordPress Theme** di komputer lokal Anda dan langkah demi langkah melakukan deploy ke cPanel hosting Anda dengan aman, cepat, dan 100% siap produksi.

---

## 1. Informasi Lingkungan Lokal (Sudah Aktif 100%)

Situs WordPress lokal Anda telah terpasang dan berhasil diuji coba di komputer lokal menggunakan stack XAMPP.

| Parameter | Detail |
| :--- | :--- |
| **URL Website (Frontend)** | [http://localhost/inotek](http://localhost/inotek) |
| **URL Admin Dashboard** | [http://localhost/inotek/wp-admin](http://localhost/inotek/wp-admin) |
| **Username Admin** | `admin` |
| **Password Admin** | `InotekAdmin2026!` |
| **Email Admin** | `admin@localhost.test` |
| **Direktori Berkas** | `C:\xampp\htdocs\inotek` |
| **Nama Database** | `inotek_db` (MariaDB / MySQL Port 3306) |
| **Web Server** | Apache 2.4 (Port 80) |
| **PHP Version** | PHP 8.2.12 (Ekstensi `gd`, `zip`, `intl` aktif, `memory_limit` 512M) |

### Cara Menjalankan & Menghentikan Server Lokal Kapan Saja
Di dalam folder proyek ini telah disediakan skrip otomatis:
- **`start_inotek_local.bat`**: Klik dua kali file ini untuk otomatis menyalakan MySQL, Apache, dan membuka website Inotek di browser.
- **`stop_inotek_local.bat`**: Klik dua kali file ini untuk menghentikan MySQL dan Apache secara bersih saat selesai bekerja.

---

## 2. Berkas Siap Deploy (Folder `cpanel-deployment/`)

Folder `cpanel-deployment/` telah disiapkan secara khusus dengan berkas-berkas produksi yang siap diunggah ke cPanel:

1. **`inotek.zip`**: Berkas induk tema Inotek resmi yang siap diunggah melalui menu *Appearance > Themes* di WordPress cPanel.
2. **`inotek-child.zip`**: Berkas child theme (sangat dianjurkan untuk modifikasi kode kustom agar tidak hilang saat update tema).
3. **`inotek-toolkit.zip`**: Plugin inti Inotek Toolkit resmi yang menyediakan widget Elementor, custom post types, dan fungsi importer.
4. **`inotek_database_export.sql`**: Ekspor database lengkap (13+ MB) berisi seluruh halaman demo, pengaturan tema, dan data produk/layanan.
5. **`cpanel_migration_helper.php`**: Skrip bantu migrasi cerdas yang dapat mengupdate seluruh URL database (termasuk serialized string JSON Elementor) dari `http://localhost/inotek` ke nama domain cPanel Anda secara otomatis.

---

## 3. Persyaratan Hosting cPanel (Server Requirements)

Sebelum melakukan instalasi di cPanel, pastikan pengaturan PHP hosting Anda telah disesuaikan agar proses import dan build halaman Elementor berjalan lancar tanpa kendala:

### A. Versi PHP & Ekstensi
Masuk ke cPanel Anda, cari menu **Select PHP Version** (atau **MultiPHP Manager**):
- **PHP Version**: Pilih PHP **8.1**, **8.2**, atau **8.3**
- Pastikan ekstensi berikut tercentang / aktif:
  - `gd` atau `imagick` (pengolahan gambar & thumbnail)
  - `zip` (ekstraksi tema & plugin)
  - `intl` (internasionalisasi)
  - `curl` (komunikasi API WordPress)
  - `mbstring`, `xml`, `openssl`, `pdo_mysql`

### B. Opsi / Limitasi PHP (PHP Options)
Pada tab **Options** di menu *Select PHP Version* (atau buka menu **MultiPHP INI Editor** di cPanel), sesuaikan nilai berikut:
```ini
max_execution_time = 300
max_input_time = 300
max_input_vars = 5000
memory_limit = 512M
post_max_size = 128M
upload_max_filesize = 128M
```

---

## 4. Metode Deployment ke cPanel (Pilih Salah Satu)

Terdapat 2 cara untuk mempublikasikan tema Inotek ke cPanel Anda:

---

### METODE A (Sangat Direkomendasikan & Paling Bersih): Instalasi Bersih via Softaculous + Upload Tema & Demo

Metode ini sangat cocok jika Anda ingin website online yang fresh, cepat, dan menggunakan installer bawaan hosting.

#### Langkah 1: Pasang WordPress di cPanel
1. Login ke dashboard cPanel hosting Anda (`https://domainanda.com:2083`).
2. Masuk ke menu **WordPress Manager by Softaculous** (atau **Softaculous Apps Installer**).
3. Klik tombol **Install**.
4. Pilih domain Anda (gunakan protokol `https://`).
5. Isi judul situs, admin username, password yang kuat, dan email admin Anda.
6. Klik **Install** di bagian bawah dan tunggu sampai selesai.

#### Langkah 2: Upload & Aktifkan Tema Inotek
1. Login ke dashboard WP-Admin situs cPanel Anda (`https://domainanda.com/wp-admin`).
2. Buka menu **Appearance (Tampilan) > Themes (Tema)**.
3. Klik tombol **Add New Theme (Tambah Tema Baru)** di bagian atas, lalu klik **Upload Theme (Unggah Tema)**.
4. Klik **Choose File (Pilih Berkas)**, pilih file `cpanel-deployment/inotek.zip`, lalu klik **Install Now**.
5. Setelah instalasi selesai, klik tautan **Activate (Aktifkan)**.
6. *(Opsional)* Lakukan hal yang sama untuk `inotek-child.zip` dan aktifkan child theme tersebut.

#### Langkah 3: Upload & Pasang Plugin Pendukung
1. Masuk ke menu **Plugins > Add New Plugin (Tambah Plugin Baru)** > klik **Upload Plugin**.
2. Pilih file `cpanel-deployment/inotek-toolkit.zip`, klik **Install Now**, lalu klik **Activate Plugin**.
3. Di bagian atas dashboard akan muncul notifikasi: *"This theme requires the following plugins..."*.
4. Klik **Begin installing plugins**.
5. Centang seluruh plugin (Elementor, Redux Framework, ACF, Contact Form 7, Elementor Header & Footer Builder, One Click Demo Import, WooCommerce).
6. Pada dropdown *Bulk Actions*, pilih **Install** lalu klik **Apply**.
7. Setelah selesai, kembali ke halaman instalasi plugin, centang semua plugin, pilih **Activate** lalu klik **Apply**.

#### Langkah 4: Impor Demo Data
1. Buka menu **Appearance (Tampilan) > Import Demo Data**.
2. Anda akan melihat halaman status sistem dan pilihan demo Inotek.
3. Klik tombol **Import Demo** pada demo yang diinginkan (misal: *Inotek Demo*).
4. Klik **Continue & Import** dan tunggu beberapa menit hingga proses selesai.
5. Selesai! Website Anda di cPanel sekarang telah 100% tampil seperti versi demo resmi.

---

### METODE B (Migrasi Penuh 1:1): Duplikasi Langsung Hasil Lokal ke cPanel

Gunakan metode ini jika Anda telah memodifikasi teks, gambar, halaman, atau pengaturan di localhost Anda dan ingin memindahkan seluruh hasil lokal secara langsung tanpa mengulang dari awal.

#### Langkah 1: Buat Database di cPanel
1. Di cPanel, buka menu **MySQL Databases**.
2. Buat database baru (misal: `namahost_inotek`).
3. Buat user database baru beserta password yang kuat.
4. Tambahkan user tersebut ke database dengan memberikan centang pada **ALL PRIVILEGES**.

#### Langkah 2: Impor Database Lokal
1. Di cPanel, buka menu **phpMyAdmin**.
2. Pilih nama database yang baru saja Anda buat di panel sebelah kiri.
3. Klik tab **Import (Impor)** di menu atas.
4. Klik **Choose File**, pilih file `cpanel-deployment/inotek_database_export.sql`, lalu klik tombol **Import** di bagian paling bawah.

#### Langkah 3: Kompres & Upload Berkas Website
1. Di komputer lokal Anda, buka folder `C:\xampp\htdocs\inotek`.
2. Pilih seluruh file dan folder di dalamnya, klik kanan, lalu kompres ke format ZIP (misal: `inotek_files.zip`).
3. Buka **File Manager** di cPanel Anda, masuk ke folder root website Anda (biasanya `public_html`).
4. Klik menu **Upload**, unggah file `inotek_files.zip`.
5. Setelah terunggah, klik kanan file tersebut di File Manager cPanel lalu pilih **Extract**.

#### Langkah 4: Sesuaikan Konfigurasi `wp-config.php`
1. Di File Manager cPanel, cari file `wp-config.php`, klik kanan dan pilih **Edit**.
2. Sesuaikan baris koneksi database dengan kredensial cPanel yang Anda buat pada Langkah 1:
   ```php
   define( 'DB_NAME', 'namahost_inotek' );
   define( 'DB_USER', 'namahost_userinotek' );
   define( 'DB_PASSWORD', 'PasswordDatabaseAnda!' );
   define( 'DB_HOST', 'localhost' );
   ```
3. Klik **Save Changes**.

#### Langkah 5: Jalankan Migrasi URL Otomatis
1. Buka folder `cpanel-deployment/` di komputer Anda, salin file **`cpanel_migration_helper.php`**.
2. Unggah file `cpanel_migration_helper.php` ke dalam folder `public_html` di cPanel via File Manager.
3. Buka browser Anda dan akses:
   ```
   https://domainanda.com/cpanel_migration_helper.php
   ```
4. Masukkan URL lama (`http://localhost/inotek`) dan URL baru domain Anda (`https://domainanda.com`).
5. Klik **Jalankan Migrasi URL Sekarang**.
6. Skrip akan memperbarui seluruh referensi URL di database, data Elementor, dan otomatis menghapus dirinya sendiri demi keamanan.

---

## 5. Tips & Pemeliharaan Pasca-Deploy di cPanel

1. **Struktur Permalink**: Masuk ke WP-Admin cPanel > *Settings > Permalinks*, pastikan opsi **Post name** terpilih, lalu klik **Save Changes**.
2. **Clear Cache Elementor**: Masuk ke *Elementor > Tools > Regenerate Files & Data* lalu klik tombol *Regenerate Files*.
3. **SSL / HTTPS**: Pastikan SSL aktif di cPanel (menu *SSL/TLS Status* -> klik *Run AutoSSL*).
4. **Child Theme**: Selalu aktifkan `inotek-child` jika Anda berencana menambahkan CSS kustom atau mengedit kode PHP tema.
