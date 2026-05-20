<?php
session_start();
include '../koneksi.php';

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users
    WHERE email='$email'
    AND role='admin'");

    $data = mysqli_fetch_assoc($query);

    if($data){

        if(password_verify($password, $data['password'])){

            $_SESSION['admin'] = $data;

            echo "
            <script>
            alert('Login admin berhasil');
            window.location='dashboard.php';
            </script>
            ";

        } else {

            echo "
            <script>
            alert('Password salah');
            </script>
            ";

        }

    } else {

        echo "
        <script>
        alert('Admin tidak ditemukan');
        </script>
        ";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login Admin PMB</title>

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
    rgba(0,20,60,0.7),
    rgba(0,20,60,0.7)
    ),
    url('../foto/bg.png');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    display:flex;
    justify-content:center;
    align-items:center;

    overflow:hidden;
}

/* FLOATING */

.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.06);
    animation:float 5s infinite ease-in-out;
}

.circle1{
    width:180px;
    height:180px;
    top:80px;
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

/* LOGIN BOX */

.admin-box{

    width:100%;
    max-width:500px;

    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(15px);

    border-radius:30px;

    padding:50px;

    border:1px solid rgba(255,255,255,0.15);

    box-shadow:
    0 8px 32px rgba(0,0,0,0.3);

    color:white;

    position:relative;
    z-index:10;
}

/* ICON */

.admin-icon{

    width:120px;
    height:120px;

    background:linear-gradient(
    135deg,
    #005eff,
    #6eb4ff
    );

    border-radius:50%;

    display:flex;
    justify-content:center;
    align-items:center;

    margin:auto;

    margin-bottom:30px;

    font-size:50px;

    box-shadow:
    0 10px 30px rgba(0,94,255,0.4);

}

/* INPUT */

.form-control{

    background:rgba(255,255,255,0.12);

    border:none;

    border-radius:15px;

    padding:14px;

    color:white;

}

.form-control::placeholder{
    color:rgba(255,255,255,0.7);
}

.form-control:focus{

    background:rgba(255,255,255,0.18);

    color:white;

    box-shadow:none;

    border:1px solid #6eb4ff;

}

/* BUTTON */

.btn-admin{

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

    box-shadow:
    0 10px 25px rgba(0,94,255,0.3);

}

.btn-admin:hover{

    transform:translateY(-4px);

    color:white;

}

/* LINK */

.back-link{

    color:white;

    text-decoration:none;

    transition:0.3s;

}

.back-link:hover{

    color:#6eb4ff;

}

/* TEXT */

.title{
    font-weight:800;
    font-size:40px;
}

.subtitle{
    color:#dbe7ff;
}

</style>

</head>
<body>

<div class="circle circle1"></div>
<div class="circle circle2"></div>

<div class="container">

<div class="admin-box mx-auto">

<div class="text-center">

<div class="admin-icon">

<i class="fa fa-user-shield"></i>

</div>

<h1 class="title">
ADMIN PANEL
</h1>

<p class="subtitle mb-5">
Sistem Penerimaan Mahasiswa Baru
</p>

</div>

<form method="POST">

<div class="mb-4">

<label class="mb-2">
Email Admin
</label>

<input type="email"
name="email"
class="form-control"
placeholder="Masukkan email admin"
required>

</div>

<div class="mb-4">

<label class="mb-2">
Password
</label>

<input type="password"
name="password"
class="form-control"
placeholder="Masukkan password"
required>

</div>

<button type="submit"
name="login"
class="btn-admin">

<i class="fa fa-right-to-bracket"></i>
Login Admin

</button>

</form>

<div class="text-center mt-4">

<a href="../index.php"
class="back-link">

← Kembali ke Website

</a>

</div>

</div>

</div>

</body>
</html>