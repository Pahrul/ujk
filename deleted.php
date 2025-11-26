<?php
require 'module/dbconnect.php';

if (!isset($_POST['no_reg'])) {
    die("ID siswa tidak ditemukan.");
}

$no_reg = $_POST['no_reg'];

try {
    $pdo = db();

    $stmt = $pdo->prepare("DELETE FROM siswa WHERE no_reg = :no_reg");
    $stmt->bindParam(':no_reg', $no_reg);
    $stmt->execute();

    // Redirect ke halaman dashboard setelah delete
    header("Location: dashboard.php?status=deleted");
    exit;
} catch (PDOException $e) {
    die("Gagal menghapus data: " . $e->getMessage());
} 

?>