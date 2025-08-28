<?php
session_start();
if (
    !isset($_SESSION['kullanici_id'], $_SESSION['rol_id']) ||
    $_SESSION['rol_id'] != 1
) {
    header('Location: ../backend/login.php');
    exit;
}


$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=e-ticaret_sitesi;charset=utf8mb4',
    'root',
    '51eticaret51',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

if (isset($_GET['onayla']) && ctype_digit($_GET['onayla'])) {
    $id = (int) $_GET['onayla'];
    $pdo->prepare('UPDATE yorumlar SET onay_durumu = 1 WHERE yorum_id = ?')
        ->execute([$id]);

    header('Location: ' . $_SERVER['PHP_SELF'], true, 303);
    exit;
}

$sql = "
  SELECT y.yorum_id,
         y.yorum,
         y.oluşturulma_tarihi,
         k.ad, k.soyad,
         u.urun_adi,
         COALESCE(p.puan, 0) AS puan
  FROM   yorumlar y
  JOIN   kullanicilar k ON k.kullanici_id = y.kullanici_id
  JOIN   urunler      u ON u.urun_id      = y.urun_id
  LEFT JOIN puanlar   p ON p.kullanici_id = y.kullanici_id
                       AND p.urun_id      = y.urun_id
  WHERE  y.onay_durumu = 0
  ORDER  BY y.oluşturulma_tarihi DESC
";
$yorumlar = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Yorum Onayla</title>
  <style>
    table { border-collapse:collapse; width:100%; }
    th,td { border:1px solid #ccc; padding:8px 10px; text-align:center; }
    th { background:#4a90e2; color:#fff; }
  </style>
</head>
<body>

<h2>Onay Bekleyen Yorumlar</h2>

<table>
  <thead>
    <tr>
      <th>Ürün</th>
      <th>Kullanıcı</th>
      <th>Yorum</th>
      <th>Puan</th>
      <th>Tarih</th>
      <th>İşlem</th>
    </tr>
  </thead>
  <tbody>
  <?php if ($yorumlar): ?>
    <?php foreach ($yorumlar as $y): ?>
      <tr>
        <td><?= htmlspecialchars($y['urun_adi']) ?></td>
        <td><?= htmlspecialchars($y['ad'] . ' ' . $y['soyad']) ?></td>
        <td style="text-align:left"><?= nl2br(htmlspecialchars($y['yorum'])) ?></td>
        <td>
          <?php
            $p = (int)$y['puan'];
            for ($i = 1; $i <= 5; $i++) echo $i <= $p ? '★' : '☆';
            echo " ({$p})";
          ?>
        </td>
        <td><?= $y['oluşturulma_tarihi'] ?></td>
        <td>
          <a href="?onayla=<?= $y['yorum_id'] ?>"
             onclick="return confirm('Yorumu onaylamak istiyor musunuz?');">
             Onayla
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  <?php else: ?>
      <tr><td colspan="6">Bekleyen yorum yok.</td></tr>
  <?php endif; ?>
  </tbody>
</table>

</body>
</html>