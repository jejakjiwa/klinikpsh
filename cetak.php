<?php
include 'koneksi.php';


// ======================================================
// AMBIL DATA HASIL SAW + JUMLAH RESPONDEN
// ======================================================

$query = mysqli_query($conn,"
SELECT 
    h.*,
    n.tahun
FROM hasil_saw h
LEFT JOIN nilai_awal n
ON h.id_nilai_awal = n.id
ORDER BY h.id DESC
");


// ======================================================
// CEK QUERY
// ======================================================

if(!$query){

    die("Query Error : " . mysqli_error($conn));

}


// ======================================================
// HITUNG JUMLAH RESPONDEN
// ======================================================

$total_responden = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM penilaian
"));

?>

<!DOCTYPE html>
<html>

<head>

<title>Cetak Laporan</title>

<style>

body{
    font-family:Arial;
    padding:20px;
    color:#000;
}

.judul{
    text-align:center;
    margin-bottom:20px;
}

.judul h2{
    margin:0;
    color:#20c997;
}

.judul p{
    margin-top:5px;
}

.info{
    margin-top:20px;
    margin-bottom:20px;
}

.info table{
    width:50%;
    border-collapse:collapse;
}

.info td{
    padding:6px;
    border:none;
    text-align:left;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    border:1px solid black;
    padding:10px;
    text-align:center;
}

th{
    background:#20c997;
    color:white;
}

.footer{
    margin-top:40px;
    width:100%;
}

.ttd{
    float:right;
    text-align:center;
    width:250px;
}

.status-puas{
    color:green;
    font-weight:bold;
}

.status-cukup{
    color:orange;
    font-weight:bold;
}

.status-kurang{
    color:red;
    font-weight:bold;
}

</style>

</head>

<body>

<!-- ====================================================== -->
<!-- JUDUL -->
<!-- ====================================================== -->

<div class="judul">

<h2>
Laporan Hasil Analisis Kepuasan Pasien
</h2>

<p>
Klinik Pratama Sehati Husada
</p>

</div>



<!-- ====================================================== -->
<!-- INFO LAPORAN -->
<!-- ====================================================== -->

<div class="info">

<table>

<tr>
<td><b>Tanggal Cetak</b></td>
<td>: <?= date('d-m-Y') ?></td>
</tr>

<tr>
<td><b>Jumlah Responden</b></td>
<td>: <?= $total_responden ?> Responden</td>
</tr>

</table>

</div>



<!-- ====================================================== -->
<!-- TABEL -->
<!-- ====================================================== -->

<table>

<tr>

<th>No</th>
<th>Tahun Penelitian</th>
<th>Jumlah Responden</th>
<th>Nilai SAW</th>
<th>Ranking</th>
<th>Status Kepuasan</th>
<th>Tanggal Perhitungan</th>

</tr>

<?php

$no = 1;

while($d = mysqli_fetch_assoc($query)){

    // ==========================
    // STATUS WARNA
    // ==========================

    if($d['status_kepuasan'] == "Sangat Puas" || $d['status_kepuasan'] == "Puas"){

        $class = "status-puas";

    }elseif($d['status_kepuasan'] == "Cukup Puas"){

        $class = "status-cukup";

    }else{

        $class = "status-kurang";

    }

echo "

<tr>

<td>".$no++."</td>

<td>".$d['tahun']."</td>

<td>".$total_responden."</td>

<td>".$d['total']."</td>

<td>".$d['ranking']."</td>

<td class='$class'>".$d['status_kepuasan']."</td>

<td>".$d['created_at']."</td>

</tr>

";

}

?>

</table>



<!-- ====================================================== -->
<!-- KESIMPULAN -->
<!-- ====================================================== -->

<br><br>

<?php

$qKesimpulan = mysqli_query($conn,"
SELECT *
FROM hasil_saw
ORDER BY id DESC
LIMIT 1
");

$kesimpulan = mysqli_fetch_assoc($qKesimpulan);

if($kesimpulan){

echo "

<b>Kesimpulan :</b><br><br>

Berdasarkan hasil perhitungan metode SAW,
diperoleh nilai preferensi sebesar
<b>".$kesimpulan['total']."</b>
dengan status kepuasan pasien yaitu
<b>".$kesimpulan['status_kepuasan']."</b>.

";

}

?>



<!-- ====================================================== -->
<!-- TANDA TANGAN -->
<!-- ====================================================== -->

<div class="footer">

<div class="ttd">

<p>
Medan, <?= date('d-m-Y') ?>
</p>

<br><br><br>

<p>
_____________________
</p>

</div>

</div>



<!-- ====================================================== -->
<!-- PRINT -->
<!-- ====================================================== -->

<script>

window.print();

</script>

</body>
</html>