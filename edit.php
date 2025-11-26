<?php
require 'module/dbconnect.php';

$success = false; // flag untuk menampilkan popup

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Tangkap data form
    $no_reg = $_POST['no_reg'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $asal_sekolah = $_POST['asal_sekolah'] ?? '';
    $jurusan = $_POST['jurusan'] ?? '';

    try {
        $pdo = db();
        $stmt = $pdo->prepare("UPDATE siswa SET 
            nama = :nama, 
            jenis_kelamin = :jenis_kelamin, 
            alamat = :alamat, 
            agama = :agama, 
            asal_sekolah = :asal_sekolah, 
            jurusan = :jurusan
            WHERE no_reg = :no_reg");

        $stmt->execute([
            ':nama' => $nama,
            ':jenis_kelamin' => $jenis_kelamin,
            ':alamat' => $alamat,
            ':agama' => $agama,
            ':asal_sekolah' => $asal_sekolah,
            ':jurusan' => $jurusan,
            ':no_reg' => $no_reg
        ]);

        $success = true; // tampilkan modal sukses
    } catch (PDOException $e) {
        die("Gagal update data: " . $e->getMessage());
    }
}

// Ambil data siswa untuk ditampilkan di form edit
$no_reg = $_GET['no_reg'] ?? '';
$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM siswa WHERE no_reg = :no_reg");
$stmt->execute([':no_reg' => $no_reg]);
$siswa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$siswa) {
    die("Data siswa tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Edit Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />


</head>

<body>

    <div class="container mt-5">
        <h2>Edit Data Siswa</h2>
        <form method="POST" action="">
            <input type="hidden" name="no_reg" value="<?= htmlspecialchars($siswa['no_reg']) ?>" />

            <div class="mb-3">
                <label>Nama:</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($siswa['nama']) ?>" class="form-control" required />
            </div>
            <div class="mb-3">
                <label>Jenis Kelamin:</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="Laki-laki" <?= $siswa['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= $siswa['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Alamat:</label>
                <input type="text" name="alamat" value="<?= htmlspecialchars($siswa['alamat']) ?>" class="form-control" />
            </div>
            <div class="mb-3">
                <label>Agama:</label>
                <input type="text" name="agama" value="<?= htmlspecialchars($siswa['agama']) ?>" class="form-control" />
            </div>
            <div class="mb-3">
                <label>Asal Sekolah:</label>
                <input type="text" name="asal_sekolah" value="<?= htmlspecialchars($siswa['asal_sekolah']) ?>" class="form-control" />
            </div>
            <div class="mb-3">
                <label>Jurusan:</label>
                <input type="text" name="jurusan" value="<?= htmlspecialchars($siswa['jurusan']) ?>" class="form-control" />
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <!-- Modal Bootstrap -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="successModalLabel">Berhasil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Data siswa berhasil diubah.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!--AKhir modal Bootstrap -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        <?php if ($success): ?>
            var successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
            // Redirect setelah modal sukses ditutup
            document.getElementById('successModal').addEventListener('hidden.bs.modal', function() {
                window.location.href = "dashboard.php";
            });
        <?php endif; ?>
    </script>

</body>

</html>