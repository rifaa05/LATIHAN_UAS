<?php
include 'session.php';
include '../koneksi.php';

$data = mysqli_query($conn,
"SELECT * FROM users WHERE role='user'");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Pengumuman Mahasiswa</title>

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

.btn-back{

    background:linear-gradient(
    135deg,
    #005eff,
    #6eb4ff
    );

    border:none;

    color:white;

    padding:10px 25px;

    border-radius:50px;

    font-weight:600;

    transition:0.4s;
}

.btn-back:hover{

    transform:translateY(-4px);

    color:white;
}

/* ======================
   TITLE
====================== */

.page-title{

    color:white;

    font-size:52px;

    font-weight:800;

    margin-bottom:10px;
}

.page-subtitle{

    color:#dce7ff;

    margin-bottom:40px;

    font-size:17px;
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

    box-shadow:
    0 8px 32px rgba(0,0,0,0.25);
}

/* ======================
   TABLE
====================== */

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

.table tbody tr{

    transition:0.3s;
}

.table tbody tr:hover{

    background:rgba(255,255,255,0.05);
}

/* ======================
   STATUS BADGE
====================== */

.badge-status{

    padding:10px 18px;

    border-radius:50px;

    font-size:13px;

    font-weight:700;

    letter-spacing:0.5px;
}

.status-lulus{

    background:#28a745;

    color:white;
}

.status-ditolak{

    background:#dc3545;

    color:white;
}

.status-pending{

    background:#ffc107;

    color:black;
}

/* ======================
   FLOATING CIRCLE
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
        font-size:38px;
    }

    .glass-card{
        padding:20px;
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
📢 Pengumuman Mahasiswa
</h1>

<p class="page-subtitle">
Informasi hasil seleksi dan status mahasiswa baru PMB.
</p>

<div class="glass-card">

<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

<th width="70">No</th>
<th>Nama</th>
<th>Email</th>
<th width="170">Status</th>
<th>Keterangan</th>

</tr>

</thead>

<tbody>

<?php
$no = 1;

while($d = mysqli_fetch_assoc($data)){
?>

<tr>

<td>
<?= $no++ ?>
</td>

<td>
<?= $d['nama'] ?>
</td>

<td>
<?= $d['email'] ?>
</td>

<td>

<?php if($d['status'] == 'lulus'){ ?>

<span class="badge-status status-lulus">
LULUS
</span>

<?php } elseif($d['status'] == 'ditolak'){ ?>

<span class="badge-status status-ditolak">
DITOLAK
</span>

<?php } else { ?>

<span class="badge-status status-pending">
PENDING
</span>

<?php } ?>

</td>

<td>

<?php if($d['status'] == 'lulus'){ ?>

🎉 Mahasiswa dinyatakan lolos seleksi PMB.

<?php } elseif($d['status'] == 'ditolak'){ ?>

❌ Belum memenuhi syarat seleksi.

<?php } else { ?>

⏳ Masih dalam proses verifikasi admin.

<?php } ?>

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