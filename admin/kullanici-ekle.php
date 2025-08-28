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
if ($db->connect_error) { die("Bağlantı hatası: " . $db->connect_error); }
$db->set_charset("utf8");

$mesaj = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ad       = $_POST["ad"];
    $soyad    = $_POST["soyad"];
    $eposta    = $_POST["eposta"];
    $şifre    = password_hash($_POST["şifre"], PASSWORD_DEFAULT);
    $rol_id   = intval($_POST["rol_id"]);

    $stmt = $db->prepare("INSERT INTO kullanicilar (ad, soyad, eposta, şifre, rol_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $ad, $soyad, $eposta, $şifre, $rol_id);

    if ($stmt->execute()) {
        $mesaj = "<p class='basarili'>Kullanıcı başarıyla eklendi.</p>";
    } else {
        $mesaj = "<p class='hata'>Hata: " . $stmt->error . "</p>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Kullanıcı Ekle</title>
  <link rel="stylesheet" href="../public/css/kullanici-ekle.css">
</head>
<body>

<h2 style="text-align:center;">Yeni Kullanıcı Ekle</h2>

<?= $mesaj ?? "" ?>

<form method="POST">
  <label>Ad</label>
  <input type="text" name="ad" required>

  <label>Soyad</label>
  <input type="text" name="soyad" required>

  <label>E‑posta</label>
  <input type="eposta" name="eposta" required>

  <label>Telefon</label>
  <input type="tel" name="telefon" required pattern="[0-9]{10}" placeholder="5xxxxxxxxx">

  <label>Şifre</label>
  <input type="password" name="şifre" required>

  <label>Rol</label>
  <select name="rol_id">
    <option value="1">Admin</option>
    <option value="2" selected>Kullanıcı</option>
    <option value="3">Moderatör</option>
  </select>

  <button type="submit">Kaydet</button>
</form>

</body>
</html>