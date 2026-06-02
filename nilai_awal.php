<?php
include 'koneksi.php';

$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';


// ======================================================
// CEK TAHUN
// ======================================================

if($tahun == ''){

    echo "
    <script>
    alert('Tahun belum dipilih');
    window.location='hasil.php';
    </script>
    ";

    exit;
}


// ======================================================
// AMBIL SELURUH DATA RESPONDEN
// ======================================================

$q = mysqli_query($conn,"
SELECT *
FROM penilaian
WHERE tahun='$tahun'
");

$jml = mysqli_num_rows($q);


// ======================================================
// TOTAL SELURUH KRITERIA
// ======================================================

$total_c1 = 0;
$total_c2 = 0;
$total_c3 = 0;
$total_c4 = 0;
$total_c5 = 0;
$total_c6 = 0;


// ======================================================
// HITUNG RATA RATA DARI SELURUH RESPONDEN
// ======================================================

while($d=mysqli_fetch_assoc($q)){

    // =========================
    // RATA RATA C1
    // =========================
    $c1 = (
        $d['c1_p1'] +
        $d['c1_p2'] +
        $d['c1_p3'] +
        $d['c1_p4']
    ) / 4;

    // =========================
    // RATA RATA C2
    // =========================
    $c2 = (
        $d['c2_p1'] +
        $d['c2_p2'] +
        $d['c2_p3'] +
        $d['c2_p4']
    ) / 4;

    // =========================
    // RATA RATA C3
    // =========================
    $c3 = (
        $d['c3_p1'] +
        $d['c3_p2'] +
        $d['c3_p3'] +
        $d['c3_p4']
    ) / 4;

    // =========================
    // RATA RATA C4
    // =========================
    $c4 = (
        $d['c4_p1'] +
        $d['c4_p2'] +
        $d['c4_p3'] +
        $d['c4_p4']
    ) / 4;

    // =========================
    // RATA RATA C5
    // =========================
    $c5 = (
        $d['c5_p1'] +
        $d['c5_p2'] +
        $d['c5_p3'] +
        $d['c5_p4']
    ) / 4;

    // =========================
    // RATA RATA C6
    // =========================
    $c6 = (
        $d['c6_p1'] +
        $d['c6_p2'] +
        $d['c6_p3'] +
        $d['c6_p4']
    ) / 4;


    // =========================
    // TOTAL SELURUH RESPONDEN
    // =========================

    $total_c1 += $c1;
    $total_c2 += $c2;
    $total_c3 += $c3;
    $total_c4 += $c4;
    $total_c5 += $c5;
    $total_c6 += $c6;
}


// ======================================================
// CEGAH ERROR DATA KOSONG
// ======================================================

if($jml > 0){

    $rata_c1 = $total_c1 / $jml;
    $rata_c2 = $total_c2 / $jml;
    $rata_c3 = $total_c3 / $jml;
    $rata_c4 = $total_c4 / $jml;
    $rata_c5 = $total_c5 / $jml;
    $rata_c6 = $total_c6 / $jml;

}else{

    $rata_c1 = 0;
    $rata_c2 = 0;
    $rata_c3 = 0;
    $rata_c4 = 0;
    $rata_c5 = 0;
    $rata_c6 = 0;
}


// ======================================================
// HAPUS DATA LAMA AGAR TIDAK MENUMPUK
// ======================================================

mysqli_query($conn,"
DELETE FROM nilai_awal
WHERE tahun='$tahun'
");


// ======================================================
// SIMPAN DATA BARU HASIL RATA RATA
// ======================================================

mysqli_query($conn,"
INSERT INTO nilai_awal
(
    tahun,
    i1,
    i2,
    i3,
    i4,
    i5,
    i6
)
VALUES
(
    '$tahun',
    '$rata_c1',
    '$rata_c2',
    '$rata_c3',
    '$rata_c4',
    '$rata_c5',
    '$rata_c6'
)
");

?>

<!DOCTYPE html>
<html>

<head>

<title>Nilai Awal</title>

<style>

body{
    background:#e0f7f5;
    font-family:Arial;
}

.container{
    width:70%;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

h2{
    background:#20c997;
    color:white;
    padding:12px;
    text-align:center;
    border-radius:8px;
}

.info{
    margin-top:15px;
    background:#f1fffb;
    padding:12px;
    border-radius:8px;
    font-size:15px;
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

.btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 15px;
    background:#20c997;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

</style>

</head>

<body>

<div class="container">

<h2>
Nilai Awal Rata Rata Seluruh Responden
</h2>

<div class="info">
<b>Tahun Penelitian :</b> <?= $tahun ?>
</div>

<div class="info">
<b>Jumlah Responden :</b> <?= $jml ?>
</div>

<table>

<tr>
<th>Kode Kriteria</th>
<th>Nama Kriteria</th>
<th>Nilai Rata Rata</th>
</tr>

<tr>
<td>C1</td>
<td>Waktu Tunggu Pelayanan</td>
<td><?= round($rata_c1,5) ?></td>
</tr>

<tr>
<td>C2</td>
<td>Keandalan Pelayanan</td>
<td><?= round($rata_c2,5) ?></td>
</tr>

<tr>
<td>C3</td>
<td>Responsivitas</td>
<td><?= round($rata_c3,5) ?></td>
</tr>

<tr>
<td>C4</td>
<td>Sikap Petugas</td>
<td><?= round($rata_c4,5) ?></td>
</tr>

<tr>
<td>C5</td>
<td>Kenyamanan Fasilitas</td>
<td><?= round($rata_c5,5) ?></td>
</tr>

<tr>
<td>C6</td>
<td>Informasi Pelayanan</td>
<td><?= round($rata_c6,5) ?></td>
</tr>

</table>

<a href="hasil.php?tahun=<?= $tahun ?>" class="btn">
← Kembali ke Hasil SAW
</a>

</div>

</body>
</html>