<!DOCTYPE html>
<html>
<head>
    <title>Konversi Nilai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Konversi Nilai</h2>

    <form method="POST">
        <input type="number" name="nilai" class="form-control mb-3" placeholder="Masukkan nilai 0-100" required>

        <button type="submit" class="btn btn-primary">
            Konversi
        </button>
    </form>

<?php

if(isset($_POST['nilai'])){

    $nilai = $_POST['nilai'];

    if($nilai >= 85){
        $grade = "A";
        $ket = "Sangat Baik";
        $warna = "success";
    }
    elseif($nilai >= 70){
        $grade = "B";
        $ket = "Baik";
        $warna = "primary";
    }
    elseif($nilai >= 55){
        $grade = "C";
        $ket = "Cukup";
        $warna = "warning";
    }
    elseif($nilai >= 40){
        $grade = "D";
        $ket = "Kurang";
        $warna = "danger";
    }
    else{
        $grade = "E";
        $ket = "Gagal";
        $warna = "dark";
    }

    echo "
    <div class='alert alert-$warna mt-3'>
        Grade: <b>$grade</b> <br>
        Keterangan: $ket
    </div>
    ";
}

?>

</div>

</body>
</html>