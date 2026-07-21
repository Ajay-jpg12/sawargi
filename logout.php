<?php
session_start();

/*
|--------------------------------------------------------------------------
| Hapus Semua Session
|--------------------------------------------------------------------------
*/

$_SESSION = [];

/*
|--------------------------------------------------------------------------
| Hapus Cookie Session
|--------------------------------------------------------------------------
*/

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

/*
|--------------------------------------------------------------------------
| Hancurkan Session
|--------------------------------------------------------------------------
*/

session_destroy();
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Logout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{

background:#f5f5f5;

display:flex;

justify-content:center;

align-items:center;

height:100vh;

font-family:Arial,sans-serif;

}

.card{

border:none;

border-radius:20px;

padding:40px;

box-shadow:0 10px 30px rgba(0,0,0,.15);

text-align:center;

background:white;

max-width:420px;

width:100%;

}

.logo{

font-size:30px;

font-weight:bold;

color:#8B4513;

margin-bottom:15px;

}

</style>

</head>

<body>

<div class="card">

<div class="logo">

🍽 Sawargi Restaurant

</div>

<h4>Sampai Jumpa Kembali</h4>

<p class="text-muted">

Anda sedang keluar dari sistem...

</p>

</div>

<script>

Swal.fire({

icon:'success',

title:'Logout Berhasil',

text:'Terima kasih telah menggunakan Sawargi Restaurant.',

confirmButtonColor:'#8B4513',

confirmButtonText:'Login Kembali'

}).then(function(){

window.location='login.php';

});

</script>

</body>

</html>