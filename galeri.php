$galeri = $pdo->query("
SELECT *
FROM galeri
ORDER BY id_galeri DESC
");