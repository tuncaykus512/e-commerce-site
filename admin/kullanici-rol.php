<?php
session_start();
if (!isset($_SESSION['kullanici_id']) || $_SESSION['rol_id'] != 1) {
    header('Location: ../backend/login.php');
    exit;
}

$db = new mysqli('127.0.0.1', 'root', '51eticaret51', 'e-ticaret_sitesi');
$db->set_charset('utf8mb4');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $yeni_rol = intval($_POST['rol_id']);

    $stmt = $db->prepare('UPDATE kullanicilar SET rol_id = ? WHERE kullanici_id = ?');
    $stmt->bind_param('ii', $yeni_rol, $id);
    $stmt->execute();
    $stmt->close();

    header('Location: kullanici-listesi.php');
    exit;
}
$stmt = $db->prepare('SELECT ad, soyad, rol_id FROM kullanicilar WHERE kullanici_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$kullanici = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Rol Değiştir</title>
  <link rel="stylesheet" href="../public/css/kullanici-rol.css">
</head>
<body>

<h2>Rol Değiştir: <?= htmlspecialchars($kullanici['ad'] . ' ' . $kullanici['soyad']) ?></h2>

<form method="post">
  <label for="rol_id">Yeni Rol:</label>
  <select name="rol_id" id="rol_id" required>
    <option value="1" <?= $kullanici['rol_id'] == 1 ? 'selected' : '' ?>>Admin</option>
    <option value="2" <?= $kullanici['rol_id'] == 2 ? 'selected' : '' ?>>Kullanıcı</option>
    <option value="3" <?= $kullanici['rol_id'] == 3 ? 'selected' : '' ?>>Moderatör</option>
  </select>
  <br><br>
  <button type="submit">Kaydet</button>
  <a href="kullanici-listesi.php">İptal</a>
</form>

</body>
</html>