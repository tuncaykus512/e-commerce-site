<?php
session_start();
if (!isset($_SESSION['kullanici_id'])) exit('Lütfen giriş yapınız.');
$kullanici_id = (int)$_SESSION['kullanici_id'];

$pdo = new PDO(
  'mysql:host=127.0.0.1;dbname=e-ticaret_sitesi;charset=utf8mb4',
  'root','51eticaret51',
  [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]
);

$sepet = $pdo->prepare("
  SELECT s.urun_id,s.adet,u.urun_adi,u.fiyat
  FROM   sepet s
  JOIN   urunler u ON u.urun_id=s.urun_id
  WHERE  s.kullanici_id=?");
$sepet->execute([$kullanici_id]);
$sepet = $sepet->fetchAll(PDO::FETCH_ASSOC);

$siparisler = $pdo->prepare("
  SELECT s.*,
         GROUP_CONCAT(CONCAT(u.urun_adi,' x',su.adet,' = ',FORMAT(su.fiyat,3),' TL')
                      SEPARATOR '<br>') AS urun_listesi
  FROM   siparisler s
  JOIN   siparis_urunleri su ON su.siparis_id=s.siparis_id
  JOIN   urunler u          ON u.urun_id    =su.urun_id
  WHERE  s.kullanici_id=?
  GROUP  BY s.siparis_id
  ORDER  BY s.oluşturulma_tarihi DESC");
$siparisler->execute([$kullanici_id]);
$siparisler = $siparisler->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Sepet & Siparişler</title>
<link rel="stylesheet" href="../public/css/topBar.css">
<link rel="stylesheet" href="../public/css/sepet-siparis.css">
<style>

.badge{padding:2px 7px;border-radius:12px;font-size:.8em;color:#fff}
.badge-beklemede      {background:#6c757d}
.badge-kargolandı     {background:#17a2b8}
.badge-teslim-edildi  {background:#28a745}
.badge-iptal-edildi   {background:#dc3545}
</style>
</head>
<body>

<div class="topbar">
  <div class="wrapper target active">
    <div class="left">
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

<h1>🛒 Sepetiniz</h1>
<?php if ($sepet): ?>
  <ul>
    <?php foreach ($sepet as $u): ?>
      <li>
        <?= htmlspecialchars($u['urun_adi']) ?>
        – <?= $u['adet'] ?> adet –
        <?= number_format($u['fiyat'],3,',','.') ?> TL
        (Toplam: <?= number_format($u['adet']*$u['fiyat'],3,',','.') ?> TL)
        <form action="../backend/sepet-sil.php" method="post" style="display:inline;">
          <input type="hidden" name="urun_id" value="<?= $u['urun_id'] ?>">
          <button type="submit">Sil</button>
        </form>
      </li>
    <?php endforeach; ?>
  </ul>
  <form action="../backend/kargo.php" method="post">
    <button type="submit">Siparişi Tamamla</button>
  </form>
<?php else: ?><p>Sepetiniz boş.</p><?php endif; ?>

<hr>

<h2>📦 Geçmiş Siparişler</h2>
<?php if ($siparisler): ?>
  <ul>
  <?php foreach ($siparisler as $s):
        $class = 'badge-'.str_replace(' ','-',strtolower($s['durum'])); ?>
    <li>
      <strong>#<?= $s['siparis_id'] ?></strong>
      <span class="badge <?= $class ?>"><?= ucwords($s['durum']) ?></span><br>
      <small><?= $s['oluşturulma_tarihi'] ?></small><br>
      <?= $s['urun_listesi'] ?><br>
      <em>Toplam: <?= number_format($s['toplam_fiyat'],3,',','.') ?> TL</em>
    </li>
  <?php endforeach; ?>
  </ul>
<?php else: ?><p>Hiç sipariş bulunamadı.</p><?php endif; ?>

</body>
</html>