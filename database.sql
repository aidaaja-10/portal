DROP DATABASE IF EXISTS portal_akademik_yonsei;
CREATE DATABASE portal_akademik_yonsei CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portal_akademik_yonsei;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    gender ENUM('Laki-laki','Perempuan') NOT NULL,
    prodi VARCHAR(100) NOT NULL DEFAULT 'Sistem Informasi',
    fakultas VARCHAR(100) NOT NULL DEFAULT 'Fakultas Teknik',
    semester INT NOT NULL DEFAULT 1,
    ipk DECIMAL(3,2) NOT NULL DEFAULT 0.00,
    total_sks INT NOT NULL DEFAULT 0,
    status_akademik VARCHAR(50) NOT NULL DEFAULT 'Aktif',
    dosen_wali VARCHAR(100) DEFAULT 'Dr. Kim Hana',
    no_hp VARCHAR(20) DEFAULT NULL,
    alamat TEXT DEFAULT NULL,
    foto VARCHAR(255) NOT NULL DEFAULT 'default-profile.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE riwayat_nilai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    semester INT NOT NULL,
    ips DECIMAL(3,2) NOT NULL,
    ipk DECIMAL(3,2) NOT NULL,
    CONSTRAINT fk_nilai_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE mata_kuliah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    nama_mk VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    semester_rekomendasi INT NOT NULL,
    program_studi VARCHAR(100) NOT NULL DEFAULT 'Sistem Informasi'
);

CREATE TABLE kelas_kuliah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mata_kuliah_id INT NOT NULL,
    kelas VARCHAR(10) NOT NULL,
    dosen_pengajar VARCHAR(100) NOT NULL,
    kapasitas INT NOT NULL DEFAULT 40,
    peserta_terisi INT NOT NULL DEFAULT 0,
    waktu VARCHAR(100) NOT NULL,
    CONSTRAINT fk_kelas_mk FOREIGN KEY (mata_kuliah_id) REFERENCES mata_kuliah(id) ON DELETE CASCADE
);

CREATE TABLE krs_mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kelas_kuliah_id INT NOT NULL,
    semester_aktif VARCHAR(30) NOT NULL,
    status_krs VARCHAR(30) NOT NULL DEFAULT 'Diambil',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_user_kelas (user_id, kelas_kuliah_id),
    CONSTRAINT fk_krs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_krs_kelas FOREIGN KEY (kelas_kuliah_id) REFERENCES kelas_kuliah(id) ON DELETE CASCADE
);

CREATE TABLE kalender_akademik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    tanggal DATE NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT
);

INSERT INTO users (nama, nim, email, username, password, gender, prodi, fakultas, semester, ipk, total_sks, status_akademik, dosen_wali, no_hp, alamat, foto)
VALUES
('Gaida Muthmainnah', '231234567', 'gaida@example.com', 'gaida', '$2y$12$ezOhICqOmnsOEfRWrB803e4YcJxusXEDv2IJGA3PrBcH6zuzhv7fW', 'Perempuan', 'Sistem Informasi', 'Fakultas Teknik', 6, 3.82, 110, 'Aktif', 'Dr. Kim Hana', '081234567890', 'Jl. Akademik No. 12', 'foto-profil.jpg');

INSERT INTO riwayat_nilai (user_id, semester, ips, ipk) VALUES
(1,1,3.20,3.20),
(1,2,3.45,3.33),
(1,3,3.50,3.39),
(1,4,3.60,3.44),
(1,5,3.70,3.49),
(1,6,3.82,3.55);

INSERT INTO mata_kuliah (kode, nama_mk, sks, semester_rekomendasi, program_studi) VALUES
('SI301','Sistem Basis Data',3,6,'Sistem Informasi'),
('SI302','Analisis Sistem',3,6,'Sistem Informasi'),
('SI303','Pemrograman Web',3,6,'Sistem Informasi'),
('SI304','Data Mining',3,6,'Sistem Informasi'),
('SI305','Manajemen Proyek TI',2,6,'Sistem Informasi'),
('SI306','Interaksi Manusia dan Komputer',2,6,'Sistem Informasi');

INSERT INTO kelas_kuliah (mata_kuliah_id, kelas, dosen_pengajar, kapasitas, peserta_terisi, waktu) VALUES
(1,'A','Dr. Lee Min',40,30,'Senin 08:00 - 10:30'),
(2,'A','Prof. Han Ji',40,28,'Selasa 10:00 - 12:30'),
(3,'B','Dr. Park Seo',35,25,'Rabu 13:00 - 15:30'),
(4,'A','Dr. Choi Min',35,20,'Kamis 08:00 - 10:30'),
(5,'A','Prof. Yoon Tae',40,18,'Jumat 09:00 - 11:00'),
(6,'B','Dr. Seo Jin',40,16,'Jumat 13:00 - 15:00');

INSERT INTO krs_mahasiswa (user_id, kelas_kuliah_id, semester_aktif, status_krs) VALUES
(1,1,'2025/2026 Genap','Diambil'),
(1,2,'2025/2026 Genap','Diambil'),
(1,3,'2025/2026 Genap','Diambil'),
(1,4,'2025/2026 Genap','Diambil');

UPDATE kelas_kuliah SET peserta_terisi = peserta_terisi + 1 WHERE id IN (1,2,3,4);

INSERT INTO kalender_akademik (judul, tanggal, kategori, deskripsi) VALUES
('Awal Semester Genap','2026-02-10','Akademik','Perkuliahan semester genap dimulai.'),
('Batas Pengisian KRS','2026-02-20','KRS','Hari terakhir pengambilan mata kuliah.'),
('Ujian Tengah Semester','2026-03-20','Ujian','Pelaksanaan UTS seluruh program studi.'),
('Ujian Akhir Semester','2026-06-10','Ujian','Pelaksanaan UAS semester genap.'),
('Pengumuman Nilai','2026-06-25','Nilai','Nilai akhir dapat diakses di portal akademik.');
