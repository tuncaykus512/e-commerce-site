<?php
session_start();
if (!isset($_SESSION['kullanici_id'])) {
    header('Location: ../pages/login.html');
    exit;
}

$kullanici_id = $_SESSION['kullanici_id'];
if (empty($_POST['urun_id'])) {
    header('Location: ../pages/sepet.php');
    exit;
}

$urun_id = (int) $_POST['urun_id'];


try {
    $db = new PDO('mysql:host=127.0.0.1;dbname=e-ticaret_sitesi;charset=utf8',
                  'root', '51eticaret51');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    $sql = 'DELETE FROM sepet
            WHERE kullanici_id = :kid
              AND urun_id     = :uid
            LIMIT 1';
    $stmt = $db->prepare($sql);
    $stmt->execute(['kid' => $kullanici_id, 'uid' => $urun_id]);

} catch (PDOException $e) {
}

header('Location: ../pages/sepet.php');
exit;