<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Registrasi</title>
  <!-- Bootstrap -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="icon" href="images/favicon.png" type="image/png" />
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid flex-column align-items-center">
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div
        class="collapse navbar-collapse justify-content-center"
        id="navbarSupportedContent">
        <ul class="navbar-nav text-center">
          <li class="nav-item">
            <a class="navbar-brand d-flex align-items-center me-4" href="#">
              <img
                src="images/logo1.png"
                alt="logo"
                class="me-2"
                style="width: 30px; height: 30px" />
              Pendaftaran Siswa
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="index.html">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#registrasi">Registrasi</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="dashboard.php">Dashboard</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- Akhir Navbar -->

  <!-- Konten -->
  <main class="container mt-5 pt-5">
    <h3 id="judul1" class="mb-4">Form Registrasi</h3>

    <form action="simpan.php" method="post">
      <!-- Nomor Registrasi -->
      <div class="mb-3">
        <label for="no_reg" class="form-label">Nomor Register</label>
        <input
          type="text"
          class="form-control"
          id="no_reg"
          name="no_reg"
          placeholder="No Register" />
      </div>

      <!-- Nama Siswa -->
      <div class="mb-3">
        <label for="nama" class="form-label">Nama Siswa</label>
        <input
          type="text"
          class="form-control"
          id="nama"
          name="nama"
          placeholder="Nama Siswa" />
      </div>

      <!-- Jenis Kelamin -->
      <div class="mb-2">
        <label class="form-label d-block">Jenis Kelamin</label>
        <div class="form-check form-check-inline">
          <input
            class="form-check-input"
            type="radio"
            name="jenis_kelamin"
            id="laki"
            value="Laki-laki" />
          <label class="form-check-label" for="laki">Laki-laki</label>
        </div>
        <div class="form-check form-check-inline">
          <input
            class="form-check-input"
            type="radio"
            name="jenis_kelamin"
            id="perempuan"
            value="Perempuan" />
          <label class="form-check-label" for="perempuan">Perempuan</label>
        </div>
      </div>

      <!-- Alamat -->
      <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <input
          type="text"
          class="form-control"
          id="alamat"
          name="alamat"
          placeholder="Alamat" />
      </div>

      <!-- Dropdown Agama -->
      <div class="dropdown mt-3">
        <label class="form-label d-block">Agama</label>
        <button
          class="btn btn-secondary dropdown-toggle"
          type="button"
          id="dropdownAgama"
          data-bs-toggle="dropdown"
          aria-expanded="false">
          Pilih Agama
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownAgama">
          <li><a class="dropdown-item" href="#" onclick="setAgama('Islam')">Islam</a></li>
          <li><a class="dropdown-item" href="#" onclick="setAgama('Kristen')">Kristen</a></li>
          <li><a class="dropdown-item" href="#" onclick="setAgama('Katolik')">Katolik</a></li>
          <li><a class="dropdown-item" href="#" onclick="setAgama('Hindu')">Hindu</a></li>
          <li><a class="dropdown-item" href="#" onclick="setAgama('Budha')">Budha</a></li>
          <li><a class="dropdown-item" href="#" onclick="setAgama('Konghucu')">Konghucu</a></li>
        </ul>
        <input type="hidden" name="agama" id="selectedAgama" />
      </div>

      <!-- Asal Sekolah -->
      <div class="mt-3">
        <label for="asalSekolah" class="form-label">Asal Sekolah</label>
        <input
          type="text"
          class="form-control"
          id="asalSekolah"
          name="asal_sekolah"
          placeholder="Asal Sekolah" />
      </div>

      <!-- Jurusan -->
      <div class="mt-3">
        <label for="jurusan" class="form-label">Jurusan</label>
        <input
          type="text"
          class="form-control"
          id="jurusan"
          name="jurusan"
          placeholder="Jurusan" />
      </div>

      <!-- Buttons -->
      <div class="mt-4">
        <button type="submit" class="btn btn-primary me-2">Simpan</button>
        <button type="reset" class="btn btn-warning">Cancel</button>
      </div>
    </form>
  </main>

  <!-- Modal Sukses -->
  <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Registrasi Berhasil</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          Selamat, registrasi berhasil!
        </div>
        <div class="modal-footer">
          <button id="okButton" type="button" class="btn btn-success">OK</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Script -->
  <script>
    function setAgama(agama) {
      document.getElementById("dropdownAgama").textContent = agama;
      document.getElementById("selectedAgama").value = agama;
    }

    // cek status dari URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get("status") === "success") {
      var successModal = new bootstrap.Modal(document.getElementById("successModal"));
      successModal.show();
      document.getElementById("okButton").addEventListener("click", () => {
        window.location.href = "dashboard.php";
      });
    }
  </script>
</body>

</html>