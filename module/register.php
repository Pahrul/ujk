<?php
if (!isset($_SESSION)) {
    session_start();
}

require_once $_SESSION["dir_root"] . "/module/ambildata.php";
$site_root = $_SESSION["site_root"];

$stmt = db()->prepare('SELECT * FROM category');
$stmt->execute();
$rowCategory = $stmt->fetchAll(db()::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <!--Navbar-->
    <div id="navbar-content">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <div class="container-fluid flex-column align-items-center">
                <!-- LOGO DI TENGAH -->

                <!-- TOGGLER -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- MENU DI TENGAH -->
                <div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
                    <ul class="navbar-nav text-center">
                        <a class="navbar-brand d-flex align-items-center me-4" href="#" id="nav-coffe">
                            <img src="images/kopi-senja.png" alt="logo" class="me-2" style="width: 30px; height: 30px" />
                            Pendaftaran Siswa
                        </a>

                        <li class="nav-item">
                            <a class="nav-link active" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#registrasi">Registrasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#menu">Menu</a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <hr>

    <!-- Konten -->
    <main class="container mt-5 pt-5">
        <h3 id="judul1" class="mb-4">Form Registrasi</h3>

        <form action="simpan.php" method="post">
            <!-- Nomer Registrasi -->
            <div class="mb-3">
                <label for="no_reg" class="form-label">Nomer Register</label>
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
                    <li>
                        <a class="dropdown-item" href="#" onclick="setAgama('Islam')">Islam</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="setAgama('Kristen')">Kristen</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="setAgama('Katolik')">Katolik</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="setAgama('Hindu')">Hindu</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="setAgama('Budha')">Budha</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="setAgama('Konghucu')">Konghucu</a>
                    </li>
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


</body>

</html>