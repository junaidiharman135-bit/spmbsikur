<?php
session_start();
if (!isset($_SESSION['siswa'])) {
    header("Location: index.php");
    exit();
}
$siswa = $_SESSION['siswa'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dasbor Siswa - SMKN 1 SIKUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <h5>Selamat Datang,</h5>
                    <h4 class="fw-bold text-primary"><?php echo htmlspecialchars($siswa['nama']); ?></h4>
                    <hr>
                    <span class="badge bg-info text-dark p-2 fs-6"><?php echo $siswa['status']; ?></span>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card p-4">
                    <h4 class="fw-bold mb-4">Resume Pendaftaran Berhasil disave ke Folder Sistem</h4>
                    <table class="table table-bordered">
                        <tr><th>NISN</th><td><?php echo htmlspecialchars($siswa['nisn']); ?></td></tr>
                        <tr><th>Asal Sekolah</th><td><?php echo htmlspecialchars($siswa['sekolah']); ?></td></tr>
                        <tr><th>Email</th><td><?php echo htmlspecialchars($siswa['email']); ?></td></tr>
                        <tr><th>Jurusan Pilihan</th><td class="fw-bold text-success"><?php echo htmlspecialchars($siswa['jurusan']); ?></td></tr>
                    </table>
                    <a href="index.php" class="btn btn-danger mt-3">Keluar</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>