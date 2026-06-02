<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $q = mysqli_query($conn,"
    SELECT * FROM admin 
    WHERE username='$user' AND password='$pass'
    ");

    if(mysqli_num_rows($q)>0){

        $_SESSION['login'] = true;
        $_SESSION['role'] = 'admin';

        header("location:dashboard.php");
        exit;

    } else {
        $error = "Login gagal";
    }
}


// ==========================
// MASUK SEBAGAI RESPONDEN
// TANPA LOGIN
// ==========================

if(isset($_POST['responden'])){

    $_SESSION['login'] = true;
    $_SESSION['role'] = 'responden';

    header("location:input.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

body{
    background:#e0f7f5;
    font-family:Arial;
}

.box{
    width:320px;
    margin:120px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    width:100%;
    padding:10px;
    border:none;
    border-radius:6px;
    margin-top:10px;
    cursor:pointer;
    font-weight:bold;
}

.btn-admin{
    background:#20c997;
    color:white;
}

.btn-responden{
    background:#0d6efd;
    color:white;
}

.error{
    color:red;
    font-size:13px;
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="box">

<h3>Login Sistem</h3>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<form method="POST">

<input type="text" name="username" placeholder="Username">

<input type="password" name="password" placeholder="Password">

<button name="login" class="btn-admin">
Login Admin
</button>

<button name="responden" class="btn-responden" type="submit">
Masuk Sebagai Responden
</button>

</form>

</div>

</body>
</html>