<?php
require 'module/dbconnect.php';
require 'fpdf/fpdf.php';

if (!isset($_GET['no_reg'])) {
    die("Nomor registrasi tidak ditemukan.");
}

$no_reg = $_GET['no_reg'];

try {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT * FROM siswa WHERE no_reg = :no_reg");
    $stmt->execute(['no_reg' => $no_reg]);
    $siswa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$siswa) {
        die("Data siswa tidak ditemukan.");
    }
} catch (PDOException $e) {
    die("Gagal mengambil data: " . $e->getMessage());
}

// Buat PDF
$pdf = new FPDF();
$pdf->AddPage();

// Judul
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Data Siswa',0,1,'C');
$pdf->Ln(5);

// Isi Tabel
$pdf->SetFont('Arial','',12);
$pdf->Cell(60,10,'No Registrasi',1,0);
$pdf->Cell(0,10,$siswa['no_reg'],1,1);

$pdf->Cell(60,10,'Nama',1,0);
$pdf->Cell(0,10,$siswa['nama'],1,1);

$pdf->Cell(60,10,'Jenis Kelamin',1,0);
$pdf->Cell(0,10,$siswa['jenis_kelamin'],1,1);

$pdf->Cell(60,10,'Alamat',1,0);
$pdf->MultiCell(0,10,$siswa['alamat'],1,1);

$pdf->Cell(60,10,'Agama',1,0);
$pdf->Cell(0,10,$siswa['agama'],1,1);

$pdf->Cell(60,10,'Asal Sekolah',1,0);
$pdf->Cell(0,10,$siswa['asal_sekolah'],1,1);

$pdf->Cell(60,10,'Jurusan',1,0);
$pdf->Cell(0,10,$siswa['jurusan'],1,1);

// Output
$pdf->Output("I", "data_siswa_{$siswa['no_reg']}.pdf");
