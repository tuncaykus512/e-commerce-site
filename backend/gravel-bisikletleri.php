<?php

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
    $query = $db->prepare("SELECT * FROM urunler WHERE kategori_id = 3");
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
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <link rel="stylesheet" href="../public/css/urunkategori.css">
   <link rel="stylesheet" href="../public/css/topBar.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/
   libs/font-awesome/6.7.1/css/all.min.css" 
   integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba
   +lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" 
   crossorigin="anonymous" referrerpolicy="no-referrer" />
   <title>Gravel Bisikletleri</title>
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

    <header class="header">
      <h1>GRAVEL BİSİKLETLERİ</h1>
      <h2>GRAVİX GRAVEL BİSİKLETLERİ İLE YOL VE OFFROAD ARASINDA ÖZGÜR SÜRÜŞ</h2>
      <p class="desc">
        Hem asfalt hem de stabilize yollar için tasarlanmış Gravix Gravel bisikletleri, macera ve konforu bir arada sunar.<br>
        Uzun mesafelerde dayanıklılık ve çok yönlülük arayan sürücüler için ideal bir seçenektir.
      </p>
      <p class="desc">
        Gravel bisikletler, sağlam yapıları ve üstün komponentleriyle zorlu arazi koşullarına uyum sağlar.
        Gravix’in Gravel serisi, hem şehir içi hem de doğa yollarında sizi yarı yolda bırakmaz, sürüş keyfinizi artırır.
      </p>
    <p class="results"><?= count($urunler) ?> Sonuç</p>
  </header>

  <main class="product-grid">
    <?php foreach($urunler as $urun): ?>
      <div class="product-card">
        <a href="../backend/urun-detay.php?urun_id=<?= $urun['urun_id'] ?>">
            <img src="../<?= htmlspecialchars($urun['resim']) ?>" alt="<?= htmlspecialchars($urun['urun_adi']) ?>">
            <h3><?= htmlspecialchars($urun['urun_adi']) ?></h3>
            <p class="price"><?= number_format($urun['fiyat'], 3, ',', '.') ?> TL</p>
        </a>
      </div>


    <?php endforeach; ?>
  </main>

<script src="public/js/search.js"></script>
<script src="public/js/scroll.js"></script>
</body>
</html>