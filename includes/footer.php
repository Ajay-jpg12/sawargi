<?php
require_once __DIR__ . "/../config/database.php";

$stmt = $pdo->query("SELECT * FROM pengaturan LIMIT 1");
$setting = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<footer class="footer mt-5">

<div class="container">

<div class="row">

<div class="col-md-4">

<h4><?= $setting['nama_restoran']; ?></h4>

<p><?= $setting['deskripsi']; ?></p>

</div>

<div class="col-md-4">

<h5>Kontak</h5>

<p>

<i class="fas fa-map-marker-alt"></i>

<?= $setting['alamat']; ?>

</p>

<p>

<i class="fas fa-phone"></i>

<?= $setting['no_telepon']; ?>

</p>

<p>

<i class="fas fa-envelope"></i>

<?= $setting['email']; ?>

</p>

<p>

<i class="fas fa-clock"></i>

<?= $setting['jam_operasional']; ?>

</p>

</div>

<div class="col-md-4">

<h5>Ikuti Kami</h5>

<p>

<a href="<?= $setting['instagram']; ?>">

<i class="fab fa-instagram"></i>

Instagram

</a>

</p>

<p>

<a href="<?= $setting['facebook']; ?>">

<i class="fab fa-facebook"></i>

Facebook

</a>

</p>

</div>

</div>

<hr>

<div class="text-center">

© <?= date('Y'); ?>

<?= $setting['nama_restoran']; ?>

All Rights Reserved.

</div>

</div>

</footer>