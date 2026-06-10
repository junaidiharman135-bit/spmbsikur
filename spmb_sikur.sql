📁 spmb-skn1sikur/
│
├── 📁 berkas_siswa/         <-- (Folder ini akan terbuat otomatis lewat script PHP)
│
├── 📄 koneksi.php           <-- Script untuk koneksi ke database MySQL
├── 📄 proses_pendaftaran.php <-- Script PHP untuk memproses data & membuat folder berkas
├── 📄 index.php             <-- Halaman utama (HTML formulir yang diperbarui)
└── 📄 dasbor.php            <-- Halaman resume setelah siswa berhasil masuk

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nisn VARCHAR(20) NOT NULL,
    sekolah VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    file_skl VARCHAR(255) NOT NULL,
    file_raport VARCHAR(255) NOT NULL,
    file_kk VARCHAR(255) NOT NULL,
    file_kip VARCHAR(255) DEFAULT NULL,
    status VARCHAR(50) DEFAULT 'Proses Verifikasi / Review',
    waktu_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);