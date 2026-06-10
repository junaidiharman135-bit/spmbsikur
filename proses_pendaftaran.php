<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mengambil data dari form index.php
    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];
    $sekolah = $_POST['sekolah'];
    $email = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    // 1. TENTUKAN PATH FOLDER UTAMA: BERKAS SISWA
    // Kita buat struktur: BERKAS SISWA / [NISN_SISWA] / file_kamu.pdf
    $main_folder = "BERKAS SISWA";
    $target_dir = $main_folder . "/" . $nisn . "/";

    // Cek apakah folder "BERKAS SISWA" dan sub-folder NISN sudah ada, jika belum buat otomatis
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true); 
    }

    // 2. FUNGSI OTOMATIS UNTUK MEMINDAHKAN BERKAS KE FOLDER
    function uploadKeFolder($fileInputName, $target_dir, $nisn, $namaBerkas) {
        // Cek apakah user mengupload file atau tidak ada error
        if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] == UPLOAD_ERR_NO_FILE) {
            return null; // Kembalikan null jika opsional (seperti KIP) dan tidak diisi
        }

        // Ambil ekstensi file asli (misal: pdf, jpg, png)
        $ext = pathinfo($_FILES[$fileInputName]['name'], PATHINFO_EXTENSION);
        
        // Format nama berkas otomatis: NISN_NAMABERKAS.ekstensi (Contoh: 008123_SKL.pdf)
        $new_file_name = $nisn . "_" . $namaBerkas . "." . $ext;
        $full_target_path = $target_dir . $new_file_name;
        
        // Proses pemindahan file dari temporary local ke folder BERKAS SISWA
        if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $full_target_path)) {
            return $full_target_path; // Jika sukses, return path string untuk disimpan ke database
        }
        return null;
    }

    // Jalankan fungsi upload otomatis untuk setiap berkas
    $file_skl    = uploadKeFolder('up_skl', $target_dir, $nisn, 'SKL');
    $file_raport = uploadKeFolder('up_raport', $target_dir, $nisn, 'RAPORT');
    $file_kk     = uploadKeFolder('up_kk', $target_dir, $nisn, 'KK');
    $file_kip    = uploadKeFolder('up_kip', $target_dir, $nisn, 'KIP'); // Ini opsional

    // 3. INTEGRASI DAN SIMPAN DATA KE DATABASE MYSQL
    try {
        $sql = "INSERT INTO users (nama, nisn, sekolah, email, jurusan, file_skl, file_raport, file_kk, file_kip) 
                VALUES (:nama, :nisn, :sekolah, :email, :jurusan, :skl, :raport, :kk, :kip)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nama' => $nama,
            ':nisn' => $nisn,
            ':sekolah' => $sekolah,
            ':email' => $email,
            ':jurusan' => $jurusan,
            ':skl' => $file_skl,
            ':raport' => $file_raport,
            ':kk' => $file_kk,
            ':kip' => $file_kip
        ]);

        // Nyalakan session untuk menampilkan data di dasbor.php
        session_start();
        $_SESSION['siswa'] = [
            'nama' => $nama,
            'nisn' => $nisn,
            'sekolah' => $sekolah,
            'email' => $email,
            'jurusan' => $jurusan,
            'status' => 'Proses Verifikasi / Review'
        ];

        // Lempar siswa ke halaman dasbor jika sukses
        header("Location: dasbor.php");
        exit();

    } catch (PDOException $e) {
        echo "<script>alert('Gagal menyimpan data ke database: " . $e->getMessage() . "'); window.history.back();</script>";
    }
}
?>