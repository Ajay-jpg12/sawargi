<?php

require_once "../includes/auth-admin.php";
?>

<!doctype html>

<html>

<head>

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Dashboard Admin</h2>

<p>Selamat datang <b><?= htmlspecialchars($_SESSION['nama']) ?></b></p>

<a href="../logout.php" class="btn btn-danger">

Logout

</a>

</div>

</body>

</html>