<?php
// require '../module/dbconnect.php';

// if (!isset($_GET['q']) || trim($_GET['q']) === '') {
//     exit;
// }

// $q = '%' . trim($_GET['q']) . '%';

// try {
//     $pdo = db();
//     $stmt = $pdo->prepare("SELECT nama, asal_sekolah FROM siswa WHERE nama LIKE :q OR asal_sekolah LIKE :q LIMIT 10");
//     $stmt->execute(['q' => $q]);
//     $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

//     foreach ($results as $row) {
//         $nama = htmlspecialchars($row['nama']);
//         $sekolah = htmlspecialchars($row['asal_sekolah']);
//         echo "<li class='list-group-item list-group-item-action' onclick=\"pilihSiswa('$nama')\">$nama - <small>$sekolah</small></li>";
//     }
// } catch (PDOException $e) {
//     echo '<li class="list-group-item text-danger">Error: ' . $e->getMessage() . '</li>';
// }
require '../module/dbconnect.php';

if (!isset($_GET['q']) || trim($_GET['q']) === '') {
    exit;
}

$q = '%' . trim($_GET['q']) . '%';

try {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT nama, asal_sekolah FROM siswa WHERE nama LIKE :q OR asal_sekolah LIKE :q LIMIT 10");
    $stmt->execute(['q' => $q]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
        $nama = htmlspecialchars($row['nama'], ENT_QUOTES);
        $sekolah = htmlspecialchars($row['asal_sekolah'], ENT_QUOTES);
        echo "<li class='list-group-item list-group-item-action' onclick=\"pilihSiswa('$nama')\">$nama - <small>$sekolah</small></li>";
    }
} catch (PDOException $e) {
    echo '<li class="list-group-item text-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</li>';
}
