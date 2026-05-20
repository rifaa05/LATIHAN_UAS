<?php
include 'session.php';
include '../koneksi.php';

/* =========================
   UPDATE STATUS
========================= */

if(isset($_GET['lulus'])){

    $id = $_GET['lulus'];

    mysqli_query($conn,
    "UPDATE users
    SET status='lulus'
    WHERE id='$id'");

    header("Location: verifikasi.php");
    exit;
}

if(isset($_GET['tolak'])){

    $id = $_GET['tolak'];

    mysqli_query($conn,
    "UPDATE users
    SET status='ditolak'
    WHERE id='$id'");

    header("Location: verifikasi.php");
    exit;
}

/* =========================
   AMBIL DATA USER
========================= */

$data = mysqli_query($conn,
"SELECT * FROM users
WHERE role='user'");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Verifikasi Mahasiswa</title>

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

/* NAVBAR */

.navbar{

    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(15px);

    padding:18px 0;

    border-bottom:
    1px solid rgba(255,255,255,0.1);
}

.navbar-brand{

    font-size:30px;

    font-weight:800;

    color:white !important;
}

.btn-back{

    background:linear-gradient(
    135deg,
    #005eff,
    #6eb4ff
    );

    color:white;

    border:none;

    padding:10px 25px;

    border-radius:50px;

    font-weight:600;

    transition:0.4s;
}

.btn-back:hover{

    transform:translateY(-4px);

    color:white;
}

/* TITLE */

.page-title{

    color:white;

    font-size:50px;

    font-weight:800;

    margin-bottom:15px;
}

.page-subtitle{

    color:#dce7ff;

    margin-bottom:40px;
}

/* TABLE CARD */

.glass-card{

    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(15px);

    border:
    1px solid rgba(255,255,255,0.12);

    border-radius:30px;

    padding:35px;

    box-shadow:
    0 8px 32px rgba(0,0,0,0.25);
}

/* TABLE */

.table{

    color:white;

    vertical-align:middle;
}

.table thead{

    background:rgba(255,255,255,0.08);
}

.table td,
.table th{

    padding:18px;

    border-color:
    rgba(255,255,255,0.08);
}

/* STATUS */

.badge-status{

    padding:10px 18px;

    border-radius:50px;

    font-size:14px;

    font-weight:600;
}

.pending{

    background:#ffc107;

    color:black;
}

.lulus{

    background:#28a745;

    color:white;
}

.ditolak{

    background:#dc3545;

    color:white;
}

/* BUTTON */

.btn-success,
.btn-danger{

    border:none;

    padding:10px 18px;

    border-radius:12px;

    font-weight:600;

    transition:0.3s;
}

.btn-success:hover,
.btn-danger:hover{

    transform:translateY(-3px);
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


</style>

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand" href="#">
🎓 ADMIN PMB
</a>

<div class="ms-auto">

<a href="dashboard.php"
class="btn btn-back">

<i class="fa fa-arrow-left"></i>
Kembali

</a>

</div>

</div>

</nav>

<!-- CONTENT -->

<div class="container py-5">

<h1 class="page-title">
Verifikasi Mahasiswa
</h1>

<p class="page-subtitle">
Kelola status kelulusan mahasiswa baru.
</p>

<div class="glass-card">

<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

<th>Nama</th>
<th>Email</th>
<th>Status</th>
<th width="250">Aksi</th>

</tr>

</thead>

<tbody>

<?php while($d = mysqli_fetch_assoc($data)){ ?>

<tr>

<td>
<?= $d['nama'] ?>
</td>

<td>
<?= $d['email'] ?>
</td>

<td>

<?php
$status = $d['status'];

if($status == 'lulus'){
    echo "<span class='badge-status lulus'>LULUS</span>";
}
elseif($status == 'ditolak'){
    echo "<span class='badge-status ditolak'>DITOLAK</span>";
}
else{
    echo "<span class='badge-status pending'>PENDING</span>";
}
?>

</td>

<td>

<a href="?lulus=<?= $d['id'] ?>"
class="btn btn-success btn-sm">

<i class="fa fa-check"></i>
Lulus

</a>

<a href="?tolak=<?= $d['id'] ?>"
class="btn btn-danger btn-sm">

<i class="fa fa-xmark"></i>
Tolak

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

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