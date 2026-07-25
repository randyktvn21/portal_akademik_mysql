# KAMPUSKU Academic - PHP Native + MySQL

Aplikasi Sistem Informasi Akademik sederhana dengan tampilan tema hijau-amber. Backend dibuat menggunakan PHP native tanpa framework dan database MySQL.

## Fitur
- Login multi-role: Admin, Dosen, Mahasiswa.
- Admin mengelola tahun akademik, mata kuliah, mahasiswa, dosen, dan kelas pengampu.
- Mahasiswa mengisi KRS maksimal 24 SKS, melihat KHS, IPS, IPK, dan profil.
- Dosen melihat kelas yang diampu dan mengisi nilai angka.
- Konversi nilai huruf dan bobot dilakukan otomatis.
- Prepared statement PDO, password hash, CSRF token, output escaping, dan pembatasan role.
- Antarmuka responsif dengan desain berbeda untuk proyek orang kedua.

## Instalasi
1. Salin folder `portal_akademik_mysql` ke `htdocs` XAMPP.
2. Jalankan Apache dan MySQL.
3. Impor `database/siakad_mysql.sql` melalui phpMyAdmin.
4. Salin `.env.example` menjadi `.env`.
5. Buka `http://localhost/portal_akademik_mysql`.

## Akun Demo
Semua password: `Password123!`
- Admin: `admin`
- Dosen: `dosen001`
- Mahasiswa: `mhs001`

## Identitas Mahasiswa
Isi manual pada laporan: `[NAMA MAHASISWA]`, `[NIM]`, `[KELAS]`, dan `[LINK GITHUB]`.
