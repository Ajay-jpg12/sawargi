<?php
echo "File register.php terbuka.<br>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "Form berhasil dikirim.<br>";
}

require_once 'config/database.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama        = trim($_POST['nama']);
    $email       = trim($_POST['email']);
    $telepon     = trim($_POST['telepon']);
    $password    = $_POST['password'];
    $konfirmasi  = $_POST['konfirmasi'];

    // Validasi kosong
    if (
        empty($nama) ||
        empty($email) ||
        empty($telepon) ||
        empty($password) ||
        empty($konfirmasi)
    ) {
        $errors[] = "Semua data wajib diisi.";
    }

    // Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    // Nomor telepon
    if (!preg_match('/^[0-9+\-\s()]+$/', $telepon)) {
        $errors[] = "Nomor telepon tidak valid.";
    }

    // Password
    if (strlen($password) < 8) {
        $errors[] = "Password minimal 8 karakter.";
    }

    // Konfirmasi
    if ($password !== $konfirmasi) {
        $errors[] = "Konfirmasi password tidak sama.";
    }

    // Email sudah ada?
    if (empty($errors)) {

        $cek = $pdo->prepare("SELECT id_user FROM users WHERE email = ?");
        $cek->execute([$email]);

        if ($cek->fetch()) {
            $errors[] = "Email sudah digunakan.";
        }

    }

    // Simpan
    if (empty($errors)) {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $insert = $pdo->prepare("
            INSERT INTO users
            (
                nama,
                email,
                no_telepon,
                password,
                role,
                status
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?,
                'pelanggan',
                'aktif'
            )
        ");

        $insert->execute([
            $nama,
            $email,
            $telepon,
            $hash
        ]);

        echo "

<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<script>

Swal.fire({

icon:'success',

title:'Registrasi Berhasil',

text:'Silakan login.',

confirmButtonText:'Login'

}).then(()=>{

window.location='login.php';

});

</script>

";

        exit;

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow mt-5">

<div class="card-body">

<h3 class="text-center mb-4">
Registrasi Pelanggan
</h3>

<?php if(!empty($errors)): ?>

<div class="alert alert-danger">

<ul class="mb-0">

<?php foreach($errors as $e): ?>

<li><?= htmlspecialchars($e) ?></li>

<?php endforeach; ?>

</ul>

</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label>Nama Lengkap</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Nomor Telepon</label>

<input
type="text"
name="telepon"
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

<div class="mb-3">

<label>Konfirmasi Password</label>

<input
type="password"
name="konfirmasi"
class="form-control"
required>

</div>

<button
class="btn btn-success w-100">

Daftar

</button>

<div class="text-center mt-3">

Sudah punya akun?

<a href="login.php">

Login

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>