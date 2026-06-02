<!DOCTYPE html>
<html>

<head>

<title>Analisis SAW Manual</title>

<style>

body{
    background:#e0f7f5;
    font-family:Arial;
    margin:0;
}

.container{
    width:85%;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.header{
    background:#20c997;
    color:white;
    padding:15px;
    text-align:center;
    border-radius:10px;
    margin-bottom:25px;
}

.box{
    background:#f8f9fa;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}

h3{
    margin-top:0;
    color:#20c997;
}

label{
    display:block;
    margin-top:12px;
    font-weight:bold;
}

input{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
    margin-top:5px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:8px;
    margin-top:20px;
    background:#20c997;
    color:white;
    font-size:16px;
    cursor:pointer;
    font-weight:bold;
}

.btn-hapus{
    background:#dc3545;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    border:1px solid #20c997;
    padding:10px;
    text-align:center;
}

th{
    background:#20c997;
    color:white;
}

.total{
    background:#f1fffb;
    font-weight:bold;
}

.hasil{
    margin-top:20px;
    padding:20px;
    border-radius:10px;
    text-align:center;
    color:white;
    font-size:20px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<div class="header">
<h2>Analisis Metode SAW</h2>
<p>Input Nilai Rata-rata Per Indikator</p>
</div>

<?php

// ====================================
// HAPUS HASIL
// ====================================

if(isset($_POST['hapus'])){

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;

}

?>

<form method="POST">

<div class="box">

<h3>Nilai Rata-rata Indikator</h3>

<label>C1 - Waktu Tunggu Pelayanan</label>
<input type="number" step="0.00001" name="i1" required>

<label>C2 - Keandalan Pelayanan</label>
<input type="number" step="0.00001" name="i2" required>

<label>C3 - Responsivitas</label>
<input type="number" step="0.00001" name="i3" required>

<label>C4 - Sikap Petugas</label>
<input type="number" step="0.00001" name="i4" required>

<label>C5 - Kenyamanan Fasilitas</label>
<input type="number" step="0.00001" name="i5" required>

<label>C6 - Informasi Pelayanan</label>
<input type="number" step="0.00001" name="i6" required>

</div>



<div class="box">

<h3>Bobot Kriteria</h3>

<label>Bobot C1</label>
<input type="number" step="0.00001" name="b1" required>

<label>Bobot C2</label>
<input type="number" step="0.00001" name="b2" required>

<label>Bobot C3</label>
<input type="number" step="0.00001" name="b3" required>

<label>Bobot C4</label>
<input type="number" step="0.00001" name="b4" required>

<label>Bobot C5</label>
<input type="number" step="0.00001" name="b5" required>

<label>Bobot C6</label>
<input type="number" step="0.00001" name="b6" required>

</div>

<button type="submit" name="analisis">
Proses Analisis SAW
</button>

<button type="submit" name="hapus" class="btn-hapus">
Hapus Hasil Penilaian
</button>

</form>



<?php

if(isset($_POST['analisis'])){

    $nilai = [
        (float)$_POST['i1'],
        (float)$_POST['i2'],
        (float)$_POST['i3'],
        (float)$_POST['i4'],
        (float)$_POST['i5'],
        (float)$_POST['i6']
    ];

    $bobot = [
        (float)$_POST['b1'],
        (float)$_POST['b2'],
        (float)$_POST['b3'],
        (float)$_POST['b4'],
        (float)$_POST['b5'],
        (float)$_POST['b6']
    ];


    // ====================================
    // MAX GLOBAL
    // ====================================

    $max = max($nilai);

    $total = 0;

?>



<div class="box">

<h3>Hasil Perhitungan SAW</h3>

<p>
<b>Max Global :</b> <?= $max ?>
</p>

<table>

<tr>
<th>Kode</th>
<th>Nilai</th>
<th>Normalisasi</th>
<th>Bobot</th>
<th>W × R</th>
</tr>

<?php

for($i=0; $i<6; $i++){

    // ====================================
    // NORMALISASI
    // ====================================

    $r = $nilai[$i] / $max;

    // ====================================
    // PERKALIAN BOBOT
    // ====================================

    $wr = $r * $bobot[$i];

    // ====================================
    // TOTAL
    // ====================================

    $total += $wr;

?>

<tr>

<td>C<?= $i+1 ?></td>

<td><?= $nilai[$i] ?></td>

<td><?= $r ?></td>

<td><?= $bobot[$i] ?></td>

<td><?= $wr ?></td>

</tr>

<?php } ?>

<tr class="total">

<td colspan="4">
Total Preferensi
</td>

<td>
<?= $total ?>
</td>

</tr>

</table>

</div>



<?php

// ====================================
// STATUS KEPUASAN
// ====================================

if($total >= 0.85){

    $status = "Sangat Puas";
    $warna = "#20c997";
    $bintang = "⭐⭐⭐⭐⭐";

}elseif($total >= 0.70){

    $status = "Puas";
    $warna = "#0d6efd";
    $bintang = "⭐⭐⭐⭐";

}elseif($total >= 0.55){

    $status = "Cukup Puas";
    $warna = "#ffc107";
    $bintang = "⭐⭐⭐";

}else{

    $status = "Kurang Puas";
    $warna = "#dc3545";
    $bintang = "⭐⭐";

}

?>

<div class="hasil" style="background:<?= $warna ?>;">

Nilai Preferensi = <?= $total ?>

<br><br>

<?= $status ?>

<br><br>

<?= $bintang ?>

</div>

<?php } ?>

</div>

</body>

</html>