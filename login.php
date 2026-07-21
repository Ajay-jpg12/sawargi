<?php
session_start();

require_once "config/database.php";

if(isset($_SESSION['login']))
{
    if($_SESSION['role']=="admin")
    {
        header("Location: admin/dashboard.php");
        exit;
    }

    if($_SESSION['role']=="pelanggan")
    {
        header("Location: pelanggan/dashboard.php");
        exit;
    }
}

$error = "";

if(isset($_POST['login']))
{

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($email) || empty($password))
    {
        $error = "Email dan Password wajib diisi.";
    }
    else
    {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if($user)
        {

            if($user['status'] != "aktif")
            {
                $error = "Akun Anda tidak aktif.";
            }
            elseif(password_verify($password,$user['password']))
            {

                session_regenerate_id(true);

                $_SESSION['login'] = true;
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                if($user['role']=="admin")
                {
                    header("Location: admin/dashboard.php");
                    exit;
                }

                header("Location: pelanggan/dashboard.php");
                exit;

            }
            else
            {
                $error = "Email atau Password salah.";
            }

        }
        else
        {
            $error = "Email atau Password salah.";
        }

    }

}
?>

<!doctype html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Login - Sawargi Restaurant</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{

background:#f8f9fa;

}

.login-box{

margin-top:80px;

}

.card{

border:none;

border-radius:15px;

}

.logo{

font-size:35px;

font-weight:bold;

color:#8B4513;

}

.btn-login{

background:#8B4513;

color:white;

}

.btn-login:hover{

background:#6d3510;

color:white;

}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5 login-box">

<div class="card shadow">

<div class="card-body p-4">

<div class="text-center mb-4">

<div class="logo">

<i class="fa-solid fa-utensils"></i>

Sawargi Restaurant

</div>

<p class="text-muted">

Silakan Login

</p>

</div>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-login w-100">

<i class="fa fa-right-to-bracket"></i>

Login

</button>

</form>

<div class="text-center mt-3">

Belum punya akun?

<a href="register.php">

Daftar

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php

if($error!="")
{

?>

<script>

Swal.fire({

icon:'error',

title:'Login Gagal',

text:'<?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>'

});

</script>

<?php

}

?>

</body>

</html>