<?php
session_start();
if (!isset($_SESSION['kullanici_id']) || $_SESSION['rol_id'] != 1) {
    header('Location: ../backend/login.php');
    exit;
}

$servername = '127.0.0.1';
$username   = 'root';
$password   = '51eticaret51';
$dbname     = 'e-ticaret_sitesi';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);  
$db = new mysqli($servername, $username, $password, $dbname);
$db->set_charset('utf8mb4');

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    if ($delete_id === intval($_SESSION['kullanici_id'])) {
        die('Kendi hesabınızı silemezsiniz.');
    }

    try {
        $db->begin_transaction();

        $stmt = $db->prepare('DELETE FROM puanlar WHERE kullanici_id = ?');
        $stmt->bind_param('i', $delete_id);
        $stmt->execute();
        $stmt->close();

        $stmt = $db->prepare('DELETE FROM kullanici_log WHERE kullanici_id = ?');
        $stmt->bind_param('i', $delete_id);
        $stmt->execute();
        $stmt->close();

        $stmt = $db->prepare('DELETE FROM kullanicilar WHERE kullanici_id = ?');
        $stmt->bind_param('i', $delete_id);
        $stmt->execute();
        $stmt->close();

        $db->commit();
        header('Location: ' . $_SERVER['PHP_SELF']); 
        exit;

    } catch (mysqli_sql_exception $e) {
        $db->rollback();
        die('Silme hatası: ' . $e->getMessage());
    }
}

$res = $db->query(
    'SELECT kullanici_id, ad, soyad, eposta, rol_id, oluşturulma_tarihi
     FROM kullanicilar
     ORDER BY oluşturulma_tarihi DESC'
);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Kullanıcı Listesi</title>
  <link rel="stylesheet" href="../public/css/kullanici-listesi.css">
</head>
<body>

<h2 style="text-align:center;">Kullanıcı Listesi</h2>

<div class="table-wrapper">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>İsim</th>
        <th>E‑posta</th>
        <th>Rol</th>
        <th>Kayıt Tarihi</th>
        <th>İşlem</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($res && $res->num_rows): ?>
        <?php while ($u = $res->fetch_assoc()): ?>
          <tr>
            <td><?= $u['kullanici_id'] ?></td>
            <td><?= htmlspecialchars($u['ad'] . ' ' . $u['soyad']) ?></td>
            <td><?= htmlspecialchars($u['eposta']) ?></td>
            <td>
              <?php
                $rol = intval($u['rol_id']);
                if ($rol === 1) echo 'Admin';
                elseif ($rol === 2) echo 'Kullanıcı';
                elseif ($rol === 3) echo 'Moderatör';
                else echo 'Bilinmeyen';
              ?>
            </td>
            <td><?= $u['oluşturulma_tarihi'] ?></td>
            <td>
              <?php if ($u['kullanici_id'] != $_SESSION['kullanici_id']): ?>
                <a class="sil"
                   href="?delete=<?= $u['kullanici_id'] ?>"
                   onclick="return confirm('Kullanıcıyı silmek istediğinize emin misiniz?');">
                   🗑 Sil
                </a>
                <a class="rol" href="kullanici-rol.php?id=<?= $u['kullanici_id'] ?>">👤 Rol Değiştir</a>
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6">Kayıt bulunamadı.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>