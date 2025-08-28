<?php
session_start();
if (
    !isset($_SESSION['kullanici_id'], $_SESSION['rol_id']) ||
    $_SESSION['rol_id'] != 1
) {
    header('Location: ../backend/login.php');
    exit;
}


$adminAd = !empty($_SESSION['ad']) ? htmlspecialchars($_SESSION['ad']) : 'Admin';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Admin Paneli</title>
  <link rel="stylesheet" href="../public/css/dashboard.css">
  <link rel="stylesheet" href="../public/css/topBar.css">
</head>
<body>


<div class="topbar">
  <div class="wrapper target active">
    <div class="left">
      <a href="../index.php">ANA EKRAN</a>
      <a href="../pages/about.html">HAKKINDA</a>
      <a href="../pages/urun.php">ÜRÜNLER</a>
      <a href="../pages/sepet.php">🛒SEPET</a>
      <a href="../pages/register.html">KAYIT OL</a>
      <a href="../pages/login.html">GİRİŞ YAP</a>
      <a href="../pages/profil.php">PROFİL</a>
    </div>
  </div>
</div>

<section class="admin-container">
  <div class="admin-box">
    <h1>Yönetim Paneli</h1>
    <p>Hoş geldin, <?= $adminAd ?>!</p>

    <nav>
      <ul>
        <li><a href="kullanici-ekle.php">Kullanıcı Ekle</a></li>
        <li><a href="urun-ekle.php">Ürün Ekle</a></li>
        <li><a href="urun-listesi.php">Ürün Listesi</a></li>
        <li><a href="kullanici-listesi.php">Kullanıcı Listesi</a></li>
        <li><a href="siparis-listesi.php">Siparişleri Yönet</a></li>
        <li><a href="yorum-onay.php">Yorum Onayla</a></li>
        <li><a href="cikis.php">Çıkış Yap</a></li>
      </ul>
    </nav>
  </div>
</section>

</body>
</html>