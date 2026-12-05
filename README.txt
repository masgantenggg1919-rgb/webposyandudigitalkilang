POSYANDU DIGITAL - PHP NATIVE + MYSQL
=====================================

FITUR
- Website informasi publik: jadwal dan pengumuman.
- Login dengan 3 peran: admin, kader, masyarakat.
- Data peserta: balita, ibu hamil, lansia.
- Pencatatan pemeriksaan: berat, tinggi/panjang, lingkar kepala,
  tekanan darah, suhu, dan catatan petugas.
- Pencatatan layanan, imunisasi, vitamin, dan konseling.
- Jadwal Posyandu, kehadiran, pengumuman.
- Rekap laporan dan cetak browser.
- Manajemen akun oleh admin.
- Profil dan perubahan kata sandi.
- Masyarakat dapat melihat hasil pemeriksaan dan riwayat layanan milik peserta yang terhubung ke akun mereka dari HP atau komputer.
- Desain responsif untuk HP dan komputer.

CARA INSTALASI XAMPP
1. Ekstrak folder posyandu_digital ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka http://localhost/phpmyadmin
4. Buat/import database dengan memilih tab Import dan file database.sql.
   File SQL sudah membuat database bernama posyandu_digital.
5. Periksa config.php. Default XAMPP:
   DB_HOST=localhost, DB_NAME=posyandu_digital, DB_USER=root, DB_PASS=''
   BASE_URL='/posyandu_digital'
6. Buka http://localhost/posyandu_digital

AKUN DEMO
Admin       admin / admin123
Kader       kader / admin123
Masyarakat  warga / admin123

PENTING - SEBELUM DIPAKAI DI LINGKUNGAN NYATA
- Segera ubah kata sandi seluruh akun demo melalui menu Profil Saya.
- Hapus/nonaktifkan akun demo yang tidak digunakan.
- Jangan gunakan NIK/data kesehatan asli untuk demo/presentasi.
- Batasi akses berdasarkan tugas dan persetujuan pemerintah desa/pengelola Posyandu.
- Lakukan backup database berkala dan amankan server serta file konfigurasi.
- Gunakan HTTPS jika dipasang pada hosting/server publik.
- Sistem ini adalah prototipe administrasi. Pengukuran dan catatan bukan diagnosis,
  penilaian status gizi otomatis, atau pengganti aplikasi resmi dan tenaga kesehatan.
- Sesuaikan formulir, SOP, retensi data, serta alur kerja dengan Puskesmas dan
  pemerintah desa sebelum implementasi. Data kesehatan termasuk data pribadi spesifik.

CATATAN TEKNIS
- PHP 8.0+ direkomendasikan, ekstensi PDO MySQL aktif.
- Tidak membutuhkan Composer atau framework tambahan.
- PDF: gunakan fitur Print browser lalu Save as PDF.


PEMBAGIAN HAK AKSES PENGGUNA
============================

ADMIN
- Akses dashboard dan seluruh data operasional.
- Tambah, lihat, ubah, dan hapus data peserta.
- Kelola pemeriksaan, layanan/imunisasi, jadwal, kehadiran, pengumuman, dan laporan.
- Membuat akun admin, kader, dan masyarakat.
- Mengelola profil sendiri.

KADER
- Melihat ringkasan operasional dan data peserta.
- Menambah dan mengubah data peserta (tidak dapat menghapus).
- Mencatat pemeriksaan, layanan/imunisasi, dan kehadiran.
- Membuat jadwal dan pengumuman.
- Melihat laporan.
- Mengelola profil sendiri.
- Tidak dapat mengelola akun pengguna atau menghapus peserta.

MASYARAKAT
- Melihat dashboard informasi umum, jadwal, dan pengumuman.
- Mengubah profil sendiri.
- Tidak dapat melihat NIK, daftar peserta, hasil pemeriksaan, layanan kesehatan,
  kehadiran, laporan internal, atau manajemen akun.
- Tidak dapat menambah, mengubah, atau menghapus data operasional.

Pembatasan diterapkan pada menu dan pemeriksaan akses di sisi server.
Jangan memberikan akun admin/kader kepada pengguna umum.

PERBAIKAN DATABASE UNTUK MENU MANAJEMEN AKUN
Jika users.php menampilkan "Unknown column 'user_id'", struktur database lama
belum memiliki kolom penghubung peserta ke akun. Sebelum membuka menu Manajemen
Akun, buka phpMyAdmin, pilih database posyandu_digital, klik tab Import, lalu
impor file migration_akses_masyarakat.sql dari folder aplikasi ini.
Skrip migrasi ini aman dijalankan ulang dan hanya menambahkan kolom/index/relasi
jika belum tersedia. Setelah muncul hasil sukses, muat ulang users.php.
Jangan menghapus database atau mengimpor ulang database.sql ke database lama.
