<?php
// 1. PAKSA PHP MENAMPILKAN ERROR (Agar jika ada yang rusak, pesan error-nya kelihatan)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once "config/database.php";
include "includes/header.php";
include "includes/navbar.php";

// 2. PENGAMAN FUNGSI RUPIAH (Mencegah error jika fungsi rupiah belum ada)
if (!function_exists('rupiah')) {
    function rupiah($angka) {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}

// =======================
// FILTER
// =======================

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$id_kategori = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;

// =======================
// PAGINATION
// =======================

$limit = 6;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

// =======================
// QUERY
// =======================

$where = [];
$params = [];

if ($keyword != '') {
    if ($id_kategori > 0) {
        $where[] = "(
            menu.nama_menu LIKE :keyword
            OR menu.deskripsi LIKE :keyword
        )";
    } else {
        $where[] = "(
            menu.nama_menu LIKE :keyword
            OR menu.deskripsi LIKE :keyword
            OR kategori_menu.nama_kategori LIKE :keyword
        )";
    }
    $params[':keyword'] = '%' . $keyword . '%';
}

if ($id_kategori > 0) {
    $where[] = "menu.id_kategori = :kategori";
    $params[':kategori'] = $id_kategori;
}

$whereSql = '';
if (!empty($where)) {
    $whereSql = "WHERE ".implode(" AND ", $where);
}

// =======================
// TOTAL DATA
// =======================

$sqlTotal = "
SELECT COUNT(*)
FROM menu
INNER JOIN kategori_menu
    ON menu.id_kategori = kategori_menu.id_kategori
$whereSql
";

$stmtTotal = $pdo->prepare($sqlTotal);
foreach ($params as $key => $value) {
    $stmtTotal->bindValue($key, $value);
}
$stmtTotal->execute();

$totalData = $stmtTotal->fetchColumn();
$totalPage = ceil($totalData / $limit);

// =======================
// DATA MENU
// =======================



$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>";
print_r($menus);
echo "</pre>";
exit;
// =======================
// KATEGORI
// =======================

$kategori = $pdo->query("
SELECT *
FROM kategori_menu
ORDER BY nama_kategori ASC
")->fetchAll(PDO::FETCH_ASSOC);

?>
<section class="py-5 bg-light">
    <div class="container">

        <h2 class="text-center fw-bold mb-4">
            Daftar Menu
        </h2>

        <form method="GET">
            <div class="row g-3">

                <div class="col-md-5">
                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari nama menu..."
                        value="<?= htmlspecialchars($keyword); ?>">
                </div>

                <div class="col-md-4">
                    <select name="kategori" class="form-select">

                        <option value="0">Semua Kategori</option>

                        <?php foreach($kategori as $k): ?>

                        <option
                            value="<?= $k['id_kategori']; ?>"
                            <?= ($id_kategori == $k['id_kategori']) ? 'selected' : ''; ?>>

                            <?= htmlspecialchars($k['nama_kategori']); ?>

                        </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>

            </div>
        </form>

    </div>
</section>

<!-- DAFTAR MENU -->
<section class="pb-5">
<div class="container">
<div class="row">

<?php if(count($menus) > 0): ?>

    <?php foreach($menus as $menu): ?>

    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card menu-card h-100 shadow">

            <?php
            $foto = "uploads/menu/" . $menu['foto'];
            if(!file_exists($foto) || empty($menu['foto'])){
                $foto = "assets/images/default-menu.jpg";
            }
            ?>

            <img src="<?= $foto ?>" class="card-img-top menu-img">

            <div class="card-body">
                <span class="badge bg-dark">
                    <?= htmlspecialchars($menu['nama_kategori']); ?>
                </span>

                <h4 class="mt-3">
                    <?= htmlspecialchars($menu['nama_menu']); ?>
                </h4>

                <p>
                    <?= htmlspecialchars(substr($menu['deskripsi'] ?? '', 0, 80)); ?>...
                </p>

                <h5 class="text-warning">
                    <?= rupiah($menu['harga']); ?>
                </h5>

                <?php if($menu['status'] == "tersedia"): ?>
                    <span class="badge bg-success">Tersedia</span>
                <?php else: ?>
                    <span class="badge bg-danger">Habis</span>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="col-12">
        <div class="alert alert-warning text-center">
            Menu tidak ditemukan.
        </div>
    </div>

<?php endif; ?>

</div>
</div>
</section>

<?php if($totalPage > 1): ?>
<nav class="mb-5">
    <ul class="pagination justify-content-center">
        <?php for($i = 1; $i <= $totalPage; $i++): ?>
            <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                <a
                    class="page-link"
                    href="?page=<?= $i; ?>&keyword=<?= urlencode($keyword); ?>&kategori=<?= $id_kategori; ?>">
                    <?= $i; ?>
                </a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

<?php include "includes/footer.php"; ?>