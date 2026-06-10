<section id="sec-login" class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card p-4 p-md-5">
                <h3 class="card-title text-center mb-2 fw-bold text-primary">Formulir Pendaftaran & Masuk</h3>
                <p class="text-muted text-center mb-4">SPMB SMKN 1 SIKUR TAHUN PELAJARAN 2026/2027</p>
                
                <form action="proses_pendaftaran.php" method="POST" enctype="multipart/form-data">
   <input type="file" name="up_skl"> 
</form>
                 action="proses_pendaftaran.php" method="POST" enctype="multipart/form-data">
                    
                    <h5 class="fw-bold border-bottom pb-2 mb-3 text-secondary"><i class="bi bi-person-fill me-2"></i>Identitas Diri</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">NISN</label>
                            <input type="number" name="nisn" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Asal Sekolah</label>
                            <input type="text" name="sekolah" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Alamat Email Aktif</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>

                    <h5 class="fw-bold border-bottom pb-2 mb-3 mt-4 text-secondary"><i class="bi bi-mortarboard me-2"></i>Pilihan Kompetensi Keahlian (Jurusan)</h5>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Salah Satu Jurusan:</label>
                        <select name="jurusan" class="form-select" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="Kuliner">Kuliner</option>
                            <option value="DKV (Desain Komunikasi Visual)">DKV</option>
                            <option value="Perhotelan">Perhotelan</option>
                            <option value="Teknik Grafika">Teknik Grafika</option>
                            <option value="Animasi">Animasi</option>
                            <option value="ULW (Usaha Layanan Wisata)">ULW</option>
                            <option value="Tata Busana">Tata Busana</option>
                            <option value="Tata Kecantikan">Tata Kecantikan</option>
                            <option value="K3R (Layanan Perawatan)">K3R</option>
                            <option value="KKBT">KKBT</option>
                        </select>
                    </div>

                    <h5 class="fw-bold border-bottom pb-2 mb-3 mt-4 text-secondary"><i class="bi bi-cloud-arrow-up me-2"></i>Upload Berkas Pendaftaran</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Upload Berkas SKL</label>
                            <input type="file" name="up_skl" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Upload Berkas Raport Semester Akhir</label>
                            <input type="file" name="up_raport" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Upload Berkas KK</label>
                            <input type="file" name="up_kk" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Upload Berkas KIP / PKH (Opsional)</label>
                            <input type="file" name="up_kip" class="form-control">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 shadow mt-3"><i class="bi bi-send-check me-2"></i>Kirim Pendaftaran</button>
                </form>
            </div>
        </div>
    </div>
</section>
