# Panduan Lengkap: Deployment Website ACAD-CSIRT (Inotek) ke cPanel Hosting

Dokumen ini berisi panduan lengkap dan berkas siap pakai untuk mempublikasikan website **ACAD-CSIRT Indonesia (berbasis tema Inotek WordPress)** dari lingkungan lokal ke hosting cPanel Anda secara cepat, aman, dan 100% presisi.

---

## 📦 Paket Berkas Siap Deploy (Folder `cpanel-deployment/`)

Seluruh berkas produksi telah dirapikan dan disiapkan di dalam folder [`cpanel-deployment/`](file:///c:/Users/bunga/Downloads/themeforest-93W52bdh-inotek-it-solution-wordpress-theme/inotek-it-solution-wordpress-theme/cpanel-deployment):

| Nama Berkas | Ukuran | Fungsi & Peruntukan |
| :--- | :---: | :--- |
| **`inotek.zip`** | ~11.3 MB | Master tema induk (Parent Theme) Inotek resmi. |
| **`inotek-child.zip`** | ~6.0 MB | **Child theme mutakhir ACAD-CSIRT** berisi seluruh template halaman (`front-page.php`, `template-history.php`, `home.php`, `single.php`), styling CSS, modul pendaftaran, dan skrip interaktif peta wilayah Indonesia (bebas galat sintaks). |
| **`inotek-toolkit.zip`** | ~7.7 MB | Plugin inti tema pendukung elemen dan widget. |
| **`uploads.zip`** | ~12.7 MB | Berkas media & aset gambar (`wp-content/uploads/`) yang digunakan pada beranda, banner kegiatan, dan logo institusi. |
| **`inotek_database_export.sql`** | ~8.0 MB | Dump basis data MySQL mutakhir dari sistem lokal yang mencakup seluruh postingan, halaman, menu, dan pengaturan sistem. |
| **`cpanel_migration_helper.php`** | ~8.5 KB | Skrip bantu otomatis untuk memperbarui URL dari `http://localhost/inotek` ke nama domain hosting live Anda (aman terhadap *PHP serialized data* & JSON Elementor). |

---

## ⚙️ Persyaratan Hosting cPanel (PHP Requirements)

Sebelum memulai, pastikan pengaturan PHP pada cPanel Anda memenuhi kriteria berikut agar impor Elementor dan tema berjalan lancar tanpa batas memori:

1. **Versi PHP**: Buka menu **Select PHP Version** atau **MultiPHP Manager**, pilih PHP **8.1**, **8.2**, atau **8.3**.
2. **Ekstensi PHP Wajib Aktif**:
   - `gd` atau `imagick`
   - `zip`
   - `intl`
   - `curl`
   - `mbstring`
   - `xml`
   - `pdo_mysql`
3. **Limitasi PHP (MultiPHP INI Editor / PHP Options)**:
   ```ini
   max_execution_time = 300
   max_input_time = 300
   max_input_vars = 5000
   memory_limit = 512M
   post_max_size = 128M
   upload_max_filesize = 128M
   ```

---

## 🚀 Langkah Demi Langkah Deployment ke cPanel

Berikut adalah alur deployment yang paling mudah, aman, dan direkomendasikan:

### Langkah 1: Pasang WordPress Standar via Softaculous di cPanel
1. Masuk ke cPanel hosting Anda (`https://domainanda.com:2083`).
2. Cari dan buka menu **WordPress Manager by Softaculous** (atau **Softaculous Apps Installer**).
3. Klik tombol **Install**.
4. Pilih protokol: `https://` dan pilih domain/subdomain yang diinginkan.
5. Catat nama database yang otomatis dibuat oleh Softaculous (dapat dilihat di bagian *Advanced Options*).
6. Klik tombol **Install** di bagian paling bawah dan tunggu sampai instalasi dasar selesai (sekitar 1-2 menit).

---

### Langkah 2: Unggah Tema `inotek.zip` & `inotek-child.zip`
1. Masuk ke dashboard WP-Admin situs cPanel Anda (`https://domainanda.com/wp-admin`).
2. Masuk ke menu **Appearance (Tampilan) > Themes (Tema)**.
3. Klik tombol **Add New Theme (Tambah Tema Baru)** > lalu klik **Upload Theme (Unggah Tema)**.
4. Klik **Choose File**, pilih file `cpanel-deployment/inotek.zip`, klik **Install Now**, lalu klik **Activate**.
5. Ulangi langkah di atas untuk file **`cpanel-deployment/inotek-child.zip`**, lalu klik **Activate** pada tema child tersebut.

---

### Langkah 3: Unggah Plugin Pendukung & Plugin Wajib
1. Masuk ke menu **Plugins > Add New Plugin** > klik **Upload Plugin**.
2. Unggah file **`cpanel-deployment/inotek-toolkit.zip`**, klik **Install Now**, lalu **Activate**.
3. Di bagian atas dashboard akan muncul notifikasi untuk menginstal plugin bawaan (*Elementor, Redux Framework, Advanced Custom Fields, Contact Form 7, Elementor Header & Footer Builder, WooCommerce*).
4. Klik **Begin installing plugins**, centang semua plugin, pilih tindakan **Install**, lalu klik **Apply**.
5. Setelah terinstal, centang kembali semua plugin tersebut dan pilih **Activate**.

---

### Langkah 4: Unggah Berkas Media (`uploads.zip`) via File Manager
Agar seluruh gambar dokumentasi, logo kampus, dan foto pimpinan tampil sempurna tanpa broken image:
1. Di cPanel, buka menu **File Manager**.
2. Buka folder instalasi website Anda: `public_html/wp-content/`.
3. Klik menu **Upload** di bagian atas bilah alat cPanel, lalu unggah file **`cpanel-deployment/uploads.zip`**.
4. Setelah proses upload mencapai 100% (berwarna hijau), kembali ke File Manager.
5. Klik kanan pada `uploads.zip`, pilih **Extract**, lalu ekstrak ke direktori `wp-content/` (sehingga folder `uploads/` terisi otomatis).
6. Anda dapat menghapus file `uploads.zip` setelah diekstrak demi menghemat ruang penyimpanan hosting.

---

### Langkah 5: Impor Database Mutakhir (`inotek_database_export.sql`)
> **PENTING - Domain Telah Diperbarui:** Berkas `inotek_database_export.sql` dan `inotek_database_acad_csirt_org.sql` pada paket deployment ini **sudah otomatis dikonfigurasi langsung ke domain resmi `https://acad-csirt.org/`**. Anda tidak perlu lagi melakukan migrasi manual jika nama domain hosting Anda adalah `https://acad-csirt.org/`.

1. Di cPanel, buka menu **phpMyAdmin**.
2. Pada panel navigasi di sebelah kiri, klik nama database WordPress Anda.
3. Centang seluruh tabel yang ada, lalu pilih tindakan **Drop** (Hapus) agar database dalam keadaan bersih dan tidak terjadi duplikasi tabel `wp_`.
4. Klik tab **Import (Impor)** di bagian menu atas phpMyAdmin.
5. Klik **Choose File (Pilih Berkas)**, pilih file **`cpanel-deployment/inotek_database_export.sql`**.
6. Pastikan format terpilih adalah **SQL**, lalu gulir ke bawah dan klik tombol **Import**.
7. Tunggu hingga muncul pesan hijau sukses: *"Import has been successfully finished"*.

---

### Langkah 6: Verifikasi & Migrasi URL Tambahan (Opsional)
Jika Anda menggunakan domain lain (misalnya subdomain staging atau domain testing sebelum mengarah ke `https://acad-csirt.org/`), Anda dapat menjalankan skrip migrasi ini:
1. Di **File Manager** cPanel, masuk ke folder root website Anda (biasanya `public_html/`).
2. Klik **Upload**, lalu unggah file **`cpanel-deployment/cpanel_migration_helper.php`**.
3. Buka peramban (browser) Anda dan akses alamat berikut:
   ```text
   https://domainanda.com/cpanel_migration_helper.php
   ```
4. Anda akan melihat halaman antarmuka **Inotek cPanel Migration Helper**:
   - **URL Lama (Lokal)**: Terisi otomatis `http://localhost/inotek`
   - **URL Baru (Domain Live)**: Terdeteksi otomatis sesuai nama domain hosting Anda (misal: `https://domainanda.com` atau `https://sub.domainanda.com`)
   - Centang opsi: *"Hapus file helper ini otomatis setelah migrasi selesai"* demi alasan keamanan.
5. Klik tombol **Jalankan Migrasi URL Sekarang**.
6. Skrip akan memperbarui data `wp_options`, `wp_posts`, `wp_postmeta`, struktur serialized PHP, data JSON Elementor, serta membersihkan cache Elementor.

---

### Langkah 7: Login & Verifikasi Akhir
1. Buka halaman utama website: `https://domainanda.com/`
2. Kredensial Administrator setelah impor database lokal:
   - **URL Login**: `https://domainanda.com/wp-admin/`
   - **Username**: `admin`
   - **Password**: `InotekAdmin2026!`
   *(Sangat disarankan untuk segera mengubah password ini di menu Users > Profile setelah login berhasil)*.
3. Masuk ke **Settings > Permalinks**, pastikan opsi **Post name** aktif, lalu klik **Save Changes**.
4. Masuk ke **Elementor > Tools > Regenerate Files & Data**, klik tombol **Regenerate Files**.

---

### Langkah 8: Pembersihan SEO & Konten Demo Bawaan Tema (PENTING)
Agar Google dan mesin pencari tidak memunculkan halaman dummy tema (seperti *"Web and Mobile UI/UX Designing"*, produk demo toko, atau *"IT Solutions"*):
1. Di **File Manager** cPanel, buka folder root website Anda (`public_html/`).
2. Klik **Upload**, lalu unggah file **`cpanel-deployment/cpanel_seo_cleanup.php`**.
3. Buka browser dan akses alamat berikut:
   ```text
   https://acad-csirt.org/cpanel_seo_cleanup.php
   ```
4. Centang opsi *"Hapus file helper ini otomatis setelah pembersihan selesai"*, lalu klik tombol **🚀 Bersihkan Konten Demo & Perbarui SEO Sekarang**.
5. Skrip akan secara otomatis:
   - Mengubah judul Halaman Utama (Front Page) dari *"IT Solutions"* menjadi *"Beranda | ACAD-CSIRT Indonesia"*.
   - Mengisi meta title dan meta description resmi ACAD-CSIRT di Yoast SEO.
   - Memindahkan seluruh halaman demo tema (`home-two` s/d `home-ten`, `pricing`, `faq`, `service`, `project`) ke Trash.
   - Membuang produk dummy WooCommerce dan custom post types demo.
   - Mengatur agar post type demo di-`noindex` dan membersihkan sitemap Yoast SEO.
6. Masuk ke **Google Search Console** (`https://search.google.com/search-console`):
   - Pada menu **Sitemaps**, kirim ulang sitemap: `https://acad-csirt.org/sitemap_index.xml`.
   - Pada bilah pencarian atas **URL Inspection**, masukkan `https://acad-csirt.org/`, lalu klik tombol **Request Indexing (Minta Pengindeksan)** agar Googlebot segera merayapi data baru.

---

## 🔒 Tips Keamanan Pasca-Deploy
- Pastikan sertifikat SSL telah aktif di cPanel (menu **SSL/TLS Status** > klik **Run AutoSSL**).
- Ganti alamat email admin di menu **Settings > General** ke email resmi institusi Anda.
- Pastikan file helper migrasi (`cpanel_migration_helper.php` dan `cpanel_seo_cleanup.php`) sudah terhapus dari folder `public_html/`.
