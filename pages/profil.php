<?php
session_start();

if (!isset($_SESSION['kullanici_id'])) {
    header("Location: ../pages/login.html");
    exit;
}

$servername = "127.0.0.1";
$username = "root";
$password = "51eticaret51";
$dbname = "e-ticaret_sitesi";

$kullanici_id = intval($_SESSION['kullanici_id']);

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Veritabanı bağlantı hatası: " . $conn->connect_error);
}

$sql = "SELECT ad, soyad, eposta, telefon, adres FROM kullanicilar WHERE kullanici_id = $kullanici_id LIMIT 1";
$result = $conn->query($sql);

$profil = null;
if ($result && $result->num_rows == 1) {
    $profil = $result->fetch_assoc();
}

$kartlar = [];
$sqlKart = "SELECT kart_id, kart_adi, kart_numarasi, son_kullanma_tarihi, kart_tipi 
            FROM kartlar WHERE kullanici_id = $kullanici_id";
$resultKart = $conn->query($sqlKart);
if ($resultKart) {
    while ($row = $resultKart->fetch_assoc()) {
        $kartlar[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="../public/css/topBar.css">
   <link rel="stylesheet" href="../public/css/profil1.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
      integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
      crossorigin="anonymous" referrerpolicy="no-referrer" />
   <title>Profil</title>
</head>
<body>

<div class="topbar">
   <div class="wrapper target">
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
<main>
   <h1>Profilim</h1>
   <div class="profil-container" style="display: flex;">

  <nav class="profil-menu" style="width: 250px; border-right: 1px solid #ccc; padding: 10px;">
    <h3>Kullanıcı Bilgilerim</h3>
    <ul style="list-style: none; padding: 0;">
      <li><a href="#" data-section="uyelikBilgileri">Üyelik Bilgilerim</a></li>
      <li><a href="#" data-section="adres">Adres Bilgileri</a></li>
      <li><a href="#" data-section="sifreDegistir">Şifre Değişikliği</a></li>
      <li><a href="#" data-section="kayitliKartlar">Kayıtlı Kartlarım</a></li>
      <li><a href="#" data-section="hesapsilme">Hesap Silme / Devre Dışı Bırakma</a></li>
      <li><a href="#" data-section="destek">Destek / İletişim</a></li>
      <li><a href="#" data-section="cikis">Çıkış Yap</a></li>
    </ul>
  </nav>

  <div id="uyelikBilgileri" class="profil-section" style="display:none;">
    <h2>Üyelik Bilgilerim</h2>
    <?php if ($profil): ?>
        <p><strong>Ad Soyad:</strong> <?= htmlspecialchars($profil['ad'] . ' ' . $profil['soyad']) ?></p>
        <p><strong>E-Posta:</strong> <?= htmlspecialchars($profil['eposta']) ?></p>
        <p><strong>Telefon:</strong> <?= !empty($profil['telefon']) ? htmlspecialchars($profil['telefon']) : 'Kayıtlı değil' ?></p>
        <p><strong>Adres:</strong> <?= !empty($profil['adres']) ? nl2br(htmlspecialchars($profil['adres'])) : 'Adres bilgisi bulunmamaktadır.' ?></p>
    <?php else: ?>
        <p>Bir hata oluştu. Kullanıcı bilgisi alınamadı.</p>
    <?php endif; ?>
   </div>

   <div id="adres" class="profil-section" style="display:none;">
  <h2>Adres Bilgilerim</h2>
  <?php if (!empty($profil['adres'])): ?>
      <p><strong>Mevcut Adres:</strong><br><?= nl2br(htmlspecialchars($profil['adres'])) ?></p>
  <?php else: ?>
      <p>Adres bilgisi kaydedilmemiş.</p>
  <?php endif; ?>

  <h3>Adres Ekle / Güncelle</h3>
  <form method="POST" action="../backend/adres_guncelle.php">
      <input type="text" name="il" placeholder="İl" required><br>
      <input type="text" name="ilce" placeholder="İlçe" required><br>
      <input type="text" name="mahalle" placeholder="Mahalle / Semt" required><br>
      <textarea name="acik_adres" placeholder="Açık Adres" required><?= htmlspecialchars($profil['adres'] ?? '') ?></textarea><br>
      <input type="text" name="posta_kodu" placeholder="Posta Kodu" required><br>
      <button type="submit">Adresi Kaydet</button>
  </form>
  </div>

    <div id="sifreDegistir" class="profil-section" style="display:none;">
  <h2>Şifre Değişikliği</h2>
  <form id="sifreFormu" method="POST" action="../backend/şifre_degistir.php">
    <input type="password" name="eski_şifre" placeholder="Eski Şifre" required><br>
    <input type="password" name="yeni_şifre" placeholder="Yeni Şifre" required><br>
    <input type="password" name="yeni_şifre_tekrar" placeholder="Yeni Şifre (Tekrar)" required><br>
    <button type="submit">Şifreyi Değiştir</button>
   </form>
   </div>

    <div id="kayitliKartlar" class="profil-section" style="display:none;">
      <h2>Kayıtlı Kartlarım</h2>

  <?php if (count($kartlar) > 0): ?>
      <ul>
          <?php foreach ($kartlar as $kart): ?>
              <li>
                  <strong><?= htmlspecialchars($kart['kart_adi']) ?></strong> - 
                  **** **** **** <?= substr($kart['kart_numarasi'], -4) ?> - 
                  Son Kullanma: <?= htmlspecialchars($kart['son_kullanma_tarihi']) ?> - 
                  Tip: <?= htmlspecialchars($kart['kart_tipi']) ?>
                  <form method="POST" action="../backend/kart_sil.php" style="display:inline;">
                      <input type="hidden" name="kart_id" value="<?= $kart['kart_id'] ?>">
                      <button type="submit">Sil</button>
                  </form>
              </li>
          <?php endforeach; ?>
      </ul>
  <?php else: ?>
      <p>Kayıtlı kart bulunmamaktadır.</p>
  <?php endif; ?>

  <h3>Yeni Kart Ekle</h3>
  <form method="POST" action="../backend/kart_ekle.php">
      <input type="text" name="kart_adi" placeholder="Kart Sahibinin Adı" required><br>
      <input type="text" name="kart_numarasi" placeholder="Kart Numarası" maxlength="16" required><br>
      <input type="text" name="son_kullanma_tarihi" placeholder="Son Kullanma Tarihi (AA/YYYY)" required><br>
      <input type="text" name="cvv" placeholder="CVV" maxlength="4" required><br> 
      <select name="kart_tipi" required>
          <option value="">Kart Tipi Seçin</option>
          <option value="Visa">Visa</option>
          <option value="Mastercard">Mastercard</option>
          <option value="American Express">American Express</option>
      </select><br>
      <button type="submit">Kart Ekle</button>
  </form>
  </div>

  <div id="hesapsilme" class="profil-section" style="display:none;">
    <h2>Hesap Silme / Devre Dışı Bırakma</h2>
    <p>Dikkat: Bu işlem geri alınamaz.</p>
    <form method="POST" action="../backend/hesapsilme.php">
    <label for="confirm_password">Şifrenizi girin:</label>
    <input type="password" name="confirm_password" required />
    <button type="submit" id="delete-account-btn">Hesabımı Sil</button>
  </form>
</div>

    <div id="destek" class="profil-section" style="display:none;">
  <h2>Destek / İletişim</h2>
  <form method="POST" action="../backend/destek_gonder.php">
    <label for="konu">Konu:</label><br>
    <input type="text" name="konu" id="konu" required><br><br>

    <label for="mesaj">Mesaj:</label><br>
    <textarea name="mesaj" id="mesaj" rows="5" required></textarea><br><br>

    <button type="submit">Gönder</button>
  </form>
</div>

    <div id="cikis" class="profil-section" style="display:none;">
  <h2>Çıkış Yap</h2>
  <form id="sifreFormu" method="POST" action="../backend/logout.php">
    <button type="submit">Çıkış Yap</button>
    </form>
    </div>

</main>

<script src="../public/js/search.js"></script>
<script src="../public/js/scroll.js"></script>
<script>
  document.querySelectorAll('.profil-menu a').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      const secilen = e.target.getAttribute('data-section');

      document.querySelectorAll('.profil-section').forEach(div => {
        div.style.display = 'none';
      });

      const aktifDiv = document.getElementById(secilen);
      if (aktifDiv) aktifDiv.style.display = 'block';
    });
  });

  window.addEventListener('DOMContentLoaded', () => {
    document.getElementById('uyelikBilgileri').style.display = 'block';
  });
</script>
</body>
</html>