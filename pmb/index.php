<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PMB Kampus Premium</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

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
    rgba(0,20,60,0.65),
    rgba(0,20,60,0.65)
    ),
    url('foto/bg.png');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    overflow-x:hidden;
}

/* =========================
   NAVBAR
========================= */

.navbar{
    padding:20px 0;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(14px);
    border-bottom:1px solid rgba(255,255,255,0.1);
}

.navbar-brand{
    font-size:30px;
    font-weight:800;
    letter-spacing:1px;
}

.nav-link{
    color:white !important;
    font-weight:500;
    margin-left:15px;
    position:relative;
}

.nav-link::after{
    content:'';
    position:absolute;
    width:0%;
    height:2px;
    background:white;
    left:0;
    bottom:-5px;
    transition:0.4s;
}

.nav-link:hover::after{
    width:100%;
}

/* =========================
   DROPDOWN PREMIUM
========================= */

.dropdown-premium{

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(16px);

    border:1px solid rgba(255,255,255,0.15);

    border-radius:18px;

    padding:10px;

    min-width:220px;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.25);
}

.dropdown-premium .dropdown-item{

    color:white;

    border-radius:12px;

    padding:12px 15px;

    transition:0.3s;

    font-weight:500;
}

.dropdown-premium .dropdown-item i{
    margin-right:10px;
    color:#8ec5ff;
}

.dropdown-premium .dropdown-item:hover{

    background:rgba(255,255,255,0.12);

    color:white;

    transform:translateX(5px);
}

/* =========================
   HERO
========================= */

.hero{
    min-height:100vh;
    display:flex;
    align-items:center;
    position:relative;
}

.hero-title{
    font-size:75px;
    font-weight:800;
    color:white;
    line-height:1.1;
}

.hero-title span{
    color:#66a3ff;
}

.hero-text{
    color:#dfe9ff;
    font-size:18px;
    line-height:1.8;
    margin-top:25px;
}

.hero-btn{
    margin-top:35px;
}

/* =========================
   BUTTON
========================= */

.btn-premium{
    background:linear-gradient(
    135deg,
    #005eff,
    #4ea1ff
    );

    color:white;
    border:none;

    padding:15px 38px;

    border-radius:50px;

    font-weight:600;

    box-shadow:
    0 10px 30px rgba(0,94,255,0.4);

    transition:0.4s;
}

.btn-premium:hover{
    transform:translateY(-5px);
    color:white;
}

.btn-login{

    background:rgba(255,255,255,0.08);

    padding:10px 20px !important;

    border-radius:50px;

    transition:0.3s;
}

.btn-login:hover{

    background:rgba(255,255,255,0.15);
}

.btn-register{

    padding:10px 25px;

    border-radius:50px;
}

/* =========================
   GLASS CARD
========================= */

.glass-card{
    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.15);

    backdrop-filter:blur(15px);

    border-radius:30px;

    padding:40px;

    color:white;

    box-shadow:
    0 8px 32px rgba(0,0,0,0.25);

    transition:0.4s;
}

.glass-card:hover{
    transform:translateY(-10px);
}

/* =========================
   FLOW
========================= */

.flow-item{
    display:flex;
    align-items:flex-start;
    margin-bottom:30px;
}

.flow-icon{
    width:65px;
    height:65px;

    background:rgba(255,255,255,0.12);

    border-radius:20px;

    display:flex;
    justify-content:center;
    align-items:center;

    margin-right:20px;

    font-size:25px;

    color:#7eb6ff;
}

/* =========================
   SECTION
========================= */

.section{
    padding:100px 0;
}

.section-title{
    text-align:center;
    color:white;
    font-size:45px;
    font-weight:800;
    margin-bottom:70px;
}

/* =========================
   STEP
========================= */

.step-box{
    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(12px);

    border:1px solid rgba(255,255,255,0.1);

    border-radius:30px;

    padding:45px 30px;

    text-align:center;

    color:white;

    transition:0.4s;

    height:100%;
}

.step-box:hover{
    transform:translateY(-12px);
    background:rgba(255,255,255,0.13);
}

.step-icon{
    width:90px;
    height:90px;

    margin:auto;
    margin-bottom:25px;

    border-radius:50%;

    background:linear-gradient(
    135deg,
    #005eff,
    #6eb4ff
    );

    display:flex;
    justify-content:center;
    align-items:center;

    font-size:35px;

    box-shadow:
    0 10px 25px rgba(0,94,255,0.3);
}

/* =========================
   BADGE
========================= */

.badge-premium{
    display:inline-block;

    padding:10px 20px;

    background:rgba(255,255,255,0.1);

    border-radius:50px;

    color:#9fc5ff;

    margin-bottom:20px;

    font-size:14px;
}

