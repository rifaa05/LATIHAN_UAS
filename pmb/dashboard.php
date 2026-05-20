<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

$id = $user['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard PMB</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* =========================
   BODY
========================= */
body{
    margin: 0;
    padding: 0;
    min-height: 100vh;

    background:
    linear-gradient(
        rgba(0,0,0,0.45),
        rgba(0,0,0,0.45)
    ),
    url('foto/bg2.png');

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;

    font-family: 'Poppins', sans-serif;
    color: white;
}

/* =========================
   NAVBAR
========================= */
.navbar{
    background: rgba(0,0,0,0.35);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255,255,255,0.1);
    padding: 15px 0;
}

.navbar-brand{
    font-size: 24px;
    letter-spacing: 1px;
}

/* =========================
   GLASS CARD
========================= */
.glass-card{
    background: rgba(255,255,255,0.08);

    border-radius: 25px;

    backdrop-filter: blur(12px);

    border: 1px solid rgba(255,255,255,0.15);

    box-shadow:
    0 8px 32px rgba(0,0,0,0.3);

    color: white;
}

/* =========================
   STEP BOX
========================= */
.step-box{
    background: rgba(255,255,255,0.08);

    border-radius: 22px;

    padding: 35px 20px;

    backdrop-filter: blur(10px);

    border: 1px solid rgba(255,255,255,0.12);

    transition: 0.3s ease;

    color: white;

    height: 100%;
}

.step-box:hover{
    transform: translateY(-8px) scale(1.02);

    box-shadow:
    0 10px 30px rgba(0,123,255,0.4);

    border-color: rgba(0,123,255,0.5);
}

/* =========================
   ICON
========================= */
.step-box i{
    color: #4da3ff;
}

/* =========================
   BUTTON
========================= */
.btn-premium{
    background: linear-gradient(
        45deg,
        #0066ff,
        #00bfff
    );

    border: none;
    color: white;

    padding: 10px 22px;

    border-radius: 12px;

    font-weight: 600;

    transition: 0.3s;
}

.btn-premium:hover{
    transform: scale(1.05);

    background: linear-gradient(
        45deg,
        #0052cc,
        #0099ff
    );

    color: white;
}

/* =========================
   TEXT
========================= */
h2{
    font-size: 36px;
}

p{
    color: rgba(255,255,255,0.85);
}
/* =========================
   FOOTER
========================= */

.footer{
    padding:30px;
    text-align:center;
    color:white;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
    margin-top:100px;
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width:768px){

    h2{
        font-size: 28px;
    }

    .glass-card{
        padding: 30px !important;
    }

    .step-box{
        padding: 25px 15px;
    }

}

</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a class="navbar-brand fw-bold" href="#">
🎓 PMB CAMPUS
</a>

<div class="ms-auto">
<a href="logout.php" class="btn btn-danger">
Logout
</a>
</div>

</div>
</nav>

<!-- CONTENT -->
<div class="container py-5">

<!-- WELCOME -->
<div class="glass-card p-5 mb-5">

<h2 class="fw-bold">
Halo, <?= $data['nama'] ?> 👋
</h2>

<p class="mt-3">
Selamat datang di dashboard mahasiswa baru.
Silakan lanjutkan tahapan penerimaan.
</p>

</div>

<!-- MENU -->
<div class="row g-4">

<!-- UPLOAD -->
<div class="col-md-3">
<div class="step-box text-center">

<i class="fa fa-file-upload fa-3x mb-3"></i>

<h4 class="fw-bold">Upload Berkas</h4>

<p>
Upload KTP dan ijazah.
</p>

<a href="upload_berkas.php"
class="btn btn-premium">
Masuk
</a>

</div>
</div>

<!-- PENGUMUMAN -->
<div class="col-md-3">
<div class="step-box text-center">

<i class="fa fa-bullhorn fa-3x mb-3"></i>

<h4 class="fw-bold">Pengumuman</h4>

<p>
Lihat status kelulusan.
</p>

<a href="hasil.php"
class="btn btn-premium">
Lihat
</a>

</div>
</div>

<!-- DAFTAR ULANG -->
<div class="col-md-3">
<div class="step-box text-center">

<i class="fa fa-credit-card fa-3x mb-3"></i>

<h4 class="fw-bold">Daftar Ulang</h4>

<p>
Pembayaran registrasi.
</p>

<a href="daftar_ulang.php"
class="btn btn-premium">
Bayar
</a>

</div>
</div>

<!-- OSPEK -->
<div class="col-md-3">
<div class="step-box text-center">

<i class="fa fa-users fa-3x mb-3"></i>

<h4 class="fw-bold">OSPEK</h4>

<p>
Informasi kegiatan ospek.
</p>

<a href="ospek.php"
class="btn btn-premium">
Lihat
</a>

</div>
</div>

</div>

</div>
</section>

<!-- FOOTER -->

<div class="footer">

© 2026 PMB CAMPUS • Modern University Admission System

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>