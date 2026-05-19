<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $prodi = $_POST['prodi'];

    mysqli_query($conn, "UPDATE mahasiswa SET
        nama='$nama',
        nim='$nim',
        prodi='$prodi'
        WHERE id='$id'
    ");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Data Mahasiswa</h2>

    <form method="POST">

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= $row['nama']; ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" value="<?= $row['nim']; ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Prodi</label>
            <input type="text" name="prodi" value="<?= $row['prodi']; ?>" class="form-control">
        </div>

        <button type="submit" name="submit" class="btn btn-warning">
            Update
        </button>

    </form>

</div>

</body>
</html>