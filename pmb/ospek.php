<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>OSPEK PMB</title>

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
max-width:750px;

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

.ospek-img{

width:220px;

margin-top:35px;

filter:drop-shadow(
0 10px 20px rgba(0,0,0,0.3)
);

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
🎉 Selamat Datang Mahasiswa Baru
</h1>

<p class="mt-4 text-light">

Anda resmi menjadi bagian dari kampus.
Silakan mengikuti kegiatan OSPEK
sesuai jadwal yang telah ditentukan.

</p>

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png"
class="ospek-img">

</div>

</div>

<!-- FOOTER -->

<div class="footer">
© 2026 PMB CAMPUS • Modern University Admission System
</div>

</body>
</html>