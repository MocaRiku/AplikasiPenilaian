<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Mahasiswa</title>

    <!-- Integrasi Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style> 
        body { background-color: #f8f9fa; }
        .card-header-form { background-color: #0d6efd; color: white; }
        
        .card-result { border: 1px solid #ddd; border-radius: 5px; margin-top: 20px; overflow: hidden; background: white; }
        .header-lulus { background-color: #198754; color: white; padding: 10px 15px; font-weight: bold; }
        .header-gagal { background-color: #dc3545; color: white; padding: 10px 15px; font-weight: bold; }
        .btn-lulus { background-color: #198754; color: white; border: none; }
        .btn-lulus:hover { background-color: #157347; color: white; }
        .btn-gagal { background-color: #dc3545; color: white; border: none; }
        .btn-gagal:hover { background-color: #bb2d3b; color: white; }
    </style>
</head>

<body>
    <div class="container mt-4 mb-5 px-5">
        <div class="card shadow-sm">
            <div class="card-header card-header-form text-center">
                <h1 class="h4 mb-0">Form Penilaian</h1>
            </div>
            <div class="card-body">
                <form method="post" id="formPenilaian">
                    <div class="mb-3">
                        <label class="form-label">Masukkan Nama</label>
                        <input type="text" class="form-control" name="nama" value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Masukkan NIM</label>
                        <input type="text" class="form-control" name="nim" value="<?php echo isset($_POST['nim']) ? htmlspecialchars($_POST['nim']) : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai Kehadiran (10%)</label>
                        <input type="number" class="form-control" name="kehadiran" placeholder="0 - 100" min="0" max="100" step="0.01" value="<?php echo isset($_POST['kehadiran']) ? $_POST['kehadiran'] : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai Tugas (20%)</label>
                        <input type="number" class="form-control" name="tugas" placeholder="0 - 100" min="0" max="100" step="0.01" value="<?php echo isset($_POST['tugas']) ? $_POST['tugas'] : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai UTS (30%)</label>
                        <input type="number" class="form-control" name="uts" placeholder="0 - 100" min="0" max="100" step="0.01" value="<?php echo isset($_POST['uts']) ? $_POST['uts'] : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai UAS (40%)</label>
                        <input type="number" class="form-control" name="uas" placeholder="0 - 100" min="0" max="100" step="0.01" value="<?php echo isset($_POST['uas']) ? $_POST['uas'] : ''; ?>">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="proses" class="btn btn-primary">Proses</button>
                    </div>
                </form>

                <?php
                if (isset($_POST['proses'])) {
                    // Ambil dan bersihkan input
                    $nama = trim($_POST['nama'] ?? '');
                    $nim = trim($_POST['nim'] ?? '');
                    $kehadiran = isset($_POST['kehadiran']) ? floatval($_POST['kehadiran']) : null;
                    $tugas = isset($_POST['tugas']) ? floatval($_POST['tugas']) : null;
                    $uts = isset($_POST['uts']) ? floatval($_POST['uts']) : null;
                    $uas = isset($_POST['uas']) ? floatval($_POST['uas']) : null;

                    // Validasi: semua kolom harus diisi dan angka dalam rentang 0-100
                    $valid = true;
                    if ($nama === '' || $nim === '') {
                        $valid = false;
                    }
                    if (!is_numeric($kehadiran) || $kehadiran < 0 || $kehadiran > 100) $valid = false;
                    if (!is_numeric($tugas) || $tugas < 0 || $tugas > 100) $valid = false;
                    if (!is_numeric($uts) || $uts < 0 || $uts > 100) $valid = false;
                    if (!is_numeric($uas) || $uas < 0 || $uas > 100) $valid = false;

                    if (!$valid) {
                        echo "<div class='alert alert-danger mt-3' role='alert'>Semua kolom harus diisi dengan nilai antara 0 hingga 100!</div>";
                    } else {
                        // Hitung nilai akhir
                        $nilai_akhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);

                        // Tentukan grade
                        if ($nilai_akhir >= 85) {
                            $grade = "A";
                        } elseif ($nilai_akhir >= 70) {
                            $grade = "B";
                        } elseif ($nilai_akhir >= 55) {
                            $grade = "C";
                        } elseif ($nilai_akhir >= 40) {
                            $grade = "D";
                        } else {
                            $grade = "E";
                        }

                        // Tentukan kelulusan
                        $lulus = true;
                        if ($nilai_akhir < 60) $lulus = false;
                        if ($kehadiran <= 70) $lulus = false; // Harus > 70
                        if ($tugas < 40 || $uts < 40 || $uas < 40) $lulus = false;

                        // Set warna & teks berdasarkan status
                        if ($lulus) {
                            $status_text = "LULUS";
                            $status_color = "text-success";
                            $header_class = "header-lulus";
                            $btn_class = "btn-lulus";
                        } else {
                            $status_text = "TIDAK LULUS";
                            $status_color = "text-danger";
                            $header_class = "header-gagal";
                            $btn_class = "btn-gagal";
                        }

                        // Tampilkan hasil
                        echo "
                        <div class='card-result'>
                            <div class='$header_class'>
                                Hasil Penilaian
                            </div>
                            <div class='p-3'>
                                <div class='row mb-3'>
                                    <div class='col-md-6 text-center'>
                                        <h5 class='mb-1'>Nama: " . htmlspecialchars($nama) . "</h5>
                                    </div>
                                    <div class='col-md-6 text-center'>
                                        <h5 class='mb-1'>NIM: " . htmlspecialchars($nim) . "</h5>
                                    </div>
                                </div>

                                <p class='mb-1'><strong>Nilai Kehadiran:</strong> {$kehadiran}%</p>
                                <p class='mb-1'><strong>Nilai Tugas:</strong> {$tugas}</p>
                                <p class='mb-1'><strong>Nilai UTS:</strong> {$uts}</p>
                                <p class='mb-1'><strong>Nilai UAS:</strong> {$uas}</p>
                                <br>
                                <p class='mb-1'><strong>Nilai Akhir:</strong> " . number_format($nilai_akhir, 2) . "</p>
                                <p class='mb-1'><strong>Grade:</strong> $grade</p>
                                <p class='mb-1'><strong>Status:</strong> <span class='$status_color fw-bold'>$status_text</span></p>
                            </div>
                            <div class='d-grid gap-2 p-3'>
                                <button onclick='resetForm()' class='btn $btn_class'>Selesai</button>
                            </div>
                        </div>
                        ";
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        // Hindari resubmit form saat refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        function resetForm() {
            window.location.href = window.location.pathname;
        }
    </script>

        <!-- ... bagian script sebelumnya ... -->

    <footer class="text-center text-muted small mt-5 pb-3">
        &copy; 2025 • Aplikasi Penilaian Mahasiswa oleh <strong>202431133_AzkaNazalla</strong>
    </footer>

</body>
</html>