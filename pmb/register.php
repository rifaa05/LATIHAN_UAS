<?php
include 'koneksi.php';

if(isset($_POST['register'])){

    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($cek) > 0){

        echo "<script>
        alert('Email sudah terdaftar!');
        window.location='register.php';
        </script>";

    } else {

        mysqli_query($conn, "INSERT INTO users(nama,email,password)
        VALUES('$nama','$email','$password')");

        echo "<script>
        alert('Register berhasil!');
        window.location='login.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register PMB</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* =========================
   BODY
========================= */
body{
    margin:0;
    padding:0;
    min-height:100vh;

    background:
    linear-gradient(
        rgba(0,0,0,0.5),
        rgba(0,0,0,0.5)
    ),
    url('foto/bg3.png');

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;

    font-family:'Poppins', sans-serif;
}

/* =========================
   GLASS CARD
========================= */
.glass-card{

    background:rgba(255,255,255,0.08);

    border-radius:25px;

    backdrop-filter:blur(15px);

    border:1px solid rgba(255,255,255,0.15);

    box-shadow:
    0 8px 32px rgba(0,0,0,0.35);

    color:white;
}

/* =========================
   TITLE
========================= */
.title{
    font-weight:700;
    font-size:35px;
}

.subtitle{
    color:rgba(255,255,255,0.8);
    font-size:15px;
}

/* =========================
   INPUT
========================= */
.form-control{

    background:rgba(255,255,255,0.12);

    border:none;

    color:white;

    padding:14px;

    border-radius:12px;
}

.form-control:focus{

    background:rgba(255,255,255,0.18);

    color:white;

    box-shadow:none;

    border:1px solid #4da3ff;
}

.form-control::placeholder{
    color:rgba(255,255,255,0.7);
}

/* =========================
   BUTTON
========================= */
.btn-premium{

    background:linear-gradient(
        45deg,
        #0066ff,
        #00bfff
    );

    border:none;

    padding:13px;

    border-radius:12px;

    color:white;

    font-weight:600;

    transition:0.3s;
}

.btn-premium:hover{

    transform:translateY(-3px);

    background:linear-gradient(
        45deg,
        #0052cc,
        #0099ff
    );

    color:white;
}

/* =========================
   LINK
========================= */
.auth-link{
    color:#9fd3ff;
    text-decoration:none;
}

.auth-link:hover{
    text-decoration:underline;
}

</style>

</head>
<body>

<div class="container d-flex justify-content-center align-items-center"
style="min-height:100vh;">

<div class="glass-card p-5 col-md-5">

<div class="text-center mb-4">

<h2 class="title">
🎓 Register PMB
</h2>

<p class="subtitle">
Buat akun mahasiswa baru
</p>

</div>

<form method="POST">

<div class="mb-3">
<label class="mb-2">Nama Lengkap</label>

<input type="text"
name="nama"
class="form-control"
placeholder="Masukkan nama lengkap"
required>
</div>

<div class="mb-3">
<label class="mb-2">Email</label>

<input type="email"
name="email"
class="form-control"
placeholder="Masukkan email"
required>
</div>

<div class="mb-4">
<label class="mb-2">Password</label>

<input type="password"
name="password"
class="form-control"
placeholder="Masukkan password"
required>
</div>

<button class="btn btn-premium w-100"
name="register">

<i class="fa fa-user-plus"></i>
Daftar Sekarang

</button>

</form>

<div class="text-center mt-4">

Sudah punya akun?
<a href="login.php" class="auth-link">
Login disini
</a>

</div>

</div>

</div>

</body>
</html>