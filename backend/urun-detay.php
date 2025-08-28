<?php
session_start();
if (!isset($_SESSION['kullanici_id']))   exit('Önce giriş yapmalısınız.');
if (!isset($_GET['urun_id']) || !ctype_digit($_GET['urun_id']))
    exit('Geçersiz ürün ID.');

$kullanici_id = (int) $_SESSION['kullanici_id'];
$urun_id      = (int) $_GET['urun_id'];

$db = new PDO(
    'mysql:host=127.0.0.1;dbname=e-ticaret_sitesi;charset=utf8mb4',
    'root',
    '51eticaret51',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);


$urun = $db->prepare('SELECT * FROM urunler WHERE urun_id = ?');
$urun->execute([$urun_id]);
$urun = $urun->fetch(PDO::FETCH_ASSOC) ?: exit('Ürün bulunamadı.');


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['adet'])) {
    $adet = max(1, (int)$_POST['adet']);

    $db->beginTransaction();
    $q  = $db->prepare('SELECT adet FROM sepet WHERE kullanici_id = ? AND urun_id = ?');
    $q->execute([$kullanici_id, $urun_id]);

    if ($row = $q->fetch()) {
        $db->prepare('UPDATE sepet SET adet = ? WHERE kullanici_id = ? AND urun_id = ?')
           ->execute([$row['adet'] + $adet, $kullanici_id, $urun_id]);
    } else {
        $db->prepare('INSERT INTO sepet (kullanici_id, urun_id, adet, oluşturulma_tarihi)
                      VALUES (?, ?, ?, NOW())')
           ->execute([$kullanici_id, $urun_id, $adet]);
    }
    $db->commit();
    $mesaj = 'Ürün sepete eklendi.';
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['yorum'])) {
    $yorum = trim($_POST['yorum']);
    if ($yorum !== '') {
        $db->prepare('INSERT INTO yorumlar (kullanici_id, urun_id, yorum)
                      VALUES (?, ?, ?)')
           ->execute([$kullanici_id, $urun_id, $yorum]);
        $mesaj = 'Yorumunuz alınmıştır, onaylandıktan sonra yayınlanacak.';
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['puan'])) {
    $puan = (int) $_POST['puan'];
    if ($puan >= 1 && $puan <= 5) {
        $db->prepare('INSERT INTO puanlar (kullanici_id, urun_id, puan)
                      VALUES (?, ?, ?)
                      ON DUPLICATE KEY UPDATE puan = VALUES(puan)')
           ->execute([$kullanici_id, $urun_id, $puan]);
        $mesaj = 'Puanınız kaydedildi.';
    }
}


$avg = $db->prepare('SELECT AVG(puan) AS ort, COUNT(*) AS sayi FROM puanlar WHERE urun_id = ?');
$avg->execute([$urun_id]);
$puanData = $avg->fetch(PDO::FETCH_ASSOC);
$ortalama = $puanData['sayi'] ? round($puanData['ort'], 1) : 0;

$myPuan = $db->prepare('SELECT puan FROM puanlar WHERE kullanici_id = ? AND urun_id = ?');
$myPuan->execute([$kullanici_id, $urun_id]);
$myPuan = $myPuan->fetchColumn();

$yorumlar = $db->prepare('
  SELECT k.ad, k.soyad, y.yorum, y.oluşturulma_tarihi,
         COALESCE(p.puan, 0) AS puan
  FROM   yorumlar y
  JOIN   kullanicilar k ON k.kullanici_id = y.kullanici_id
  LEFT JOIN puanlar p    ON p.kullanici_id = y.kullanici_id
                        AND p.urun_id      = y.urun_id
  WHERE  y.urun_id = ? AND y.onay_durumu = 1
  ORDER  BY y.oluşturulma_tarihi DESC
');
$yorumlar->execute([$urun_id]);
$yorumlar = $yorumlar->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($urun['urun_adi']) ?> - Ürün Detay</title>
  <link rel="stylesheet" href="../public/css/urun-detay.css">
  <style>
    .stars input { display:none; }
    .stars label { font-size:24px;color:#ccc;cursor:pointer; }
    .stars input:checked ~ label,
    .stars label:hover,
    .stars label:hover ~ label { color:#f5b301; }
    .yorum-kutu { margin-top:30px; }
    .yorum-kutu textarea { width:100%;min-height:90px;padding:8px; }
    .yorum { border-bottom:1px solid #ddd;padding:10px 0; }
  </style>
</head>
<body>
<?php if (isset($mesaj)): ?>
  <p style="background:#d4edda;color:#155724;padding:10px;border-radius:4px;max-width:600px;margin:10px auto;">
    <?= htmlspecialchars($mesaj) ?>
  </p>
<?php endif; ?>

<div class="product-detail">
  <img src="../<?= htmlspecialchars($urun['resim']) ?>" alt="<?= htmlspecialchars($urun['urun_adi']) ?>">
  <div class="product-info">
    <h1><?= htmlspecialchars($urun['urun_adi']) ?></h1>
    <p class="price"><?= number_format($urun['fiyat'],3,',','.') ?> TL</p>
    <p class="description"><?= nl2br(htmlspecialchars($urun['açıklama'])) ?></p>

    <p><strong>Ortalama Puan:</strong> <?= $ortalama ?> / 5 ⭐ (<?= $puanData['sayi'] ?> oy)</p>

    <form method="post">
      <label for="adet">Adet:</label>
      <input type="number" id="adet" name="adet" value="1" min="1" required>
      <button type="submit">Sepete Ekle</button>
      <a href="../pages/sepet.php"
         style="margin-left:10px;padding:8px 12px;background:#007bff;color:#fff;border-radius:4px;text-decoration:none;">
         Sepete Git
      </a>
    </form>

    <form method="post" style="margin-top:20px;">
      <div class="stars">
        <?php for ($i = 5; $i >= 1; $i--): ?>
          <input type="radio" id="star<?= $i ?>" name="puan" value="<?= $i ?>"
                 <?= ($myPuan == $i) ? 'checked' : '' ?> required>
          <label for="star<?= $i ?>">★</label>
        <?php endfor; ?>
      </div>
      <button type="submit" style="margin-top:8px;">Puanla</button>
    </form>

    <div class="yorum-kutu">
      <form method="post">
        <textarea name="yorum" placeholder="Yorumunuz..." required></textarea><br>
        <button type="submit">Yorumu Gönder</button>
      </form>
    </div>
  </div>
</div>

<section style="max-width:800px;margin:40px auto;">
  <h2>Yorumlar</h2>
  <?php if ($yorumlar): ?>
    <?php foreach ($yorumlar as $y): ?>
      <div class="yorum">
        <strong><?= htmlspecialchars($y['ad'].' '.$y['soyad']) ?></strong><br>
        <?= nl2br(htmlspecialchars($y['yorum'])) ?><br>
        <small><?= $y['oluşturulma_tarihi'] ?></small><br>
        <div style="color:orange;">
          <?php
            $p = (int)$y['puan'];
            for ($i=1;$i<=5;$i++) echo $i <= $p ? '★' : '☆';
            echo " ({$p}/5)";
          ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Henüz yorum yapılmamış.</p>
  <?php endif; ?>
</section>
</body>
</html>