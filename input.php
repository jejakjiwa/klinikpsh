<?php
session_start();
include 'koneksi.php';

/*
========================================
MODE AKSES
admin    = pakai login session
responden = tanpa login
========================================
*/
$role = isset($_GET['role']) ? $_GET['role'] : 'admin';

if($role == 'admin'){
    if(!isset($_SESSION['login'])){
        header("location:login.php");
        exit;
    }
}

// =======================
// SIMPAN DATA
// =======================
if(isset($_POST['simpan'])){

    $tahun = $_POST['tahun'];

    $simpan = mysqli_query($conn,"
    INSERT INTO penilaian
    (
        tahun,
        c1_p1,c1_p2,c1_p3,c1_p4,
        c2_p1,c2_p2,c2_p3,c2_p4,
        c3_p1,c3_p2,c3_p3,c3_p4,
        c4_p1,c4_p2,c4_p3,c4_p4,
        c5_p1,c5_p2,c5_p3,c5_p4,
        c6_p1,c6_p2,c6_p3,c6_p4
    )
    VALUES
    (
        '$tahun',

        '$_POST[c1_p1]','$_POST[c1_p2]','$_POST[c1_p3]','$_POST[c1_p4]',
        '$_POST[c2_p1]','$_POST[c2_p2]','$_POST[c2_p3]','$_POST[c2_p4]',
        '$_POST[c3_p1]','$_POST[c3_p2]','$_POST[c3_p3]','$_POST[c3_p4]',
        '$_POST[c4_p1]','$_POST[c4_p2]','$_POST[c4_p3]','$_POST[c4_p4]',
        '$_POST[c5_p1]','$_POST[c5_p2]','$_POST[c5_p3]','$_POST[c5_p4]',
        '$_POST[c6_p1]','$_POST[c6_p2]','$_POST[c6_p3]','$_POST[c6_p4]'
    )
    ");

    if($simpan){

        echo "<script>
        alert('Data berhasil disimpan');
        window.location='input.php?role=$role';
        </script>";

    }else{

        echo mysqli_error($conn);

    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Input Penilaian SAW</title>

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
    border-radius:15px;
    display:flex;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

/* LEFT */
.left{
    width:30%;
    background:#20c997;
    color:white;
    text-align:center;
    padding:30px;
}

.left img{
    width:160px;
    height:160px;
    border-radius:50%;
    border:5px solid white;
}

/* RIGHT */
.right{
    width:70%;
    padding:30px;
}

.header{
    background:#20c997;
    color:white;
    padding:15px;
    text-align:center;
    border-radius:10px;
    margin-bottom:20px;
}

.indikator{
    padding:18px;
    border-radius:12px;
    margin-bottom:18px;
}

.c1{background:#d1f7e8;}
.c2{background:#dbeafe;}
.c3{background:#fde2e4;}
.c4{background:#fff3cd;}
.c5{background:#e9d5ff;}
.c6{background:#ffd6a5;}

label{
    display:block;
    margin-top:10px;
    font-weight:bold;
}

select{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    margin-top:5px;
    background:white;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:8px;
    margin-top:15px;
    font-weight:bold;
    cursor:pointer;
}

.btn-simpan{background:#20c997;color:white;}
.btn-analisis{background:#0d6efd;color:white;}
.btn-back{background:#6c757d;color:white;}
.btn-logout{background:#dc3545;color:white;}

a{
    text-decoration:none;
}
</style>

</head>

<body>

<form method="POST">

<div class="container">

<!-- LEFT -->
<div class="left">
    <img src="logo.jpeg">
    <h2>Klinik Kepuasan</h2>
    <p>Sistem SAW Kepuasan Pasien</p>
</div>

<!-- RIGHT -->
<div class="right">

<div class="header">
    <h2>Input Penilaian Responden</h2>
</div>

<!-- TAHUN -->
<div class="indikator" style="background:#f1f1f1;">
    <h3>Pilih Tahun</h3>

    <select name="tahun" required>
        <option value="">-- Pilih Tahun --</option>
        <option value="2024">2024</option>
        <option value="2025">2025</option>
        <option value="2026">2026</option>
    </select>
</div>

<!-- C1 -->
<div class="indikator c1">

<h3>C1 - Waktu Tunggu Pelayanan</h3>

<label>
Apakah Anda merasa puas dengan jadwal pelayanan yang berjalan sesuai waktu yang telah ditentukan?
</label>

<select name="c1_p1" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan kecepatan proses pendaftaran pasien di klinik?
</label>

<select name="c1_p2" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan ketepatan waktu pelayanan yang diberikan oleh dokter?
</label>

<select name="c1_p3" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan kecepatan proses pengambilan obat di klinik?
</label>

<select name="c1_p4" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

</div>

<!-- C2 -->
<div class="indikator c2">

<h3>C2 - Keandalan Pelayanan</h3>

<label>
Apakah Anda merasa puas dengan proses pelayanan yang dilakukan sesuai prosedur di klinik?
</label>

<select name="c2_p1" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda merasa puas dengan pelayanan yang diberikan secara konsisten kepada setiap pasien?
</label>

<select name="c2_p2" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda merasa puas dengan kejelasan informasi pelayanan yang diberikan oleh petugas?
</label>

<select name="c2_p3" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan petugas yang bekerja sesuai dengan tugas dan tanggung jawabnya?
</label>

<select name="c2_p4" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

</div>

<!-- C3 -->
<div class="indikator c3">

<h3>C3 - Responsivitas</h3>

<label>
Apakah Anda puas dengan kecepatan petugas dalam merespon kebutuhan pasien?
</label>

<select name="c3_p1" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan bantuan yang diberikan petugas ketika pasien mengalami kesulitan?
</label>

<select name="c3_p2" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan penanganan keluhan pasien oleh petugas?
</label>

<select name="c3_p3" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan sikap ramah yang ditunjukkan oleh petugas kepada pasien?
</label>

<select name="c3_p4" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>
<!-- C4 -->
<div class="indikator c4">

<h3>C4 - Sikap Petugas</h3>

<label>
Apakah Anda puas dengan sikap ramah yang ditunjukkan oleh petugas kepada pasien?
</label>

<select name="c4_p1" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan sikap sopan petugas dalam memberikan pelayanan?
</label>

<select name="c4_p2" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan cara petugas menghargai pasien selama proses pelayanan?
</label>

<select name="c4_p3" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan sikap profesional petugas saat memberikan pelayanan?
</label>

<select name="c4_p4" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

</div>

<!-- C5 -->
<div class="indikator c5">

<h3>C5 - Kenyamanan Fasilitas</h3>

<label>
Apakah Anda puas dengan kebersihan ruang tunggu di klinik?
</label>

<select name="c5_p1" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan ketersediaan tempat duduk di ruang tunggu?
</label>

<select name="c5_p2" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan kenyamanan ruangan di klinik?
</label>

<select name="c5_p3" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan kelengkapan fasilitas pendukung pelayanan di klinik?
</label>

<select name="c5_p4" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

</div>

<!-- C6 -->
<div class="indikator c6">

<h3>C6 - Informasi Pelayanan</h3>

<label>
Apakah Anda puas dengan kejelasan informasi mengenai prosedur pelayanan di klinik?
</label>

<select name="c6_p1" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan kelengkapan informasi yang diberikan oleh petugas klinik?
</label>

<select name="c6_p2" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan kemudahan memperoleh informasi terkait jadwal pelayanan dan dokter?
</label>

<select name="c6_p3" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

<label>
Apakah Anda puas dengan cara petugas dalam menyampaikan informasi secara jelas dan mudah dipahami?
</label>

<select name="c6_p4" required>
<option value="" disabled selected>Pilih Rating</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>

</div>

<!-- BUTTON -->
<button type="submit" name="simpan" class="btn-simpan">
Simpan Data
</button>


<a href="logout.php">
<button type="button" class="btn-logout">
Logout
</button>
</a>

</div>
</div>

</form>

</body>
</html>