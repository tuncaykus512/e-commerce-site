<?php
session_start();
$servername = "127.0.0.1";
$username = "root";
$password = "51eticaret51";
$dbname = "e-ticaret_sitesi";

try {
    $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Veritabanı bağlantı hatası: " . $e->getMessage();
    exit;
}

try {
    $query = $db->prepare("SELECT * FROM urunler");
    $query->execute();
    $urunler = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Veritabanı sorgu hatası: " . $e->getMessage();
    die();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Ürünler</title>
  <link rel="stylesheet" href="../public/css/urunler.css">
  <link rel="stylesheet" href="../public/css/topBar.css">
</head>
<body>

<div class="topbar">
  <div class="wrapper">
    <div class="center">
      <a href="../index.php">ANA EKRAN</a>
      <a href="./about.html">HAKKINDA</a>
      <a href="./urun.php">ÜRÜNLER</a>
      <a href="./sepet.php">🛒SEPET</a>
      <a href="./register.html">KAYIT OL</a>
      <a href="./login.html">GİRİŞ YAP</a>
      <a href="./profil.php">PROFİL</a>
    </div>
  </div>
</div>

<div class="product-grid">
    <?php foreach($urunler as $urun): ?>
    <div class="product-card">
        <a href="../backend/urun-detay.php?urun_id=<?= $urun['urun_id'] ?>">
            <img src="../<?= htmlspecialchars($urun['resim']) ?>" alt="<?= htmlspecialchars($urun['urun_adi']) ?>">
            <h3><?= htmlspecialchars($urun['urun_adi']) ?></h3>
            <p class="price"><?= number_format($urun['fiyat'], 3, ',', '.') ?> TL</p>
        </a>
    </div>
    <?php endforeach; ?>
</div>

</body>
</html>