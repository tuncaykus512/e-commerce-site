<?php
session_start();
if (!isset($_SESSION['kullanici_id'])) exit('Lütfen giriş yapınız.');
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Kargo Bilgileri</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    form { max-width: 500px; margin: auto; display: flex; flex-direction: column; gap: 10px; }
    input, textarea { padding: 8px; font-size: 16px; }
    button { padding: 10px; background: green; color: white; border: none; cursor: pointer; }
  </style>
</head>
<body>
  <h2>Kargo Bilgilerini Girin</h2>
  <form action="../backend/siparis-ver.php" method="post">
    <input type="text" name="ad" placeholder="Adınız" required>
    <input type="text" name="soyad" placeholder="Soyadınız" required>
    <textarea name="adres" placeholder="Adres" rows="4" required></textarea>
    <input type="text" name="sehir" placeholder="Şehir" required>
    <input type="tel" name="telefon" placeholder="Telefon (05xx xxx xx xx)" required>

    <button type="submit">Siparişi Onayla</button>
  </form>
</body>
</html>