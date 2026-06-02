<?php
include 'koneksi.php';

$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';


// =======================
// HAPUS DATA NILAI AWAL
// =======================

if(isset($_GET['hapus'])){

    $th = $_GET['hapus'];

    mysqli_query($conn,"
    DELETE FROM nilai_awal
    WHERE tahun='$th'
    ");

    echo "
    <script>
    alert('Data tahun $th berhasil dihapus');
    window.location='hasil.php';
    </script>
    ";
}



// =======================
// HAPUS DATA RESPONDEN
// =======================

if(isset($_GET['hapus_responden'])){

    $id = $_GET['hapus_responden'];

    mysqli_query($conn,"
    DELETE FROM penilaian
    WHERE id='$id'
    ");

    echo "
    <script>
    alert('Data responden berhasil dihapus');
    window.location='hasil.php?tahun=$tahun';
    </script>
    ";
}



// =======================
// AMBIL DATA TERAKHIR
// =======================

$data = null;

if($tahun != ''){

    $queryData = mysqli_query($conn,"
    SELECT *
    FROM nilai_awal
    WHERE tahun='$tahun'
    ORDER BY id DESC
    LIMIT 1
    ");

    if($queryData && mysqli_num_rows($queryData) > 0){

        $data = mysqli_fetch_assoc($queryData);

    }
}



// =======================
// MAX GLOBAL
// =======================

$max = 0;

if($tahun != ''){

    $q = mysqli_query($conn,"
    SELECT *
    FROM nilai_awal
    WHERE tahun='$tahun'
    ");

    while($d=mysqli_fetch_assoc($q)){

        for($i=1;$i<=6;$i++){

            if($d["i$i"] > $max){

                $max = $d["i$i"];

            }

        }

    }

}



// =======================
// AMBIL KRITERIA
// =======================

$kriteria = mysqli_query($conn,"
SELECT *
FROM kriteria
ORDER BY id ASC
");

?>

<!DOCTYPE html>
<html>

<head>

<title>Hasil SAW</title>

<style>

body{
    background:#e0f7f5;
    font-family:Arial;
}

.container{
    width:95%;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
}

h2{
    background:#20c997;
    color:white;
    padding:10px;
    border-radius:8px;
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th,td{
    border:1px solid #20c997;
    padding:10px;
    text-align:center;
    font-size:14px;
}

th{
    background:#20c997;
    color:white;
}

.total{
    font-weight:bold;
    background:#f1fffb;
}

.rating{
    margin-top:20px;
    padding:20px;
    text-align:center;
    color:white;
    border-radius:10px;
}

.select-box{
    margin-bottom:20px;
}

.btn{
    padding:8px 12px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.btn-hapus{
    background:#dc3545;
    color:white;
}

.btn-nilai{
    background:#6f42c1;
    color:white;
}

.btn-responden{
    background:#fd7e14;
    color:white;
}

.bintang{
    font-size:35px;
    margin-top:10px;
}

.judul{
    margin-top:40px;
    background:#20c997;
    color:white;
    padding:10px;
    border-radius:8px;
}

</style>

</head>

<body>

<div class="container">

<h2>Hasil Analisis Kepuasan Pasien BPJS</h2>



<!-- ========================= -->
<!-- PILIH TAHUN -->
<!-- ========================= -->

<div class="select-box">

<form method="GET">

<select name="tahun" required style="padding:8px; width:200px;">

<option value="">-- Pilih Tahun --</option>

<?php

$q = mysqli_query($conn,"
SELECT DISTINCT tahun
FROM nilai_awal
ORDER BY tahun DESC
");

while($d=mysqli_fetch_assoc($q)){

    $selected = ($tahun==$d['tahun']) ? 'selected' : '';

    echo "
    <option value='$d[tahun]' $selected>
    $d[tahun]
    </option>
    ";

}

?>

</select>

<button class="btn" style="background:#20c997;color:white;">
Tampilkan
</button>



<?php if($tahun!=''){ ?>

<a href="hasil.php?hapus=<?= $tahun ?>"
onclick="return confirm('Yakin hapus data tahun <?= $tahun ?> ?')">

<button type="button" class="btn btn-hapus">
Hapus Tahun
</button>

</a>


<?php } ?>

</form>

</div>



<?php if($tahun != '' && $data){ ?>

<table>

<tr>
<th>Kode</th>
<th>Kriteria</th>
<th>Bobot</th>
<th>Nilai</th>
<th>Rj</th>
<th>Wj × Rj</th>
</tr>

<?php

$i = 1;
$total = 0;

while($d=mysqli_fetch_assoc($kriteria)){

    $x = $data["i$i"];

    $r = $x / $max;

    $wr = $r * $d['bobot'];

    $total += $wr;

?>

<tr>

<td>C<?= $i ?></td>

<td><?= $d['nama_kriteria'] ?></td>

<td><?= $d['bobot'] ?></td>

<td><?= round($x,5) ?></td>

<td><?= round($r,5) ?></td>

<td><?= round($wr,5) ?></td>

</tr>

<?php

$i++;

}

$total = round($total,5);

?>

<tr class="total">

<td colspan="5">
Total
</td>

<td>
<?= $total ?>
</td>

</tr>

</table>



<?php

if($total >= 0.85){

    $ket = "Sangat Puas";
    $warna = "#20c997";
    $bintang = "⭐⭐⭐⭐⭐";

}elseif($total >= 0.70){

    $ket = "Puas";
    $warna = "#0d6efd";
    $bintang = "⭐⭐⭐⭐";

}elseif($total >= 0.55){

    $ket = "Cukup Puas";
    $warna = "#ffc107";
    $bintang = "⭐⭐⭐";

}else{

    $ket = "Kurang Puas";
    $warna = "#dc3545";
    $bintang = "⭐⭐";

}

?>



<div class="rating" style="background:<?= $warna ?>;">

<h3>
Nilai Preferensi = <?= $total ?>
</h3>

<h2>
<?= $ket ?>
</h2>

<div class="bintang">
<?= $bintang ?>
</div>

</div>

<?php } ?>



<!-- ====================================== -->
<!-- DATA RESPONDEN -->
<!-- ====================================== -->

<h3 class="judul">
Data Penilaian Semua Responden
</h3>

<table>

<tr>

<th>No</th>
<th>Tahun</th>

<th>C1 P1</th>
<th>C1 P2</th>
<th>C1 P3</th>
<th>C1 P4</th>

<th>C2 P1</th>
<th>C2 P2</th>
<th>C2 P3</th>
<th>C2 P4</th>

<th>C3 P1</th>
<th>C3 P2</th>
<th>C3 P3</th>
<th>C3 P4</th>

<th>C4 P1</th>
<th>C4 P2</th>
<th>C4 P3</th>
<th>C4 P4</th>

<th>C5 P1</th>
<th>C5 P2</th>
<th>C5 P3</th>
<th>C5 P4</th>

<th>C6 P1</th>
<th>C6 P2</th>
<th>C6 P3</th>
<th>C6 P4</th>
<th>Aksi</th>

</tr>

<?php

$no = 1;

$qResponden = mysqli_query($conn,"
SELECT *
FROM penilaian
ORDER BY id DESC
");

while($r=mysqli_fetch_assoc($qResponden)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $r['tahun'] ?></td>

<td><?= $r['c1_p1'] ?></td>
<td><?= $r['c1_p2'] ?></td>
<td><?= $r['c1_p3'] ?></td>
<td><?= $r['c1_p4'] ?></td>

<td><?= $r['c2_p1'] ?></td>
<td><?= $r['c2_p2'] ?></td>
<td><?= $r['c2_p3'] ?></td>
<td><?= $r['c2_p4'] ?></td>

<td><?= $r['c3_p1'] ?></td>
<td><?= $r['c3_p2'] ?></td>
<td><?= $r['c3_p3'] ?></td>
<td><?= $r['c3_p4'] ?></td>

<td><?= $r['c4_p1'] ?></td>
<td><?= $r['c4_p2'] ?></td>
<td><?= $r['c4_p3'] ?></td>
<td><?= $r['c4_p4'] ?></td>

<td><?= $r['c5_p1'] ?></td>
<td><?= $r['c5_p2'] ?></td>
<td><?= $r['c5_p3'] ?></td>
<td><?= $r['c5_p4'] ?></td>

<td><?= $r['c6_p1'] ?></td>
<td><?= $r['c6_p2'] ?></td>
<td><?= $r['c6_p3'] ?></td>
<td><?= $r['c6_p4'] ?></td>
<td>

<a href="hasil.php?hapus_responden=<?= $r['id'] ?>&tahun=<?= $tahun ?>"
onclick="return confirm('Yakin ingin menghapus data ini?')">

<button type="button" class="btn btn-hapus">
Hapus
</button>

</a>

</td>

</tr>

<?php } ?>

</table>


<a href="nilai_awal.php?tahun=<?= $tahun ?>">

<button type="button" class="btn btn-nilai">
Lihat Nilai Rata Rata
</button>

</a>
<br>

<a href="dashboard.php">
← Kembali ke Dashboard
</a>

</div>

</body>
</html>