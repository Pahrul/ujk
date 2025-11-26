<?php
require 'module/dbconnect.php';

// try {
//   $pdo = db();
//   $stmt = $pdo->query("SELECT * FROM siswa ORDER BY no_reg ASC");
//   $siswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
// } catch (PDOException $e) {
//   die("Gagal mengambil data: " . $e->getMessage());
// }
try {
  $pdo = db();

  // Tambahkan logika pencarian di sini
  $search = '';
  if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
  }

  // Ubah query berdasarkan input search
  if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM siswa WHERE nama LIKE :search OR asal_sekolah LIKE :search ORDER BY no_reg ASC");
    $stmt->execute(['search' => "%$search%"]);
  } else {
    $stmt = $pdo->query("SELECT * FROM siswa ORDER BY no_reg ASC");
  }

  $siswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  die("Gagal mengambil data: " . $e->getMessage());
}
?>

<!--Modal Boostrap -->
<?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    ✅ Data siswa berhasil diperbarui.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
  <div class="modal fade show" id="deletedModal" tabindex="-1" aria-labelledby="deletedModalLabel" aria-modal="true" style="display:block;">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="deletedModalLabel">Berhasil</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="window.location.href='dashboard.php'"></button>
        </div>
        <div class="modal-body">
          ✅ Data siswa berhasil dihapus.
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="window.location.href='dashboard.php'">Tutup</button>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Dashboard Data Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    html,
    body {
      height: 100%;
      /* penuh tinggi layar */
      margin: 0;
      display: flex;
      flex-direction: column;
      /* body jadi flex container */
    }

    body>.container {
      flex: 1;
      /* konten utama fleksibel */
    }
  </style>

  <link rel="stylesheet" href="css/style.css" />
  <link rel="icon" href="images/favicon.png" type="image/png" />

</head>


<body>
  <?php require_once 'module/navbar.php' ?>
  <div class="container mt-5">
    <h2 class="my-4">Data Siswa</h2>
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <a href="form_registrasi.php" class="btn btn-primary">Tambah Data</a>

      <!-- Form Search dengan Autocomplete -->
      <form class="d-flex" role="search" autocomplete="off">
        <div style="position: relative;">
          <input class="form-control form-control-sm me-2" type="text" name="search" placeholder="Cari siswa..." aria-label="Search" id="searchInput" style="max-width: 200px;">
          <ul id="suggestBox" class="list-group position-absolute" style="z-index: 999; max-height: 200px; overflow-y: auto; width: 100%; display: none;"></ul>
        </div>
        <button class="btn btn-outline-success btn-sm" type="submit">Search</button>
      </form>

    </div>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>No Registrasi</th>
          <th>Nama</th>
          <th>Jenis Kelamin</th>
          <th>Alamat</th>
          <th>Agama</th>
          <th>Asal Sekolah</th>
          <th>Jurusan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($siswa) > 0): ?>
          <?php foreach ($siswa as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['no_reg']) ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
              <td><?= htmlspecialchars($row['alamat']) ?></td>
              <td><?= htmlspecialchars($row['agama']) ?></td>
              <td><?= htmlspecialchars($row['asal_sekolah']) ?></td>
              <td><?= htmlspecialchars($row['jurusan']) ?></td>
              <td>
                <a href="edit.php?no_reg=<?= urlencode($row['no_reg']) ?>" class="btn btn-warning btn-sm">Edit</a>
                <button type="button"
                  class="btn btn-danger btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#confirmDeleteModal"
                  data-no_reg="<?= htmlspecialchars($row['no_reg']) ?>">
                  Delete
                </button>
                <!-- Tombol Print -->
                <a href="print.php?no_reg=<?= urlencode($row['no_reg']) ?>"
                  target="_blank"
                  class="btn btn-success btn-sm">
                  Print
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center">Data tidak ditemukan</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>



  <!-- Modal Konfirmasi Delete -->
  <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form id="deleteForm" method="POST" action="deleted.php">
        <input type="hidden" name="no_reg" id="deleteNoReg" value="" />
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="confirmDeleteModalLabel">Konfirmasi Hapus Data</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Apakah Anda yakin ingin menghapus data siswa ini?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Hapus</button>
          </div>
        </div>
      </form>
    </div>
  </div>


  <footer class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="socials mb-3">
      <a href="#"><i class="bi bi-instagram"></i></a>
      <a href="#"><i class="bi bi-twitter"></i></a>
      <a href="#"> <i class="bi bi-facebook"></i></a>
      <a href="https://wa.me/6281513729971"><i class="bi bi-whatsapp"></i></a>
    </div>

    <p class="text-white fw-bold">
      Created with <i class="bi bi-heart-fill text-danger"></i> by
      <a href="https://www.instagram.com/relawan_212/" class="text-white fw-bold">Fachroel</a>
    </p>
  </footer>
  <!-- Akhir Footer -->



  <!-- Script untuk isi no_reg di modal saat Delete diklik -->
  <script>
    var confirmDeleteModal = document.getElementById('confirmDeleteModal');
    confirmDeleteModal.addEventListener('show.bs.modal', function(event) {
      var button = event.relatedTarget; // tombol yang memicu modal
      var noReg = button.getAttribute('data-no_reg'); // ambil no_reg dari tombol
      var inputNoReg = confirmDeleteModal.querySelector('#deleteNoReg');
      inputNoReg.value = noReg;
    });
  </script>

  <!--Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <!--Fitur Search Ajax -->
  <script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
      const query = this.value;
      const suggestBox = document.getElementById('suggestBox');

      if (query.length === 0) {
        suggestBox.style.display = 'none';
        suggestBox.innerHTML = '';
        return;
      }

      fetch('ajax/cari_siswa.php?q=' + encodeURIComponent(query))
        .then(response => response.text())
        .then(data => {
          if (data.trim() !== '') {
            suggestBox.innerHTML = data;
            suggestBox.style.display = 'block';
          } else {
            suggestBox.innerHTML = '';
            suggestBox.style.display = 'none';
          }
        });
    });

    function pilihSiswa(nama) {
      document.getElementById('searchInput').value = nama;
      document.getElementById('suggestBox').style.display = 'none';
    }
  </script>

</body>

</html>