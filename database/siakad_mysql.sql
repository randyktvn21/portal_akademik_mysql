CREATE DATABASE IF NOT EXISTS kampusku_akademik
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kampusku_akademik;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS krs_detail;
DROP TABLE IF EXISTS krs;
DROP TABLE IF EXISTS pengampu;
DROP TABLE IF EXISTS mata_kuliah;
DROP TABLE IF EXISTS tahun_akademik;
DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS dosen;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','dosen','mahasiswa') NOT NULL,
  status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE mahasiswa (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL UNIQUE,
  nim VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  jk ENUM('L','P') NOT NULL,
  tempat_lahir VARCHAR(80) NULL,
  tanggal_lahir DATE NULL,
  prodi VARCHAR(100) NOT NULL,
  angkatan YEAR NOT NULL,
  CONSTRAINT fk_mahasiswa_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE dosen (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL UNIQUE,
  nidn VARCHAR(30) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  gelar VARCHAR(50) NULL,
  CONSTRAINT fk_dosen_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tahun_akademik (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(20) NOT NULL,
  semester ENUM('ganjil','genap') NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 0,
  UNIQUE KEY uk_tahun_semester (nama, semester)
) ENGINE=InnoDB;

CREATE TABLE mata_kuliah (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_mk VARCHAR(15) NOT NULL UNIQUE,
  nama_mk VARCHAR(120) NOT NULL,
  sks TINYINT UNSIGNED NOT NULL,
  semester TINYINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE pengampu (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  mata_kuliah_id BIGINT UNSIGNED NOT NULL,
  dosen_id BIGINT UNSIGNED NOT NULL,
  tahun_akademik_id BIGINT UNSIGNED NOT NULL,
  kelas VARCHAR(10) NOT NULL DEFAULT 'A',
  UNIQUE KEY uk_pengampu (mata_kuliah_id, dosen_id, tahun_akademik_id, kelas),
  CONSTRAINT fk_pengampu_mk FOREIGN KEY (mata_kuliah_id) REFERENCES mata_kuliah(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pengampu_dosen FOREIGN KEY (dosen_id) REFERENCES dosen(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pengampu_tahun FOREIGN KEY (tahun_akademik_id) REFERENCES tahun_akademik(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE krs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  mahasiswa_id BIGINT UNSIGNED NOT NULL,
  tahun_akademik_id BIGINT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  status ENUM('draft','diajukan','disetujui') NOT NULL DEFAULT 'diajukan',
  UNIQUE KEY uk_krs (mahasiswa_id, tahun_akademik_id),
  CONSTRAINT fk_krs_mahasiswa FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_krs_tahun FOREIGN KEY (tahun_akademik_id) REFERENCES tahun_akademik(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE krs_detail (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  krs_id BIGINT UNSIGNED NOT NULL,
  pengampu_id BIGINT UNSIGNED NOT NULL,
  nilai_angka DECIMAL(5,2) NULL,
  nilai_huruf VARCHAR(2) NULL,
  bobot DECIMAL(3,2) NULL,
  UNIQUE KEY uk_krs_detail (krs_id, pengampu_id),
  CONSTRAINT fk_detail_krs FOREIGN KEY (krs_id) REFERENCES krs(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detail_pengampu FOREIGN KEY (pengampu_id) REFERENCES pengampu(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Password seluruh akun demo: Password123!
INSERT INTO users (id,username,email,password,role,status) VALUES
(1,'admin','admin@kampusku.test','$2y$12$SPS5KIWPOR/30CAJnM9sv.gvJevKFw4IwWrzQa6TtYhIGItnNJvEO','admin','aktif'),
(2,'dosen001','dosen001@kampusku.test','$2y$12$SPS5KIWPOR/30CAJnM9sv.gvJevKFw4IwWrzQa6TtYhIGItnNJvEO','dosen','aktif'),
(3,'dosen002','dosen002@kampusku.test','$2y$12$SPS5KIWPOR/30CAJnM9sv.gvJevKFw4IwWrzQa6TtYhIGItnNJvEO','dosen','aktif'),
(4,'mhs001','mhs001@kampusku.test','$2y$12$SPS5KIWPOR/30CAJnM9sv.gvJevKFw4IwWrzQa6TtYhIGItnNJvEO','mahasiswa','aktif'),
(5,'mhs002','mhs002@kampusku.test','$2y$12$SPS5KIWPOR/30CAJnM9sv.gvJevKFw4IwWrzQa6TtYhIGItnNJvEO','mahasiswa','aktif'),
(6,'mhs003','mhs003@kampusku.test','$2y$12$SPS5KIWPOR/30CAJnM9sv.gvJevKFw4IwWrzQa6TtYhIGItnNJvEO','mahasiswa','aktif');

INSERT INTO dosen (id,user_id,nidn,nama,gelar) VALUES
(1,2,'0015078501','Dr. Arif Nugraha','S.Kom., M.Kom.'),
(2,3,'0021088902','Maya Lestari','S.T., M.Cs.');

INSERT INTO mahasiswa (id,user_id,nim,nama,jk,prodi,angkatan) VALUES
(1,4,'2310001','Dimas Pratama','L','Teknik Informatika',2023),
(2,5,'2310002','Nabila Putri','P','Teknik Informatika',2023),
(3,6,'2310003','Fajar Ramadhan','L','Teknik Informatika',2023);

INSERT INTO tahun_akademik (id,nama,semester,is_active) VALUES
(1,'2025/2026','genap',0),
(2,'2026/2027','ganjil',1);

INSERT INTO mata_kuliah (id,kode_mk,nama_mk,sks,semester) VALUES
(1,'IF101','Algoritma dan Pemrograman',3,1),
(2,'IF102','Basis Data',3,1),
(3,'IF103','Pemrograman Internet',3,3),
(4,'IF104','Interaksi Manusia dan Komputer',2,3),
(5,'IF105','Jaringan Komputer',3,3),
(6,'IF106','Rekayasa Perangkat Lunak',3,5);

INSERT INTO pengampu (id,mata_kuliah_id,dosen_id,tahun_akademik_id,kelas) VALUES
(1,1,1,2,'A'),(2,2,2,2,'A'),(3,3,1,2,'A'),(4,4,2,2,'A'),(5,5,1,2,'A'),(6,6,2,2,'A'),
(7,1,1,1,'A'),(8,2,2,1,'A');

INSERT INTO krs (id,mahasiswa_id,tahun_akademik_id,tanggal,status) VALUES
(1,1,2,'2026-07-25','diajukan'),
(2,2,2,'2026-07-25','diajukan'),
(3,3,2,'2026-07-25','diajukan'),
(4,1,1,'2026-01-20','disetujui');

INSERT INTO krs_detail (krs_id,pengampu_id,nilai_angka,nilai_huruf,bobot) VALUES
(1,1,NULL,NULL,NULL),(1,2,NULL,NULL,NULL),(1,3,NULL,NULL,NULL),(1,4,NULL,NULL,NULL),(1,5,NULL,NULL,NULL),
(2,1,NULL,NULL,NULL),(2,2,NULL,NULL,NULL),(2,3,NULL,NULL,NULL),(2,4,NULL,NULL,NULL),
(3,1,NULL,NULL,NULL),(3,2,NULL,NULL,NULL),(3,3,NULL,NULL,NULL),
(4,7,88.00,'A',4.00),(4,8,78.00,'B+',3.50);
