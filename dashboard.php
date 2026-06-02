<?php
session_start();
include 'koneksi.php';

/* ======================================================
   PROTEKSI LOGIN
====================================================== */

if(!isset($_SESSION['login'])){
    header("location:login.php");
    exit;
}

/* ======================================================
   PEMBATASAN ROLE RESPONDEN
   - responden tidak boleh masuk dashboard
====================================================== */

if(isset($_SESSION['role']) && $_SESSION['role']=='responden'){
    header("location:input_penilaian.php");
    exit;
}

/* ======================================================
   TAHUN TERBARU
====================================================== */

$thn = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT MAX(tahun) as t 
FROM penilaian
"))['t'];

/* ======================================================
   JUMLAH RESPONDEN TAHUN TERBARU
====================================================== */

$jml = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as j 
FROM penilaian
WHERE tahun='$thn'
"))['j'];

/* ======================================================
   RATA RATA HASIL SAW
====================================================== */

$avg = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT AVG(total) as a 
FROM hasil_saw
"))['a'];

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#e0f7f5;
}

.sidebar{
    width:240px;
    height:100vh;
    position:fixed;
    background:#ffffff;
    border-right:1px solid #ddd;
    padding:20px;
}

.sidebar h5{
    margin-bottom:20px;
    color:#20c997;
}

.sidebar a{
    display:block;
    padding:10px;
    margin-bottom:10px;
    border-radius:8px;
    color:white;
    text-decoration:none;
    font-weight:500;
}

.menu-dashboard{background:#20c997;}
.menu-input{background:#0d6efd;}
.menu-analisis{background:#ffc107;color:black !important;}
.menu-hasil{background:#198754;}
.menu-laporan{background:#6f42c1;}
.menu-logout{background:#dc3545;}

.main{
    margin-left:260px;
    padding:20px;
    position:relative;
}

.logo-atas{
    position:absolute;
    top:20px;
    right:20px;
}

.logo-atas img{
    width:120px;
    border-radius:10px;
}

.header-box{
    background:#20c997;
    color:white;
    padding:30px;
    border-radius:12px;
    margin-bottom:20px;
}

.header-text h3{
    font-size:42px;
    font-weight:bold;
}

.header-text p{
    font-size:18px;
}

.card-custom{
    border:none;
    border-radius:12px;
    color:white;
    padding:20px;
}

.card-1{background:#20c997;}
.card-2{background:#0d6efd;}
.card-3{background:#ffc107;color:black;}

.info-klinik{
    margin-top:30px;
    background:white;
    padding:20px;
    border-radius:12px;
}

.info-klinik img{
    max-width:600px;
    width:100%;
    display:block;
    margin:auto;
    border-radius:10px;
}

.select-tahun{
    margin-top:25px;
    background:white;
    padding:15px;
    border-radius:10px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<h5><i class="bi bi-hospital"></i> Menu</h5>

<a href="dashboard.php" class="menu-dashboard">
<i class="bi bi-speedometer2"></i> Dashboard
</a>

<a href="input.php" class="menu-input">
<i class="bi bi-pencil-square"></i> Input
</a>

<a href="perhitungan.php" class="menu-analisis">
<i class="bi bi-calculator"></i> Analisis
</a>

<a href="hasil.php" class="menu-hasil">
<i class="bi bi-bar-chart"></i> Hasil
</a>

<a href="laporan.php" class="menu-laporan">
<i class="bi bi-file-earmark-text"></i> Laporan
</a>

<a href="logout.php" class="menu-logout">
<i class="bi bi-box-arrow-right"></i> Logout
</a>

</div>

<!-- MAIN -->
<div class="main">

<div class="logo-atas">
<img src="logo.jpeg">
</div>

<div class="header-box">
<div class="header-text">
<h3>Selamat Datang</h3>
<p>
Sistem Kepuasan Pasien BPJS
<br>
Klinik Pratama Sehati Husada
</p>
</div>
</div>

<div class="row">

<div class="col-md-4">
<div class="card-custom card-1">
<h4><?= $jml ?></h4>
<p><i class="bi bi-people"></i> Jumlah Responden Tahun <?= $thn ?></p>
</div>
</div>

<div class="col-md-4">
<div class="card-custom card-2">
<h4><?= $thn ?></h4>
<p><i class="bi bi-calendar"></i> Tahun Penelitian Terbaru</p>
</div>
</div>

<div class="col-md-4">
<div class="card-custom card-3">
<h4><?= round($avg,3) ?></h4>
<p><i class="bi bi-graph-up"></i> Rata-rata SAW</p>
</div>
</div>

</div>

<div class="select-tahun">

<h5 style="color:#20c997;">Pilih Tahun Analisis</h5>

<form method="GET" action="hasil.php">

<select name="tahun" class="form-control mb-2" required>

<option value="">-- Pilih Tahun --</option>

<?php
$q = mysqli_query($conn,"
SELECT DISTINCT tahun
FROM penilaian
ORDER BY tahun DESC
");

while($d=mysqli_fetch_assoc($q)){

    $jumlah_tahun = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM penilaian
    WHERE tahun='$d[tahun]'
    "))['total'];

?>

<option value="<?= $d['tahun'] ?>">
<?= $d['tahun'] ?> (<?= $jumlah_tahun ?> Responden)
</option>

<?php } ?>

</select>

<button class="btn btn-success">Lihat Hasil</button>

</form>

</div>

<div class="info-klinik">

<h4 style="color:#20c997;">Informasi Klinik</h4>

<p>
Klinik Pratama Sehati Husada memberikan pelayanan kesehatan rawat jalan dengan fokus pada kualitas pelayanan dan kepuasan pasien menggunakan metode Simple Additive Weighting (SAW).
</p>

<img src="gambar.jpg">

</div>

</div>

</body>
</html>