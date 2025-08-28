<?php
$servername = "127.0.0.1";
$username = "root";
$password = "51eticaret51";
$dbname = "e-ticaret_sitesi";

$db = new mysqli($servername, $username, $password, $dbname);
if ($db->connect_error) {
    die("Bağlantı hatası: " . $db->connect_error);
}


$db->set_charset("utf8");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $urun_adi = $_POST["urun_adi"];
  $aciklama = $_POST["açıklama"];
  $fiyat = $_POST['fiyat'];
  $kategori_id = intval($_POST["kategori_id"]);
  $resim = $_POST["resim"];

  $ekle = $db->prepare("INSERT INTO urunler (urun_adi, açıklama, fiyat, kategori_id, resim) VALUES (?, ?, ?, ?, ?)");
  $ekle->bind_param("ssdis", $urun_adi, $aciklama, $fiyat, $kategori_id, $resim); 

  if ($ekle->execute()) {
    echo "<p style='color:green;'>Ürün başarıyla eklendi.</p>";
  } else {
    echo "<p style='color:red;'>Bir hata oluştu: " . $ekle->error . "</p>";
  }

  $ekle->close();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Ürün Ekle</title>
  <link rel="stylesheet" href="../public/css/urunekle.css">
</head>
<body>

  <h2 style="text-align:center;">Yeni Ürün Ekle</h2>
  <form method="POST">
    <label>Ürün Adı</label>
    <input type="text" name="urun_adi" required>

    <label>Açıklama</label>
    <textarea name="açıklama" required></textarea>

    <label>Fiyat (₺)</label>
    <input type="text" name="fiyat" required><br><br>

    <label>Kategori</label>
    <select name="kategori_id" required>
      <option value="1">Dağ Bisikleti</option>
      <option value="2">Şehir Bisikleti</option>
      <option value="3">Gravel Bisiklet</option>
      <option value="4">Yol Bisikleti</option>
      <option value="5">Katlanabilir Bisiklet</option>
      <option value="6">Elektrikli Bisiklet</option>
      <option value="7">Çocuk Bisikleti</option>
      <option value="8">Özel Bisiklet</option>
    </select>

    <label>Görsel URL</label>
    <input type="text" name="resim" required placeholder="public/img/bisikletler/ornek.jpg">

    <button type="submit">Ürünü Ekle</button>
  </form>

</body>
</html>