/* =========================
   FLOATING
========================= */

.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.06);
    animation:float 5s infinite ease-in-out;
}

.circle1{
    width:180px;
    height:180px;
    top:120px;
    right:120px;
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

/* =========================
   RESPONSIVE
========================= */

@media(max-width:991px){

    .hero{
        padding-top:150px;
        text-align:center;
    }

    .hero-title{
        font-size:50px;
    }

    .glass-card{
        margin-top:50px;
    }

}

</style>

</head>
<body>

<div class="circle circle1"></div>
<div class="circle circle2"></div>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

<div class="container">

<a class="navbar-brand" href="#">
🎓 PMB CAMPUS
</a>

<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto align-items-lg-center">

<li class="nav-item">
<a class="nav-link" href="index.php">
Home
</a>
</li>

<!-- DROPDOWN LOGIN -->

<li class="nav-item dropdown ms-lg-3">

<a class="nav-link dropdown-toggle btn-login"
href="#"
id="loginDropdown"
role="button"
data-bs-toggle="dropdown"
aria-expanded="false">

<i class="fa fa-right-to-bracket"></i>
Login

</a>

<ul class="dropdown-menu dropdown-menu-end dropdown-premium">

<li>

<a class="dropdown-item"
href="login.php">

<i class="fa fa-user"></i>
Login User

</a>

</li>

<li>

<a class="dropdown-item"
href="admin/login_admin.php">

<i class="fa fa-user-shield"></i>
Login Admin

</a>

</li>

</ul>

</li>

<!-- REGISTER -->

<li class="nav-item ms-lg-3">

<a class="btn btn-premium btn-register"
href="register.php">

<i class="fa fa-user-plus"></i>
Register

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- HERO -->

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<div class="badge-premium">
✨ Penerimaan Mahasiswa Baru 2026
</div>

<h1 class="hero-title">
Build Your <span>Future</span><br>
With Our Campus
</h1>

<p class="hero-text">

Platform PMB modern dengan sistem online,
desain premium, dan proses pendaftaran
yang cepat, aman, serta profesional.

</p>

<div class="hero-btn">

<a href="register.php"
class="btn btn-premium">

Daftar Sekarang

</a>

</div>

</div>

<div class="col-lg-6">

<div class="glass-card">

<h3 class="fw-bold mb-5">
🚀 Alur Pendaftaran
</h3>

<div class="flow-item">

<div class="flow-icon">
<i class="fa fa-user-plus"></i>
</div>

<div>
<h5>Pendaftaran Online</h5>

<p class="text-light">
Buat akun dan isi formulir pendaftaran mahasiswa.
</p>
</div>

</div>

<div class="flow-item">

<div class="flow-icon">
<i class="fa fa-folder-open"></i>
</div>

<div>
<h5>Seleksi Berkas</h5>

<p class="text-light">
Upload dokumen dan diverifikasi admin kampus.
</p>
</div>

</div>

<div class="flow-item">

<div class="flow-icon">
<i class="fa fa-award"></i>
</div>

<div>
<h5>Pengumuman Hasil</h5>

<p class="text-light">
Lihat status kelulusan secara online.
</p>
</div>

</div>

<div class="flow-item mb-0">

<div class="flow-icon">
<i class="fa fa-credit-card"></i>
</div>

<div>
<h5>Daftar Ulang & OSPEK</h5>

<p class="text-light">
Pembayaran registrasi dan kegiatan mahasiswa baru.
</p>
</div>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- STEP -->

<section class="section">

<div class="container">

<h2 class="section-title">
Tahapan PMB
</h2>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="step-box">

<div class="step-icon">
<i class="fa fa-user-plus"></i>
</div>

<h4 class="fw-bold">
Pendaftaran
</h4>

<p class="mt-3">
Membuat akun dan mengisi formulir online mahasiswa baru.
</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="step-box">

<div class="step-icon">
<i class="fa fa-file"></i>
</div>

<h4 class="fw-bold">
Seleksi Berkas
</h4>

<p class="mt-3">
Admin melakukan validasi data dan dokumen mahasiswa.
</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="step-box">

<div class="step-icon">
<i class="fa fa-bullhorn"></i>
</div>

<h4 class="fw-bold">
Pengumuman
</h4>

<p class="mt-3">
Melihat hasil seleksi dan status kelulusan PMB.
</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="step-box">

<div class="step-icon">
<i class="fa fa-users"></i>
</div>

<h4 class="fw-bold">
OSPEK
</h4>

<p class="mt-3">
Pengenalan lingkungan kampus mahasiswa baru.
</p>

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