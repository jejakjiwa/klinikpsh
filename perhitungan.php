<?php
include 'koneksi.php';


// ======================================================
// HITUNG JUMLAH RESPONDEN
// ======================================================

$jml_responden = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM penilaian
"));


// ======================================================
// CEGAH ERROR JIKA DATA KOSONG
// ======================================================

if($jml_responden == 0){

    echo "
    <script>
    alert('Data responden masih kosong');
    window.location='input.php';
    </script>
    ";

    exit;
}


// ======================================================
// AMBIL SEMUA DATA RESPONDEN
// ======================================================

$data = mysqli_query($conn,"
SELECT * FROM penilaian
");


// ======================================================
// TOTAL GLOBAL
// ======================================================

$total_i1 = 0;
$total_i2 = 0;
$total_i3 = 0;
$total_i4 = 0;
$total_i5 = 0;
$total_i6 = 0;


// ======================================================
// AMBIL TAHUN TERBARU
// ======================================================

$tahun_data = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT tahun
FROM penilaian
ORDER BY id DESC
LIMIT 1
"));

$tahun = $tahun_data['tahun'];


// ======================================================
// HITUNG RATA RATA SELURUH RESPONDEN
// ======================================================

while($d = mysqli_fetch_assoc($data)){

    $i1 = (
        $d['c1_p1'] +
        $d['c1_p2'] +
        $d['c1_p3'] +
        $d['c1_p4']
    ) / 4;


    $i2 = (
        $d['c2_p1'] +
        $d['c2_p2'] +
        $d['c2_p3'] +
        $d['c2_p4']
    ) / 4;


    $i3 = (
        $d['c3_p1'] +
        $d['c3_p2'] +
        $d['c3_p3'] +
        $d['c3_p4']
    ) / 4;


    $i4 = (
        $d['c4_p1'] +
        $d['c4_p2'] +
        $d['c4_p3'] +
        $d['c4_p4']
    ) / 4;


    $i5 = (
        $d['c5_p1'] +
        $d['c5_p2'] +
        $d['c5_p3'] +
        $d['c5_p4']
    ) / 4;


    $i6 = (
        $d['c6_p1'] +
        $d['c6_p2'] +
        $d['c6_p3'] +
        $d['c6_p4']
    ) / 4;



    $total_i1 += $i1;
    $total_i2 += $i2;
    $total_i3 += $i3;
    $total_i4 += $i4;
    $total_i5 += $i5;
    $total_i6 += $i6;
}


// ======================================================
// RATA RATA AKHIR
// ======================================================

$i1_final = round($total_i1 / $jml_responden,5);
$i2_final = round($total_i2 / $jml_responden,5);
$i3_final = round($total_i3 / $jml_responden,5);
$i4_final = round($total_i4 / $jml_responden,5);
$i5_final = round($total_i5 / $jml_responden,5);
$i6_final = round($total_i6 / $jml_responden,5);


// ======================================================
// HAPUS NILAI AWAL LAMA SESUAI TAHUN
// ======================================================

mysqli_query($conn,"
DELETE FROM nilai_awal
WHERE tahun='$tahun'
");


// ======================================================
// SIMPAN NILAI AWAL BARU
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

'$i1_final',
'$i2_final',
'$i3_final',
'$i4_final',
'$i5_final',
'$i6_final'
)
");


// ======================================================
// AMBIL DATA NILAI AWAL TERBARU
// ======================================================

$data_nilai = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM nilai_awal
WHERE tahun='$tahun'
ORDER BY id DESC
LIMIT 1
"));


// ======================================================
// MAX GLOBAL
// ======================================================

$max = 0;

for($i=1;$i<=6;$i++){

    if($data_nilai["i$i"] > $max){

        $max = $data_nilai["i$i"];

    }
}


// ======================================================
// AMBIL BOBOT
// ======================================================

$bobot = [];

$q = mysqli_query($conn,"
SELECT *
FROM kriteria
ORDER BY id ASC
");

while($d=mysqli_fetch_assoc($q)){

    $bobot[] = $d['bobot'];

}


// ======================================================
// HITUNG SAW
// ======================================================

$total = 0;

$normalisasi = [];

$hasil_wr = [];

for($i=1;$i<=6;$i++){

    $x = $data_nilai["i$i"];

    $r = round($x / $max,5);

    $wr = round($r * $bobot[$i-1],5);

    $normalisasi[$i] = $r;

    $hasil_wr[$i] = $wr;

    $total += $wr;
}

$total = round($total,5);


// ======================================================
// STATUS KEPUASAN
// ======================================================

if($total >= 0.85){

    $status = "Sangat Puas";
    $bintang = "⭐⭐⭐⭐⭐";

}elseif($total >= 0.70){

    $status = "Puas";
    $bintang = "⭐⭐⭐⭐";

}elseif($total >= 0.55){

    $status = "Cukup Puas";
    $bintang = "⭐⭐⭐";

}else{

    $status = "Kurang Puas";
    $bintang = "⭐⭐";

}


// ======================================================
// CEK DATA HASIL SAW
// ======================================================

$cek_hasil = mysqli_query($conn,"
SELECT *
FROM hasil_saw
WHERE id_nilai_awal='".$data_nilai['id']."'
");


// ======================================================
// UPDATE ATAU INSERT HASIL SAW
// ======================================================

if(mysqli_num_rows($cek_hasil) > 0){

    mysqli_query($conn,"
    UPDATE hasil_saw SET

    total='$total',
    ranking='$bintang',
    status_kepuasan='$status'

    WHERE id_nilai_awal='".$data_nilai['id']."'
    ");

}else{

    mysqli_query($conn,"
    INSERT INTO hasil_saw
    (
        id_nilai_awal,
        total,
        ranking,
        status_kepuasan,
        created_at
    )

    VALUES
    (
        '".$data_nilai['id']."',
        '$total',
        '$bintang',
        '$status',
        NOW()
    )
    ");

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Perhitungan SAW</title>

<style>

body{
    background:#e0f7f5;
    font-family:Arial;
}

.container{
    width:90%;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:10px;
}

.header{
    background:#20c997;
    color:white;
    padding:15px;
    text-align:center;
    border-radius:10px;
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

.info{
    background:#f8f9fa;
    padding:15px;
    border-radius:8px;
    margin-top:15px;
    text-align:center;
}

.bintang{
    font-size:35px;
    margin-top:10px;
}

.btn{
    display:inline-block;
    padding:12px 18px;
    background:#20c997;
    color:white;
    text-decoration:none;
    border-radius:8px;
    margin-top:15px;
}

</style>

</head>

<body>

<div class="container">

<div class="header">
<h2>Perhitungan Metode SAW</h2>
</div>

<div class="info">
<b>Tahun :</b> <?= $tahun ?>
</div>

<div class="info">
<b>Jumlah Responden :</b> <?= $jml_responden ?>
</div>

<div class="info">
<b>Max Global :</b> <?= round($max,5) ?>
</div>


<table>

<tr>
<th>Kode</th>
<th>Nilai Awal</th>
<th>Normalisasi</th>
<th>Bobot</th>
<th>W × R</th>
</tr>

<?php for($i=1;$i<=6;$i++){ ?>

<tr>

<td>C<?= $i ?></td>

<td><?= $data_nilai["i$i"] ?></td>

<td><?= $normalisasi[$i] ?></td>

<td><?= $bobot[$i-1] ?></td>

<td><?= $hasil_wr[$i] ?></td>

</tr>

<?php } ?>

<tr class="total">

<td colspan="4">
Total Nilai SAW
</td>

<td>
<?= $total ?>
</td>

</tr>

</table>


<div class="info">

<h2>
Status Kepuasan :
<?= $status ?>
</h2>

<div class="bintang">
<?= $bintang ?>
</div>

<h3>
Nilai Preferensi :
<?= $total ?>
</h3>

</div>

<br>

<a href="hasil.php" class="btn">
➡ Lihat Hasil
</a>

</div>

</body>
</html>