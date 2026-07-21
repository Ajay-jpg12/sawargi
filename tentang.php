<?php
require_once "config/database.php";
include "includes/header.php";
include "includes/navbar.php";
?>


<section class="py-5 bg-light" id="tentang">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 mb-4">

                <img src="assets/images/interior.jpg"
                     class="img-fluid rounded shadow"
                     alt="Interior Restaurant">

            </div>

            <div class="col-lg-6">

                <h2 class="mb-4 fw-bold text-brown">
                    Tentang Sawargi Restaurant
                </h2>

                <p class="text-muted">

                    Sawargi Restaurant merupakan restoran keluarga yang
                    menyajikan berbagai hidangan nusantara dan western
                    menggunakan bahan-bahan segar berkualitas tinggi.
                    Dengan suasana yang hangat dan nyaman,
                    Sawargi Restaurant menjadi tempat yang tepat
                    untuk berkumpul bersama keluarga,
                    teman maupun kolega.

                </p>

<?php

$stmt = $pdo->query("SELECT * FROM pengaturan LIMIT 1");
$pengaturan = $stmt->fetch(PDO::FETCH_ASSOC);

?>

                <div class="mt-4">

                    <p>

                        <i class="fa-solid fa-clock text-warning"></i>

                        <strong>Jam Operasional :</strong>

                        <?= htmlspecialchars($pengaturan['jam_operasional']) ?>

                    </p>

                    <p>

                        <i class="fa-solid fa-location-dot text-danger"></i>

                        <strong>Alamat :</strong>

                        <?= htmlspecialchars($pengaturan['alamat']) ?>

                    </p>

                </div>

                <div class="row mt-4">

                    <div class="col-6">

                        <div class="card border-0 shadow-sm">

                            <div class="card-body text-center">

                                <i class="fa-solid fa-utensils fa-2x text-warning mb-3"></i>

                                <h6>Bahan Berkualitas</h6>

                            </div>

                        </div>

                    </div>

                    <div class="col-6">

                        <div class="card border-0 shadow-sm">

                            <div class="card-body text-center">

                                <i class="fa-solid fa-chair fa-2x text-warning mb-3"></i>

                                <h6>Tempat Nyaman</h6>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Menu Favorit

</h2>

<p class="text-muted">

Menu pilihan terbaik dari Sawargi Restaurant

</p>

</div>

<div class="row">

<?php

$sql = "

SELECT
menu.*,
kategori_menu.nama_kategori

FROM menu

INNER JOIN kategori_menu

ON menu.id_kategori = kategori_menu.id_kategori

WHERE menu.status='tersedia'

LIMIT 6

";

$stmt = $pdo->prepare($sql);

$stmt->execute();

$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($menus as $menu):

?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="card h-100 shadow-sm border-0">

<img

src="uploads/menu/<?= htmlspecialchars($menu['foto']) ?>"

class="card-img-top"

style="height:220px;object-fit:cover;"

alt="<?= htmlspecialchars($menu['nama_menu']) ?>">

<div class="card-body">

<span class="badge bg-warning text-dark">

<?= htmlspecialchars($menu['nama_kategori']) ?>

</span>

<h5 class="mt-3">

<?= htmlspecialchars($menu['nama_menu']) ?>

</h5>

<p class="text-muted">

<?= htmlspecialchars(substr($menu['deskripsi'],0,90)) ?>...

</p>

<h4 class="text-warning">

Rp <?= number_format($menu['harga'],0,',','.') ?>

</h4>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

<div class="text-center mt-4">

<a href="menu.php"

class="btn btn-warning btn-lg">

<i class="fa-solid fa-book-open"></i>

Lihat Semua Menu

</a>

</div>

</div>

</section>