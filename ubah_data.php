<?php
session_start();
if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}

require("function.php");

$id_buku = $_GET['id'];

$query = query("SELECT * FROM buku WHERE id_buku = $id_buku")[0];
$buku = $query;

// ketika tombol submit nya di klik
if(isset($_POST['tombol_submit'])){
    if(ubah_data($_POST) > 0){
        echo "
            <script>
                alert('Data berhasil diubah di database!');
                document.location.href = 'index.php';
            </script>
        ";
    }else{
        echo "
            <script>
                alert('Data gagal diubah di database!');
                document.location.href = 'index.php';
            </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR SECTION START -->
<nav class="navbar navbar-expand-lg navbar-light white bg-danger">
    <div class="container">
        <a class="navbar-brand text-white" href="#">SIMBS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        </div>
    </div>
</nav>
<!-- NAVBAR SECTION END -->

<div class="p-4 container">
    <div class="row">
        <h1 class="mb-2">Ubah Data Buku</h1>
        <a href="index.php" class="mb-2">Kembali</a>
        <div class="col-md-6">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" class="form-control" name="id" id="id" value="<?= $id_buku ?>" autocomplete="off">

                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Buku</label>
                    <input type="text" class="form-control" name="judul_buku" id="judul_buku" value="<?= $buku['judul_buku'] ?>" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Penulis</label>
                    <input type="text" class="form-control" name="penulis" id="penulis" value="<?= $buku['penulis'] ?>" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Penerbit</label>
                    <input type="text" class="form-control" name="penerbit" id="penerbit" value="<?= $buku['penerbit'] ?>" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tahun Terbit</label>
                    <input type="text" class="form-control" name="tahun_terbit" id="tahun_terbit" value="<?= $buku['tahun_terbit'] ?>" autocomplete="off">
                </div>
                <div class="mb-3">
                    <button type="submit" name="tombol_submit" class="btn-sm btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
