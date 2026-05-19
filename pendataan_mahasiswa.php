<?php

function bersihkan($data){
    return htmlspecialchars(trim($data));
}

$hasil = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nama = bersihkan($_POST['nama']);
    $nim = bersihkan($_POST['nim']);
    $prodi = bersihkan($_POST['prodi']);
    $ipk = (float)$_POST['ipk'];
    $semester = (int)$_POST['semester'];

    if($ipk >= 3.50){
        $predikat = "Cumlaude";
    }
    elseif($ipk >= 3.00){
        $predikat = "Sangat Memuaskan";
    }
    elseif($ipk >= 2.75){
        $predikat = "Memuaskan";
    }
    else{
        $predikat = "Cukup";
    }

    $hasil = "
    <div class='alert alert-success mt-4'>
        <h5>Data Mahasiswa</h5>

        Nama: $nama <br>
        NIM: $nim <br>
        Prodi: $prodi <br>
        IPK: $ipk <br>
        Semester: $semester <br>
        Predikat: <b>$predikat</b>
    </div>
    ";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Pendataan Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Pendataan Mahasiswa</h2>

    <form method="POST">

        <input type="text" name="nama" class="form-control mb-3" placeholder="Nama" required>

        <input type="text" name="nim" class="form-control mb-3" placeholder="NIM" required>

        <select name="prodi" class="form-control mb-3" required>
            <option value="">-- Pilih Prodi --</option>
            <option>Teknologi Rekayasa Elektro</option>
            <option>Teknologi Rekayasa Internet</option>
            <option>Teknologi Rekayasa Instrumentasi dan Kontrol </option>
            <option>Teknologi Rekayasa Perangkat Lunak</option>
        </select>

        <input type="number" step="0.01" name="ipk" class="form-control mb-3" placeholder="IPK" required>

        <input type="number" name="semester" class="form-control mb-3" placeholder="Semester" required>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

    </form>

    <?= $hasil; ?>

</div>

</body>
</html>