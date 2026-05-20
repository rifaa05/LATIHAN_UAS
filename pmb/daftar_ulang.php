<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user']['id'];

if(isset($_POST['bayar'])){

    mysqli_query($conn,
    "UPDATE users SET pembayaran='sudah'
    WHERE id='$id'");

    echo "
    <script>
    alert('Pembayaran berhasil');
    window.location='dashboard.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar Ulang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

min-height:100vh;

background:
linear-gradient(
rgba(0,20,60,0.72),
rgba(0,20,60,0.72)
),
url('foto/bg.png');

background-size:cover;
background-position:center;
background-attachment:fixed;
}

/* NAVBAR */

.navbar{
background:rgba(255,255,255,0.08);
backdrop-filter:blur(15px);
padding:18px 0;
border-bottom:1px solid rgba(255,255,255,0.1);
}

.navbar-brand{
font-size:30px;
font-weight:800;
color:white !important;
}

/* CARD */

.glass-card{

width:100%;
max-width:700px;

background:rgba(255,255,255,0.08);

backdrop-filter:blur(15px);

border-radius:30px;

padding:60px;

border:1px solid rgba(255,255,255,0.15);

box-shadow:
0 8px 32px rgba(0,0,0,0.3);

color:white;

text-align:center;

}

/* PRICE */

.price{

font-size:50px;
font-weight:800;

color:#6eb4ff;

margin-top:25px;

}

/* BUTTON */

.btn-premium{

margin-top:40px;

background:linear-gradient(
135deg,
#005eff,
#6eb4ff
);

border:none;

padding:15px 40px;

border-radius:15px;

color:white;

font-weight:600;

transition:0.4s;

box-shadow:
0 10px 25px rgba(0,94,255,0.3);

}

.btn-premium:hover{

transform:translateY(-4px);

color:white;

}

/* FOOTER */

.footer{
padding:25px;
text-align:center;
color:white;
margin-top:80px;
background:rgba(255,255,255,0.05);
}

</style>

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand" href="#">
🎓 PMB CAMPUS
</a>

<div class="ms-auto">

<a href="dashboard.php"
class="btn btn-light">

<i class="fa fa-arrow-left"></i>
Dashboard

</a>

</div>

</div>

</nav>

<!-- CONTENT -->

<div class="container py-5">

<div class="glass-card mx-auto">

<h1 class="fw-bold">
💳 Daftar Ulang
</h1>

<p class="mt-4 text-light">

Silakan lakukan pembayaran registrasi
untuk melanjutkan proses PMB.

</p>

<div class="price">
Rp 2.500.000
</div>

<form method="POST">

<button class="btn btn-premium"
name="bayar">

<i class="fa fa-credit-card"></i>
Bayar Sekarang

</button>

</form>

</div>

</div>

<!-- FOOTER -->

<div class="footer">
© 2026 PMB CAMPUS • Modern University Admission System
</div>

</body>
</html>