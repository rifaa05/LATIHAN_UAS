<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

if(isset($_POST['upload'])){

    $ktp = $_FILES['ktp']['name'];
    $ijazah = $_FILES['ijazah']['name'];

    move_uploaded_file($_FILES['ktp']['tmp_name'], "assets/img/$ktp");
    move_uploaded_file($_FILES['ijazah']['tmp_name'], "assets/img/$ijazah");

    mysqli_query($conn,
    "INSERT INTO berkas(user_id,file_ktp,file_ijazah)
    VALUES('$user[id]','$ktp','$ijazah')");

    echo "
    <script>
    alert('Upload berhasil');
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

<title>Upload Berkas</title>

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

.nav-link{
color:white !important;
font-weight:500;
margin-left:15px;
}

/* CARD */

.glass-card{

width:100%;
max-width:650px;

background:rgba(255,255,255,0.08);

backdrop-filter:blur(15px);

border-radius:30px;

padding:50px;

border:1px solid rgba(255,255,255,0.15);

box-shadow:
0 8px 32px rgba(0,0,0,0.3);

color:white;

}

/* INPUT */

.form-control{

background:rgba(255,255,255,0.12);

border:none;

border-radius:15px;

padding:14px;

color:white;

}

.form-control:focus{

background:rgba(255,255,255,0.18);

color:white;

box-shadow:none;

border:1px solid #6eb4ff;

}

/* BUTTON */

.btn-premium{

width:100%;

background:linear-gradient(
135deg,
#005eff,
#6eb4ff
);

border:none;

padding:14px;

border-radius:15px;

color:white;

font-weight:600;

transition:0.4s;

}

.btn-premium:hover{

transform:translateY(-4px);

color:white;

}

.title{
font-size:40px;
font-weight:800;
}

.subtitle{
color:#dbe7ff;
}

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

<div class="container py-5">

<div class="glass-card mx-auto">

<div class="text-center mb-5">

<h1 class="title">
📂 Upload Berkas
</h1>

<p class="subtitle">
Upload dokumen persyaratan PMB
</p>

</div>

<form method="POST" enctype="multipart/form-data">

<div class="mb-4">

<label class="mb-2">
Upload KTP
</label>

<input type="file"
name="ktp"
class="form-control"
required>

</div>

<div class="mb-4">

<label class="mb-2">
Upload Ijazah
</label>

<input type="file"
name="ijazah"
class="form-control"
required>

</div>

<button class="btn-premium"
name="upload">

<i class="fa fa-upload"></i>
Upload Sekarang

</button>

</form>

</div>

</div>

<div class="footer">
© 2026 PMB CAMPUS • Modern University Admission System
</div>

</body>
</html>