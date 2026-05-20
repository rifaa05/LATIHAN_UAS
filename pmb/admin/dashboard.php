<?php
include 'session.php';
include '../koneksi.php';

$total_user =
mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users WHERE role='user'"));

$total_lulus =
mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users WHERE status='lulus'"));

$total_pending =
mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users WHERE status='pending'"));

$total_pembayaran =
mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users WHERE pembayaran='sudah'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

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
    url('../foto/bg.png');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    overflow-x:hidden;
}

/* ======================
   NAVBAR
====================== */

.navbar{

    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(15px);

    border-bottom:
    1px solid rgba(255,255,255,0.1);

    padding:18px 0;
}

.navbar-brand{

    font-size:30px;
    font-weight:800;

    color:white !important;
}

.logout-btn{

    background:linear-gradient(
    135deg,
    #ff4d4d,
    #ff7b7b
    );

    border:none;

    color:white;

    padding:10px 25px;

    border-radius:50px;

    font-weight:600;

    transition:0.4s;
}

.logout-btn:hover{

    transform:translateY(-4px);

    color:white;
}

/* ======================
   HEADER
====================== */

.page-title{

    color:white;

    font-size:55px;

    font-weight:800;

    margin-bottom:15px;
}

.page-subtitle{

    color:#dce7ff;

    font-size:18px;
}

/* ======================
   GLASS CARD
====================== */

.glass-card{

    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(15px);

    border:
    1px solid rgba(255,255,255,0.12);

    border-radius:30px;

    padding:35px;

    color:white;

    box-shadow:
    0 8px 32px rgba(0,0,0,0.25);

    transition:0.4s;

    height:100%;
}

.glass-card:hover{

    transform:translateY(-10px);

    background:rgba(255,255,255,0.12);
}

/* ======================
   ICON BOX
====================== */

.icon-box{

    width:90px;
    height:90px;

    margin:auto;
    margin-bottom:25px;

    border-radius:25px;

    background:linear-gradient(
    135deg,
    #005eff,
    #6eb4ff
    );

    display:flex;
    justify-content:center;
    align-items:center;

    font-size:38px;

    box-shadow:
    0 10px 30px rgba(0,94,255,0.3);
}

/* ======================
   STAT
====================== */

.stat-number{

    font-size:45px;

    font-weight:800;

    margin-bottom:10px;
}

.stat-text{

    color:#dce7ff;

    font-size:17px;
}

/* ======================
   MENU ADMIN
====================== */

.menu-title{

    font-size:35px;

    font-weight:700;

    margin-bottom:35px;
}

.btn-premium{

    background:linear-gradient(
    135deg,
    #005eff,
    #6eb4ff
    );

    border:none;

    color:white;

    padding:15px 30px;

    border-radius:18px;

    font-weight:600;

    transition:0.4s;

    margin-right:15px;

    margin-bottom:15px;

    box-shadow:
    0 10px 25px rgba(0,94,255,0.25);
}

.btn-premium:hover{

    transform:translateY(-5px);

    color:white;
}

/* ======================
   FLOATING
====================== */

.circle{

    position:absolute;

    border-radius:50%;

    background:rgba(255,255,255,0.05);

    animation:float 6s infinite ease-in-out;
}

.circle1{

    width:180px;
    height:180px;

    top:100px;
    right:100px;
}

.circle2{

    width:100px;
    height:100px;

    bottom:100px;
    left:80px;
}

@keyframes float{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-20px);
    }

    100%{
        transform:translateY(0px);
    }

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

/* ======================
   RESPONSIVE
====================== */

@media(max-width:991px){

    .page-title{
        font-size:40px;
    }

}

</style>

</head>
<body>

<div class="circle circle1"></div>
<div class="circle circle2"></div>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand" href="#">
🎓 ADMIN PMB
</a>

<div class="ms-auto">

<a href="logout.php"
class="btn logout-btn">

<i class="fa fa-right-from-bracket"></i>
Logout

</a>

</div>

</div>

</nav>

<!-- CONTENT -->

<div class="container py-5">

<div class="mb-5">

<h1 class="page-title">
Dashboard Admin
</h1>

<p class="page-subtitle">
Kelola sistem penerimaan mahasiswa baru dengan mudah dan modern.
</p>

</div>

<!-- CARD STATISTIK -->

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="glass-card text-center">

<div class="icon-box">
<i class="fa fa-users"></i>
</div>

<div class="stat-number">
<?= $total_user ?>
</div>

<div class="stat-text">
Total Mahasiswa
</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="glass-card text-center">

<div class="icon-box">
<i class="fa fa-award"></i>
</div>

<div class="stat-number">
<?= $total_lulus ?>
</div>

<div class="stat-text">
Mahasiswa Lulus
</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="glass-card text-center">

<div class="icon-box">
<i class="fa fa-clock"></i>
</div>

<div class="stat-number">
<?= $total_pending ?>
</div>

<div class="stat-text">
Masih Diproses
</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="glass-card text-center">

<div class="icon-box">
<i class="fa fa-money-check-dollar"></i>
</div>

<div class="stat-number">
<?= $total_pembayaran ?>
</div>

<div class="stat-text">
Sudah Bayar
</div>

</div>

</div>

</div>

<!-- MENU -->

<div class="glass-card mt-5">

<h2 class="menu-title">
⚙️ Menu Admin
</h2>

<a href="verifikasi.php"
class="btn btn-premium">

<i class="fa fa-user-check"></i>
Verifikasi Mahasiswa

</a>

<a href="pembayaran.php"
class="btn btn-premium">

<i class="fa fa-money-check-dollar"></i>
Data Pembayaran

</a>

<a href="pengumuman.php"
class="btn btn-premium">

<i class="fa fa-bullhorn"></i>
Kelola Pengumuman

</a>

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