<?php
session_start();
if (!isset($_SESSION['kullanici_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: ../backend/login.php");
    exit;
}

$servername = "127.0.0.1";
$username   = "root";
$password   = "51eticaret51";
$dbname     = "e-ticaret_sitesi";

$db = new mysqli($servername, $username, $password, $dbname);
$db->set_charset("utf8");
if ($db->connect_error) { die("Bağlantı hatası: " . $db->connect_error); }


$sql = "SELECT u.urun_id, u.urun_adi, u.fiyat, u.kategori_id, u.resim,
               k.kategori_adi
        FROM   urunler u
        LEFT JOIN kategoriler k ON u.kategori_id = k.kategori_id
        ORDER BY u.urun_id DESC";
$result = $db->query($sql);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Ürün Listesi</title>
  <link rel="stylesheet" href="../public/css/urun-listesi.css">
</head>
<body>

<h2 style="text-align:center;">Ürün Listesi</h2>

<div class="table-wrapper">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Ürün Adı</th>
        <th>Kategori</th>
        <th>Fiyat (₺)</th>
      </tr>
    </thead>
    <tbody>
    <?php if ($result && $result->num_rows): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['urun_id'] ?></td>
          <td><?= htmlspecialchars($row['urun_adi']) ?></td>
          <td><?= htmlspecialchars($row['kategori_adi'] ?? '-') ?></td>
          <td><?= number_format($row['fiyat'], 3, ',', '.') ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="5">Kayıt bulunamadı.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>