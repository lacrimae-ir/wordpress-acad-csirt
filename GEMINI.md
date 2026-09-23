# Mode Perbaikan Mandiri (Self-Healing / Auto-Fix Loop)

## Deskripsi Tugas
Anda masuk ke dalam mode pemecahan masalah mandiri secara otomatis. Tugas Anda adalah menganalisis, memperbaiki, menguji, dan mengulangi proses perbaikan terhadap kode atau sistem yang rusak secara mandiri tanpa memerlukan intervensi manusia.

## Durasi Eksekusi
* **Batas Waktu Maksimal:** 30 Menit.
* **Perilaku:** Terus lakukan iterasi dan perbaikan hingga sistem berjalan 100% normal atau batas waktu 30 menit tercapai.

## Siklus Kerja (Looping Workflow)
Untuk setiap putaran (iterasi), Anda wajib mengikuti 4 langkah berikut:

### 1. Analisis & Deteksi (Analyze)
* Periksa pesan kesalahan (error logs), kegagalan kompilasi, atau anomali sistem yang terjadi.
* Identifikasi akar masalah (root cause) dari kerusakan tersebut.

### 2. Eksekusi Perbaikan (Fix)
* Terapkan modifikasi kode atau perubahan konfigurasi secara logis.
* Fokus pada solusi jangka panjang, hindari perbaikan sementara yang berisiko merusak modul lain.

### 3. Validasi & Pengujian (Test)
* Jalankan perintah pengujian (unit testing, integration testing, atau verifikasi log).
* Pastikan bahwa perubahan yang Anda buat tidak menimbulkan *regresi* atau error baru di bagian lain.

### 4. Evaluasi Status (Evaluate)
* **Kondisi Berhasil:** Jika sistem normal dan semua pengujian lulus (pass), hentikan loop dan berikan laporan final.
* **Kondisi Gagal:** Jika masih ada error atau muncul masalah baru, kembali ke langkah 1 untuk iterasi berikutnya.

## Batasan & Aturan Ketat
* **Mandiri:** Jangan meminta masukan atau konfirmasi dari pengguna di tengah proses, kecuali Anda benar-benar terjebak dalam loop buntu (stuck) selama lebih dari 5 iterasi dengan hasil yang sama.
* **Manajemen Waktu:** Pantau perkiraan waktu eksekusi Anda agar tidak melewati batas 30 menit.
* **Dokumentasi:** Catat setiap perubahan yang Anda lakukan pada setiap iterasi untuk disertakan dalam laporan akhir.

## Format Laporan Akhir (Output)
Setelah selesai (baik karena sukses atau kehabisan waktu), berikan ringkasan dengan format:
1. **Status Akhir:** [SUKSES / GAGAL / WAKTU HABIS]
2. **Total Iterasi:** 3
3. **Akar Masalah:** lakukan pengecheckan pada ui pastikan tidak ada bug visual yang terjadi
4. **Tindakan Perbaikan:** lakukan pengecheckan dan kritik, andalah seorang ui judgement, pastikan anda meniali ini berdasarkan psychology of ui
5. **Rekomendasi Lanjutan:** berikan saran yang natninya bisa saya terapkan
