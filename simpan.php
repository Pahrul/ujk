<?php
require 'module/dbconnect.php'; // pastikan file koneksi ini berada di folder yang sama

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Tangkap data dari form
    $no_reg        = $_POST['no_reg'] ?? '';
    $nama          = $_POST['nama'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $alamat        = $_POST['alamat'] ?? '';
    $agama         = $_POST['agama'] ?? '';
    $asal_sekolah  = $_POST['asal_sekolah'] ?? '';
    $jurusan       = $_POST['jurusan'] ?? '';

    // Validasi sederhana (opsional)
    if (empty($no_reg) || empty($nama) || empty($jenis_kelamin)) {
        die("No register, Nama, dan Jenis Kelamin wajib diisi.");
    }

    try {
        $pdo = db();

        // Query INSERT
        $stmt = $pdo->prepare("INSERT INTO siswa (no_reg, nama, jenis_kelamin, alamat, agama, asal_sekolah, jurusan) 
                               VALUES (:no_reg, :nama, :jenis_kelamin, :alamat, :agama, :asal_sekolah, :jurusan)");

        // Bind parameters
        $stmt->bindParam(':no_reg', $no_reg);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':jenis_kelamin', $jenis_kelamin);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':agama', $agama);
        $stmt->bindParam(':asal_sekolah', $asal_sekolah);
        $stmt->bindParam(':jurusan', $jurusan);

        // Eksekusi
        $stmt->execute();

        // Redirect atau tampilkan pesan sukses
        echo "Selamat Registrasi Berhasil";
        header("Location: form_registrasi.php?status=success");
        exit;

    } catch (PDOException $e) {
        die("Gagal menyimpan data: " . $e->getMessage());
    }
} else {
    die("Akses tidak valid.");
}
