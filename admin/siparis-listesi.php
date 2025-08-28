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


if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['siparis_id'], $_POST['yeni_durum'])
    && ctype_digit($_POST['siparis_id'])
) {
    $siparis_id = (int) $_POST['siparis_id'];
    $yeni_durum = $_POST['yeni_durum'];     

    $pdo->prepare('UPDATE siparisler SET durum = ? WHERE siparis_id = ?')
        ->execute([$yeni_durum, $siparis_id]);

    header('Location: siparis-listesi.php', true, 303);
    exit;
}


$sql = "
  SELECT s.siparis_id,
         s.toplam_fiyat,
         s.durum,
         s.oluşturulma_tarihi,
         k.ad, k.soyad
  FROM   siparisler s
  JOIN   kullanicilar k ON k.kullanici_id = s.kullanici_id
  ORDER  BY s.oluşturulma_tarihi DESC
";
$siparisler = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);


$durumlar = ['beklemede', 'kargolandı', 'teslim edildi', 'iptal edildi'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Sipariş Listesi</title>
  <style>
    table { border-collapse:collapse; width:100%; }
    th,td { border:1px solid #ccc; padding:8px 10px; text-align:center; }
    th { background:#444; color:#fff; }
    select,button { padding:4px 6px; }
  </style>
</head>
<body>

<h2>Siparişler</h2>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Kullanıcı</th>
      <th>Tarih</th>
      <th>Toplam (TL)</th>
      <th>Durum</th>
      <th>Güncelle</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($siparisler): ?>
      <?php foreach ($siparisler as $s): ?>
        <tr>
          <td><?= $s['siparis_id'] ?></td>
          <td><?= htmlspecialchars($s['ad'] . ' ' . $s['soyad']) ?></td>
          <td><?= $s['oluşturulma_tarihi'] ?></td>
          <td><?= number_format($s['toplam_fiyat'], 3, ',', '.') ?></td>
          <td><?= htmlspecialchars($s['durum']) ?></td>
          <td>
            <form method="post" style="display:inline;">
              <input type="hidden" name="siparis_id" value="<?= $s['siparis_id'] ?>">
              <select name="yeni_durum">
                <?php foreach ($durumlar as $d): ?>
                  <option value="<?= $d ?>" <?= $s['durum'] === $d ? 'selected' : '' ?>>
                    <?= ucfirst($d) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <button type="submit" onclick="return confirm('Durum güncellensin mi?');">
                Kaydet
              </button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="6">Sipariş bulunamadı.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

</body>
</html>